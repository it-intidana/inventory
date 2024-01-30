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
        <a class="btn btn-sm btn-primary" href="<?= base_url('surat/request') ?>">Request Nomor Surat</a>
      </div>
    </div>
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
                <th>Nama Pengaju</th>
                <th>Divisi</th>
                <th>Perihal</th>
                <th>Nomor Surat</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($data as $item) { ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['tse_diminta_oleh'] ?></td>
                  <td><?= $item['pc_descrip'] ?></td>
                  <td><?= $item['tse_perihal'] ?></td>
                  <td>No. <?= $item['tse_nomor'] == null ? '-' : $item['tse_nomor'] . '/' . $item['tse_divisi_initial'] . '/' . $item['tse_req_initial'] . '-' . $item['tse_disetujui_oleh'] . '/' . $item['tse_bulan'] . $item['tse_tahun'] ?></td>
                  <td><?= $item['tse_status'] == 0 ?
                        '<span class="badge rounded-pill badge-soft-warning">Menunggu</span>'  :
                        '<span class="badge rounded-pill badge-soft-success">Selesai</span>' ?>
                  </td>
                  <td>
                    <div class="dropdown d-inline-block">
                      <a class="dropdown-toggle arrow-none" id="dLabel11" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                        <i class="las la-ellipsis-v font-16 text-muted"></i>
                      </a>
                      <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dLabel11">
                        <a class="dropdown-item" href="<?= base_url('surat/eksternal/edit/' . $item['tse_id']) ?>">Edit</a>
                        <a class="dropdown-item" href="<?= base_url('surat/eksternal/detail/' . $item['tse_id']) ?>">Detail</a>
                        <?php if ($item['tse_status'] == 0) { ?>
                          <div class="dropdown-divider"></div>
                          <form action="<?= base_url('surat/eksternal/delete/' . $item['tse_id']) ?>" method="POST" id="formDelete">
                            <?= csrf_field() ?>
                            <input type="hidden" name="_method" value="DELETE">
                          </form>
                          <li>
                            <button type="button" id="delete-btn" class="dropdown-item text-danger">
                              Hapus Data
                            </button>
                          </li>

                        <?php   } ?>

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
  $('#delete-btn').click(function(event) {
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
<?= $this->endSection() ?>