<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title">Update Dokumen</h4>
    </div>
  </div>
</div>
<?= $this->include('layout/listErrors') ?>
<div class="row">
  <?= csrf_field() ?>
  <!-- <form action="<?= base_url('document/update/' . $room['td_id']) ?>" class="mb-4" method="POST"> -->
  <form action="<?= base_url('document/update/' . $room['td_id']) ?>" class="mb-4" method="POST"
    enctype="multipart/form-data">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Nama Dokumen</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" value="<?= $room['td_name'] ?>" for="name" id="name"
                    name="name" required>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Deskripsi Dokumen</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" value="<?= $room['td_description'] ?>" for="desc" id="desc"
                    name="desc" required>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">No Referensi Dokumen</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" value="<?= $room['td_referensi'] ?>" for="ref" id="ref"
                    name="ref" required>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Category Dokumen</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" value="<?= $room['td_category'] ?>" for="category"
                    id="category" name="category" required>
                </div>
              </div>
            </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Dokumen 1</label>
                <div class="col-sm-9">
                  <input type="text" class="form-control" value="<?= $room['td_file_name_1'] ?>" readonly>
                  <input type="file" class="form-control" id="file_1" name="file_1"> 
                </div>
              </div>

              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Dokumen 2</label>
                <div class="col-sm-9">
                  <input type="text" class="form-control" value="<?= $room['td_file_name_2'] ?>" readonly>
                  <input type="file" class="form-control" id="file_2" name="file_2">
                </div>
              </div>

              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Dokumen 3</label>
                <div class="col-sm-9">
                  <input type="text" class="form-control" value="<?= $room['td_file_name_3'] ?>" readonly>
                  <input type="file" class="form-control" id="file_3" name="file_3">
                </div>
              </div>

              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Dokumen 4</label>
                <div class="col-sm-9">
                  <input type="text" class="form-control" value="<?= $room['td_file_name_4'] ?>" readonly>
                  <input type="file" class="form-control" id="file_4" name="file_4">
                </div>
              </div>

              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Dokumen 5</label>
                <div class="col-sm-9">
                  <input type="text" class="form-control" value="<?= $room['td_file_name_5'] ?>" readonly>
                  <input type="file" class="form-control" id="file_5" name="file_5">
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