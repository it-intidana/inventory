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
                    <!-- <option value="<?= $item['pc_descrip'] ?>" <?= set_select('category', $item['pc_fieldcd']) ?>><?= $item['pc_descrip'] ?></option> -->
                    <option value="<?= $item['pc_descrip'] ?>" <?= $room['td_category'] == $item['pc_fieldcd'] ? 'selected' : '' ?>><?= $item['pc_descrip'] ?></option>
                  <?php  } ?>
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
                  <input class="form-control" type="text" value="<?= $room['td_description'] ?>" for="desc" id="desc"
                    name="desc" required>
                </div>
              </div>                            
            </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Dokumen 1</label>
                <div class="col-sm-9">
                  <input type="text" class="form-control" value="<?= $room['td_file_name_1'] ?>" readonly>
                  <div class="row">
                    <div class="col-lg-8 input-group">
                      <input type="file" class="form-control" id="file" name="file">
                      <a href="<?= base_url('document/viewFile/' . $room['td_id'] . '/1') ?>" class="btn btn-primary"><i
                      class="fas fa-download"></i></a>                    
                      <a href="<?= base_url('document/deleteFile/' . $room['td_id'] . '/1') ?>"
                      class="btn btn-danger"><i class="fas fa-trash"></i></a>                    
                    </div>                    
                  </div>
                </div>
              </div>

              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Dokumen 2</label>
                <div class="col-sm-9">
                  <input type="text" class="form-control" value="<?= $room['td_file_name_2'] ?>" readonly>
                  <div class="row">
                    <div class="col-sm-12 input-group">
                      <input type="file" class="form-control" for="file_2" id="file_2" name="file_2">
                      <?php if (!empty($room['td_file_name_2'])): ?>                      
                        <a href="<?= base_url('document/viewFile/' . $room['td_id'] . '/2') ?>" class="btn btn-primary"><i
                        class="fas fa-download"></i></a>                                            
                        <a href="<?= base_url('document/deleteFile/' . $room['td_id'] . '/2') ?>"
                        class="btn btn-danger"><i class="fas fa-trash"></i></a>                      
                        <?php endif ?>
                      </div>
                  </div>
                </div>
              </div>

              <!-- bisa hapus file -->
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Dokumen 3</label>                 
                <div class="col-sm-9">
                  <input type="text" class="form-control" value="<?= $room['td_file_name_3'] ?>" readonly>
                  <div class="row">
                    <div class="col-lg-12 input-group">
                      <input type="file" class="form-control" id="file_3" name="file_3">
                      <?php if (!empty($room['td_file_name_3'])): ?>                      
                        <a href="<?= base_url('document/viewFile/' . $room['td_id'] . '/3') ?>" class="btn btn-primary"><i
                        class="fas fa-download"></i></a>                                            
                        <a href="<?= base_url('document/deleteFile/' . $room['td_id'] . '/3') ?>"
                        class="btn btn-danger"><i class="fas fa-trash"></i></a>                      
                        <?php endif ?>
                      </div>
                  </div>
                </div>
              </div>              


              <!-- blm bisa pake alert -->
              <!-- <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Dokumen 3</label>
                <div class="col-sm-9">
                  <input type="text" class="form-control" value="<?= $room['td_file_name_3'] ?>" readonly>
                  <input type="file" class="form-control" id="file_3" name="file_3">
                  <button type="button" onclick="konfirmasiHapusFile(<?= $room['td_id'] ?>, 3)"
                    class="btn btn-danger">Hapus</button>
                </div>
              </div> -->

              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Dokumen 4</label>
                <div class="col-sm-9">
                  <input type="text" class="form-control" value="<?= $room['td_file_name_4'] ?>" readonly>
                  <div class="row">
                    <div class="col-lg-8 input-group">
                      <input type="file" class="form-control" id="file_4" name="file_4">
                      <?php if (!empty($room['td_file_name_4'])): ?>                        
                          <a href="<?= base_url('document/viewFile/' . $room['td_id'] . '/4') ?>" class="btn btn-primary"><i
                          class="fas fa-download"></i></a>                                            
                        <a href="<?= base_url('document/deleteFile/' . $room['td_id'] . '/4') ?>"
                        class="btn btn-danger"><i class="fas fa-trash"></i></a>                    
                      <?php endif ?>
                    </div>
                  </div>
                </div>
              </div>

              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Dokumen 5</label>
                <div class="col-sm-9">
                  <input type="text" class="form-control" value="<?= $room['td_file_name_5'] ?>" readonly>
                  <div class="row">
                    <div class="col-lg-8 input-group">
                      <input type="file" class="form-control" id="file_5" name="file_5">
                      <?php if (!empty($room['td_file_name_5'])): ?>                        
                        <a href="<?= base_url('document/viewFile/' . $room['td_id'] . '/5') ?>" class="btn btn-primary"><i
                            class="fas fa-download"></i></a>                                            
                        <a href="<?= base_url('document/deleteFile/' . $room['td_id'] . '/5') ?>"
                          class="btn btn-danger"><i class="fas fa-trash"></i></a>                    
                      <?php endif ?>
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