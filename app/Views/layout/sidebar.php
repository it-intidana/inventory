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
          $subMenuModel = new MSubMenuModel();
          $tPermission = new TPermission();

          $menus = $menuModel->getAllMenu();
          $subMenus = $tPermission->getsubsub($user_department);

          $mainLabelDisplayed = false;
          $masterLabelDisplayed = false;


          if (session()->get('user_department') == "0000") { ?>
            <?php foreach ($menus as $menu) { ?>

              <?php if ($menu['m_module_id'] == 'MD1' && !$mainLabelDisplayed) { ?>
                <li class="menu-label mt-0 text-primary font-12 fw-semibold">M<span>ain</span><br><span
                    class="font-10 text-secondary fw-normal"></span></li>
                <?php $mainLabelDisplayed = true; ?>
              <?php } elseif ($menu['m_module_id'] == 'MD2' && !$masterLabelDisplayed) { ?>
                <li class="menu-label mt-0 text-primary font-12 fw-semibold">M<span>aster</span><br><span
                    class="font-10 text-secondary fw-normal"></span></li>
                <?php $masterLabelDisplayed = true; ?>
              <?php } ?>
              <?php foreach ($subMenus as $subMenu) { ?>
                <?php if ($menu['m_id'] == $subMenu['ms_menu_id']) { ?>
                  <li class="nav-item">
                    <a class="nav-link" href="#<?= $menu['m_name'] ?>" data-bs-toggle="collapse" role="button"
                      aria-expanded="false" aria-controls="<?= $menu['m_name'] ?>">
                      <i class="<?= $menu['m_icon'] ?>"></i>
                      <span>
                        <?= $menu['m_name']; ?>
                      </span>
                    </a>
                    <div class="collapse" id="<?= $menu['m_name'] ?>">
                      <ul class="nav flex-column">
                        <?php if ($menu['m_id'] == $subMenu['ms_menu_id']) { ?>
                          <li class="nav-item">
                            <a class="nav-link" href="<?= base_url($subMenu['ms_url']) ?>">
                              <?= $subMenu['ms_name']; ?>
                            </a>
                          </li>
                        <?php } ?>
                      </ul>
                    </div>
                  </li>

                <?php } else { ?>
                  <li class="nav-item">
                    <a class="nav-link" href="<?= base_url($menu['m_url']) ?>"> <i
                        class="<?= $menu['m_icon'] ?> menu-icon"></i><span>
                        <?= $menu['m_name'] ?>
                      </span></a>
                  </li>
                <?php } ?>
              <?php } ?>
            <?php } ?>
          <?php } else { ?>
            <?php foreach($subMenus as $menu){
              
            } ?>
            <?php if ($menu['m_module_id'] == 'MD1' && !$mainLabelDisplayed) { ?>
              <li class="menu-label mt-0 text-primary font-12 fw-semibold">M<span>ain</span><br><span
                  class="font-10 text-secondary fw-normal"></span></li>
              <?php $mainLabelDisplayed = true; ?>
            <?php } elseif ($menu['m_module_id'] == 'MD2' && !$masterLabelDisplayed) { ?>
              <li class="menu-label mt-0 text-primary font-12 fw-semibold">M<span>aster</span><br><span
                  class="font-10 text-secondary fw-normal"></span></li>
              <?php $masterLabelDisplayed = true; ?>
            <?php } ?>

            <?php if ($getSubs = $subMenuModel) { ?>
              <li class="nav-item">
                <a class="nav-link" href="#<?= $menu['m_name'] ?>" data-bs-toggle="collapse" role="button"
                  aria-expanded="false" aria-controls="<?= $menu['m_name'] ?>">
                  <i class="<?= $menu['m_icon'] ?>"></i>
                  <span>
                    <?= $menu['m_name']; ?>
                  </span>
                </a>
                <div class="collapse" id="<?= $menu['m_name'] ?>">
                  <ul class="nav flex-column">
                    <?php foreach ($getSubs as $subMenu) { ?>
                      <?php if ($menu['m_id'] == $subMenu['ms_menu_id']) { ?>
                        <li class="nav-item">
                          <a class="nav-link" href="<?= base_url($subMenu['ms_url']) ?>">
                            <?= $subMenu['ms_name']; ?>
                          </a>
                        </li>
                      <?php } ?>
                    <?php } ?>
                  </ul>
                </div>
              </li>
            <?php } else { ?>
              <li class="nav-item">
                <a class="nav-link" href="<?= base_url($menu['m_url']) ?>"> <i
                    class="<?= $menu['m_icon'] ?> menu-icon"></i><span>
                    <?= $menu['m_name'] ?>
                  </span></a>
              </li>
            <?php } ?>

          <?php } ?>
        </ul>

      </div>
    </div>
  </div>
</div>