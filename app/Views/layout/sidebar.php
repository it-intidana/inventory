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
    <?php
    use App\Models\MMenuModel;
    use App\Models\MSubMenuModel;
    use App\Models\TPermission;

    $user_department = session()->get('user_department');
    $user_akses = session()->get('user_akses');

    $menuModel = new MMenuModel();
    $tPermission = new TPermission();
    $subMenuModel = new MSubMenuModel();

    $menus = $menuModel->getAllMenu();
    foreach ($menus as $menu) {
        if (session()->get('tu_level') == "0000") {
            if ($menu['m_name'] == 'Dashboard') {
                echo '<li class="menu-label mt-0 text-primary menu-icon font-12 fw-semibold">M<span>ain</span><br><span class="font-10 text-secondary fw-normal"></span></li>';
            }
            if ($menu['m_name'] == 'Mobil') {
                echo '<li class="menu-label mt-0 text-primary menu-icon font-12 fw-semibold">B<span>ooking</span><br><span class="font-10 text-secondary fw-normal"></span></li>';
            }
            if ($menu['m_name'] == 'Penomoran Surat') {
                echo '<li class="menu-label mt-0 text-primary menu-icon font-12 fw-semibold">S<span>urat</span><br><span class="font-10 text-secondary fw-normal"></span></li>';
            }
            if ($menu['m_name'] == 'Menu') {
                echo '<li class="menu-label mt-0 text-primary menu-icon font-12 fw-semibold">M<span>aster</span><br><span class="font-10 text-secondary fw-normal"></span></li>';
            }
            echo '<li class="nav-item">';
            if ($subMenus = $subMenuModel->getSubMenuByMenuId($menu['m_id'])) {
                echo '<a class="nav-link" href="#' . $menu['m_name'] . '" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="' . $menu['m_name'] . '">';
                echo '<i class="menu-icon ' . $menu['m_icon'] . '"></i>';
                echo '<span>' . $menu['m_name'] . '</span>';
                echo '</a>';
                echo '<div class="collapse " id="' . $menu['m_name'] . '">';
                echo '<ul class="nav flex-column">';
                foreach ($subMenus as $subMenu) {
                    echo '<li class="nav-item">';
                    echo '<a class="nav-link" href="' . base_url($subMenu['ms_url']) . '">';
                    echo '<span>' . $subMenu['ms_name'] . '</span>';
                    echo '</a>';
                    echo '</li>';
                }
                echo '</ul>';
                echo '</div>';
            } else {
                $userId = session()->get('user_id');
                if ($menu['m_name'] == 'Ubah Password') {
                    echo '<a class="nav-link" href="' . base_url('user/edit/' . $userId) . '">';
                } else {
                    echo '<a class="nav-link" href="' . base_url($menu['m_url']) . '">';
                }
                echo '<i class="' . $menu['m_icon'] . '"></i>';
                echo '<span>' . $menu['m_name'] . '</span>';
                echo '</a>';
            }
            echo '</li>';
        } else {
            // Jika tu_level bukan "0000", periksa izin pengguna
            $permission = $tPermission->getsubsub(session()->get('user_department'), 
            // session()->get('tu_level')
        );
            $allowedMenus = array_column($permission, 'menu_name');
            if (in_array($menu['m_name'], $allowedMenus)) {                
                if ($menu['m_name'] == 'Dashboard') {
                    echo '<li class="menu-label mt-0 text-primary menu-icon font-12 fw-semibold">M<span>ain</span><br><span class="font-10 text-secondary fw-normal"></span></li>';
                }
                if ($menu['m_name'] == 'Menu') {
                    echo '<li class="menu-label mt-0 text-primary menu-icon font-12 fw-semibold">M<span>aster</span><br><span class="font-10 text-secondary fw-normal"></span></li>';
                }
                echo '<li class="nav-item">';
                if ($subMenus = $subMenuModel->getSubMenuByMenuId($menu['m_id'])) {
                    echo '<a class="nav-link" href="#' . $menu['m_name'] . '" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="' . $menu['m_name'] . '">';
                    echo '<i class="menu-icon ' . $menu['m_icon'] . '"></i>';
                    echo '<span>' . $menu['m_name'] . '</span>';
                    echo '</a>';
                    echo '<div class="collapse " id="' . $menu['m_name'] . '">';
                    echo '<ul class="nav flex-column">';
                    foreach ($subMenus as $subMenu) {
                        echo '<li class="nav-item">';
                        echo '<a class="nav-link" href="' . base_url($subMenu['ms_url']) . '">';
                        echo '<span>' . $subMenu['ms_name'] . '</span>';
                        echo '</a>';
                        echo '</li>';
                    }
                    echo '</ul>';
                    echo '</div>';
                } else {
                    $userId = session()->get('user_id');
                    if ($menu['m_name'] == 'Ubah Password') {
                        echo '<a class="nav-link" href="' . base_url('user/edit/' . $userId) . '">';
                    } else {
                        echo '<a class="nav-link" href="' . base_url($menu['m_url']) . '">';
                    }
                    echo '<i class="' . $menu['m_icon'] . '"></i>';
                    echo '<span>' . $menu['m_name'] . '</span>';
                    echo '</a>';
                }
                echo '</li>';
            }
        }
    }
    ?>
</ul>

      </div>
    </div>
  </div>
</div>