<div class="topbar">
  <nav class="navbar-custom" id="navbar-custom">
    <ul class="list-unstyled topbar-nav float-end mb-0">
      <li class="dropdown">
        <a class="nav-link dropdown-toggle nav-user" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
          <div class="d-flex align-items-center">
            <img src="<?= base_url(''); ?>/assets/images/users/default-profile.png" alt="profile-user" class="rounded-circle me-2 thumb-sm" />
            <div>
              <span class="d-none d-md-block fw-semibold font-12"><?= session()->get('user_name') ?><i class="mdi mdi-chevron-down"></i></span>
            </div>
          </div>
        </a>
        <div class="dropdown-menu dropdown-menu-end">
          <a class="dropdown-item" href="<?= base_url('user/edit/' . session()->get('user_id')) ?>"><i class="ti ti-user font-16 me-1 align-text-bottom"></i> Profile</a>
          <div class="dropdown-divider mb-0"></div>
          <a class="dropdown-item" href="<?= base_url('logout') ?>"><i class="ti ti-power font-16 me-1 align-text-bottom"></i> Logout</a>
        </div>
      </li>
    </ul>
    <ul class="list-unstyled topbar-nav mb-0">
      <li>
        <button class="nav-link button-menu-mobile nav-icon" id="togglemenu">
          <i class="ti ti-menu-2"></i>
        </button>
      </li>
    </ul>
  </nav>
</div>