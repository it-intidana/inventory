<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row mt-3">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Laporan Pengembalian Barang</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="list_booking">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>Barang</th>
                <th>No Inventaris</th>
                <th>Nama Inventaris</th>
                <th>User Peminjam</th>
                <th>Divisi</th>
                <th>User Approve</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($history as $item) {
                ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= $item['tb_name']; ?></td>
                  <td><?= $item['tbi_noinv']; ?></td>
                  <td><?= $item['tbi_namainv']; ?></td>
                  <td>
                    <?= !empty($item['username']) ? $item['username'] : $item['hp_username']; ?>
                    - <?= date('d/m/Y', strtotime($item['hp_start_date'])) ?? "-" ?>
                  </td>
                  <td><?= $item['pc_descrip']; ?></td>
                  <td><?= $item['tu_nama']; ?> - <?= date('d/m/Y', strtotime($item['hp_created_at'])) ?? "-" ?></td>
                  <td>
                    <a class="btn btn-sm btn-primary"
                      href="<?= base_url('pengembalian/detail/' . $item['hp_id']) ?>">Detail</a>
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
<script>
  const list_booking = new simpleDatatables.DataTable("#list_booking", {
    searchable: true,
    fixedWidth: true,
    sortable: true
  })
</script>
<?= $this->endSection() ?>