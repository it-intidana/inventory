<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title">Tambah Barang Masuk NON - ATK</h4>
    </div>
  </div>
</div>
<?= $this->include('layout/listErrors') ?>
<div class="row">
  <form action="<?= base_url('') ?>" class="mb-4" method="POST" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Pilih Barang</label>
                <div class="col-sm-9">
                  <select class="form-select" name="nama" required>
                    <option value="">-Pilih-</option>

                  </select>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Tanggal Masuk Barang</label>
                <div class="col-sm-9">
                  <input class="form-control" name="date" type="date" id="date" value="<?= date('Y-m-d') ?>" required>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Jumlah Masuk Barang</label>
                <div class="col-sm-9">
                  <input class="form-control" type="number" value="<?= set_value('jumlah') ?>" name="jumlah" required>
                </div>
              </div>
            </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">No Order Barang</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" value="<?= set_value('ref') ?>" name="ref" required>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Notes Barang</label>
                <div class="col-sm-9">
                  <textarea class="form-control" type="text" value="<?= set_value('desc') ?>" name="desc" rows="3"
                    required></textarea>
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
              <h4 class="card-title">Input Data Inventaris</h4>
            </div>
          </div>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">No Inventaris</label>
              <input class="form-control" type="text" name="no">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Nama Inventaris</label>
              <input class="form-control" type="text" name="inventaris">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Kondisi</label>
              <select class="form-select" name="kondisi">
                <option selected>Pilih Kondisi</option>
                <option value="1">Baru</option>
                <option value="2">Bekas</option>
                </option>
              </select>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">No Seri</label>
              <input class="form-control" type="number" name="seri">
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-sm-12 text-end">
      <button type="submit" class="btn btn-primary px-4 me-2">Simpan</button>
      <a href="<?= base_url('barang/masuk') ?>" class="btn btn-secondary px-4">Kembali</a>
    </div>
  </form>
</div>

<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<?= $this->endSection() ?>