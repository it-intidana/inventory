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
          $userId = session()->get('user_id');
          $user_level = session()->get('tu_level');

          $menuModel = new MMenuModel();
          $subMenuModel = new MSubMenuModel();
          $tPermission = new TPermission();


          $mainLabelDisplayed = false;
          $masterLabelDisplayed = false;
          $incomingLabelDisplayed = false;
          $outgoingLabelDisplayed = false;
          $missingLabelDisplayed = false;

          if (session()->get('user_department') == "0000") {
            $menus = $menuModel->getAllMenu();
            $subMenus = $subMenuModel->findAll();
          ?>
            <?php
            // Define the desired order of module IDs
            $moduleOrder = ['MD1', 'MD3', 'MD4', 'MD5', 'MD2'];

            // Sort $menus array based on the defined order
            usort($menus, function ($a, $b) use ($moduleOrder) {
              $aIndex = array_search($a['m_module_id'], $moduleOrder);
              $bIndex = array_search($b['m_module_id'], $moduleOrder);
              return $aIndex - $bIndex;
            });
            foreach ($menus as $menu) { ?>

              <?php if ($menu['m_module_id'] == 'MD1' && !$mainLabelDisplayed) { ?>
                <li class="menu-label mt-0 text-primary font-12 fw-semibold">M<span>ain</span><br><span class="font-10 text-secondary fw-normal"></span></li>
                <?php $mainLabelDisplayed = true; ?>
              <?php } elseif ($menu['m_module_id'] == 'MD3' && !$incomingLabelDisplayed) { ?>
                <li class="menu-label mt-0 text-primary font-12 fw-semibold">B<span>arang Masuk</span><br><span class="font-10 text-secondary fw-normal"></span></li>
                <?php $incomingLabelDisplayed = true; ?>
              <?php } elseif ($menu['m_module_id'] == 'MD4' && !$outgoingLabelDisplayed) { ?>
                <li class="menu-label mt-0 text-primary font-12 fw-semibold">B<span>arang Keluar</span><br><span class="font-10 text-secondary fw-normal"></span></li>
                <?php $outgoingLabelDisplayed = true; ?>
                <?php } elseif ($menu['m_module_id'] == 'MD5' && !$missingLabelDisplayed) { ?>
                <li class="menu-label mt-0 text-primary font-12 fw-semibold">M<span>utasi Barang</span><br><span class="font-10 text-secondary fw-normal"></span></li>
                <?php $missingLabelDisplayed = true; ?>
              <?php } elseif ($menu['m_module_id'] == 'MD2' && !$masterLabelDisplayed) { ?>
                <li class="menu-label mt-0 text-primary font-12 fw-semibold">M<span>aster</span><br><span class="font-10 text-secondary fw-normal"></span></li>
                <?php $masterLabelDisplayed = true; ?>
              <?php } ?>

              <?php if (in_array($menu['m_id'], array_column($subMenus, 'ms_menu_id'))) {  ?>
                <li class="nav-item">
                  <a class="nav-link" href="#<?= $menu['m_url'] ?>" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="<?= $menu['m_url'] ?>">
                    <i class="<?= $menu['m_icon'] ?> menu-icon"></i>
                    <span><?= $menu['m_name']; ?></span>
                  </a>
                  <div class="collapse" id="<?= $menu['m_url'] ?>">
                    <ul class="nav flex-column">
                      <?php foreach ($subMenus as $subMenu) { ?>
                        <?php if ($menu['m_id'] == $subMenu['ms_menu_id']) { ?>
                          <li class="nav-item">
                            <a class="nav-link" href="<?= base_url($subMenu['ms_url']) ?>"><?= $subMenu['ms_name']; ?></a>
                          </li>
                        <?php } ?>
                      <?php } ?>
                    </ul>
                  </div>
                </li>
              <?php } else { ?>
                <li class="nav-item">
                  <a class="nav-link" href="<?= base_url($menu['m_url']) ?>"> <i class="<?= $menu['m_icon'] ?> menu-icon"></i><span><?= $menu['m_name'] ?></span></a>
                </li>
              <?php } ?>
            <?php } ?>
          <?php } else {
            $menus = $tPermission->getUserMenu($user_department, $user_level);
            $subMenus = $tPermission->getSubmenu($user_department, $user_level);
          ?>
            <?php
            // Define the desired order of module IDs
            $moduleOrder = ['MD1', 'MD3', 'MD4', 'MD2'];

            // Sort $menus array based on the defined order
            usort($menus, function ($a, $b) use ($moduleOrder) {
              $aIndex = array_search($a['m_module_id'], $moduleOrder);
              $bIndex = array_search($b['m_module_id'], $moduleOrder);
              return $aIndex - $bIndex;
            });
            foreach ($menus as $uMenu) { ?>
              <?php if ($uMenu['m_module_id'] == 'MD1' && !$mainLabelDisplayed) { ?>
                <li class="menu-label mt-0 text-primary font-12 fw-semibold">M<span>ain</span><br><span class="font-10 text-secondary fw-normal"></span></li>
                <?php $mainLabelDisplayed = true; ?>
              <?php } elseif ($uMenu['m_module_id'] == 'MD3' && !$incomingLabelDisplayed) { ?>
                <li class="menu-label mt-0 text-primary font-12 fw-semibold">B<span>arang Masuk</span><br><span class="font-10 text-secondary fw-normal"></span></li>
                <?php $incomingLabelDisplayed = true; ?>
              <?php } elseif ($uMenu['m_module_id'] == 'MD4' && !$outgoingLabelDisplayed) { ?>
                <li class="menu-label mt-0 text-primary font-12 fw-semibold">B<span>arang Keluar</span><br><span class="font-10 text-secondary fw-normal"></span></li>
                <?php $outgoingLabelDisplayed = true; ?>
                <?php } elseif ($uMenu['m_module_id'] == 'MD5' && !$missingLabelDisplayed) { ?>
                <li class="menu-label mt-0 text-primary font-12 fw-semibold">M<span>utasi Barang</span><br><span class="font-10 text-secondary fw-normal"></span></li>
                <?php $missingLabelDisplayed = true; ?>
              <?php } elseif ($uMenu['m_module_id'] == 'MD2' && !$masterLabelDisplayed) { ?>
                <li class="menu-label mt-0 text-primary font-12 fw-semibold">M<span>aster</span><br><span class="font-10 text-secondary fw-normal"></span></li>
                <?php $masterLabelDisplayed = true; ?>
              <?php } ?>

              <?php if (in_array($uMenu['m_id'], array_column($subMenus, 'ms_menu_id'))) {  ?>
                <li class="nav-item">
                  <a class="nav-link" href="#<?= $uMenu['m_url'] ?>" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="<?= $uMenu['m_url'] ?>">
                    <i class="<?= $uMenu['m_icon'] ?> menu-icon"></i>
                    <span><?= $uMenu['m_name']; ?></span>
                  </a>
                  <div class="collapse" id="<?= $uMenu['m_url'] ?>">
                    <ul class="nav flex-column">
                      <?php foreach ($subMenus as $uSubMenu) { ?>
                        <?php if ($uMenu['m_id'] == $uSubMenu['ms_menu_id']) { ?>
                          <li class="nav-item">
                            <a class="nav-link" href="<?= base_url($uSubMenu['ms_url']) ?>"><?= $uSubMenu['ms_name']; ?></a>
                          </li>
                        <?php } ?>
                      <?php } ?>
                    </ul>
                  </div>
                </li>
              <?php } else { ?>
                <?php if ($uMenu['m_name'] == 'Ubah Password') { ?>
                  <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('user/edit/' . $userId) ?>"> <i class="<?= $uMenu['m_icon'] ?> menu-icon"></i><span><?= $uMenu['m_name'] ?></span></a>
                  </li>
                <?php  } else { ?>
                  <li class="nav-item">
                    <a class="nav-link" href="<?= base_url($uMenu['m_url']) ?>"> <i class="<?= $uMenu['m_icon'] ?> menu-icon"></i><span><?= $uMenu['m_name'] ?></span></a>
                  </li>
                <?php } ?>

              <?php } ?>

            <?php } ?>
          <?php } ?>
        </ul>

      </div>
    </div>
  </div>
</div>