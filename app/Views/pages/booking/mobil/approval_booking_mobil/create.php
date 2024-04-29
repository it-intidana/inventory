<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title"><?= $title ?></h4>
    </div>
  </div>
</div>
<?= $this->include('layout/listErrors') ?>
<div class="row">
  <form action="<?= base_url('ambil-mobil/save/' . $peminjam['tpm_id']) ?>" class="mb-4" id="approval" method="POST" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="col-12">
        <div class="card">
          <div class="card-header">
            <div class="row align-items-center">
              <div class="col">
                <h4 class="card-title">Informasi Form Peminjaman Mobil</h4>
              </div>
            </div>
          </div>
          <div class="card-body">
            <div class="row mb-3">
              <div class="col-md-4 mb-3">
                <label class="form-label">Nomor Polisi</label>
                <input class="form-control" value="<?= $peminjam['tm_nomor_polisi'] ?>" readonly>
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Mobil</label>
                <input class="form-control" value="<?= $peminjam['tm_merk'] . ' ' . $peminjam['tm_model'] ?>" readonly>
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Dari</label>
                <input class="form-control" name="start_date" type="datetime-local" id="start_date"
                  value="<?= $peminjam['tpm_start_date'] ?>" min="<?= date('Y-m-d 00:00') ?>" readonly>
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Sampai</label>
                <input class="form-control" name="end_date" type="datetime-local" id="end_date"
                  value="<?= $peminjam['tpm_end_date'] ?>" min="<?= date('Y-m-d 00:00') ?>" readonly>
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Nama Peminjam</label>
                <input class="form-control" name="nama_peminjam" value="<?= $peminjam['tpm_nama'] ?>" type="text"
                  readOnly>
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Divisi</label>
                <select class="form-select" name="divisi" disabled>
                  <option value="">-Pilih-</option>
                  <?php foreach ($divisi as $item) { ?>
                    <option value="<?= $item['pc_fieldcd'] ?>" <?= $peminjam['tpm_divisi'] == $item['pc_fieldcd'] ? 'selected' : '' ?>><?= $item['pc_descrip'] ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Posisi</label>
                <input type="text" class="form-control" value="<?= $peminjam['tpm_posisi'] ?>" name="posisi" readonly>
              </div>
              <div class="col-md-8 mb-4">
                <label class="form-label">Keperluan</label>
                <textarea type="text" class="form-control" name="keperluan" value="<?= $peminjam['tpm_keperluan'] ?>"
                  readonly rows="2"><?= $peminjam['tpm_keperluan'] ?></textarea>
              </div>
            </div>
          </div>
        </div>
      </div>
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">
          <div class="row align-items-center">
            <div class="col">
              <h4 class="card-title">Form Pengambilan Kunci Mobil</h4>
            </div>
          </div>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">Tanggal Pengambilan Kunci</label>
              <input class="form-control" name="actual_start" type="datetime-local" value="<?= date('Y-m-d H:i') ?>" min="<?= date('Y-m-d 00:00') ?>">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Odometer Saat Ini</label>
              <div class="input-group">
                <input class="form-control" oninput="validateNumericInput(this)" type="text" maxlength="10" name="odometer">
                <span class="input-group-text">km</span>
              </div>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Indikator Bensin</label>
              <input class="form-control" required type="file" name="bensin_img" id="indikator" accept="image/png,image/jpeg,image/jpg">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Bensin Saat Ini</label>
              <div class="p-3 mb-5">
                <div id="bensin"></div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input class="form-control" type="text" readonly name="bensin" id="sliderValueInput">
                  <span class="input-group-text">%</span>
                </div>
              </div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Keterangan</label>
                <textarea type="text" class="form-control" name="keterangan" rows="2" required></textarea>
              </div>
            <div class="col-sm-12 mb-3 mt-5  text-end">
              <button type="submit" name="action" onclick="setRequired()" value="A" class="btn btn-primary px-4 me-2">Approve</button>              
              <a href="javascript:window.history.go(-1);" class="btn btn-secondary px-4">Kembali</a>
            </div>
          </div>
        </div>
  </form>
</div>
</div>
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datepicker/datepicker-full.min.js"></script>
<script src="<?= base_url(''); ?>/assets/plugins/ui-slider/nouislider.min.js"></script>
<script src="<?= base_url(''); ?>/assets/plugins/ui-slider/wNumb.js"></script>
<script>
  $('#cancel-btn').click(function(event) {
    event.preventDefault();

    var form = $(this).closest('form');
    var url = form.attr('action');
    var actionValue = $(this).val();

    Swal.fire({
      title: 'Yakin ingin membatalkan pemakaian?',
      text: "Anda tidak akan dapat mengembalikan data yang di batalkan!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya',
      cancelButtonText: 'Tidak',
    }).then((result) => {
      if (result.isConfirmed) {
        // Append the action value to the form data
        $('<input>').attr({
          type: 'hidden',
          name: 'action',
          value: actionValue
        }).appendTo(form);

        form.submit();
      }
    });
  });
</script>
<script>
  $('#confirm-btn').click(function(event) {
    event.preventDefault();

    var form = $(this).closest('form');
    var url = form.attr('action');
    var actionValue = $(this).val();

    Swal.fire({
      title: 'Yakin ingin menyelesaikan pemakaian?',
      text: "Anda akan menyelesaikan pemakaian ruangan ini!",
      icon: 'info',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya',
      cancelButtonText: 'Tidak',
    }).then((result) => {
      if (result.isConfirmed) {
        // Append the action value to the form data
        $('<input>').attr({
          type: 'hidden',
          name: 'action',
          value: actionValue
        }).appendTo(form);

        form.submit();
      }
    });
  });
</script>
<script>
  function setRequired() {
    var form = document.getElementById('approval');
    var inputs = form.getElementsByTagName('input');


    for (var i = 0; i < inputs.length; i++) {
      inputs[i].setAttribute('required', 'true');
    }

    var textareas = form.getElementsByTagName('textarea');
    for (var i = 0; i < textareas.length; i++) {
      textareas[i].setAttribute('required', 'true');
    }
  }

  function unsetRequired() {
    var form = document.getElementById('approval');
    var inputs = form.getElementsByTagName('input');

    for (var i = 0; i < inputs.length; i++) {
      inputs[i].removeAttribute('required');
    }

    var textareas = form.getElementsByTagName('textarea');
    for (var i = 0; i < textareas.length; i++) {
      textareas[i].removeAttribute('required');
    }
  }
</script>
<script>
  function validateNumericInput(input) {
    // Remove any non-numeric characters and the decimal point
    input.value = input.value.replace(/[^0-9]/g, '');
  }
</script>
<script>
  var pipsSlider = document.getElementById('bensin');
  var sliderValueInput = document.getElementById('sliderValueInput');
  var bbm = <?= json_encode($peminjam['tm_bbm']) ?>;

  noUiSlider.create(pipsSlider, {
    range: {
      min: 0,
      max: 100
    },
    start: [bbm],
    connect: [true, false],
    step: 25,
    pips: {
      mode: 'count',
      values: 5
    }
  });

  var pips = pipsSlider.querySelectorAll('.noUi-value');

  function clickOnPip() {
    var value = Number(this.getAttribute('data-value'));
    pipsSlider.noUiSlider.set(value);
    sliderValueInput.value = value;
  }

  pipsSlider.noUiSlider.on('update', function(values) {
    var currentValue = values[0];

    // Set the slider value in the hidden input field as the slider is being moved
    sliderValueInput.value = currentValue;
  });

  for (var i = 0; i < pips.length; i++) {

    // For this example. Do this in CSS!
    pips[i].style.cursor = 'pointer';
    pips[i].addEventListener('click', clickOnPip);
  }
</script>
<?= $this->endSection() ?>