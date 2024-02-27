<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="page-title-box">
    <h4 class="page-title"></h4>
  </div>
</div>
<?= $this->include('layout/listErrors') ?>
<div class="row">
  <form action="<?= base_url('surat/eksternal/update/' . $surat['tse_id']) ?>" class="mb-4" method="POST" id="form">
    <?= csrf_field() ?>
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">
          <div class="row align-items-center">
            <div class="col">
              <h4 class="card-title">Form Request Nomor Surat</h4>
            </div>
          </div>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">Nama</label>
              <input class="form-control" type="text" name="nama" value="<?= $surat['tse_diminta_oleh'] ?>">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Divisi</label>
              <select class="form-select" name="divisi" required>
                <option value="">-Pilih-</option>
                <?php foreach ($divisi as $item) { ?>
                  <option value="<?= $item['pc_fieldcd'] ?>" <?= $item['pc_fieldcd'] == $surat['tse_divisi'] ? 'selected' : '' ?>><?= $item['pc_descrip'] ?></option>
                <?php  } ?>
              </select>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Perihal</label>
              <input class="form-control" type="text" name="perihal" value="<?= $surat['tse_perihal'] ?>">
            </div>
            <div class="col-sm-12 mb-3 mt-3  text-end">
              <?php if ($surat['tse_status'] == 0) { ?>
                <!-- <button type="submit" class="btn btn-primary px-4 me-2">Simpan</button> -->
                <button type="submit" name="action" value="A" class="btn btn-primary px-4 me-2">Simpan</button>
              <?php } else if ($surat['tse_status'] == 1) { ?>
                <button type="submit" name="action" value="B" class="btn btn-danger px-4 me-2" id="cancel-btn">Batalkan</button>
              <?php } ?>
              <a href="<?= base_url('surat/eksternal') ?>" class="btn btn-secondary px-4">Kembali</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datepicker/datepicker-full.min.js"></script>
<script>
  $('#cancel-btn').click(function(event) {
    event.preventDefault();

    var form = $(this).closest('form');
    var url = form.attr('action');
    var actionValue = $(this).val();

    Swal.fire({
      title: 'Yakin membatalkan nomor surat?',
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
  var form = document.getElementById('form');
  var status = <?= json_encode($surat['tse_status']) ?>;
  if (status != 0) {
    var inputs = form.getElementsByTagName('input');
    for (var i = 0; i < inputs.length; i++) {
      inputs[i].readOnly = true; // Use readOnly property directly
    }

    var selects = form.getElementsByTagName('select');
    for (var i = 0; i < selects.length; i++) {
      selects[i].disabled = true; // Use readOnly property directly
    }
  }

  function validateNumericInput(input) {
    // Remove any non-numeric characters and the decimal point
    input.value = input.value.replace(/[^0-9]/g, '');
  }
</script>
<?= $this->endSection() ?>