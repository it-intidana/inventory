<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title">Edit <?= $title ?></h4>
    </div>
  </div>
</div>
<?= $this->include('layout/listErrors') ?>
<div class="row">
  <form action="<?= base_url('mobil/update/' . $mobil['tm_id']) ?>" class="mb-4" method="POST">
    <?= csrf_field() ?>
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Merk</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" value="<?= $mobil['tm_merk'] ?>" name="merk">
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Model</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" name="model" value="<?= $mobil['tm_model'] ?>">
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Bensin Saat Ini</label>
                <div class="col-sm-9">
                  <div class="p-3 mb-5">
                    <div id="bensin"></div>
                  </div>
                  <div class="col-md-3">
                    <div class="input-group">
                      <input class="form-control" type="text" value="<?= $mobil['tm_bbm'] ?>" readonly name="bensin" id="sliderValueInput">
                      <span class="input-group-text">%</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Nomor Polisi</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" name="nomor_polisi" value="<?= $mobil['tm_nomor_polisi'] ?>">
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Odometer</label>
                <div class="col-sm-9">
                  <div class="input-group">
                    <input class="form-control" maxlength="10" oninput="validateNumericInput(this)" value="<?= $mobil['tm_km'] ?>" type="text" name="odometer">
                    <span class="input-group-text">km</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-12 text-end">
            <button type="submit" class="btn btn-primary px-4 me-2">Perbarui</button>
            <a href="<?= base_url('mobil') ?>" class="btn btn-secondary px-4">Kembali</a>
          </div>
        </div>
      </div>
  </form>
</div>
</div>
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/ui-slider/nouislider.min.js"></script>
<script src="<?= base_url(''); ?>/assets/plugins/ui-slider/wNumb.js"></script>
<script>
  function validateNumericInput(input) {
    // Remove any non-numeric characters and the decimal point
    input.value = input.value.replace(/[^0-9]/g, '');
  }
</script>
<script>
  // Slider pips

  var pipsSlider = document.getElementById('bensin');
  var sliderValueInput = document.getElementById('sliderValueInput');
  var start = <?= json_encode($mobil['tm_bbm']) ?>;

  noUiSlider.create(pipsSlider, {
    range: {
      min: 0,
      max: 100
    },
    start: [start],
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