<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?= $this->include('layout/listErrors') ?>
<div class="row mt-4">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header">
        <div class="row align-items-center">
          <div class="col">
            <h4 class="card-title">Form Peminjaman Inventaris</h4>
          </div>
        </div>
      </div>
      <div class="card-body">
        <form action="<?= base_url('pinjam/form/save') ?>" class="mb-4" method="POST">
          <?= csrf_field() ?>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Barang</label>
              <select class="form-select select2" name="barang" id="barangSelect" required>
                <option selected disabled>-PILIH-</option>
                <?php
                $jenisBarang = [];
                foreach ($category as $item) {
                  $jenisBarang[$item['tb_jenis']][] = $item;
                }
                foreach ($jenisBarang as $jenis => $items): ?>
                  <optgroup label="<?= $jenis ?>">
                    <?php foreach ($items as $item): ?>
                      <option value="<?= $item['tb_id'] ?>" data-jenis="<?= $item['tb_jenis'] ?>">
                        <?= $item['tb_name'] ?>
                      </option>
                    <?php endforeach; ?>
                  </optgroup>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Tanggal Request Barang</label>
              <input class="form-control" name="start_date" type="date" id="start_date" value="<?= date('Y-m-d') ?>"
                min="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="col-md-6 mb-3" id="tanggalPengembalianContainer">
              <label class="form-label">Tanggal Pengembalian Barang</label>
              <input class="form-control" name="end_date" type="date" id="end_date" min="<?= date('Y-m-d') ?>">
              <small class="text-danger mt-2">* Notes :</small><small class="text-muted mt-2"> Diisi jika untuk
                pemakaian jangka pendek</small>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Nama Peminjam</label>
              <input class="form-control" type="text" name="nama" value="<?= session()->get('user_name') ?>" required>
            </div>
            <div class="col-md-6 mb-3" id="nipContainer">
              <label class="form-label">NIP</label>
              <input class="form-control" type="text" name="nip" id="nip">
            </div>
            <div class="col-md-6 mb-3" id="jumlahReadonlyContainer">
              <label class="form-label">Jumlah</label>
              <input class="form-control" type="text" name="jumlah" id="jumlahReadonly" value="1" readonly>
              <input class="form-control" type="hidden" name="jumlahReadonly" id="jumlahReadonly" value="1">
            </div>
            <div class="col-md-6 mb-3" id="jumlahInputContainer">
              <label class="form-label">Jumlah</label>
              <input class="form-control" id="jumlahInput" type="number" name="jumlah" min="1" max="100" value="1">
            </div>
            <div class="col-md-12 mb-3">
              <label class="form-label">Keperluan</label>
              <textarea class="form-control" type="text" name="keperluan" rows="3" required></textarea>
            </div>
            <div class="col-sm-12 mt-2 text-end">
              <button type="submit" class="btn btn-primary px-4 me-2">Simpan</button>
              <a href="javascript:window.history.go(-1);" class="btn btn-secondary px-4">Kembali</a>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
  function validateNumericInput(input) {
    input.value = input.value.replace(/[^0-9]/g, '');
  }
</script>
<script>
  document.getElementById('jumlahInput').addEventListener('input', function (event) {
    const value = parseInt(event.target.value);
    if (value < 1) {
      event.target.value = 1;
    } else if (value > 100) {
      event.target.value = 100;
    }
  });
</script>
<script>
  $(document).ready(function () {
    $('.select2').select2({
      placeholder: '-Pilih-',
      allowClear: true
    });

    const barangSelect = $('#barangSelect');
    const tanggalPengembalianContainer = $('#tanggalPengembalianContainer');
    const nipContainer = $('#nipContainer');
    const jumlahReadonlyContainer = $('#jumlahReadonlyContainer');
    const jumlahInputContainer = $('#jumlahInputContainer');

    function handleBarangChange() {
      const selectedOption = barangSelect.find('option:selected');
      const tb_id = selectedOption.val();
      const jenis = selectedOption.data('jenis');

      if (!tb_id) {
        return;
      }

      $.ajax({
        url: `/checkHasInventory/${tb_id}`,
        method: 'GET',
        dataType: 'json',
        success: function (response) {
          const hasInventory = response.hasInventory;

          if (hasInventory) {            
            tanggalPengembalianContainer.show();
            nipContainer.show();
            jumlahReadonlyContainer.show();
            jumlahInputContainer.hide();
          } else {            
            tanggalPengembalianContainer.hide();
            nipContainer.hide();
            jumlahReadonlyContainer.hide();
            jumlahInputContainer.show();
          }
        },
        error: function () {
          console.error('Error checking inventory status');
        }
      });
    }

    handleBarangChange();
    barangSelect.on('change', handleBarangChange);
  });
</script>
<?= $this->endSection() ?>