<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?= $this->include('pages/master/barang/masuk/pengembalian/filter') ?>
<div class="row">
<div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">List Laporan Pemakaian Barang</h4>        
      </div>      
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="list_booking">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>Nama Peminjam</th>
                <th>Divisi</th>
                <th>Barang Direquest</th>
                <th>Barang</th>
                <th>No Inventaris</th>
                <th>Nama Inventaris</th>
                <th>Tanggal Request</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($inventaris as $item) {
                ?>
                <tr class="text-center">
                  <td><?= $no++; ?></td>
                  <td><?= $item['tu_nama']; ?></td>
                  <td><?= $item['department_name']; ?></td>
                  <td><?= $item['tb_name']; ?></td>
                  <td><?= $item['tb_jenis']; ?></td>
                  <td><?= $item['tbi_noinv']; ?></td>
                  <td><?= $item['tbi_namainv']; ?></td>
                  <td><?= date('d/m/Y', strtotime($item['tbk_date'])) ?? "-" ?></td>
                  <td>
                    <?php
                    $status = $item['tbi_status'];
                    $color = '';

                    switch ($status) {                      
                        case 'Dipinjamkan':
                        $color = 'info';
                        break;
                        case 'Hilang':
                        $color = 'danger';
                        break;
                        case 'Musnah':
                        $color = 'danger';
                        break;
                    }
                    ?>
                    <span class="badge rounded-pill badge-soft-<?= $color ?>"><?= $status ?></span>
                  </td>
                  <td>                  
                    <a class="btn btn-sm btn-primary" href="<?= base_url('barang/masuk/pengembalian/' . $item['barang_id']) ?>">Pengembalian</a>                                      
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