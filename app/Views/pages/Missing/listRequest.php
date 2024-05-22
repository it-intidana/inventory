<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="page-title-box">
    <h4 class="page-title">
      <?= $title ?>
    </h4>
  </div>
</div>
<div class="row">
  <div class="col-lg-12">
    <div class="d-flex justify-content-between mb-3">
      <div class="align-self-center">
        <a class="btn btn-md btn-primary" href="<?= base_url('hilang/detail') ?>">Detail</a>
      </div>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">List Request Hilang</h4>        
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="list_booking">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>Nama Penghilang</th>
                <th>Dari Divisi</th>
                <th>No Memo</th>
                <th>No Inventaris</th>
                <th>Nama Inventaris</th>
                <th>Opsi Tanggung Jawab</th>
                <th>Tanggal Kehilangan</th>
                <th>Tanggal Pembuatan</th>
                <th>Status</th>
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