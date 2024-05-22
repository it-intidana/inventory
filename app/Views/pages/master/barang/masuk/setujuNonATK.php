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
                <h4 class="card-title">Informasi Request Pemasukan Barang</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 ">
                        <div class="row">
                            <div class="col-md-6">
                                <h6><b>Nama Barang :</b></h6>
                                <h6><b>Jumlah Masuk Barang :</b> </h6>
                                <h6><b>No Order  :</b> </h6>                                
                            </div>
                            <div class="col-md-6">                                                                                        
                                <h6><b>Tanggal Masuk Barang :</b></h6>                               
                                <h6><b>Note :</b></h6>   
                                <h6><b>Input Data Oleh :</b></h6>    
                                <h6><b>Detail Inventaris : </b><a class="text-warning" href="">Lihat</a></h6>
                                <div class="modal fade" id="documentModal" tabindex="-1"
                                    aria-labelledby="documentModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="documentModalLabel">Detail Inventaris</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <!-- Isi File Dokumen Card -->
                                                <div class="card">
                                                    <div class="card-header">
                                                        <h4 class="card-title">Data Inventaris</h4>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row" id="documentList">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>                            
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
                <a href="<?= base_url('barang/masuk/setuju') ?>" class="btn btn-secondary px-4">Kembali</a>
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
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const linkDetail = document.querySelector('.text-warning');
    linkDetail.addEventListener('click', function (e) {
      e.preventDefault();      
      var documentModal = new bootstrap.Modal(document.getElementById('documentModal'));
      documentModal.show();
    });
  });
</script>
<?= $this->endSection() ?>