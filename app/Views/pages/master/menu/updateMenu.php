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
                <label for="m_icon" class="col-sm-3 col-form-label text-end">Menu Module</label>
                <div class="col-sm-8">
                <select class="form-control" id="m_module_id" name="m_module_id">
    <?php foreach ($module as $moduleId): ?>
        <option value="<?= $moduleId['m_module_id'] ?>" <?= ($menu['m_module_id'] == $moduleId['m_module_id']) ? 'selected' : '' ?>>
            <?= $moduleId['m_module_id'] ?>
        </option>
    <?php endforeach; ?>
</select>
                 
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-12 text-end">
        <button class="btn btn-primary px-4">Update Menu</button>
      </div>
  </form>
  <form action="<?= base_url('submenu/' . $menu['m_id']) ?>" method="GET">
    <div class="col-sm-6 text-start">
      <button class="btn btn-info px-4" type="submit">Tambah Submenu</button>
  </form>
</div>
</div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">List
          <?= $title ?>
        </h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="datatable_1">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>Nama Submenu</th>
                <th>Url Submenu</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($msMenu as $item) { ?>
                <tr>
                  <td>
                    <?= $no++ ?>
                  </td>
                  <td>
                    <?= $item['ms_name'] ?>
                  </td>
                  <td>
                    <?= $item['ms_url'] ?>
                  </td>
                  <td>
                    <a href="<?= base_url('updateSub/' . $item['ms_id']) ?>" class="btn btn-sm btn-warning">Update
                      Submenu</a>
                    <button class="btn btn-sm btn-danger" onclick="konfirmasiHapus(<?= $item['ms_id'] ?>)">Hapus
                      Submenu</button>
                    <form id="formDelete<?= $item['ms_id'] ?>" action="<?= base_url('deleteSubMenu/' . $item['ms_id']) ?>"
                      method="GET" method="POST">
                      <input type="hidden" name="_method" value="DELETE">
                    </form>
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
<?= $this->section('script') ?>
<script>
  function konfirmasiHapus(id) {
    Swal.fire({
      title: 'Apakah anda yakin?',
      text: "Data ini akan dihapus",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya, dihapus'
    }).then((result) => {
      if (result.isConfirmed) {
        $('#formDelete' + id).submit();
      }
    });
  }
</script>
<?= $this->endSection() ?>