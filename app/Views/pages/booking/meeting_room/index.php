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
                <th>Nama Ruangan</th>
                <th>Lantai</th>
                <th>Seat</th>
                <th>Fasilitas</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($rooms as $item) { ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= $item['tmr_nama']; ?></td>
                  <td><?= $item['tmr_lantai']; ?></td>
                  <td><?= $item['tmr_seat']; ?></td>
                  <td><?= $item['tmr_fasilitas']; ?></td>
                  <td><?= $item['tmr_is_booked'] == 0 ? '<span class="badge rounded-pill badge-soft-success">Tersedia</span>' : '<span class="badge rounded-pill badge-soft-danger">Dipakai</span>' ?></td>
                  
                  <td>
                      <a href="<?= base_url('room/request/' . $item['tmr_id']) ?>" class="btn btn-sm btn-primary"><?=  $item['tmr_is_booked'] == 0 ? 'Booking' : 'Check' ?></a>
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