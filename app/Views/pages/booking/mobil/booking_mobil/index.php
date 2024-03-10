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
        <h4 class="card-title">List Mobil</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="datatable_1">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>Merk</th>
                <th>Model</th>
                <th>Nomor Polisi</th>
                <th>Odometer</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($mobils as $item) { ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['tm_merk'] ?></td>
                  <td><?= $item['tm_model'] ?></td>
                  <td><?= $item['tm_nomor_polisi'] ?></td>
                  <td><?= $item['tm_km'] ?> km</td>
                  <td><?= $item['tm_is_booked'] == 0 ? '<span class="badge rounded-pill badge-soft-success">Tersedia</span>' : '<span class="badge rounded-pill badge-soft-danger">Dipakai</span>' ?></td>
                  <td>
                    <form action="<?= base_url('booking-mobil/request/' . $item['tm_id']) ?>" method="POST">
                      <?php if (isset($start_date) && isset($end_date)) { ?>
                        <input name="start_date" value="<?= $start_date ?>" type="hidden">
                        <input name="end_date" value="<?= $end_date ?>" type="hidden">
                      <?php } ?>
                      <button type="submit" class="btn btn-sm btn-primary">Booking</button>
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
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
<script src="<?= base_url(''); ?>/assets/pages/datatable.init.js"></script>
<?= $this->endSection() ?>