<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="page-title-box">
    <h4 class="page-title"><?= $title ?></h4>
  </div>
</div>
<div class="row">
  <div class="col-lg-12">
    <div class="d-flex justify-content-between mb-3">
      <div class="align-self-center">
        <a class="btn btn-sm btn-primary" href="<?= base_url('add') ?>">Tambah Menu</a>
      </div>
    </div>
  </div>
</div>
<div class="row">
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
                <th>Menu Name</th>
                <th>Menu Url</th>
                <th>Menu Icon</th>                
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($menu as $item) { ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['m_name'] ?></td>
                  <td><?= $item['m_url'] ?></td>
                  <td><?= $item['m_icon'] ?></td>                  
                  <td>
                    <a href="<?= base_url('update/' . $item['m_id']) ?>" class="btn btn-sm btn-info">Update Menu</a>
                    <button type="button" class="btn btn-sm btn-danger" onclick="konfirmasiHapus(<?= $item['m_id'] ?>)">Delete Menu</button>
                    <form id="formDelete<?= $item['m_id'] ?>" action="<?= base_url('delete/' . $item['m_id']) ?>" method="GET" method="POST">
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
<?= $this->endSection() ?>