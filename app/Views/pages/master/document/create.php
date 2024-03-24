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
  <form action="<?= base_url('document/save') ?>" class="mb-4" method="POST" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Nama Document</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" value="<?= set_value('name') ?>" name="name" required>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Deskripsi Document</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" value="<?= set_value('desc') ?>" name="desc" required>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">No Referensi Document</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" value="<?= set_value('ref') ?>" name="ref" required>
                </div>
              </div>
            </div>
            <div class="col-lg-6 mt-4">
              <!-- <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Input Document</label>
                <div class="col-sm-9">
                  <input type="file" class="form-control" name="file" required>
                </div>
              </div> -->
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Input Document</label>
                <div class="col-sm-9">
                  <div id="dropArea" class="drop-area">
                    <p>Drag and drop files here</p>
                    <input type="file" id="fileInput" class="form-control" name="file[]" required multiple>
                  </div>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Category Document</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" value="<?= set_value('category') ?>" name="category" required>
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
<?= $this->section('script') ?>
<script>
  const dropArea = document.getElementById('dropArea');
  const fileInput = document.getElementById('fileInput');

  dropArea.addEventListener('dragover', (event) => {
    event.preventDefault();
    dropArea.classList.add('dragover');
  });

  dropArea.addEventListener('dragleave', () => {
    dropArea.classList.remove('dragover');
  });

  dropArea.addEventListener('drop', (event) => {
    event.preventDefault();
    dropArea.classList.remove('dragover');
    const files = event.dataTransfer.files;
    if (files.length > 0) {
      fileInput.files = files;
    }
  });

  fileInput.addEventListener('change', () => {
    dropArea.classList.remove('dragover');
  });
</script>
<?= $this->endSection() ?>