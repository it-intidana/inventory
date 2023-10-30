<div class="card-footer text-dark">
  <h4 class="card-title">Data SLIK</h4>
</div>
<div class="col-sm-12 text-end mb-3">
  <a class="btn btn-info btn-xs add-individu-slik"><i class="mdi mdi-plus menu-icon"></i></a>
  <a class="btn btn-danger btn-xs remove-individu-slik"><i class="mdi mdi-delete"></i></a>
</div>
<div class="row">
  <div class="col-lg-6">
    <div class="mb-3 row">
      <label class="col-sm-2 col-form-label text-end">Hubungan Dengan Pemohon</label>
      <div class="col-sm-10">
        <select class="form-select" name="ts_hub_nasabah[]">
          <option selected disabled>-PILIH-</option>
          <!-- TODO: set the attribute name, value, and set_select -->
          <option value="01">Suami</option>
          <option value="02">Istri</option>
          <option value="03">Anak</option>
        </select>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="mb-3 row">
      <!-- TODO: Assign atribute -->
      <label for="ts_attachments" class="col-sm-2 col-form-label text-end">Attachment</label>
      <div class="col-sm-10">
        <input class="form-control" type="file" id="ts_attachments" name="ts_attachments[]">
      </div>
    </div>
  </div>
</div>
<div id="add-individu-slik"></div>