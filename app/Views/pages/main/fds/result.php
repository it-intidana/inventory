<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="page-title-box">
    <h4 class="page-title mb-2"><?= $title .  ' (' . $start_date . ' - ' . $end_date . ') ' ?></h4>
    <h4 class="card-title">User Entry : <?= $entry['tu_nama'] . ' - ' . date('d/m/Y', strtotime($entry['ttr_update_dte'])) ?></h4>
  </div>
</div>
<!-- Start Max On Us -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">
          List Data Max On Us <br>
          Parameter : <?= number_format($max_on_us['pf_parameter'], 0) ?>
        </h4>
      </div><!--end card-header-->
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="max_on_us">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>No Rekening</th>
                <th>User ID</th>
                <th>Tujuan</th>
                <th>Nama Pelanggan</th>
                <th>Nominal</th>
                <th>Tanggal Eksekusi</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($max_on_us['transaction'] as $item) : ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['ttr_no_rekening'] ?></td>
                  <td><?= $item['ttr_user_id'] ?></td>
                  <td><?= $item['ttr_tujuan'] ?></td>
                  <td><?= $item['ttr_nama_pelanggan'] ?></td>
                  <td><?= number_format($item['total_harga_pokok'], 0) ?></td>
                  <td><?= date('d/m/Y H:i:s', strtotime($item['ttr_tgl_eksekusi'])) ?></td>
                  <td><?= $item['ttr_status'] ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- End Max On Us -->
<!-- Start Max Off Us -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">
          List Data Max Off Us <br>
          Parameter : <?= number_format($max_off_us['pf_parameter'], 0) ?>
        </h4>
      </div><!--end card-header-->
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="max_off_us">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>No Rekening</th>
                <th>User ID</th>
                <th>Tujuan</th>
                <th>Nama Pelanggan</th>
                <th>Nominal</th>
                <th>Tanggal Eksekusi</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($max_off_us['transaction'] as $item) : ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['ttr_no_rekening'] ?></td>
                  <td><?= $item['ttr_user_id'] ?></td>
                  <td><?= $item['ttr_tujuan'] ?></td>
                  <td><?= $item['ttr_nama_pelanggan'] ?></td>
                  <td><?= number_format($item['total_harga_pokok'], 0) ?></td>
                  <td><?= date('d/m/Y H:i:s', strtotime($item['ttr_tgl_eksekusi'])) ?></td>
                  <td><?= $item['ttr_status'] ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- End Max Off Us -->
<!-- Start Max Payment -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">
          List Data Max Payment <br>
          Parameter : <?= number_format($max_payment['pf_parameter'], 0) ?>
        </h4>
      </div><!--end card-header-->
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="max_payment">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>No Rekening</th>
                <th>User ID</th>
                <th>Tujuan</th>
                <th>Nama Pelanggan</th>
                <th>Nominal</th>
                <th>Tanggal Eksekusi</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($max_payment['transaction'] as $item) : ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['ttr_no_rekening'] ?></td>
                  <td><?= $item['ttr_user_id'] ?></td>
                  <td><?= $item['ttr_tujuan'] ?></td>
                  <td><?= $item['ttr_nama_pelanggan'] ?></td>
                  <td><?= number_format($item['total_harga_pokok'], 0) ?></td>
                  <td><?= date('d/m/Y H:i:s', strtotime($item['ttr_tgl_eksekusi'])) ?></td>
                  <td><?= $item['ttr_status'] ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- End Max Payment -->
<!-- Start Max Purchase -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">
          List Data Max Purchase <br>
          Parameter : <?= number_format($max_purchase['pf_parameter'], 0) ?>
        </h4>
      </div><!--end card-header-->
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="max_purchase">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>No Rekening</th>
                <th>User ID</th>
                <th>Tujuan</th>
                <th>Nama Pelanggan</th>
                <th>Nominal</th>
                <th>Tanggal Eksekusi</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($max_purchase['transaction'] as $item) : ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['ttr_no_rekening'] ?></td>
                  <td><?= $item['ttr_user_id'] ?></td>
                  <td><?= $item['ttr_tujuan'] ?></td>
                  <td><?= $item['ttr_nama_pelanggan'] ?></td>
                  <td><?= number_format($item['total_harga_pokok'], 0) ?></td>
                  <td><?= date('d/m/Y H:i:s', strtotime($item['ttr_tgl_eksekusi'])) ?></td>
                  <td><?= $item['ttr_status'] ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- End Max Purchase -->
<!-- Start Max Transaction -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">
          List Anomaly Transaction <br>
          Frequency Transaction : <?= $anomalies['frequency_transaction']; ?><br>
          Frequency Transaction Time : <?= $anomalies['frequency_transaction_time']; ?> Seconds
        </h4>
      </div><!--end card-header-->
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="frequency_transaction">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>No Rekening</th>
                <th>User ID</th>
                <th>Tujuan</th>
                <th>Nama Pelanggan</th>
                <th>Nominal</th>
                <th>Tanggal Eksekusi</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              $groupColors = ['#E6E6FA', '#FFEFD5']; // Daftar warna grup
              $groupColorIndex = 0; // Indeks warna untuk grup

              foreach ($anomalies['anomalies'] as $group) :
                $groupColor = $groupColors[$groupColorIndex];
                $groupColorIndex = ($groupColorIndex + 1) % count($groupColors);

                foreach ($group as $item) :
                  $itemRow = '<tr style="background-color: ' . $groupColor . '">';
                  $itemRow .= '<td>' . $no++ . '</td>';
                  $itemRow .= '<td>' . $item['ttr_no_rekening'] . '</td>';
                  $itemRow .= '<td>' . $item['ttr_user_id'] . '</td>';
                  $itemRow .= '<td>' . $item['ttr_tujuan'] . '</td>';
                  $itemRow .= '<td>' . $item['ttr_nama_pelanggan'] . '</td>';
                  $itemRow .= '<td>' . number_format($item['ttr_harga_pokok'], 0) . '</td>';
                  $itemRow .= '<td>' . date('d/m/Y H:i:s', strtotime($item['ttr_tgl_eksekusi'])) . '</td>';
                  $itemRow .= '<td>' . $item['ttr_status'] . '</td>';
                  $itemRow .= '</tr>';
                  echo $itemRow;
                endforeach;
              endforeach;
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- End Max Transaction -->

<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
<script src="<?= base_url(''); ?>/assets/pages/datatable.init.js"></script>
<script>
  const max_off_us = new simpleDatatables.DataTable("#max_off_us", {
    searchable: true,
    fixedWidth: true,
    sortable: false
  })

  const max_on_us = new simpleDatatables.DataTable("#max_on_us", {
    searchable: true,
    fixedWidth: true,
    sortable: false
  })
  const max_payment = new simpleDatatables.DataTable("#max_payment", {
    searchable: true,
    fixedWidth: true,
    sortable: false
  })
  const max_purchase = new simpleDatatables.DataTable("#max_purchase", {
    searchable: true,
    fixedWidth: true,
    sortable: false
  })
  const frequency_transaction = new simpleDatatables.DataTable("#frequency_transaction", {
    searchable: true,
    fixedWidth: true,
    sortable: false
  })
</script>
<?= $this->endSection() ?>