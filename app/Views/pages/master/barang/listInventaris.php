<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="page-title-box">
    <h4 class="page-title"><?= $title ?></h4>
  </div>
</div>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">List <?= $title ?></h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="datatable_1">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Jenis Barang</th>
                <th>Category Barang</th>                                
                <th>Jumlah Stok</th>
                <th>Min Stok</th>
                <th>Deskripsi Barang</th>            
                <th>Aksi</th>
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
                  <td><?= $item['tb_stok'] !== null ? $item['tb_stok'] : '-'; ?>
                  </td>
                  <td><?= $item['tb_minstok'] !== null ? $item['tb_minstok'] : '-'; ?></td>
                  <td><?= $item['tb_desc']; ?></td>                  
                  <td>
                  <a href="<?= base_url('barang/inventaris/list/' . $item['tb_id']) ?>"
                  class="btn btn-sm btn-primary">Detail</a>
                  </td>                  
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
<script src="<?= base_url(''); ?>/assets/pages/datatable.init.js"></script>
<script>
    const list_booking = new simpleDatatables.DataTable("#datatable_1", {
        searchable: true,
        fixedWidth: true,
        sortable: true
    })
</script>
<?= $this->endSection() ?>