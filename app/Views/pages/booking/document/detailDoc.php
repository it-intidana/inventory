<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title">Request <?= $title ?></h4>
    </div>
  </div>
</div>
<?= $this->include('layout/listErrors') ?>
<div class="row">
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Informasi Dokumen</h4>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-12 ">
            <div class="">
              <h6><b>Nama Dokumen :</b> <?= $room['td_name'] ?></h6>
              <h6><b>Deskripsi Dokumen :</b> <?= $room['td_description'] ?></h6>
              <h6><b>Category Dokumen :</b> <?= $room['td_category'] ?></h6>
              <h6><b>Referensi Dokumen :</b> <?= $room['td_referensi'] ?></h6>
              <?php if (!empty($room['td_kelurahan'])): ?> 
              <h6><b>Kelurahan Sertifikat Dokumen :</b> <?= $room['td_kelurahan'] ?></h6>
              <?php endif ?>
              <h6><b>Dokumen dari Divisi :</b> <?= $room['td_descrip'] ?></h6>
              <h6><b>Dibuat oleh :</b> <?= $room['td_user'] ?></h6>       
              <?php if (!empty($room['td_user_update'])): ?> 
              <h6><b>Dokumen diupdate oleh :</b> <?= $room['td_user_update'] ?></h6>
              <?php endif ?>
              <?php if (!empty($room['td_updated_at'])): ?> 
              <h6><b>Tanggal dokumen diupdate :</b> <?= $room['td_updated_at'] ?></h6>
              <?php endif ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Isi File Dokumen</h4>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-12 ">
            <div class="">
              <h6><b>Nama Dokumen Ke-1 :</b> <?= $room['td_file_name_1'] ?></h6>
              <?php if (!empty($room['td_file_name_2'])): ?> 
              <h6><b>Nama Dokumen Ke-2 :</b> <?= $room['td_file_name_2'] ?></h6>
              <?php endif ?>
              <?php if (!empty($room['td_file_name_3'])): ?> 
              <h6><b>Nama Dokumen Ke-3 :</b> <?= $room['td_file_name_3'] ?></h6>
              <?php endif ?>
              <?php if (!empty($room['td_file_name_4'])): ?> 
              <h6><b>Nama Dokumen Ke-4 :</b> <?= $room['td_file_name_4'] ?></h6>
              <?php endif ?>
              <?php if (!empty($room['td_file_name_5'])): ?> 
              <h6><b>Nama Dokumen Ke-5 :</b> <?= $room['td_file_name_5'] ?></h6>                
              <?php endif ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
<div class="row">  
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">List Peminjaman</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="list_booking">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>Nama Peminjam</th>
                <th>Tanggal Request</th>
                <th>Dari Divisi</th>
                <th>Keperluan</th>
                <th>Tanggal Selesai</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($peminjams as $item) { ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= $item['tpd_nama']; ?></td>
                  <td><?= date('d/m/Y H:i', strtotime($item['tpd_start_date'])) ?></td>
                  <td><?= $item['pc_descrip']; ?></td>
                  <td><?= $item['tpd_keperluan']; ?></td>
                  <td><?= !empty($item['tpd_actual_end']) ? date('d/m/Y H:i', strtotime($item['tpd_actual_end'])) : '-' ?></td>
                  <td>
                    <?php
                    $status = $item['tpd_status'];
                    $color = '';

                    switch ($status) {
                      case 'Menunggu':
                        $color = 'warning';
                        break;
                      case 'Dipakai':
                        $color = 'danger';
                        break;
                      case 'Reject':
                        $color = 'info';
                        break;
                      case 'Dibatalkan':
                        $color = 'danger';
                        break;
                      default:
                        $color = 'success';
                    }
                    ?>
                    <span class="badge badge-soft-<?= $color ?>">
                      <?= $status ?>
                    </span>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
          <a href="<?= base_url('document/management-dokumen') ?>" class="btn btn-secondary px-4 text-end">Kembali</a>
        </div>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
<script>
  function validateNumericInput(input) {
    // Remove any non-numeric characters and the decimal point
    input.value = input.value.replace(/[^0-9]/g, '');
  }
</script>
<script>
  const list_booking = new simpleDatatables.DataTable("#list_booking", {
    searchable: true,
    fixedWidth: true,
    sortable: false,
  })
</script>

<?= $this->endSection() ?>