<div class="card-footer text-dark">
  <h4 class="card-title">Data Manajemen Perusahaan</h4>
</div>
<div class="col-sm-12 text-end mb-3">
  <a class="btn btn-info btn-xs add-manajemen"><i class="mdi mdi-plus menu-icon"></i></a>
  <a class="btn btn-danger btn-xs remove-manajemen"><i class="mdi mdi-delete"></i></a>
</div>
<div class="row">
  <div class="col-lg-6">
    <div class="mb-3 row">
      <label for="tmp_nama_lengkap" class="col-sm-2 col-form-label text-end">Nama Lengkap</label>
      <div class="col-sm-10">
        <input class="form-control" type="text" placeholder="Masukkan nama lengkap" value="<?= set_value('tmp_nama_lengkap') ?>" id="tmp_nama_lengkap" name="tmp_nama_lengkap[]">
      </div>
    </div>
    <div class="mb-3 row">
      <label for="tmp_nomor_id" class="col-sm-2 col-form-label text-end">Nomor ID</label>
      <div class="col-sm-10">
        <input class="form-control " type="text" placeholder="Masukkan nomor ID" value="<?= set_value('tmp_nomor_id') ?>" id="tmp_nomor_id" name="tmp_nomor_id[]">
      </div>
    </div>
    <div class="mb-3 row">
      <label for="tmp_date_of_birth" class="col-sm-2 col-form-label text-end">Tanggal Lahir</label>
      <div class="col-sm-10">
        <input class="form-control datepicker" type="text" placeholder="dd/mm/yy" value="<?= set_value('tmp_date_of_birth') ?>" id="tmp_date_of_birth" name="tmp_date_of_birth[]">
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="mb-3 row">
      <label for="tmp_jabatan" class="col-sm-2 col-form-label text-end">Jabatan</label>
      <div class="col-sm-10">
        <select class="form-select" name="tmp_jabatan[]">
          <option selected disabled>-PILIH-</option>
          <!-- TODO: get option from database-->
          <option value="01">Direktur</option>
          <option value="02">Manajemen</option>
          <option value="03">Staf</option>
        </select>
      </div>
    </div>
    <div class="mb-3 row">
      <label for="tmp_foto_id" class="col-sm-2 col-form-label text-end">Foto ID</label>
      <div class="col-sm-10">
        <input class="form-control" type="file" id="tmp_foto_id" name="tmp_foto_id[]">
      </div>
    </div>
    <div class="mb-3 row">
      <label for="tmp_form_slik" class="col-sm-2 col-form-label text-end">Form SLIK</label>
      <div class="col-sm-10">
        <input class="form-control" type="file" id="tmp_form_slik" name="tmp_form_slik[]">
      </div>
    </div>
  </div>
</div>
<div id="add-manajemen"></div>