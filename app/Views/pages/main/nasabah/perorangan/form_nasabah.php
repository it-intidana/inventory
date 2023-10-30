<div class="card-footer text-dark mb-3">
  <h4 class="card-title">Data Nasabah </h4>
</div>
<div class="row">
  <div class="col-lg-6">
    <div class="mb-3 row">
      <label for="nomor_id" class="col-sm-2 col-form-label text-end">Nomor ID</label>
      <div class="col-sm-10">
        <!--TODO: add prefix  -->
        <input class="form-control " type="text" placeholder="Masukkan nomor ID" value="<?= set_value('nomor_id') ?>" id="nomor_id" name="nomor_id">
      </div>
    </div>
    <div class="mb-3 row">
      <label for="nama_calon_debitur" class="col-sm-2 col-form-label text-end">Nama Calon Debitur</label>
      <div class="col-sm-10">
        <!-- TODO: add prefix -->
        <input class="form-control" type="text" placeholder="Masukkan nama calon debitur" value="<?= set_value('nama_calon_debitur') ?>" id="nama_calon_debitur" name="nama_calon_debitur">
      </div>
    </div>
    <div class="mb-3 row">
      <label for="in_nomor_npwp" class="col-sm-2 col-form-label text-end">Nomor NPWP</label>
      <div class="col-sm-10">
        <input class="form-control " type="text" placeholder="Masukkan nomor NPWP" value="<?= set_value('in_nomor_npwp') ?>" id="in_nomor_npwp" name="in_nomor_npwp">
      </div>
    </div>
    <div class="mb-3 row">
      <label for="in_alamat" class="col-sm-2 col-form-label text-end">Alamat</label>
      <div class="col-sm-10">
        <input class="form-control " type="text" placeholder="Masukkan alamat" value="<?= set_value('in_alamat') ?>" id="in_alamat" name="in_alamat">
      </div>
    </div>
    <div class="mb-3 row">
      <label for="in_rt_rw" class="col-sm-2 col-form-label text-end">RT / RW</label>
      <div class="col-sm-5">
        <input class="form-control " type="text" placeholder="Masukkan RT" value="<?= set_value('in_rt') ?>" id="in_rt" name="in_rt" maxlength="2"  >
      </div>
      <div class="col-sm-5">
        <input class="form-control " type="text" placeholder="Masukkan RW" value="<?= set_value('in_rw') ?>" id="in_rw" name="in_rw" maxlength="2"  >
      </div>
    </div>
    <div class="mb-3 row">
      <label class="col-sm-2 col-form-label text-end">Provinsi</label>
      <div class="col-sm-10">
        <!-- TODO: Assign provinsi value -->
        <select class="form-select" name="in_provinsi">
          <option selected disabled>-PILIH-</option>
          <option value="prov-01" >Prov 01</option>
        </select>
      </div>
    </div>
    <div class="mb-3 row">
      <label class="col-sm-2 col-form-label text-end">Kota domisili</label>
      <div class="col-sm-10">
        <!-- TODO: add prefix -->
        <select class="form-select" name="domisili">
          <option selected disabled>-PILIH-</option>
          <?php foreach ($kota as $item) { ?>
            <option value="<?= $item['pc_fieldcd'] ?>" <?= set_select('domisili', $item['pc_fieldcd']) ?>><?= $item['pc_descrip'] ?></option>
          <?php  } ?>
        </select>
      </div>
    </div>
    <div class="mb-3 row">
      <label class="col-sm-2 col-form-label text-end">Kecamatan</label>
      <div class="col-sm-10">
        <!-- TODO: Assign kecamatan value -->
        <select class="form-select" name="in_kecamatan">
          <option selected disabled>-PILIH-</option>
          <option value="kec-01">Kec 01</option>
        </select>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="mb-3 row">
      <label class="col-sm-2 col-form-label text-end">Kelurahan</label>
      <div class="col-sm-10">
        <!-- TODO: Assign kelurahan value -->
        <select class="form-select" name="in_kelurahan">
          <option selected disabled>-PILIH-</option>
          <option value="kel-01">Kel 01</option>
        </select>
      </div>
    </div>
    <div class="mb-3 row">
      <label class="col-sm-2 col-form-label text-end">Kode Pos</label>
      <div class="col-sm-10">
        <input class="form-control" value="<?= set_value('in_kode_pos') ?>" type="text" placeholder="Masukkan kode pos" id="in_kode_pos" name="in_kode_pos">
      </div>
    </div>
    <div class="mb-3 row" id="div_birth">
      <label for="birth" class="col-sm-2 col-form-label text-end">Tanggal Lahir</label>
      <div class="col-sm-10">
        <!-- TODO: add prefix -->
        <input class="form-control datepicker" type="text" placeholder="dd/mm/yy" value="<?= set_value('birth') ?>" id="birth" name="birth">
      </div>
    </div>
    <div class="mb-3 row" id="div_gender">
      <label class="col-sm-2 col-form-label text-end">Jenis Kelamin</label>
      <div class="col-sm-10">
        <!-- TODO: add prefix -->
        <select class="form-select" name="gender">
          <option selected disabled>-PILIH-</option>
          <?php foreach ($gender as $item) { ?>
            <option value="<?= $item['pc_fieldcd'] ?>" <?= set_select('gender', $item['pc_fieldcd']) ?>><?= $item['pc_descrip'] ?></option>
          <?php  } ?>
        </select>
      </div>
    </div>
    <div class="mb-3 row">
      <label for="plafond" class="col-sm-2 col-form-label text-end">Plafond</label>
      <div class="col-sm-10">
        <!-- TODO: add prefix -->
        <input class="form-control number-separator" value="<?= set_value('plafond') ?>" type="text" placeholder="Masukkan plafond" id="plafond" name="plafond">
      </div>
    </div>
    <div class="mb-3 row">
      <label class="col-sm-2 col-form-label text-end">Status Pernikahan</label>
      <div class="col-sm-10">
        <select class="form-select" name="in_status_pernikahan">
          <option selected disabled>-PILIH-</option>
          <option value="nikah-01">Ya</option>
        </select>
      </div>
    </div>
    <div class="mb-3 row">
      <label for="in_foto_id" class="col-sm-2 col-form-label text-end">Foto ID</label>
      <div class="col-sm-10">
        <input class="form-control" type="file" id="in_foto_id" name="in_foto_id">
      </div>
    </div>
    <div class="mb-3 row">
      <label for="in_form_slik" class="col-sm-2 col-form-label text-end">Form SLIK</label>
      <div class="col-sm-10">
        <input class="form-control" type="file" id="in_form_slik" name="in_form_slik">
      </div>
    </div>
  </div>
</div>