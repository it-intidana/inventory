<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title">
        <?= $title ?>
      </h4>
    </div>
  </div>
</div>
<?= $this->include('layout/listErrors') ?>
<div class="row">
  <form action="<?= base_url('updateMenu/' . $menu['m_id']) ?>" class="mb-4" method="POST">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="m_name" class="col-sm-3 col-form-label text-end">Menu Name</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" placeholder="Masukkan Nama Menu" id="m_name" name="m_name"
                    value="<?= $menu['m_name'] ?>">
                </div>
              </div>
              <div class="mb-3 row">
                <label for="m_url" class="col-sm-3 col-form-label text-end">Menu Url</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" id="m_url" name="m_url" value="<?= $menu['m_url'] ?>"
                    placeholder="Masukkan Menu Url">
                </div>
              </div>
              <div class="mb-3 row">
                <label for="m_url" class="col-sm-3 col-form-label text-end">Tambah Submenu?</label>
                <div class="col-sm-8">
                  <select class="form-select" name="cabang" id="cabang">
                    <option disabled selected>-PILIH-</option>
                      <option value="iya">IYA</option>                    
                      <option value="tidak">TIDAK</option>
                  </select> 
                </div>
              </div>     
            </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="m_icon" class="col-sm-3 col-form-label text-end">Menu Icon</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" id="m_icon" name="m_icon" value="<?= $menu['m_icon'] ?>"
                    placeholder="Masukkan Menu Icon">
                </div>
              </div>
              <div class="mb-3 row">
                <label for="m_class" class="col-sm-3 col-form-label text-end">Menu Class</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" id="m_class" name="m_class" value="<?= $menu['m_class'] ?>"
                    placeholder="Masukkan Menu Class">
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

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">List <?= $title ?></h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="datatable_1">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>Nama Submenu</th>
                <th>Url Submenu</th>
                <th>Class Submenu</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($msMenu as $item) { ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['ms_name'] ?></td>
                  <td><?= $item['ms_url'] ?></td>
                  <td><?= $item['ms_class'] ?></td>                  
                  <td>
                  <a href="<?= base_url('updateSub/' . $item['ms_id']) ?>" class="btn btn-sm btn-warning">Update Submenu</a>
                  <a href="<?= base_url('deleteSubMenu/' . $item['ms_id']) ?>" class="btn btn-sm btn-danger">Hapus Submenu</a>
                </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>