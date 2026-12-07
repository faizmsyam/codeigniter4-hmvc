<?php

namespace App\Commands;

use App\Config\FMSLicense;
use App\Libraries\FMSIntegrityVerifier;
use App\Libraries\FMSKeyLoader;
use App\Libraries\FMSLicenseVerifier;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use RuntimeException;

class FMSLicenseSign extends BaseCommand
{
    private const APP_ID = 'fms-codeigniter4';
    private const DEFAULT_ENTITLEMENTS = ['admin', 'api'];

    protected $group = 'FMS';
    protected $name = 'fms:license:sign';
    protected $description = 'Membuat dan menandatangani license manifest serta release integrity manifest (Ed25519) untuk CI_ENVIRONMENT production.';
    protected $usage = 'fms:license:sign [--force] [--valid-until=<perpetual|YYYY-MM-DDTHH:MM:SSZ>] [--key-dir=<path>]';
    protected $options = [
        '--force' => 'Buat ulang pasangan signing key (private key lama diganti).',
        '--valid-until' => 'Masa berlaku lisensi. Default: nilai manifest lama atau perpetual.',
        '--key-dir' => 'Direktori private key. Default: writable/keys/signing.',
    ];

    /**
     * @param array<int, string> $requestParameters
     */
    public function run(array $requestParameters): int
    {
        $configuration = config(FMSLicense::class);
        $keyLoader = new FMSKeyLoader();
        $forceOverwrite = CLI::getOption('force') !== null;
        $validUntil = $this->optionValue('valid-until');
        $signingKeyDirectory = rtrim($this->optionValue('key-dir') ?? (WRITEPATH . 'keys/signing'), '/');

        if ($validUntil !== null && strtolower($validUntil) !== 'perpetual' && strtotime($validUntil) === false) {
            CLI::error('Format --valid-until tidak valid. Gunakan perpetual atau YYYY-MM-DDTHH:MM:SSZ.');

            return EXIT_ERROR;
        }

        try {
            $licensePrivateKey = $this->loadOrCreatePrivateKey($keyLoader, $signingKeyDirectory . '/fms-license-private.key', $forceOverwrite);
            $releasePrivateKey = $this->loadOrCreatePrivateKey($keyLoader, $signingKeyDirectory . '/fms-release-private.key', $forceOverwrite);

            $this->ensureDirectory(dirname($configuration->licensePublicKeyPath));
            $this->ensureDirectory(dirname($configuration->integrityPublicKeyPath));
            $keyLoader->writeEncodedKey($configuration->licensePublicKeyPath, sodium_crypto_sign_publickey_from_secretkey($licensePrivateKey), 0644);
            $keyLoader->writeEncodedKey($configuration->integrityPublicKeyPath, sodium_crypto_sign_publickey_from_secretkey($releasePrivateKey), 0644);

            $licenseVerifier = new FMSLicenseVerifier();
            $licenseManifest = $this->buildLicenseManifest($configuration, $validUntil);
            $this->writeSignedManifest(
                $configuration->licenseManifestPath,
                $configuration->licenseSignaturePath,
                $licenseManifest,
                $licenseVerifier->canonicalLicensePayload($licenseManifest),
                $keyLoader,
                $licensePrivateKey,
            );

            $integrityVerifier = new FMSIntegrityVerifier();
            $integrityManifest = [
                'schema' => 1,
                'app_id' => self::APP_ID,
                'release_id' => self::APP_ID . '-' . gmdate('YmdHis'),
                'generated_at' => gmdate('Y-m-d\TH:i:s\Z'),
                'files' => $integrityVerifier->buildFileHashes(ROOTPATH, $configuration->monitoredPaths, $configuration->excludedPaths),
            ];
            $this->writeSignedManifest(
                $configuration->integrityManifestPath,
                $configuration->integritySignaturePath,
                $integrityManifest,
                $integrityVerifier->canonicalIntegrityPayload($integrityManifest),
                $keyLoader,
                $releasePrivateKey,
            );
        } catch (RuntimeException $signingException) {
            CLI::error(sprintf('FMS license signing FAILED: %s', $signingException->getMessage()));

            return EXIT_ERROR;
        }

        $licenseResult = $licenseVerifier->verify(
            $licenseManifest,
            $this->readTrimmedFile($configuration->licenseSignaturePath),
            $configuration->licensePublicKeyPath,
            time(),
        );
        if ($licenseResult['valid'] === false) {
            CLI::error(sprintf('License manifest verification FAILED: %s', $licenseResult['reason']));

            return EXIT_ERROR;
        }

        $integrityResult = $integrityVerifier->verify(
            $integrityManifest,
            $this->readTrimmedFile($configuration->integritySignaturePath),
            $configuration->integrityPublicKeyPath,
            ROOTPATH,
            $configuration->excludedPaths,
        );
        if ($integrityResult['valid'] === false) {
            CLI::error(sprintf('Integrity manifest verification FAILED: %s', $integrityResult['reason']));

            return EXIT_ERROR;
        }

        CLI::write(sprintf('License manifest: %s', $configuration->licenseManifestPath), 'green');
        CLI::write(sprintf('Integrity manifest: %s (%d file)', $configuration->integrityManifestPath, count($integrityManifest['files'])), 'green');
        CLI::write(sprintf('Private key dir: %s', $signingKeyDirectory), 'yellow');
        if (!$configuration->enforceInProduction) {
            CLI::write('fmslicense.enforceInProduction = false: verifikasi startup production masih dilewati.', 'yellow');
        }
        CLI::write('Jalankan ulang perintah ini setiap ada perubahan file di monitoredPaths. Jangan commit private key.', 'yellow');

        return EXIT_SUCCESS;
    }

