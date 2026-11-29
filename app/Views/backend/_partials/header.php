<header class="app-header sticky" id="header">

  <!-- Start::main-header-container -->
  <div class="main-header-container container-fluid">

    <!-- Start::header-content-left -->
    <div class="header-content-left">

      <!-- Start::header-element -->
      <div class="header-element">
        <div class="horizontal-logo">
          <a href="<?php echo site_url() ?>" class="header-logo">
            <img src="<?php echo esc((string)(($appBrand['logo_url'] ?? '') ?: fmsAssets('img/media', 'logo.png'))) ?>" alt="<?php echo esc((string)($appBrand['name'] ?? 'logo')) ?>" class="desktop-logo">
            <img src="<?php echo esc((string)(($appBrand['logo_url'] ?? '') ?: fmsAssets('img/media', 'logo.png'))) ?>" alt="<?php echo esc((string)($appBrand['name'] ?? 'logo')) ?>" class="toggle-logo">
            <img src="<?php echo esc((string)(($appBrand['logo_light_url'] ?? '') ?: fmsAssets('img/media', 'logo.png'))) ?>" alt="<?php echo esc((string)($appBrand['name'] ?? 'logo')) ?>" class="desktop-dark">
            <img src="<?php echo esc((string)(($appBrand['logo_light_url'] ?? '') ?: fmsAssets('img/media', 'logo.png'))) ?>" alt="<?php echo esc((string)($appBrand['name'] ?? 'logo')) ?>" class="toggle-dark">
          </a>
        </div>
      </div>
      <!-- End::header-element -->

      <!-- Start::header-element -->
      <div class="header-element mx-lg-0 mx-2">
        <a aria-label="Hide Sidebar"
          class="sidemenu-toggle header-link animated-arrow hor-toggle horizontal-navtoggle"
          data-bs-toggle="sidebar" href="javascript:void(0);"><span></span></a>
      </div>
      <!-- End::header-element -->

      <div class="header-element header-search header-search-content d-md-block d-none">
        <!-- Start::header-link -->
        <input type="text" class="header-search-bar form-control bg-white" id="header-search" placeholder="Search ..." spellcheck="false" autocomplete="off" autocapitalize="off">
        <a href="javascript:void(0);" class="header-search-icon border-0" id="header-search-icon">
          <i class="bi bi-search fs-12 mb-1"></i>
        </a>
        <div class="header-search-dropdown" id="header-search-results" style="display:none"></div>
        <!-- End::header-link -->
      </div>

    </div>
    <!-- End::header-content-left -->

    <!-- Start::header-content-right -->
    <ul class="header-content-right">
      <li class="header-element fms-header-clock-wrap d-none d-xl-flex">
        <div id="live-clock" class="fms-header-clock" aria-live="off">
          <span class="fms-header-clock-icon"><i class="ri-time-line"></i></span>
          <span class="fms-header-clock-copy">
            <span class="live-clock-date"></span>
            <span class="live-clock-time"></span>
          </span>
        </div>
      </li>
      <!-- Start::header-element -->
      <li class="header-element d-md-none d-block">
        <a href="javascript:void(0);" class="header-link" data-bs-toggle="modal" data-bs-target="#header-responsive-search">
          <!-- Start::header-link-icon -->
          <svg xmlns="http://www.w3.org/2000/svg" class="header-link-icon" viewBox="0 0 256 256">
            <rect width="256" height="256" fill="none" />
            <circle cx="112" cy="112" r="80" opacity="0.2" />
            <circle cx="112" cy="112" r="80" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
            <line x1="168.57" y1="168.57" x2="224" y2="224" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
          </svg>
          <!-- End::header-link-icon -->
        </a>
      </li>
      <!-- End::header-element -->

      <!-- Start::header-element -->
      <li class="header-element header-theme-mode">
        <!-- Start::header-link|layout-setting -->
        <a href="javascript:void(0);" class="header-link layout-setting">
          <span class="light-layout">
            <!-- Start::header-link-icon -->
            <svg xmlns="http://www.w3.org/2000/svg" class="header-link-icon" viewBox="0 0 256 256">
              <rect width="256" height="256" fill="none" />
              <path d="M108.11,28.11A96.09,96.09,0,0,0,227.89,147.89,96,96,0,1,1,108.11,28.11Z"
                opacity="0.2" />
              <path d="M108.11,28.11A96.09,96.09,0,0,0,227.89,147.89,96,96,0,1,1,108.11,28.11Z"
                fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                stroke-width="16" />
            </svg>
            <!-- End::header-link-icon -->
          </span>
          <span class="dark-layout">
            <!-- Start::header-link-icon -->
            <svg xmlns="http://www.w3.org/2000/svg" class="header-link-icon" viewBox="0 0 256 256">
              <rect width="256" height="256" fill="none" />
              <circle cx="128" cy="128" r="56" opacity="0.2" />
              <line x1="128" y1="40" x2="128" y2="32" fill="none" stroke="currentColor"
                stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
              <circle cx="128" cy="128" r="56" fill="none" stroke="currentColor"
                stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
              <line x1="64" y1="64" x2="56" y2="56" fill="none" stroke="currentColor"
                stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
              <line x1="64" y1="192" x2="56" y2="200" fill="none" stroke="currentColor"
                stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
              <line x1="192" y1="64" x2="200" y2="56" fill="none" stroke="currentColor"
                stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
              <line x1="192" y1="192" x2="200" y2="200" fill="none" stroke="currentColor"
                stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
              <line x1="40" y1="128" x2="32" y2="128" fill="none" stroke="currentColor"
                stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
              <line x1="128" y1="216" x2="128" y2="224" fill="none" stroke="currentColor"
                stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
              <line x1="216" y1="128" x2="224" y2="128" fill="none" stroke="currentColor"
                stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
            </svg>
            <!-- End::header-link-icon -->
          </span>
        </a>
        <!-- End::header-link|layout-setting -->
      </li>
      <!-- End::header-element -->

      <!-- Start::header-element -->
      <li class="header-element header-fullscreen">
        <!-- Start::header-link -->
        <a onclick="openFullscreen();" href="javascript:void(0);" class="header-link">
          <svg xmlns="http://www.w3.org/2000/svg" class="full-screen-open header-link-icon"
            viewBox="0 0 256 256">
            <rect width="256" height="256" fill="none" />
            <rect x="48" y="48" width="160" height="160" opacity="0.2" />
            <polyline points="168 48 208 48 208 88" fill="none" stroke="currentColor"
              stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
            <polyline points="88 208 48 208 48 168" fill="none" stroke="currentColor"
              stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
            <polyline points="208 168 208 208 168 208" fill="none" stroke="currentColor"
              stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
            <polyline points="48 88 48 48 88 48" fill="none" stroke="currentColor"
              stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
          </svg>
          <svg xmlns="http://www.w3.org/2000/svg" class="full-screen-close header-link-icon d-none"
            viewBox="0 0 256 256">
            <rect width="256" height="256" fill="none" />
            <rect x="32" y="32" width="192" height="192" rx="16" opacity="0.2" />
            <polyline points="160 48 208 48 208 96" fill="none" stroke="currentColor"
              stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
            <line x1="144" y1="112" x2="208" y2="48" fill="none" stroke="currentColor"
              stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
            <polyline points="96 208 48 208 48 160" fill="none" stroke="currentColor"
              stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
            <line x1="112" y1="144" x2="48" y2="208" fill="none" stroke="currentColor"
              stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
          </svg>
        </a>
        <!-- End::header-link -->
      </li>
      <!-- End::header-element -->

      <!-- Start::header-element -->
      <li class="header-element dropdown">
        <!-- Start::header-link|dropdown-toggle -->
        <a href="javascript:void(0);" class="header-link dropdown-toggle" id="mainHeaderProfile"
          data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
          <div>
            <?php $headerAvatarUrl = trim((string) ($backendUser['avatar_url'] ?? '')); ?>
            <?php $headerAvatarFallback = trim((string) ($backendUser['avatar'] ?? '')); ?>
            <?php $headerAvatarDisplay = $headerAvatarUrl !== '' ? $headerAvatarUrl : (str_starts_with($headerAvatarFallback, 'http') ? $headerAvatarFallback : ''); ?>
            <?php if ($headerAvatarDisplay !== ''): ?>
              <img src="<?php echo esc($headerAvatarDisplay) ?>" alt="Profil"
                   class="header-link-icon avatar-rounded"
                   style="width:32px;height:32px;object-fit:cover;">
            <?php else: ?>
              <span class="avatar avatar-sm avatar-rounded bg-primary text-fixed-white fw-bold d-flex align-items-center justify-content-center">
                <?php echo esc(strtoupper(substr((string) ($backendUser['full_name'] ?? $backendUser['username'] ?? 'U'), 0, 1))) ?>
              </span>
            <?php endif; ?>
          </div>
        </a>
        <!-- End::header-link|dropdown-toggle -->
        <div class="main-header-dropdown dropdown-menu pt-0 overflow-hidden header-profile-dropdown dropdown-menu-end"
          aria-labelledby="mainHeaderProfile">
          <div class="p-3 bg-primary text-fixed-white">
            <div class="d-flex align-items-center justify-content-between">
              <p class="mb-0 fs-16">Profile</p>
              <a href="javascript:void(0);" class="text-fixed-white"><i
                  class="ti ti-settings-cog"></i></a>
            </div>
          </div>
          <div class="dropdown-divider"></div>
          <div class="p-3">
            <div class="d-flex align-items-start gap-2">
              <div class="lh-1">
                <?php if ($headerAvatarDisplay !== ''): ?>
                  <span class="avatar avatar-sm bg-primary-transparent avatar-rounded">
                    <img src="<?php echo esc($headerAvatarDisplay) ?>" alt="">
                  </span>
                <?php else: ?>
                  <span class="avatar avatar-sm bg-primary-transparent avatar-rounded">
                    <?php echo esc(strtoupper(substr((string) ($backendUser['full_name'] ?? $backendUser['username'] ?? 'U'), 0, 1))) ?>
                  </span>
                <?php endif; ?>
              </div>
              <div>
                <span class="d-block fw-semibold lh-1 text-nowrap"><?php echo esc((string) ($backendUser['full_name'] ?? $backendUser['username'] ?? 'User')) ?></span>
                <span class="text-muted fs-12 text-nowrap"><?php echo esc((string) ($backendUser['email'] ?? '')) ?></span>
              </div>
            </div>
          </div>
          <div class="dropdown-divider"></div>
          <?php $headerPermissions = array_map('strval', $backendPermissions ?? []); ?>
          <ul class="list-unstyled mb-0">
            <?php if (in_array('*', $headerPermissions, true) || in_array('profile.read', $headerPermissions, true)): ?>
            <li>
              <a class="dropdown-item d-flex align-items-center" href="<?php echo site_url(ROUTE_ADMIN . '/profile') ?>">
                <i class="ti ti-user-circle me-2 fs-18"></i>Profil Saya
              </a>
            </li>
            <?php endif; ?>
            <li>
              <a class="dropdown-item d-flex align-items-center" href="javascript:void(0);" data-fms-logout="<?php echo esc(site_url('api/v1/auth/logout'), 'attr') ?>" data-fms-login="<?php echo esc(site_url('fms-auth/in'), 'attr') ?>">
                <i class="ti ti-logout me-2 fs-18"></i>Keluar
              </a>
            </li>
          </ul>
        </div>
      </li>
      <!-- End::header-element -->

      <!-- Start::header-element -->
      <li class="header-element">
        <!-- Start::header-link|switcher-icon -->
        <a href="javascript:void(0);" class="header-link switcher-icon" data-bs-toggle="offcanvas"
          data-bs-target="#switcher-canvas">
          <svg xmlns="http://www.w3.org/2000/svg" class="header-link-icon" viewBox="0 0 256 256">
            <rect width="256" height="256" fill="none" />
            <path
              d="M207.86,123.18l16.78-21a99.14,99.14,0,0,0-10.07-24.29l-26.7-3a81,81,0,0,0-6.81-6.81l-3-26.71a99.43,99.43,0,0,0-24.3-10l-21,16.77a81.59,81.59,0,0,0-9.64,0l-21-16.78A99.14,99.14,0,0,0,77.91,41.43l-3,26.7a81,81,0,0,0-6.81,6.81l-26.71,3a99.43,99.43,0,0,0-10,24.3l16.77,21a81.59,81.59,0,0,0,0,9.64l-16.78,21a99.14,99.14,0,0,0,10.07,24.29l26.7,3a81,81,0,0,0,6.81,6.81l3,26.71a99.43,99.43,0,0,0,24.3,10l21-16.77a81.59,81.59,0,0,0,9.64,0l21,16.78a99.14,99.14,0,0,0,24.29-10.07l3-26.7a81,81,0,0,0,6.81-6.81l26.71-3a99.43,99.43,0,0,0,10-24.3l-16.77-21A81.59,81.59,0,0,0,207.86,123.18ZM128,168a40,40,0,1,1,40-40A40,40,0,0,1,128,168Z"
              opacity="0.2" />
            <circle cx="128" cy="128" r="40" fill="none" stroke="currentColor"
              stroke-linecap="round" stroke-linejoin="round" stroke-width="16" />
            <path
              d="M41.43,178.09A99.14,99.14,0,0,1,31.36,153.8l16.78-21a81.59,81.59,0,0,1,0-9.64l-16.77-21a99.43,99.43,0,0,1,10.05-24.3l26.71-3a81,81,0,0,1,6.81-6.81l3-26.7A99.14,99.14,0,0,1,102.2,31.36l21,16.78a81.59,81.59,0,0,1,9.64,0l21-16.77a99.43,99.43,0,0,1,24.3,10.05l3,26.71a81,81,0,0,1,6.81,6.81l26.7,3a99.14,99.14,0,0,1,10.07,24.29l-16.78,21a81.59,81.59,0,0,1,0,9.64l16.77,21a99.43,99.43,0,0,1-10,24.3l-26.71,3a81,81,0,0,1-6.81,6.81l-3,26.7a99.14,99.14,0,0,1-24.29,10.07l-21-16.78a81.59,81.59,0,0,1-9.64,0l-21,16.77a99.43,99.43,0,0,1-24.3-10l-3-26.71a81,81,0,0,1-6.81-6.81Z"
              fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
              stroke-width="16" />
          </svg>
        </a>
        <!-- End::header-link|switcher-icon -->
      </li>
      <!-- End::header-element -->

    </ul>
    <!-- End::header-content-right -->

  </div>
  <!-- End::main-header-container -->

