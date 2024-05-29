<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title">Managemen <?= $title ?></h4>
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
        <h4 class="card-title">Informasi Form Barang</h4>
      </div>
    </div>
  </div>
  <div class="card-body">
    <div class="row mb-3">
      <div class="col-md-4 mb-3">
      <label class="form-label">Nama Barang</label>
        <input class="form-control" type="text"  name="jumlah" readonly>
      </div>      
      <div class="col-md-4 mb-3">
        <label class="form-label">Stok Minimum Barang</label>
        <input class="form-control" type="number" name="ref" readonly>
      </div>                            
      <div class="col-md-4 mb-3">
        <label class="form-label">Stok Minimum Barang</label>
        <input class="form-control" type="number" name="ref" readonly>
      </div>                            
      <div class="col-md-4 mb-3">
        <label class="form-label">Stok Barang</label>
        <input class="form-control" type="number"  readonly>
      </div>                            
      <div class="col-md-4 mb-3">
        <label class="form-label">User Input Barang</label>
        <input class="form-control" name="nama_peminjam"  readonly>
      </div>                            
      <div class="col-md-4 mb-3">
        <label class="form-label">Deskripsi Barang</label>
        <textarea class="form-control" type="text" name="desc" rows="2" readonly></textarea>
      </div>
    </div>          
    <div class="col-sm-12 mt-2 text-end ">
        <div class="col-sm-12 text-end">
        <a href="<?= base_url('barang/laporan') ?>" class="btn btn-secondary px-4">Kembali</a>
    </div>
    </div>
  </div>  
</div>
  </div>  
</div>
<div class="row">  
  <div class="col-lg-12">
  <div class="card">
          <div class="card-header">
            <h4 class="card-title">History Barang</h4>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table" id="history">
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