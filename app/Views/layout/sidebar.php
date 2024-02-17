<div class="left-sidebar">
  <div class="brand">
    <a href="<?= base_url('dashboard'); ?>" class="logo">
      <span>
        <img src="<?= base_url(''); ?>/assets/images/logo-intidana.png" alt="logo-intidana" class="logo-lg logo-light">
      </span>
    </a>
  </div>
  <div class="menu-content h-100" data-simplebar>
    <div class="menu-body navbar-vertical">
      <div class="navbar-collapse tab-content" id="sidebarCollapse">
        <ul class="navbar-nav tab-pane active" role="tablist">
          <!-- Main Start -->
          <li class="menu-label mt-0 text-primary font-12 fw-semibold">M<span>ain</span><br><span
              class="font-10 text-secondary fw-normal"></span></li>
          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('dashboard') ?>"> <i
                class="ti ti-device-desktop-analytics menu-icon"></i><span>Dashboard</span></a>
          </li>

          <!-- baru bisa terbaca 1 data ta_department_id doang -->
          <?php 
          $user_department = session()->get('user_department');
          $user_akses = session()->get('user_akses');                             
          if (($user_department == "0000" || $user_akses == "0008")) : ?>
            <li class="nav-item">
              <a class="nav-link" href="#rekonsiliasi" data-bs-toggle="collapse" role="button" aria-expanded="false"
                aria-controls="rekonsiliasi">
                <i class="ti ti-scale menu-icon"></i>
                <span>Rekonsiliasi</span>
              </a>
              <div class="collapse " id="rekonsiliasi">
                <ul class="nav flex-column">
                    <li class="nav-item">
                      <a class="nav-link" href="<?= base_url('rekonsiliasi/import') ?>"> <i
                          class="ti ti-import menu-icon"></i><span>Import Rekonsiliasi</span></a>
                    </li>
                  <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('rekonsiliasi') ?>">Laporan Rekonsiliasi</a>
                  </li>
                </ul>
              </div>
            </li>
          <?php endif; ?>

          <!-- baru bisa baca 1 data department paling awal, yang kedua blmm bisa terbaca -->
          <?php $user_department = session()->get('user_department');
          $user_akses = session()->get('user_akses');                              
          if ($user_department == "0000" || $user_akses == "0023") : ?>
            <li class="nav-item">
              <a class="nav-link" href="#fds" data-bs-toggle="collapse" role="button" aria-expanded="false"
                aria-controls="fds">
                <i class="ti ti-shield-check menu-icon"></i>
                <span>FDS</span>
              </a>
              <div class="collapse " id="fds">
                <ul class="nav flex-column">
                  <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('fds/import') ?>">Import Dokumen</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('fds') ?>">Laporan Fraud</a>
                  </li>
                </ul>
              </div>
            </li>
          <?php endif; ?>

          <!-- Main End -->
          <li class="menu-label mt-0 text-primary font-12 fw-semibold">M<span>aster</span><br><span
              class="font-10 text-secondary fw-normal"></span></li>
          <?php if (session()->get('user_department') == "0000"): ?>
            <li class="nav-item">
              <a class="nav-link" href="#user" data-bs-toggle="collapse" role="button" aria-expanded="false"
                aria-controls="user">
                <i class="ti ti-user menu-icon"></i>
                <span>User</span>
              </a>
              <div class="collapse " id="user">
                <ul class="nav flex-column">
                  <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('user') ?>">List User</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('user/register') ?>">Register User</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('user/permission') ?>">Permission User</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('menu') ?>">Menu</a>
                  </li>
                </ul>
              </div>
            </li>
          <?php endif; ?>
          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('user/edit/' . session()->get('user_id')) ?>"> <i
                class="ti ti-lock-access menu-icon"></i><span>Ubah Password</span></a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('logout') ?>"> <i
                class="ti ti-logout menu-icon"></i><span>Logout</span></a>
          </li>
        </ul>
      </div>
    </div>
  </div>
</div>