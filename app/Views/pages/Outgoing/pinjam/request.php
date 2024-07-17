<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?= $this->include('layout/listErrors') ?>
<div class="row mt-4">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Informasi Request Peminjaman</h4>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-12 ">
            <div class="row">
              <div class="col-md-6">
                <h6><b>Nama Barang :</b> <?= $room['tb_name'] ?></h6>
                <h6><b>Barang :</b> <?= $room['tb_jenis'] ?></h6>
              </div>
              <div class="col-md-6">
                <h6><b>Category Barang :</b> <?= $room['tb_category'] ?></h6>
                <h6><b>Deskripsi Barang :</b> <?= $room['tb_desc'] ?></h6>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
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
        <form action="<?= base_url('pinjam/form/save/' . $room['tb_id']) ?>" class="mb-4" method="POST">
          <?= csrf_field() ?>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Tanggal Request Barang</label>
              <input class="form-control" name="start_date" type="date" id="start_date" value="<?= date('Y-m-d') ?>"
                min="<?= date('Y-m-d') ?>" required>
            </div>
            <?php if ($room['tb_jenis'] == "NON - ATK") { ?>
              <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Pengembalian Barang</label>
                <input class="form-control" name="end_date" type="date" id="end_date" min="<?= date('Y-m-d') ?>">
                <small class="text-danger mt-2">* Notes :</small><small class="text-muted mt-2"> Diisi jika untuk pemakaian jangka pendek</small>
              </div>
            <?php } ?>
            <div class="col-md-6 mb-3">
              <label class="form-label">Nama Peminjam</label>
              <input class="form-control" type="text" name="nama" value="<?= session()->get('user_name') ?>" required>
            </div>            
            <?php if ($room['tb_jenis'] == "NON - ATK") { ?>
              <div class="col-md-6 mb-3">
                <label class="form-label">NIP</label>
                <input class="form-control" type="text" name="nip" id="nip">
              </div>
              <div class="col-md-6 mb-3">
              <label class="form-label">Jumlah</label>
              <input class="form-control" type="text" name="jumlah" value="1" readonly>
            </div>
            <?php } ?>
            <?php if ($room['tb_jenis'] == "ATK - ART") { ?>
            <div class="col-md-6 mb-3">
              <label class="form-label">Jumlah</label>
              <input class="form-control" id="jumlahInput" type="number" name="jumlah" min="1" max="100" required>
            </div>
            <?php } ?>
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
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
<script>
  function validateNumericInput(input) {
    input.value = input.value.replace(/[^0-9]/g, '');
  }
</script>
<script>
  const list_booking = new simpleDatatables.DataTable("#list_booking", {
    searchable: true,
    fixedWidth: true,
    sortable: false,
  })
</script>
<script>
  document.addEventListener("DOMContentLoaded", function() {
    var tbJenis = "<?= $room['tb_jenis'] ?>";
    var endDate = document.getElementById('end_date');
    var nip = document.getElementById('nip');

    if (tbJenis === "NON - ATK") {
      // endDate.setAttribute('required', 'required');
      nip.setAttribute('required', 'required');
    } else {
      // endDate.removeAttribute('required');
      nip.removeAttribute('required');
    }
  });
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
<?= $this->endSection() ?>