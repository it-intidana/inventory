<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="page-title-box">
    <h4 class="page-title"><?= $title ?></h4>
  </div>
</div>
<div class="col-md-12">
  <div class="card">
    <div class="card-body">
      <div class="row">
        <div class="col-8">
          <div class="row  mb-3">
            <div class="col-md-6 mb-3">
              <label class="form-label">Dari</label>
              <input class="form-control" name="start_date" type="datetime-local" id="start_date" value="<?= $peminjam['tpm_start_date'] ?>" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Sampai</label>
              <input class="form-control" name="end_date" type="datetime-local" id="end_date" value="<?= $peminjam['tpm_start_date'] ?>" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Nama Peminjam</label>
              <input class="form-control" name="nama_peminjam" value="<?= $peminjam['tpm_nama'] ?>" type="text">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Posisi</label>
              <input type="text" class="form-control" value="<?= $peminjam['tpm_posisi'] ?>" name="posisi" required>
            </div>
            <div ivclass="col-md-12 mb-4">
              <label class="form-label">Keperluan</label>
              <textarea type="text" class="form-control" name="keperluan" value="<?= $peminjam['tpm_keperluan'] ?>" required rows="5"> <?= $peminjam['tpm_keperluan'] ?></textarea>
            </div>
          </div>
          <?php if($peminjam['tpm_status'] == 0){ ?>
            <div class="col-sm-12 text-end">
              <button type="submit" class="btn btn-primary px-4 me-2">Perbarui</button>
              <a href="<?= base_url('mobil') ?>" class="btn btn-secondary px-4">Kembali</a>
            </div>

          <?php } ?>
        </div>
        <div class="col-4">
          <div class="card">
            <div class="card-header">
              <h4 class="card-title">History User</h4>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table" id="history">
                  <thead class="thead-light">
                    <tr>
                      <th>No</th>
                      <th>User</th>
                      <th>Keterangan</th>
                      <th>Data Entry</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $no = 1;
                    foreach ($histories as $item) { ?>
                      <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $item['tlpm_useride'] ?></td>
                        <td><?= $item['tlpm_message'] ?></td>
                        <td><?= date('d/m/Y H:i:s', strtotime($item['tlpm_created_at'])) ?></td>
                      </tr>
                    <?php } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
<script>
  const history_peminjaman = new simpleDatatables.DataTable("#history", {
    searchable: true,
    fixedWidth: true,
    sortable: false
  })
</script>
<?= $this->endSection() ?>