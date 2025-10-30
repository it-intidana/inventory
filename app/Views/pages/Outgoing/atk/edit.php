<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?= $this->include('layout/listErrors') ?>
<div class="row mt-4">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Informasi Barang</h4>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-12 ">
            <div class="row">
              <div class="col-md-6">
                <h6><b>Nama Barang :</b> <?= $peminjam['tb_name'] ?></h6>
                <h6><b>Barang :</b> <?= $peminjam['pc_jenis'] ?></h6>
              </div>
              <div class="col-md-6">
                <h6><b>Kategori :</b> <?= $peminjam['pc_kategori'] ?></h6>
                <h6><b>Deskripsi Barang :</b> <?= $peminjam['tb_desc'] ?></h6>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header">
        <div class="row align-items-center">
          <div class="col">
            <h4 class="card-title">Form Permintaan ATK</h4>
          </div>
        </div>
      </div>
      <div class="card-body">
        <form action="<?= base_url('atk/update/' . $peminjam['tmb_id']) ?>" class="mb-4" method="POST">
          <?= csrf_field() ?>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Tanggal Minta Barang</label>
              <input class="form-control" name="start_date" type="date" id="start_date"
                value="<?= $peminjam['tmb_start_date'] ?>" min="<?= date('Y-m-d') ?>" readonly>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Barang</label>
              <div class="col-sm-12">
                <select class="form-select select2" name="barang" id="pilih-barang">
                  <option selected disabled>-PILIH-</option>
                  <?php
                  foreach ($atk as $item): ?>
                    <option value="<?= $item['tb_id'] ?>" <?= isset($peminjam['tb_id']) && $peminjam['tb_id'] == $item['tb_id'] ? 'selected' : '' ?>>
                      <?= $item['tb_name'] ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Nama Peminta</label>
              <input class="form-control" type="text" name="nama" value="<?= $peminjam['tmb_nama'] ?>" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Jumlah</label>
              <input class="form-control" type="number" id="jumlahInput" name="jumlah" min="1" max="100"
                value="<?= $peminjam['tmb_jumlah'] ?>" required>
            </div>
            <div class="col-md-12 mb-3">
              <label class="form-label">Keperluan</label>
              <textarea class="form-control" type="text" name="keperluan" rows="3"
                required><?= $peminjam['tmb_keperluan'] ?></textarea>
            </div>
            <div class="col-sm-12 mt-2 text-end">
              <button type="submit" name="action" value="A" class="btn btn-primary px-4 me-2">Perbarui</button>
              <button type="submit" name="action" value="B" class="btn btn-danger px-4 me-2"
                id="cancel-btn">Batalkan</button>
              <a href="<?= base_url('atk/list') ?>" class="btn btn-secondary px-4">Kembali</a>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">History User</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="list_booking">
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
                  <td><?= $item['tlmb_username'] ?></td>
                  <td><?= $item['tlmb_keterangan'] ?></td>
                  <td><?= date('d/m/Y H:i', strtotime($item['tlmb_created_at'])) ?></td>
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
    sortable: false,
  })
</script>
<script>
  document.getElementById('jumlahInput').addEventListener('input', function (event) {
    const value = parseInt(event.target.value);
    if (value < 1) {
      event.target.value = 1;
    } else if (value > 100) {
      event.target.value = 100;
    }
  });
</script>
<?= $this->endSection() ?>