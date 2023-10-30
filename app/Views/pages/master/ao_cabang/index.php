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
        <a class="btn btn-sm btn-primary" href="<?= base_url('ao-cabang/create') ?>">Tambah <?= $title ?></a>
      </div>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">List <?= $title ?></h4>
      </div><!--end card-header-->
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="datatable_1">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>Kode Cabang</th>
                <th>Cabang</th>
                <th>Nama AO</th>
                <th>Employee ID</th>
                <th>Business Code</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($cabang as $item) { ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['ac_kode_cabang'] ?></td>
                  <td><?= $item['pb_brnnm'] ?></td>
                  <td><?= $item['ac_nama_ao'] ?></td>
                  <td><?= $item['ac_employee_id'] ?></td>
                  <td><?= $item['ac_businesscd'] ?></td>
                  <td>
                    <a class="btn btn-sm btn-warning" href="<?= base_url('ao-cabang/edit/' . $item['ac_id']) ?>">Edit</a>
                    <form action="<?= base_url('ao-cabang/delete/' . $item['ac_id']) ?>" style="display: inline-block;" method="post">
                      <?= csrf_field() ?>
                      <input type="hidden" name="_method" value="DELETE">
                      <button class="btn btn-sm btn-danger" type="submit" id="delete-btn">Delete</button>
                    </form>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div> <!-- end col -->
</div>
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
<script src="<?= base_url(''); ?>/assets/pages/datatable.init.js"></script>
<script>
  $('#delete-btn').click(function(event) {
    event.preventDefault();

    var form = $(this).closest('form');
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
<?= $this->endSection() ?>