    private function loadOrCreatePrivateKey(FMSKeyLoader $keyLoader, string $privateKeyPath, bool $forceOverwrite): string
    {
        if ($forceOverwrite || !is_file($privateKeyPath)) {
            $keyLoader->writeEncodedKey($privateKeyPath, $keyLoader->generateKeyPair()['private_key'], 0600);
        }

        return $keyLoader->loadPrivateKey($privateKeyPath);
    }

    /**
     * @return array<string, mixed>
     */
    private function buildLicenseManifest(FMSLicense $configuration, ?string $validUntil): array
    {
        $licenseManifest = [
            'schema' => 1,
            'app_id' => self::APP_ID,
            'licensee' => FMSLicense::LICENSEE_NAME,
            'license_id' => self::APP_ID . '-' . gmdate('Ymd'),
            'issued_at' => gmdate('Y-m-d\TH:i:s\Z'),
            'valid_until' => 'perpetual',
            'entitlements' => self::DEFAULT_ENTITLEMENTS,
            'revoked' => false,
            'revocation_id' => '',
        ];

        if (is_file($configuration->licenseManifestPath)) {
            $existingManifest = json_decode((string) file_get_contents($configuration->licenseManifestPath), true);
            if (is_array($existingManifest)) {
                foreach (['license_id', 'issued_at', 'valid_until', 'revoked', 'revocation_id'] as $preservedField) {
                    if (isset($existingManifest[$preservedField]) && is_scalar($existingManifest[$preservedField])) {
                        $licenseManifest[$preservedField] = $existingManifest[$preservedField];
                    }
                }
                if (isset($existingManifest['entitlements']) && is_array($existingManifest['entitlements']) && $existingManifest['entitlements'] !== []) {
                    $licenseManifest['entitlements'] = array_values(array_map('strval', $existingManifest['entitlements']));
                }
                $licenseManifest['revoked'] = (bool) $licenseManifest['revoked'];
            }
        }

        if ($validUntil !== null) {
            $licenseManifest['valid_until'] = $validUntil;
        }

        return $licenseManifest;
    }

    /**
     * @param array<string, mixed> $manifest
     */
    private function writeSignedManifest(
        string $manifestPath,
        string $signaturePath,
        array $manifest,
        string $canonicalPayload,
        FMSKeyLoader $keyLoader,
        string $privateKey,
    ): void {
        $this->writePublicFile($manifestPath, json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) . "\n");
        $this->writePublicFile($signaturePath, $keyLoader->base64UrlEncode(sodium_crypto_sign_detached($canonicalPayload, $privateKey)) . "\n");
    }

    private function writePublicFile(string $filePath, string $fileContents): void
    {
        $this->ensureDirectory(dirname($filePath));

        if (file_put_contents($filePath, $fileContents, LOCK_EX) === false) {
            throw new RuntimeException(sprintf('File tidak dapat ditulis: %s', $filePath));
        }

        chmod($filePath, 0644);
    }

    private function ensureDirectory(string $directoryPath): void
    {
        if (!is_dir($directoryPath) && !mkdir($directoryPath, 0755, true) && !is_dir($directoryPath)) {
            throw new RuntimeException(sprintf('Direktori tidak dapat dibuat: %s', $directoryPath));
        }
    }

    private function readTrimmedFile(string $filePath): string
    {
        return trim((string) @file_get_contents($filePath));
    }

    /**
     * Parser CLI CI4 tidak memecah "--option=value", jadi key tersimpan literal "option=value".
     */
    private function optionValue(string $optionName): ?string
    {
        foreach (array_keys(CLI::getOptions()) as $optionKey) {
            if (str_starts_with($optionKey, $optionName . '=')) {
                $optionValue = (string) substr($optionKey, strlen($optionName) + 1);

                return $optionValue !== '' ? $optionValue : null;
            }
        }

        $optionValue = CLI::getOption($optionName);

        return is_string($optionValue) && $optionValue !== '' ? $optionValue : null;
    }
}
