<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="page-title-box">
    <h4 class="page-title"><?= $title ?></h4>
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
                  <td><?= $item['tsi_diminta_oleh'] ?></td>
                  <td><?= $item['pc_descrip'] ?></td>
                  <td><?= $item['tsi_perihal'] ?></td>
                  <td>No. <?= $item['tsi_nomor'] == null ? '-' : $item['tsi_nomor'] . '/Intern/' . $item['tsi_req_initial'] . '/' . $item['tsi_disetujui_oleh'] . '/' . $item['tsi_bulan'] . $item['tsi_tahun'] ?></td>
                  <td><?= $item['tsi_status'] == 0 ?
                        '<span class="badge rounded-pill badge-soft-warning">Menunggu</span>'  :
                        '<span class="badge rounded-pill badge-soft-success">Selesai</span>' ?>
                  </td>
                  <td>
                    <div class="dropdown d-inline-block">
                      <a class="dropdown-toggle arrow-none" id="dLabel11" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                        <i class="las la-ellipsis-v font-16 text-muted"></i>
                      </a>
                      <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dLabel11">
                        <a class="dropdown-item" href="<?= base_url('surat/internal/edit/' . $item['tsi_id']) ?>">Edit</a>
                        <a class="dropdown-item" href="<?= base_url('surat/internal/detail/' . $item['tsi_id']) ?>">Detail</a>
                        <?php if ($item['tsi_status'] == 0) { ?>
                          <div class="dropdown-divider"></div>
                          <form action="<?= base_url('surat/internal/delete/' . $item['tsi_id']) ?>" method="POST" id="formDelete">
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

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">List Request Dibatalkan</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="req_cancel">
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
              foreach ($req_cancel as $item) { ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['tsi_diminta_oleh'] ?></td>
                  <td><?= $item['pc_descrip'] ?></td>
                  <td><?= $item['tsi_perihal'] ?></td>
                  <td>No. <?= $item['tsi_nomor'] == null ? '-' : $item['tsi_nomor'] . '/Intern/' . $item['tsi_req_initial'] . '/' . $item['tsi_disetujui_oleh'] . '/' . $item['tsi_bulan'] . $item['tsi_tahun'] ?></td>
                  <td>
                    <span class="badge rounded-pill badge-soft-warning">Need Approval</span>
                  </td>
                  <td>
                    <div class="dropdown d-inline-block">
                      <a class="dropdown-toggle arrow-none" id="dLabel11" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                        <i class="las la-ellipsis-v font-16 text-muted"></i>
                      </a>
                      <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dLabel11">
                        <a class="dropdown-item" href="<?= base_url('surat/internal/edit/' . $item['tsi_id']) ?>">Edit</a>
                        <a class="dropdown-item" href="<?= base_url('surat/internal/detail/' . $item['tsi_id']) ?>">Detail</a>
                        <?php if ($item['tsi_status'] == 0) { ?>
                          <div class="dropdown-divider"></div>
                          <form action="<?= base_url('surat/internal/delete/' . $item['tsi_id']) ?>" method="POST" id="formDelete">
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
  const req_cancel = new simpleDatatables.DataTable("#req_cancel", {
    searchable: true,
    fixedWidth: true,
    sortable: false
  })
</script>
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