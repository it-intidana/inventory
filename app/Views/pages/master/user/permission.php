<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="page-title-box">
    <h4 class="page-title">
      <?= $akses ?>
    </h4>
  </div>
</div>
<div class="row">
  <div class="col-lg-12">
    <div class="d-flex justify-content-between mb-3">
      <div class="align-self-center">
        <a class="btn btn-sm btn-primary" href="<?= base_url('addDepartment') ?>">Tambah Akses</a>
      </div>
    </div>
  </div>
</div>
<div class="row">
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h4 class="card-title">List
            <?= $akses ?>
          </h4>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table" id="datatable_1">
              <thead class="thead-light">
                <tr class="text-center">
                  <th class="text-center">No</th>
                  <th class="text-center">Divisi</th>
                  <th class="text-center">Level</th>
                  <th class="text-center">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php $no = 1;
                foreach ($permission as $item) { ?>
                  <tr class="text-center">
                    <td>
                      <?= $no++ ?>
                    </td>
                    <td>
                      <?= $item['department'] ?>
                    </td>
                    <td>
                      <?= $item['level'] ?>
                    </td>                    
                    <td>
                      <a href="<?= base_url('user/akses/' . $item['tp_id']) ?>" class="btn btn-sm btn-info">Detail
                        </a>
                      <button class="btn btn-sm btn-danger" onclick="konfirmasiHapus(<?= $item['tp_id'] ?>)">Delete</button>
                      <form id="formDelete<?= $item['tp_id'] ?>"
                        action="<?= base_url('deleteDepart/' . $item['tp_id']) ?>" method="GET" method="POST">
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