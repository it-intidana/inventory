<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title">Tambah</h4>
    </div>
  </div>
</div>
<?= $this->include('layout/listErrors') ?>
<div class="row">
  <?= csrf_field() ?>
  <form action="<?= base_url('document/update/' . $room['td_id']) ?>" class="mb-4" method="POST">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Nama Dokumen</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" value="<?= $room['td_name'] ?>" for="name" id="name" name="name" required>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Deskripsi Dokumen</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" value="<?= $room['td_description'] ?>" for="desc" id="desc" name="desc" required>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">No Referensi Dokumen</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" value="<?= $room['td_referensi'] ?>" for="ref" id="ref" name="ref" required>
                </div>
              </div>
            </div>
            <div class="col-lg-6 mt-4">
            <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Input Document</label>
                <div class="col-sm-9">
                  <p><?= $room['td_file_name_1'] ?></p>
                <input type="file" class="form-control" for="file" id="file" name="file" value="<?= $room['td_file_name_1'] ?>">
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Nama Dokumen</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" value="<?= $room['td_category'] ?>" for="category" id="category" name="category" required>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-12 text-end">
            <button type="submit" class="btn btn-primary px-4 me-2">Simpan</button>
            <a href="<?= base_url('document/management-dokumen') ?>" class="btn btn-secondary px-4">Kembali</a>
          </div>
        </div>
      </div>
  </form>
</div>
<?= $this->endSection() ?>