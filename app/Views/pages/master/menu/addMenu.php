<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title"><?= $title ?></h4>
    </div>
  </div>
</div>
<?= $this->include('layout/listErrors') ?>
<div class="row">
  <form action="<?= base_url('addMenu') ?>" class="mb-4" method="POST">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="m_name" class="col-sm-3 col-form-label text-end">Menu Name</label>
                <div class="col-sm-8">
                  <input class="form-control" type="text" placeholder="Masukkan Nama Menu" id="m_name" name="m_name" required>
                </div>
              </div>
              <div class="mb-3 row">
                <label for="m_url" class="col-sm-3 col-form-label text-end">Menu Url</label>
                <div class="col-sm-8">
                  <input class="form-control" type="text" id="m_url" name="m_url" value="<?= set_value('m_url') ?>" placeholder="Masukkan Menu Url" required>
                </div>
              </div>           
            </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="m_icon" class="col-sm-3 col-form-label text-end">Menu Icon</label>
                <div class="col-sm-8">
                  <input class="form-control" type="text" id="m_icon" name="m_icon" value="<?= set_value('m_icon') ?>" placeholder="Masukkan Menu Icon" required>
                </div>
              </div> 
              <div class="mb-3 row">
              <label class="col-sm-3 col-form-label text-end">Menu Module</label>
              <div class="col-sm-8">
              <select class="form-select" name="module" required>
                <option value="MD1">MD1</option>              
                <option value="MD2">MD2</option>              
                <option value="MD3">MD3</option>              
                <option value="MD4">MD4</option>              
              </select>
              </div>
            </div>
            </div>
          </div>
        </div>
      </div>
      <div class="row">      
      <div class="col-sm-12 text-end">  
      <button class="btn btn-primary px-4">Simpan</button>
      <button class="btn btn-info px-4" value="iya" name="cabang">Tambah Submenu?</button>
      </form>
      <a href="<?= base_url('menu') ?>" class="btn btn-secondary px-4">Kembali</a>
      </div>
      </div>
</div>

<?= $this->endSection() ?>
