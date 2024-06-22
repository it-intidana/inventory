<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?= $this->include('layout/listErrors') ?>
<div class="row mt-4">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Informasi Barang</h4>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-12 ">
            <div class="row">
              <div class="col-md-6">
                  <h6><b>Nama Barang :</b> <?= $room['tb_name'] ?></h6>
                  <h6><b>Jenis Barang :</b> <?= $room['tb_jenis'] ?></h6>
                <h6><b>Deskripsi Barang :</b> <?= $room['tb_desc'] ?></h6>
                <h6><b>Category Barang :</b> <?= $room['tb_category'] ?></h6>
              </div>
              <div class="col-md-6">
                <h6><b>Stok Barang Yang Tersisa :</b> <?= $room['tb_stok'] ?></h6>
                <h6><b>Minimum Stok :</b> <?= $room['tb_minstok'] ?></h6>               
                <h6><b>Data Di input Oleh :</b> <?= $room['tb_user'] ?></h6>
                <h6><b>Tanggal input :</b> <?= date('d/m/Y', strtotime($room['tb_created_at'])) ?></h6>                
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-12 text-end mb-3 mr-3">
        <a href="<?= base_url('barang/inventaris') ?>" class="btn btn-secondary px-4">Kembali</a>
      </div>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Data Inventaris Barang</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="history">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>No Inventaris</th>
                <th>Nama Inventaris</th>
                <th>Kondisi</th>
                <th>No Seri</th>
                <th>Peminjam</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody class="text-center">
              <?php
              $no = 1;
              foreach ($inventaris as $item) { ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['tbi_noinv'] ?></td>
                  <td><?= $item['tbi_namainv'] ?></td>
                  <td><?= $item['tbi_kondisi'] ?></td>
                  <td><?= $item['tbi_noseri'] ?></td>
                  <td><?= $item['tu_nama'] ?? '-' ?></td>
                  <td>
                    <a href="<?= base_url('barang/inventaris/edit/' . $item['tbi_id']) ?>" class="btn btn-sm btn-primary">Edit</a>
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
    const list_booking = new simpleDatatables.DataTable("#history", {
        searchable: true,
        fixedWidth: true,
        sortable: true
    })
</script>
<?= $this->endSection() ?>