var id_manajemen = 1;
var id_perusahaan_slik = 1;

$(document).on("click", ".add-manajemen", function () {
  var table = document.getElementById("add-manajemen");
  var id = id_manajemen + 1;

  // Create a new div element
  var newDiv = document.createElement("div");

  // Set the innerHTML of the new div to your template string
  newDiv.innerHTML = `
  <div class="card-footer text-dark">
  <h4 class="card-title">Data Manajemen Perusahaan ${id}</h4>
</div>
<div class="row">
  <div class="col-lg-6">
    <div class="mb-3 row">
      <label for="tmp_nama_lengkap" class="col-sm-2 col-form-label text-end">Nama Lengkap</label>
      <div class="col-sm-10">
        <input class="form-control" type="text" placeholder="Masukkan nama lengkap" id="tmp_nama_lengkap" name="tmp_nama_lengkap[]">
      </div>
    </div>
    <div class="mb-3 row">
      <label for="tmp_nomor_id" class="col-sm-2 col-form-label text-end">Nomor ID</label>
      <div class="col-sm-10">
        <input class="form-control " type="text" placeholder="Masukkan nomor ID" id="tmp_nomor_id" name="tmp_nomor_id[]">
      </div>
    </div>
    <div class="mb-3 row">
      <label for="tmp_date_of_birth" class="col-sm-2 col-form-label text-end">Tanggal Lahir</label>
      <div class="col-sm-10">
        <input class="form-control datepicker" type="text" placeholder="dd/mm/yy" id="tmp_date_of_birth" name="tmp_date_of_birth[]">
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
  `;

  // Append the new div to the file-add div
  table.appendChild(newDiv);

  id_manajemen++;

  $(newDiv).find(".datepicker").datepicker({
    dateFormat: "dd/mm/yy"
  });
});

$(document).on("click", ".remove-manajemen", function () {
  // Get the last dynamically added file input
  var lastFileInput = $("#add-manajemen").children().last();

  // Remove the last file input
  lastFileInput.remove();

  // Decrease the total_rows count
  if (id_manajemen > 1) {
    id_manajemen--;
  }
});


$(document).on("click", ".add-perusahaan-slik", function () {
  var table = document.getElementById("add-perusahaan-slik");
  var id = id_perusahaan_slik + 1;

  // Create a new div element
  var newDiv = document.createElement("div");

  // Set the innerHTML of the new div to your template string
  newDiv.innerHTML = `
  <div class="row">
  <div class="col-lg-6">
    <div class="mb-3 row">
      <label class="col-sm-2 col-form-label text-end">Jabatan ${id}</label>
      <div class="col-sm-10">
        <select class="form-select" name="ts_jabatan[]">
          <option selected disabled>-PILIH-</option>
          <option value="01">Direktur</option>
          <option value="02">Manajemen</option>
          <option value="03">Staff</option>
        </select>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="mb-3 row">
      <label for="ts_attachments_p" class="col-sm-2 col-form-label text-end">Attachment</label>
      <div class="col-sm-10">
        <input class="form-control" type="file" id="ts_attachments_p" name="ts_attachments_p[]">
      </div>
    </div>
  </div>
</div>
  `;

  // Append the new div to the file-add div
  table.appendChild(newDiv);

  id_perusahaan_slik++;
});

$(document).on("click", ".remove-perusahaan-slik", function () {
  // Get the last dynamically added file input
  var lastFileInput = $("#add-perusahaan-slik").children().last();

  // Remove the last file input
  lastFileInput.remove();

  // Decrease the total_rows count
  if (id_perusahaan_slik > 1) {
    id_perusahaan_slik--;
  }
});
