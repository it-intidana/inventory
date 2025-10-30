<?= $this->include('layout/header') ?>

<body id="body" class="dark-sidebar">
    <div class="left-sidebar">
        <div class="brand">
            <a href="<?= base_url('user/password'); ?>" class="logo">
                <span>
                    <img src="<?= base_url(''); ?>/assets/images/logo-intidana.png" alt="logo-intidana"
                        class="logo-lg logo-light">
                </span>
            </a>
        </div>
        <div class="menu-body navbar-vertical">
      <div class="navbar-collapse tab-content" id="sidebarCollapse">
        <ul class="navbar-nav tab-pane active" role="tablist">
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('logout') ?>"> <i
                class="ti ti-logout menu-icon"></i><span>Logout</span></a>
          </li>
        </ul>
      </div>
    </div>
    </div>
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
    <div class="page-wrapper">
        <div class="page-content-tab">
            <div class="container-fluid">
                <?= $this->renderSection('content') ?>
            </div>
            <?= view('layout/footer') ?>
        </div>
    </div>
    <script src="<?= base_url(''); ?>/assets/js/app.js"></script>
    <script src="<?= base_url(''); ?>/assets/js/jquery-3.6.3.min.js"></script>
    <script src="<?= base_url(''); ?>/assets/plugins/sweet-alert2/sweetalert2.min.js"></script>
    <?= $this->include('layout/sweetAlert') ?>
    <?= $this->renderSection('script') ?>
</body>

</html>