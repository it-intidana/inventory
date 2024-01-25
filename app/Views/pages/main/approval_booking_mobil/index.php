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
                <th>Nama Peminjam</th>
                <th>Mobil</th>
                <th>Nomor Polisi</th>
                <th>Mulai</th>
                <th>Sampai</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($peminjams as $peminjam) { ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $peminjam['tpm_user'] ?></td>
                  <td><?= $peminjam['tm_merk'] . ' ' . $peminjam['tm_model'] ?></td>
                  <td><?= $peminjam['tm_nomor_polisi'] ?></td>
                  <td><?= date('d/m/Y H:i', strtotime($peminjam['tpm_start_date'])) ?></td>
                  <td><?= date('d/m/Y H:i', strtotime($peminjam['tpm_end_date'])) ?></td>
                  <td><?= $peminjam['tpm_status'] == '0' ? '<span class="badge bg-warning">Menunggu</span>' : '<span class="badge bg-warning">Dipakai</span>' ?></td>
                  <td ><?php if ($peminjam['tpm_status'] == '0') { ?>
                    <a href="<?= base_url('approval-mobil/request/' . $peminjam['tpm_id']) ?>" class="btn btn-sm btn-primary">Konfirmasi</a>
                    <?php } ?></td>
                </tr>
              <?php  } ?>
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