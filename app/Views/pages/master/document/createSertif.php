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
                <label class="col-sm-3 col-form-label text-end">Nama Sertifikat</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" value="<?= set_value('name') ?>" name="name" required>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Nomor Sertifikat</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" value="<?= set_value('nomor') ?>" name="nomor" required>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Kelurahan Sertifikat</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" value="<?= set_value('kelurahan') ?>" name="new-kelurahan" required>
                </div>
              </div>
              <!-- <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">No Referensi Dokumen</label>
                <div class="col-sm-9">
                  <div class="input-group">
                    <select class="form-select" id="existing-ref" name="existing-ref">
                      <option disabled>Pilih No Referensi</option>
                      <?php foreach ($document as $item): ?>
                        <option value="<?= $item['td_referensi'] ?>">
                          <?= $item['td_referensi'] ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                    <input type="text" class="form-control" id="new-ref" name="new-ref" placeholder="Referensi Baru">
                  </div>
                </div>
              </div> -->
            </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Input Dokumen</label>
                <div class="col-sm-9">
                  <div id="dropArea" class="drop-area">
                    <input type="file" id="fileInput" class="form-control" name="file[]" required multiple>
                  </div>
                </div>
              </div>
              <?php                          
              $uniqueCategory = array_unique(array_column($document, 'td_category'));
              ?>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Category Dokumen</label>
                <div class="col-sm-9">
                  <div class="input-group">
                    <select class="form-select" id="existing-category" name="existing-category">
                      <option>Pilih Category</option>
                      <?php foreach ($uniqueCategory as $item): ?>
                        <option value="<?= $item ?>">
                          <?= $item ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                    <input type="text" class="form-control" id="new-category" name="new-category"
                      placeholder="Category Baru">
                  </div>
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function () {
    $('#existing-category').change(function () {
      if ($(this).val() === '') {
        $('#new-category').show();
      } else {
        $('#new-category').hide();
      }
    });
  });
</script>
<script>
  $(document).ready(function () {
    $('#existing-ref').change(function () {
      if ($(this).val() === '') {
        $('#new-ref').show();
      } else {
        $('#new-ref').hide();
      }
    });
  });
</script>

<?= $this->endSection() ?>