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
                <h4 class="card-title">Informasi Request Peminjaman</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 ">
                        <div class="row">
                            <div class="col-md-6">
                                <h6><b>Tanggal Peminjaman Barang :</b></h6>
                                <h6><b>Tanggal Kembali Barang :</b> </h6>
                                <h6><b>Barang Dipinjam :</b> </h6>
                                <h6><b>Nama Peminjam :</b></h6>
                            </div>
                            <div class="col-md-6">                               
                                <h6><b>Posisi :</b></h6>
                                <h6><b>NIP :</b></h6>                                
                                <h6><b>Jumlah :</b></h6>                               
                                <h6><b>Keperluan :</b></h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
          <div class="card">
            <div class="card-header">
              <div class="row align-items-center">
                <div class="col">
                  <h4 class="card-title">Input Data Inventaris</h4>
                </div>
              </div>
            </div>
            <div class="card-body">
              <div class="row">
              <div class="col-md-6 mb-3">
              <label class="form-label">No Inventaris</label>
              <input class="form-control" type="text" name="no">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Nama Inventaris</label>
              <input class="form-control" type="text" name="inventaris">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Kondisi</label>
              <select class="form-select" name="kondisi">
                <option selected>Pilih Kondisi</option>              
                <option value="1">Baru</option>
                <option value="2">Bekas</option>
              </option>
              </select>                            
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">No Seri</label>
              <input class="form-control" type="number" name="seri">
            </div>
              </div>
            </div>
          </div>
        </div>
    <div class="col-lg-6">
          <div class="card">
            <div class="card-header">
              <div class="row align-items-center">
                <div class="col">
                  <h4 class="card-title">Konfirmasi Peminjaman Inventaris</h4>
                </div>
              </div>
            </div>
            <div class="card-body">
              <div class="row">
            <div class="col-md-12 mb-3">
                <label class="form-label">Keterangan</label>
                <textarea type="text" class="form-control" name="keterangan" rows="2"></textarea>
              </div>
              <div class="col-sm-12 text-end">              
                <button type="submit" name="action" value="A" class="btn btn-success px-4 me-2">Setujui</button>
                <button type="submit" name="action" value="B" class="btn btn-danger px-4 me-2" id="cancel-btn">Reject</button>                            
              <a href="<?= base_url('pinjam/setuju/ga') ?>" class="btn btn-secondary px-4">Kembali</a>
            </div>
              </div>
            </div>
          </div>
        </div>
    <div class="col-lg-6">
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