</header>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    const clockEl = document.getElementById("live-clock");
    const clockDate = clockEl ? clockEl.querySelector(".live-clock-date") : null;
    const clockTime = clockEl ? clockEl.querySelector(".live-clock-time") : null;
    if (!clockDate || !clockTime) return;

    const timezoneLabels = {
      "Asia/Jakarta": "WIB",
      "Asia/Pontianak": "WIB",
      "Asia/Makassar": "WITA",
      "Asia/Ujung_Pandang": "WITA",
      "Asia/Jayapura": "WIT",
      "Asia/Manokwari": "WIT"
    };
    const fallbackTimezone = "Asia/Jakarta";
    let timezone = fallbackTimezone;

    try {
      const detectedTimezone = Intl.DateTimeFormat().resolvedOptions().timeZone;
      if (Object.prototype.hasOwnProperty.call(timezoneLabels, detectedTimezone)) {
        timezone = detectedTimezone;
      }
    } catch (error) {
      timezone = fallbackTimezone;
    }

    const timezoneLabel = timezoneLabels[timezone];
    const dateFormatter = new Intl.DateTimeFormat("id-ID", {
      timeZone: timezone,
      weekday: "long",
      day: "numeric",
      month: "long",
      year: "numeric"
    });
    const timeFormatter = new Intl.DateTimeFormat("id-ID", {
      timeZone: timezone,
      hour: "2-digit",
      minute: "2-digit",
      second: "2-digit",
      hourCycle: "h23"
    });

    function updateClock() {
      const now = new Date();
      clockDate.textContent = dateFormatter.format(now);
      clockTime.textContent = `${timeFormatter.format(now)} ${timezoneLabel}`;
      clockEl.setAttribute("title", `Zona waktu: ${timezone} (${timezoneLabel})`);
    }

    updateClock();
    const clockTimer = window.setInterval(updateClock, 1000);
    window.addEventListener("beforeunload", function() {
      window.clearInterval(clockTimer);
    }, { once: true });
  });
</script>