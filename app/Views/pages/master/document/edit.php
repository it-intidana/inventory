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
  <form action="<?= base_url('document/update/' . $room['td_id']) ?>" class="mb-4" method="POST"
    enctype="multipart/form-data">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Category</label>
                <div class="col-sm-9">
                  <select class="form-select" name="category" required>
                    <option value="">-Pilih-</option>
                    <?php foreach ($category as $item) { ?>
                      <option value="<?= $item['pc_descrip'] ?>" <?= $room['td_category'] == $item['pc_descrip'] ? 'selected' : '' ?>><?= $item['pc_descrip'] ?></option>
                    <?php } ?>
                  </select>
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
                <label class="col-sm-3 col-form-label text-end">Nama Dokumen</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" value="<?= $room['td_name'] ?>" for="name" id="name"
                    name="name" required>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Deskripsi Dokumen</label>
                <div class="col-sm-9">
                  <textarea class="form-control" type="text" for="desc" id="desc"
                    name="desc" rows="3" required><?= $room['td_description'] ?></textarea>
                </div>
              </div>
            </div>
            <div class="col-lg-6 mt-4">
              <?php              
              $fileNumber = 1;
              foreach ($files as $item):
                ?>
                <div class="mb-3 row">                  
                  <label class="col-sm-3 col-form-label text-end">Dokumen <?= $fileNumber ?></label>
                  <div class="col-sm-9">
                    <div class="row">
                      <div class="col-lg-8 input-group">
                      <input type="text" class="form-control" value="<?= $item['tf_filename'] ?>" readonly>
                        <a href="<?= base_url('document/viewFile/' . $room['td_id'] . '/' . $item['tf_id']) ?>"
                          class="btn btn-primary"><i class="fas fa-download"></i></a>
                        <a href="<?= base_url('document/deleteFile/' . $room['td_id'] . '/' . $item['tf_id']) ?>"
                          class="btn btn-danger"><i class="fas fa-trash"></i></a>
                      </div>
                    </div>
                  </div>
                </div>
                <?php                
                $fileNumber++;
              endforeach;
              ?>
              <div class="mb-3 row">                  
                  <label class="col-sm-3 col-form-label text-end">Tambah Dokumen Baru</label>
                  <div class="col-sm-9">                    
                    <div class="row">
                      <div class="col-lg-8 input-group">                        
                      <input type="file" class="form-control" id="file_<?= $item['tf_id'] ?>"
                            name="file_<?= $item['tf_id'] ?>" accept=".pdf,.doc,.docx,.csv,.xlsx,.xls,.ppt,.pptx">
                      </div>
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
  $('#delete-btn').click(function (event) {
    event.preventDefault();
    var form = $('#formDelete');
    var url = form.attr('action');
  });
</script>

<script>
  function konfirmasiHapusFile(td_id, file_number) {
    Swal.fire({
      title: 'Apakah anda yakin?',
      text: "File ini akan dihapus",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Iya, hapus file ini'
    }).then((result) => {
      if (result.isConfirmed) {
        $('#formDeleteFile' + td_id + file_number).submit();
      }
      console.log(konfirmasiHapusFile);
    });
  }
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