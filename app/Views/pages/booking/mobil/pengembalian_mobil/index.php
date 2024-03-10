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
                <th>Aktual Mulai</th>
                <th>Sampai</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($peminjams as $item) { ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['tpm_nama'] ?></td>
                  <td><?= $item['tm_merk'] . ' ' . $item['tm_model'] ?></td>
                  <td><?= $item['tm_nomor_polisi'] ?></td>
                  <td><?= date('d/m/Y H:i', strtotime($item['tpm_actual_start'])) ?></td>
                  <td><?= date('d/m/Y H:i', strtotime($item['tpm_end_date'])) ?></td>
                  <td>
                    <?= $item['tpm_progress'] == 0 ? '<span class="badge rounded-pill badge-soft-warning">Menunggu</span>' : ($item['tpm_progress'] == 1 ? '<span class="badge rounded-pill badge-soft-danger">Dipakai</span>' : '<span class="badge rounded-pill badge-soft-success">Selesai</span>') ?>

                  </td>
                  <td><?php if ($item['tpm_progress'] == '1') { ?>
                      <a href="<?= base_url('pengembalian-mobil/form/' . $item['tpm_id']) ?>" class="btn btn-sm btn-primary">Konfirmasi Pengembalian</a>
                    <?php } ?>
                  </td>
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