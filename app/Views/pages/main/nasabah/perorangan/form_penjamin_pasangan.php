<div class="card-footer text-dark">
  <h4 class="card-title">Data Penjamin / Pasangan</h4>
</div>
<div class="col-sm-12 text-end mb-3">
  <a class="btn btn-info btn-xs add-individu-detail"><i class="mdi mdi-plus menu-icon"></i></a>
  <a class="btn btn-danger btn-xs remove-individu-detail"><i class="mdi mdi-delete"></i></a>
</div>
<div class="row">
  <div class="col-lg-6">
    <div class="mb-3 row">
      <label for="tid_nomor_id" class="col-sm-2 col-form-label text-end">Nomor ID</label>
      <div class="col-sm-10">
        <input class="form-control " type="text" placeholder="Masukkan nomor ID" value="<?= set_value('tid_nomor_id') ?>" id="tid_nomor_id" name="tid_nomor_id[]">
      </div>
    </div>
    <div class="mb-3 row">
      <label for="tid_nama_lengkap" class="col-sm-2 col-form-label text-end">Nama Lengkap</label>
      <div class="col-sm-10">
        <input class="form-control " type="text" placeholder="Masukkan nama lengkap" value="<?= set_value('tid_nama_lengkap') ?>" id="tid_nama_lengkap" name="tid_nama_lengkap[]">
      </div>
    </div>
    <div class="mb-3 row">
      <label for="tid_date_of_birth" class="col-sm-2 col-form-label text-end">Tanggal Lahir</label>
      <div class="col-sm-10">
        <input class="form-control datepicker" type="text" placeholder="dd/mm/yy" value="<?= set_value('tid_date_of_birth') ?>" name="tid_date_of_birth[]">
      </div>
    </div>
    <div class="mb-3 row">
      <label class="col-sm-2 col-form-label text-end">Hubungan Dengan Pemohon</label>
      <div class="col-sm-10">
        <select class="form-select" name="tid_hub_nasabah[]">
          <option selected disabled>-PILIH-</option>
          <!-- TODO: set the attribute name, value, and set_select-->
          <option value="01">Suami</option>
          <option value="02">Istri</option>
          <option value="03">Anak</option>
        </select>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="mb-3 row">
      <label for="tid_nomor_hp" class="col-sm-2 col-form-label text-end">Nomor HP</label>
      <div class="col-sm-10">
        <input class="form-control " type="text" placeholder="Masukkan nomor HP" value="<?= set_value('tid_nomor_hp') ?>" id="tid_nomor_hp" name="tid_nomor_hp[]">
      </div>
    </div>
    <div class="mb-3 row">
      <label for="tid_foto_id" class="col-sm-2 col-form-label text-end">Foto ID</label>
      <div class="col-sm-10">
        <input class="form-control" type="file" id="tid_foto_id" name="tid_foto_id[]">
      </div>
    </div>
    <div class="mb-3 row">
      <label for="tid_form_slik" class="col-sm-2 col-form-label text-end">Form SLIK</label>
      <div class="col-sm-10">
        <input class="form-control" type="file" id="tid_form_slik" name="tid_form_slik[]">
      </div>
    </div>
  </div>
</div>
<div id="add-individu-detail"></div>