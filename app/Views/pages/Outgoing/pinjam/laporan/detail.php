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
        <form action="<?= base_url('') ?>" class="mb-4" method="POST">
          <?= csrf_field() ?>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Tanggal Peminjaman Barang</label>
              <input class="form-control" name="start_date" type="date" id="start_date" value="<?= date('Y-m-d') ?>" min="<?= date('Y-m-d') ?>" disabled>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Tanggal Kembali Barang</label>
              <input class="form-control" name="end_date" type="date" id="end_date" value="<?= date('Y-m-d') ?>" min="<?= date('Y-m-d') ?>" disabled>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Nama Peminjam</label>
              <input class="form-control" type="text" name="nama" value="<?= session()->get('user_name') ?>" disabled>
            </div>            
            <div class="col-md-6 mb-3">
              <label class="form-label">Posisi</label>
              <input class="form-control" type="text" name="posisi" disabled>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">NIP</label>
              <input class="form-control" type="text" name="nip" disabled>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">No Inventaris</label>
              <input class="form-control" type="text" name="no" disabled>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Nama Inventaris</label>
              <input class="form-control" type="text" name="inventaris" disabled>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Jumlah</label>
              <input class="form-control" type="text" name="jumlah" disabled>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Kondisi</label>
              <select class="form-select" name="kondisi" disabled>
                <option selected>Pilih Kondisi</option>              
                <option value="1">Baru</option>
                <option value="2">Bekas</option>
              </option>
              </select>                            
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">No Seri</label>
              <input class="form-control" type="number" name="seri" disabled>
            </div>
            <div class="col-md-12 mb-3">
              <label class="form-label">Keperluan</label>
              <textarea class="form-control" type="text" name="keperluan" rows="3" disabled></textarea>
            </div>
            <div class="col-sm-12 mt-2 text-end">
              <!-- <button type="submit" class="btn btn-primary px-4 me-2">Simpan</button> -->              
              <a href="<?= base_url('pinjam/laporan') ?>" class="btn btn-secondary px-4">Kembali</a>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>  
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">History User</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="list_booking">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>User</th>
                <th>Keterangan</th>
                <th>Data Entry</th>
              </tr>
            </thead>
            
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
<script>
  function validateNumericInput(input) {
    // Remove any non-numeric characters and the decimal point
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
<?= $this->endSection() ?>