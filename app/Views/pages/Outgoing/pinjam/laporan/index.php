<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?= $this->include('pages/outgoing/pinjam/laporan/filter') ?>
<div class="row">
<div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">List Laporan Peminjaman Barang</h4>        
      </div>      
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="list_booking">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>Nama Peminjam</th>
                <th>Barang Direquest</th>
                <th>Jenis Barang</th>
                <th>Dari Divisi</th>                
                <th>Jumlah Request Barang</th>
                <th>Tanggal Request</th>
                <th>Last Activity</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($peminjam as $item) {
                ?>
                <tr class="text-center">
                  <td><?= $no++; ?></td>
                  <td><?= $item['tpb_nama']; ?></td>
                  <td><?= $item['tb_name']; ?></td>
                  <td><?= $item['tb_jenis']; ?></td>
                  <td><?= $item['pc_descrip']; ?></td>
                  <td><?= $item['tpb_jumlah']; ?></td>                  
                  <td><?= $item['tu_nama'] . ' - '  ?><?= date('d/m/Y', strtotime($item['tpb_start_date'])) ?></td>
                  <td><?= $item['user_update'] !== null ? $item['user_update'] : '-'; ?> -
                  <?=  date('d/m/Y', strtotime($item['tpb_updated_at'])) ?></td>
                  <td>
                    <?php
                    $status = $item['tpb_status'];
                    $color = '';

                    switch ($status) {                      
                        case 'Selesai':
                        $color = 'success';
                        break;
                        case 'Reject':
                          $color = 'danger';
                          break;
                          case 'Dibatalkan':
                            $color = 'danger';
                            break;
                    }
                    ?>
                    <span class="badge rounded-pill badge-soft-<?= $color ?>"><?= $status ?></span>
                  </td>
                  <td>                  
                    <a class="btn btn-sm btn-primary" href="<?= base_url('pinjam/detailLaporan/' . $item['tpb_id']) ?>">Detail</a>                                      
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