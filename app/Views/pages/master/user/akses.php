<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?= $this->include('layout/listErrors') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title">List Akses</h4>
    </div>
  </div>
</div>
<form action="<?= base_url('user/updateAkses/' . $permission['tp_id']) ?>" class="mb-4" method="POST">
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="m_name" class="col-sm-3 col-form-label text-end">Divisi</label>
                <div class="col-sm-8">
                  <select class="form-control" id="department" name="department" disabled>
                    <?php foreach ($divisi as $item): ?>
                      <option value="<?= $item['pc_fieldcd'] ?>" <?= ($item['pc_fieldcd'] == $selectedDepartment) ? 'selected' : '' ?>><?= $item['pc_descrip'] ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
            </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="m_name" class="col-sm-3 col-form-label text-end">Level</label>
                <div class="col-sm-8">
                  <select class="form-control" id="level" name="level" disabled>
                    <?php foreach ($level as $item): ?>
                      <option value="<?= $item['pc_fieldcd'] ?>" <?= ($item['pc_fieldcd'] == $selectedLevel) ? 'selected' : '' ?>><?= $item['pc_descrip'] ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="m_name" class="col-sm-3 col-form-label text-end">Menu</label>
                <div class="col-sm-9">
                  <?php 
                  $currentModule = '';
                  foreach ($menu as $menu_item): 
                    if ($currentModule != $menu_item['m_module_id']) {
                      switch ($menu_item['m_module_id']) {
                        case 'MD1':
                          $moduleLabel = '<h6>Main</h6>';
                          break;
                        case 'MD2':
                          $moduleLabel = '<h6>Master</h6>';
                          break;
                        case 'MD3':
                          $moduleLabel = '<h6>Booking</h6>';
                          break;
                        case 'MD4':
                          $moduleLabel = '<h6>Surat</h6>';
                          break;
                        default:
                          $moduleLabel = '<h6>Other</h6>';
                          break;
                      }
                      echo '<div class="col-sm-12"><h5>' . $moduleLabel . '</h5></div>';
                      $currentModule = $menu_item['m_module_id'];
                    }
                  ?>
                    <div class="form-check mb-3">
                      <input class="form-check-input" type="checkbox" value="<?= $menu_item['m_id'] ?>"
                        id="menu<?= $menu_item['m_id'] ?>" name="menu[]" data-menu-id="menu<?= $menu_item['m_id'] ?>"
                        <?= (in_array($menu_item['m_id'], $selectedMenus)) ? 'checked' : '' ?>>
                      <label class="form-check-label ms-2"
                        for="menu<?= $menu_item['m_id'] ?>"><?= $menu_item['m_name'] ?></label>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="m_name" class="col-sm-3 col-form-label text-end">Submenu</label>
                <div class="col-sm-9">
                  <?php foreach ($menu as $menu_item): ?>
                    <?php $has_submenu = false; ?>
                    <?php foreach ($submenus as $submenu_item): ?>
                      <?php if ($submenu_item['ms_menu_id'] == $menu_item['m_id']): ?>
                        <?php $has_submenu = true; ?>
                        <?php break; ?>
                      <?php endif; ?>
                    <?php endforeach; ?>
                    <?php if ($has_submenu): ?>
                      <div class="submenu-group mb-3">
                        <h6><?= $menu_item['m_name'] ?></h6>
                        <?php foreach ($submenus as $submenu_item): ?>
                          <?php if ($submenu_item['ms_menu_id'] == $menu_item['m_id']): ?>
                            <div class="form-check ms-4 mb-2">
                              <input class="form-check-input submenu-checkbox" type="checkbox"
                                value="<?= $submenu_item['ms_id'] ?>" id="submenu<?= $submenu_item['ms_id'] ?>" name="submenu[]"
                                data-menu-id="menu<?= $menu_item['m_id'] ?>" <?= (in_array($submenu_item['ms_id'], $selectedSubmenus)) ? 'checked' : '' ?>>
                              <label class="form-check-label ms-2"
                                for="submenu<?= $submenu_item['ms_id'] ?>"><?= $submenu_item['ms_name'] ?></label>
                            </div>
                          <?php endif; ?>
                        <?php endforeach; ?>
                      </div>
                    <?php endif; ?>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-sm-12 text-end mb-3">
          <button class="btn btn-primary px-4">Perbarui</button>
          <a href="<?= base_url('user/permission') ?>" class="btn btn-secondary px-4">Kembali</a>
        </div>
      </div>
    </div>
  </div>
</form>
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script>
  document.addEventListener('DOMContentLoaded', function () {    
    document.querySelectorAll('input[name="menu[]"]').forEach(function (checkbox) {
      checkbox.addEventListener('change', function () {
        var menuId = this.getAttribute('data-menu-id'); 
        var relatedSubmenus = document.querySelectorAll('.submenu-checkbox[data-menu-id="' + menuId + '"]');
        // Memilih (check) semua submenu yang terkait dengan menu yang dipilih
        relatedSubmenus.forEach(function (submenu) {
          submenu.checked = checkbox.checked;
        });
      });
    });
  });
</script>
<?= $this->endSection() ?>