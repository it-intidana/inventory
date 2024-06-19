<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row mt-4">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">List Barang</h4>
      </div>
      <div class="card-body">        
        <div class="table-responsive">
          <table class="table text-center" id="list_booking">
            <thead class="thead-light">
              <tr>
                <th class="text-center">No</th>
                <th class="text-center">Nama Barang</th>
                <th class="text-center">Jenis Barang</th>
                <th class="text-center">Category Barang</th>
                <th class="text-center">Deskripsi Barang</th>
                <th class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($barang as $item) {
                ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= $item['tb_name']; ?></td>
                  <td><?= $item['tb_jenis']; ?></td>
                  <td><?= $item['tb_category']; ?></td>
                  <td><?= $item['tb_desc']; ?></td>
                  <td><a class="btn btn-md btn-primary" href="<?= base_url('pinjam/form/' . $item['tb_id']) ?>">Request Peminjaman</a></td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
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