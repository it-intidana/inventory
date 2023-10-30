<div class="card-footer text-dark mb-3">
  <h4 class="card-title">Data Perusahaan</h4>
</div>
<div class="row">
  <div class="col-lg-6">
    <div class="mb-3 row">
      <label for="p_nama_calon_debitur" class="col-sm-2 col-form-label text-end">Nama Perusahaan</label>
      <div class="col-sm-10">
        <input class="form-control" type="text" placeholder="Masukkan nama perusahaan" value="<?= set_value('p_nama_calon_debitur') ?>" id="p_nama_calon_debitur" name="p_nama_calon_debitur">
      </div>
    </div>
    <div class="mb-3 row">
      <label for="p_tanggal_pendirian" class="col-sm-2 col-form-label text-end">Tanggal Pendirian</label>
      <div class="col-sm-10">
        <input class="form-control datepicker" type="text" placeholder="dd/mm/yy" value="<?= set_value('p_tanggal_pendirian') ?>" id="p_tanggal_pendirian" name="p_tanggal_pendirian">
      </div>
    </div>
    <div class="mb-3 row">
      <label for="p_no_akta_pendirian" class="col-sm-2 col-form-label text-end">Nomor Akta Pendirian</label>
      <div class="col-sm-10">
        <input class="form-control" type="text" placeholder="Masukkan nomor akta pendirian" value="<?= set_value('p_no_akta_pendirian') ?>" id="p_no_akta_pendirian" name="p_no_akta_pendirian">
      </div>
    </div>
    <div class="mb-3 row">
      <label for="p_nomor_npwp" class="col-sm-2 col-form-label text-end">Nomor NPWP</label>
      <div class="col-sm-10">
        <input class="form-control" type="text" placeholder="Masukkan nomor NPWP" value="<?= set_value('p_nomor_npwp') ?>" id="p_nomor_npwp" name="p_nomor_npwp">
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="mb-3 row">
      <label class="col-sm-2 col-form-label text-end">Kota domisili</label>
      <div class="col-sm-10">
        <select class="form-select" name="p_domisili">
          <option selected disabled>-PILIH-</option>
          <?php foreach ($kota as $item) { ?>
            <option value="<?= $item['pc_fieldcd'] ?>" <?= set_select('p_domisili', $item['pc_fieldcd']) ?>><?= $item['pc_descrip'] ?></option>
          <?php  } ?>
        </select>
      </div>
    </div>
    <div class="mb-3 row">
      <label for="p_no_tlp" class="col-sm-2 col-form-label text-end">Nomor Telpon</label>
      <div class="col-sm-10">
        <input class="form-control" type="text" placeholder="Masukkan nomor telpon" value="<?= set_value('p_no_tlp') ?>" id="p_no_tlp" name="p_no_tlp">
      </div>
    </div>
    <div class="mb-3 row">
      <label for="p_no_hp_pic" class="col-sm-2 col-form-label text-end">Nomor HP PIC</label>
      <div class="col-sm-10">
        <input class="form-control" type="text" placeholder="Masukkan nomor HP PIC" value="<?= set_value('p_no_hp_pic') ?>" id="p_no_hp_pic" name="p_no_hp_pic">
      </div>
    </div>
    <div class="mb-3 row">
      <label for="p_plafond" class="col-sm-2 col-form-label text-end">Plafond</label>
      <div class="col-sm-10">
        <!-- TODO: add prefix -->
        <input class="form-control number-separator" value="<?= set_value('p_plafond') ?>" type="text" placeholder="Masukkan plafond" id="p_plafond" name="p_plafond">
      </div>
    </div>
  </div>
</div>