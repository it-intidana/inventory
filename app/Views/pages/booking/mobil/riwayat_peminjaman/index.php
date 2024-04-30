<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="page-title-box">
    <h4 class="page-title"><?= $title ?></h4>
  </div>
</div>
<?= $this->include('pages/booking/mobil/riwayat_peminjaman/filter') ?>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Laporan Peminjaman</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="list_booking">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>Nama Peminjam</th>
                <th>Mobil</th>
                <th>Nomor Polisi</th>
                <th>Dari Tanggal</th>
                <th>Sampai Tanggal</th>
                <th>Tanggal Pengambilan</th>
                <th>Tanggal Pengembalian</th>
                <th>Odometer Sebelum</th>
                <th>Odometer Sesudah</th>
                <th>BBM Sebelum</th>
                <th>BBM Sesudah</th>
                <th>Foto BBM Sebelum</th>
                <th>Foto BBM Sesudah</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($bookings as $item) { ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['tpm_nama'] ?></td>
                  <td><?= $item['tm_merk'] ?> <?= $item['tm_model'] ?></td>
                  <td><?= $item['tm_nomor_polisi'] ?></td>
                  <td><?= date('d/m/Y H:i', strtotime($item['tpm_start_date'])) ?></td>
                  <td><?= date('d/m/Y H:i', strtotime($item['tpm_end_date'])) ?></td>
                  <td><?= $item['tpm_actual_start'] == null ? '-' : date('d/m/Y H:i', strtotime($item['tpm_actual_start'])) ?></td>
                  <td><?= $item['tpm_actual_end'] == null ? '-' : date('d/m/Y H:i', strtotime($item['tpm_actual_end'])) ?></td>
                  <td><?= $item['tpm_start_km'] ?> km</td>
                  <td><?= $item['tpm_end_km'] ?> km</td>
                  <td><?= $item['tpm_start_bbm'] ?> %</td>
                  <td><?= $item['tpm_end_bbm'] ?> %</td>
                  <td>
                    <?php if ($item['tpm_start_bbm_path'] != null) { ?>
                      <a class="text-warning text-decoration-underline" target="_blank" href="<?= base_url('bbm/' . $item['tpm_start_bbm_path']) ?>">Lihat</a>
                  </td>
                <?php } else { ?>
                  -
                <?php } ?>
                <td>
                  <?php if ($item['tpm_end_bbm_path'] != null) { ?>
                    <a class="text-warning text-decoration-underline" target="_blank" href="<?= base_url('bbm/' . $item['tpm_end_bbm_path']) ?>">Lihat</a>
                </td>
              <?php } else { ?>
                -
              <?php } ?>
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
                  case 'Dibatalkan':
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
<script src="<?= base_url(''); ?>/assets/plugins/datepicker/datepicker-full.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<script>
  $(function() {
    $(".datepicker").datepicker({
      dateFormat: "dd/mm/yy"
    });
  });
</script>
<script>
  const list_booking = new simpleDatatables.DataTable("#list_booking", {
    searchable: true,
    fixedWidth: true,
  })
</script>
<?= $this->endSection() ?>