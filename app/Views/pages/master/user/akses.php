<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title">
        <?= $department ?>
      </h4>
    </div>
  </div>
</div>
<?= $this->include('layout/listErrors') ?>
<!-- data user -->
<div class="row">
  <form action=" " class="mb-4" method="POST">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <?php
            foreach ($permission as $items) { ?>
              <div class="col-lg-6 mt-4">
                <div class="mb-4 row">
                  <label for="department" class="col-sm-3 col-form-label text-end">Department</label>
                  <div class="col-sm-8">
                    <input class="form-control" type="text" value="<?= $items['department'] ?>" disabled id="department"
                      name="department">
                  </div>
                </div>
              </div>


            </div>
          </div>
        </div>
    </form>

    <!-- data Permission -->
    <div class="row">
      <div class="col-sm-12">
        <div class="page-title-box">
          <h4 class="page-title">Table Permission</h4>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <div class="col-sm-12 text-end">
              <a href="<?= base_url('user/beriAkses/' . $items['tp_id']) ?>" class="btn btn-warning px-4">Tambah
                Permission</a>
            </div>
          <?php } ?>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table" id="datatable_1">
              <thead class="thead-light">
                <tr>
                  <th>No</th>
                  <th>Menu</th>
                  <th>Submenu</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php $no = 1;
                foreach ($item as $items) { ?>
                  <tr>
                    <td>
                      <?= $no++ ?>
                    </td>
                    <td>
                      <?= $items['menu_name'] ?>
                    </td>
                    <td>
                      <?= $items['submenu_name'] ?>
                    </td>
                    <td>
                      <a href="<?= base_url('user/ubahAkses/' . $items['tp_id']) ?>"
                        class="btn btn-info btn-sm">Update</a>
                      <button type="button" class="btn btn-danger btn-sm"
                        onclick="konfirmasiHapus(<?= $items['tp_id'] ?>)">Delete</button>
                      <form id="formDelete<?= $items['tp_id'] ?>"
                        action="<?= base_url('user/deleteAkses/' . $items['tp_id']) ?>" method="GET" method="POST">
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

</div>
</div>

<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
<script src="<?= base_url(''); ?>/assets/pages/datatable.init.js"></script>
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