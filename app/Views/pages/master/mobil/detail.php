<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title">Detail <?= $title ?></h4>
    </div>
  </div>
</div>
<?= $this->include('layout/listErrors') ?>
<div class="row">
  <div class="col-lg-4">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Informasi Mobil</h4>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-12 ">
            <div class="">
              <h6><b>Merk :</b> <?= $mobil['tm_merk'] ?></h6>
              <h6><b>Model :</b> <?= $mobil['tm_model'] ?></h6>
              <h6><b>Nomor Polisi :</b> <?= $mobil['tm_nomor_polisi'] ?></h6>
              <h6><b>Odometer :</b> <?= $mobil['tm_km'] ?> km</h6>
              <h6><b>Bensil Level :</b> <?= $mobil['tm_bbm'] ?> %</h6>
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
        <h4 class="card-title">Laporan Peminjaman Mobil</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="list_booking">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>Nama Peminjam</th>
                <th>Tanggal Pengambilan</th>
                <th>Tanggal Pengembalian</th>
                <th>Odometer Sebelum</th>
                <th>Odometer Sesudah</th>
                <th>BBM Sebelum</th>
                <th>BBM Sesudah</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($peminjam as $item) { ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['tpm_nama'] ?></td>
                  <td><?= date('d/m/y H:i', strtotime($item['tpm_actual_start'])) ?></td>
                  <td><?= date('d/m/y H:i', strtotime($item['tpm_actual_end'])) ?></td>
                  <td><?= $item['tpm_start_km'] ?> km</td>
                  <td><?= $item['tpm_end_km'] ?> km</td>
                  <td><?= $item['tpm_start_bbm'] ?> %</td>
                  <td><?= $item['tpm_end_bbm'] ?> %</td>
                  <td>
                    <?php
                    $status = $item['tpm_status'];
                    $color = '';

                    switch ($status) {
                      case 'Menunggu':
                        $color = 'warning';
                        break;
                      case 'Dipakai':
                        $color = 'danger';
                        break;
                      case 'Reject':
                        $color = 'danger';
                        break;
                      default:
                        $color = 'success';
                    }
                    ?>
                    <span class="badge rounded-pill badge-soft-<?= $color ?>"><?= $status ?></span>
                  </td>
                  <td>
                    <div class="dropdown d-inline-block">
                      <a class="dropdown-toggle arrow-none" id="dLabel11" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                        <i class="las la-ellipsis-v font-18 text-muted"></i>
                      </a>
                      <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dLabel11">
                        <a class="dropdown-item" href="<?= base_url('booking-mobil/detail/' . $item['tpm_id']) ?>">Detail</a>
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
    sortable: true
  })
</script>
<?= $this->endSection() ?>