<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="page-title-box">
    <h4 class="page-title">
      <?= $title ?>
    </h4>
  </div>
</div>
<div class="row">
  <div class="col-lg-12">
    <div class="d-flex justify-content-between mb-3">
      <div class="align-self-center">
        <a class="btn btn-sm btn-primary" href="<?= base_url('document/create') ?>">Tambah Document</a>
      </div>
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
                <th>Nama Document</th>
                <!-- <th>Category Document</th> -->
                <th>Size Document</th>
                <th>Type Document</th>
                <th>Lihat Document</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($rooms as $item) { ?>
                <tr>
                  <td>
                    <?= $no++; ?>
                  </td>
                  <td>
                    <?= $item['td_name']; ?>
                  </td>                  
                  <td>
                    <?= number_format($item['td_size'] / 1024 / 1024, 2) . ' MB'; ?>
                  </td>
                  <td>
                    <?= $item['td_type']; ?>
                  </td>
                  <td>
                    <a href="<?= base_url('public/files/' . $item['td_file_name']) ?>" class="btn btn-sm btn-primary" target="_blank">Lihat</a>
                  </td>
                  <td>
                    <div class="dropdown d-inline-block">
                      <a class="dropdown-toggle arrow-none" id="dLabel11" data-bs-toggle="dropdown" href="#" role="button"
                        aria-haspopup="false" aria-expanded="false">
                        <i class="las la-ellipsis-v font-16 text-muted"></i>
                      </a>
                      <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dLabel11">
                        <!-- <a class="dropdown-item" href="<?= base_url('document/edit/' . $item['td_id']) ?>">Lihat</a> -->
                        <a class="dropdown-item" href="<?= base_url('document/edit/' . $item['td_id']) ?>">Edit</a>
                        <a class="dropdown-item" href="<?= base_url('document/detail/' . $item['td_id']) ?>">Detail</a>
                        <div class="dropdown-divider">
                          
                        </div>
                        <form action="<?= base_url('document/delete/' . $item['td_id']) ?>" method="POST"
                          id="formDelete<?= $item['td_id'] ?>">
                          <?= csrf_field() ?>
                          <input type="hidden" name="_method" value="DELETE">
                        </form>
                        <li>
                          <button type="button" onclick="konfirmasiHapus(<?= $item['td_id'] ?>)" id="delete-btn"
                            class="dropdown-item text-danger">
                            Hapus Data
                          </button>
                        </li>
                      </div>
                    </div>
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
  $('#delete-btn').click(function (event) {
    event.preventDefault();

    var form = $('#formDelete');
    var url = form.attr('action');

    Swal.fire({
      title: 'Are you sure?',
      text: "You won't be able to revert this!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        form.submit();
      }
    });
  });
</script>

<script>
  function konfirmasiHapus(id) {
    Swal.fire({
      title: 'Apakah anda yakin?',
      text: "Data ini akan dihapus",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya'
    }).then((result) => {
      if (result.isConfirmed) {
        $('#formDelete' + id).submit();
      }
    });
  }
</script>
<?= $this->endSection() ?>