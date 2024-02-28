<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?= $this->include('pages/surat/filterInternal') ?>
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
                <th>Tanggal</th>
                <th>Nomor Surat</th>
                <th>Nama Pengaju</th>
                <th>Divisi</th>
                <th>Perihal</th>                
                <th>Status</th>                
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($data as $item) { ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= date('d/m/Y', strtotime($item['tse_date'])) ?></td>
                  <td><?= $item['tse_nomor'] ?></td>    
                  <td><?= $item['tse_diminta_oleh'] ?></td>
                  <td><?= $item['pc_descrip'] ?></td>
                  <td><?= $item['tse_perihal'] ?></td>                                         
                  <td><?php
                      if ($item['tse_status'] == 0) { ?>
                      <span class="badge rounded-pill badge-soft-warning">Menunggu</span>
                    <?php  } elseif ($item['tse_status'] == 1) { ?>
                      <span class="badge rounded-pill badge-soft-success">Selesai</span>
                    <?php } elseif ($item['tse_status'] == 2) { ?>
                      <span class="badge rounded-pill badge-soft-danger">Dibatalkan</span>
                    <?php } else { ?>
                      <span class="badge rounded-pill badge-soft-secondary">Unknown</span>
                    <?php } ?>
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

  const cancel = new simpleDatatables.DataTable("#cancel", {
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
<script>
  function konfirmasiBatal(id) {
    console.log(`Data Yang akan di hapus: ` + id);
    Swal.fire({
      title: 'Apakah anda yakin?',
      text: "Data ini akan dibatalkan",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya'
    }).then((result) => {
      if (result.isConfirmed) {
        $('#formCancel' + id).submit();
      }
    });
  }
</script>
<?= $this->endSection() ?>