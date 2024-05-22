<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="page-title-box">
        <h4 class="page-title">
            Laporan <?= $title ?>
        </h4>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">List Barang ATK</h4>
            </div>
            <div class="card-body">    
            <div class="row">
                    <div class="col-lg-12">
                        <div class="d-flex justify-content-between mb-3">
                            <div class="align-self-center">
                                <a class="btn btn-md btn-primary" href="<?= base_url('barang/masuk/detailLaporan') ?>">Detail Laporan</a>
                            </div>
                        </div>
                    </div>
                </div>             
                <div class="table-responsive">
                    <table class="table" id="list_booking">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Barang</th>
                                <th>Category Barang</th>
                                <th>Stok & Min Stok Barang</th>
                                <th>Deskripsi Barang</th>
                                <th>Entry Barang</th>
                                <th>update Barang</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">List Barang NON - ATK</h4>
            </div>
            <div class="card-body">                
                <div class="table-responsive">
                    <table class="table" id="list_bookings">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Barang</th>
                                <th>Category Barang</th>
                                <th>Stok & Min Stok Barang</th>
                                <th>Deskripsi Barang</th>
                                <th>Entry Barang</th>
                                <th>update Barang</th>
                                <th>Aksi</th>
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
    const list_booking = new simpleDatatables.DataTable("#list_booking", {
        searchable: true,
        fixedWidth: true,
        sortable: true
    })
</script>
<?= $this->endSection() ?>