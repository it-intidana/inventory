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
          <li class="menu-label mt-0 text-primary font-12 fw-semibold">M<span>ain</span><br><span class="font-10 text-secondary fw-normal"></span></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('dashboard') ?>"><i class="ti ti-device-desktop-analytics menu-icon"></i><span>Dashboard</span></a></li>
          <?php if (session()->get('user_department') == "0000") : ?>
            <li class="nav-item">
              <a class="nav-link" href="#rekonsiliasi" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="rekonsiliasi">
                <i class="ti ti-scale menu-icon"></i>
                <span>Rekonsiliasi</span>
              </a>
              <div class="collapse " id="rekonsiliasi">
                <ul class="nav flex-column">
                  <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('rekonsiliasi/import') ?>">Import Rekonsiliasi</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('rekonsiliasi') ?>">Laporan Rekonsiliasi</a>
                  </li>
                </ul>
              </div>
            </li>
          <?php endif; ?>
          <?php if (session()->get('user_department') == "0000" || session()->get('user_department') == "0007" || session()->get('user_department') == "0008" || session()->get('user_department') == "0010") : ?>
            <li class="nav-item">
              <a class="nav-link" href="#fds" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="fds">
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
                  <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('aktivitas-nasabah/import') ?>">Import Aktivitas Nasabah</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('aktivitas-nasabah/result') ?>">Laporan Aktivitas Nasabah</a>
                  </li>
                </ul>
              </div>
            </li>
          <?php endif; ?>
          <!-- Main End -->

          <!-- Booking System Start -->
          <li class="menu-label mt-0 text-primary font-12 fw-semibold">B<span>ooking</span><br><span class="font-10 text-secondary fw-normal"></span></li>
          <!-- Mobil Start -->
          <li class="nav-item">
            <a class="nav-link" href="#booking-mobil" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="booking-mobil">
              <i class="ti ti-calendar-time menu-icon"></i>
              <span>Mobil</span>
            </a>
            <div class="collapse " id="booking-mobil">
              <ul class="nav flex-column">
                <li class="nav-item">
                  <a class="nav-link" href="<?= base_url('booking-mobil/find-form') ?>">Request Mobil</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="<?= base_url('booking-mobil/list') ?>">List Peminjaman</a>
                </li>
                <?php if (session()->get('user_department') == "0000" || session()->get('user_department') == "0029" || session()->get('user_department') == "0030") : ?>
                  <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('approval-mobil') ?>">Approval Peminjaman</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('pengembalian-mobil') ?>">Pengembalian Peminjaman</a>
                  </li>
                <?php endif; ?>
                <li class="nav-item">
                  <a class="nav-link" href="<?= base_url('mobil/history') ?>">Laporan Peminjaman</a>
                </li>
              </ul>
            </div>
          </li>
          <!-- Mobil End -->

          <!-- Ruangan Meeting Start -->
          <li class="nav-item">
            <a class="nav-link" href="#ruangan-meeting" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="ruangan-meeting">
              <i class="ti ti-calendar-time menu-icon"></i>
              <span>Ruangan Meeting</span>
            </a>
            <div class="collapse " id="ruangan-meeting">
              <ul class="nav flex-column">
                <li class="nav-item">
                  <a class="nav-link" href="<?= base_url('room/meeting') ?>">List Ruangan</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="<?= base_url('room/list') ?>">List Peminjaman</a>
                </li>
                <?php if (session()->get('user_department') == "0000" || session()->get('user_department') == "0029" || session()->get('user_department') == "0030") : ?>
                  <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('room/approval') ?>">Approval Peminjaman</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('room/konfirmasi-selesai') ?>">Konfirmasi Selesai</a>
                  </li>
                <?php endif; ?>
                <li class="nav-item">
                  <a class="nav-link" href="<?= base_url('room/laporan-peminjaman') ?>">Laporan Peminjaman</a>
                </li>
              </ul>
            </div>
          </li>
          <!-- Ruangan Meeting End -->
          <!-- Booking System End -->
          <!-- Penomoran Surat Start -->
          <li class="menu-label mt-0 text-primary font-12 fw-semibold">S<span>urat</span><br><span class="font-10 text-secondary fw-normal"></span></li>
          <li class="nav-item">
            <a class="nav-link" href="#surat" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="surat">
              <i class="ti ti-clipboard-list menu-icon"></i>
              <span>Penomoran Surat</span>
            </a>
            <div class="collapse " id="surat">
              <ul class="nav flex-column">
                <li class="nav-item">
                  <a class="nav-link" href="<?= base_url('surat/request') ?>">Request Nomor Surat</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="<?= base_url('surat/internal') ?>">List Request Internal</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="<?= base_url('surat/eksternal') ?>">List Request Eksternal</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="<?= base_url('surat/laporanInternal') ?>">Laporan Surat Internal</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="<?= base_url('surat/laporanEksternal') ?>">Laporan Surat Eksternal</a>
                </li>
              </ul>
            </div>
          </li>
          <!-- Penomoran Surat End -->

          <!-- Master Start -->
          <li class="menu-label mt-0 text-primary font-12 fw-semibold">M<span>aster</span><br><span class="font-10 text-secondary fw-normal"></span></li>
          <?php if (session()->get('user_department') == "0000") : ?>
            <li class="nav-item">
              <a class="nav-link" href="#user" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="user">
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
                </ul>
              </div>
            </li>
          <?php endif; ?>
          <?php if (session()->get('user_department') == "0000" || session()->get('user_department') == "0029") : ?>
            <li class="nav-item">
              <a class="nav-link" href="<?= base_url('mobil') ?>"> <i class="ti ti-car menu-icon"></i><span>Mobil</span></a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?= base_url('room') ?>"> <i class="ti ti-home menu-icon"></i><span>Ruangan Meeting</span></a>
            </li>
          <?php endif; ?>
          <!-- Master End -->

          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('user/edit/' . session()->get('user_id')) ?>"> <i class="ti ti-lock-access menu-icon"></i><span>Ubah Password</span></a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('logout') ?>"> <i class="ti ti-logout menu-icon"></i><span>Logout</span></a>
          </li>
        </ul>
      </div>
    </div>
  </div>
</div>