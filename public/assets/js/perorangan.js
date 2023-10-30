var id_individu_detail = 1;
var id_individu_slik = 1;

$(document).on("click", ".add-individu-detail", function () {
  var table = document.getElementById("add-individu-detail");
  var id = id_individu_detail + 1;

  // Create a new div element
  var newDiv = document.createElement("div");

  newDiv.innerHTML = `
  <div class="card-footer text-dark">
  <h4 class="card-title">Data Penjamin / Pasangan ${id}</h4>
</div>
<div class="row">
  <div class="col-lg-6">
    <div class="mb-3 row">
      <label for="tid_nomor_id" class="col-sm-2 col-form-label text-end">Nomor ID</label>
      <div class="col-sm-10">
        <input class="form-control " type="text" placeholder="Masukkan nomor ID" id="tid_nomor_id" name="tid_nomor_id[]">
      </div>
    </div>
    <div class="mb-3 row">
      <label for="tid_nama_lengkap" class="col-sm-2 col-form-label text-end">Nama Lengkap</label>
      <div class="col-sm-10">
        <input class="form-control" type="text" placeholder="Masukkan nama lengkap" id="tid_nama_lengkap" name="tid_nama_lengkap[]">
      </div>
    </div>
    <div class="mb-3 row">
      <label for="tid_date_of_birth" class="col-sm-2 col-form-label text-end">Tanggal Lahir</label>
      <div class="col-sm-10">
        <input class="form-control datepicker" type="text" placeholder="dd/mm/yy"  name="tid_date_of_birth[]">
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
        <input class="form-control " type="text" placeholder="Masukkan nomor HP" id="tid_nomor_hp" name="tid_nomor_hp[]">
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
    `;

  // Append the new div to the file-add div
  table.appendChild(newDiv);

  id_individu_detail++;
  
  $(newDiv).find(".datepicker").datepicker({
    dateFormat: "dd/mm/yy"
  });
});


$(document).on("click", ".remove-individu-detail", function () {
  // Get the last dynamically added file input
  var lastFileInput = $("#add-individu-detail").children().last();

  // Remove the last file input
  lastFileInput.remove();

  // Decrease the total_rows count
  if (id_individu_detail > 1) {
    id_individu_detail--;
  }
});

$(document).on("click", ".add-individu-slik", function () {
  var table = document.getElementById("add-individu-slik");
  var id = id_individu_slik + 1;

  // Create a new div element
  var newDiv = document.createElement("div");

  // Set the innerHTML of the new div to your template string
  newDiv.innerHTML = `
  <div class="row">
  <div class="col-lg-6">
    <div class="mb-3 row">
      <label class="col-sm-2 col-form-label text-end">Hubungan Dengan Pemohon ${id}</label>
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
  `;

  // Append the new div to the file-add div
  table.appendChild(newDiv);

  id_individu_slik++;
});

$(document).on("click", ".remove-individu-slik", function () {
  // Get the last dynamically added file input
  var lastFileInput = $("#add-individu-slik").children().last();

  // Remove the last file input
  lastFileInput.remove();

  // Decrease the total_rows count
  if (id_individu_slik > 1) {
    id_individu_slik--;
  }
});

