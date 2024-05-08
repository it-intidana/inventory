<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?= $this->include('layout/listErrors') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title"><?= $department ?></h4>
    </div>
  </div>
</div>
<div class="row">
  <form action="<?= base_url('addDepartLevel') ?>" class="mb-4" method="POST">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-header">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="m_name" class="col-sm-3 col-form-label text-end">Divisi</label>
                <div class="col-sm-8">
                  <select class="form-control" id="department" name="department">
                    <?php foreach ($divisi as $item): ?>
                      <option value="<?= $item['pc_fieldcd'] ?>"><?= $item['pc_descrip'] ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
            </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="m_name" class="col-sm-3 col-form-label text-end">Level</label>
                <div class="col-sm-8">
                  <select class="form-control" id="level" name="level">
                    <?php foreach ($level as $item): ?>
                      <option value="<?= $item['pc_fieldcd'] ?>"><?= $item['pc_descrip'] ?></option>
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
              <div class="col-sm-8">
                <?php
                $currentModule = '';
                foreach ($menu as $item):
                  if ($currentModule != $item['m_module_id']) {
                    switch ($item['m_module_id']) {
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
                    $currentModule = $item['m_module_id'];
                  }
                  ?>
                  <div class="submenu-group mb-3">
                    <input class="form-check-input" type="checkbox" value="<?= $item['m_id'] ?>"
                      id="menu<?= $item['m_id'] ?>" name="menu[]">
                    <label class="form-check-label" for="menu<?= $item['m_id'] ?>">
                      <?= $item['m_name'] ?>
                    </label>
                  </div>
                <?php endforeach; ?>
              </div>
                
              </div>
            </div>            
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="m_name" class="col-sm-3 col-form-label text-end">Submenu</label>
                <div class="col-sm-8">
                  <?php foreach ($menu as $menu_item): ?>
                    <?php
                    $submenu_group = array_filter($submenus, function ($submenu) use ($menu_item) {
                      return $submenu['ms_menu_id'] == $menu_item['m_id'];
                    });
                    if (!empty($submenu_group)): ?>
                      <div class="submenu-group mb-3">
                        <h6><?= $menu_item['m_name'] ?></h6>
                        <?php foreach ($submenu_group as $submenu_item): ?>
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="<?= $submenu_item['ms_id'] ?>"
                              id="submenu<?= $submenu_item['ms_id'] ?>" name="submenu[]"
                              data-menu-id="<?= $submenu_item['ms_menu_id'] ?>">
                            <label class="form-check-label" for="submenu<?= $submenu_item['ms_id'] ?>">
                              <?= $submenu_item['ms_name'] ?>
                            </label>
                          </div>
                        <?php endforeach; ?>
                      </div>
                    <?php endif; ?>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-12 text-end">
        <button class="btn btn-primary px-4">Simpan</button>
  </form>
  <a href="<?= base_url('user/permission') ?>" class="btn btn-secondary px-4">Kembali</a>
</div>
</div>
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const menuCheckboxes = document.querySelectorAll('input[name="menu[]"]');
    const submenuCheckboxes = document.querySelectorAll('input[name="submenu[]"]');

    menuCheckboxes.forEach(function (checkbox) {
      checkbox.addEventListener('change', function () {
        const menuId = checkbox.value;
        const relatedSubmenus = document.querySelectorAll('input[name="submenu[]"][data-menu-id="' + menuId + '"]');
        relatedSubmenus.forEach(function (submenu) {
          submenu.checked = checkbox.checked;
        });
      });
    });
  });
</script>
<?= $this->endSection() ?>