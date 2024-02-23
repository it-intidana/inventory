<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title">
        <?= $akses ?>
      </h4>
    </div>
  </div>
</div>

<?= $this->include('layout/listErrors') ?>
<div class="row">
  
  <form action="<?= base_url('user/updateAkses/' . $permission['tp_id']) ?>" class="mb-4" method="POST">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Menu</label>
                <div class="col-sm-9">
                  <select class="form-select" name="menu" id="menu">
                    <option selected disabled>-PILIH-</option>
                    <?php foreach ($menu as $item) { ?>
                      <option value="<?= $item['m_id'] ?>" <?= ($permission['tp_menu_id'] == $item['m_id']) ? 'selected' : '' ?>>
                        <?= $item['m_name'] ?>
                      </option>
                    <?php } ?>
                  </select>
                </div>
              </div>
              <!-- <div class="mb-3 row">
                <label for="" class="col-sm-3 col-form-label text-end">Tambah Akses Lagi?</label>
                <div class="col-sm-8">
                  <select class="form-select" name="cabang" id="cabang">
                    <option disabled selected>-PILIH-</option>
                      <option value="iya">IYA</option>                    
                      <option value="tidak">TIDAK</option>
                  </select> 
                </div>
              </div>    -->
            </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Submenu</label>
                <div class="col-sm-9">
                  <select class="form-select" name="submenu" id="submenu">
                    <option selected disabled>-PILIH-</option>
                    <?php foreach ($submenu as $item) { ?>
                      <option value="<?= $item['ms_id'] ?>" <?= ($permission['tp_submenu_id'] == $item['ms_id']) ? 'selected' : '' ?>>
                        <?= $item['ms_name'] ?>
                      </option>
                    <?php } ?>
                  </select>

                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
      <div class="col-sm-12 text-end">
        <button class="btn btn-primary px-4">Simpan</button>
      </div>
  </form>
</div>
</div>
<?php
$base_url = base_url();
?>
<script>
document.getElementById('menu').addEventListener('change', function () {
  var menuId = this.value;
  var submenuSelect = document.getElementById('submenu');
  $option = menuId;
  submenuSelect.innerHTML = '';  
  var baseUrl = '<?php echo $base_url; ?>'; 
  var fetchUrl = baseUrl + '/getSub/' + menuId;
  fetch(fetchUrl)
    .then(response => response.json())
    .then(data => {
      if (data.length === 0) {        
        var optionNone = document.createElement('option');
        optionNone.value = 9;
        optionNone.text = 'Tidak ada Submenu';
        submenuSelect.appendChild(optionNone);
      } else {        
        data.forEach(submenu => {
          var option = document.createElement('option');
          option.value = submenu.ms_id;
          option.text = submenu.ms_name;
          submenuSelect.appendChild(option);
        });
      }
    });
});
</script>

<?= $this->endSection() ?>