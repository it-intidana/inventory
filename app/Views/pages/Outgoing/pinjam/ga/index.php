<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row mt-4">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">List Persetujuan Level 2</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="list_booking">
            <thead class="thead-light">
              <tr>
              <th>No</th>
                <th>Nama Peminjam</th>
                <th>Barang</th>
                <th>Barang Direquest</th>
                <th>Divisi</th>
                <th>Keperluan</th>
                <th>Jumlah</th>
                <th>Tanggal Request</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($peminjam as $item) {
                ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= $item['tpb_nama']; ?></td>
                  <td><?= $item['pc_jenis']; ?></td>
                  <td><?= $item['tb_name']; ?></td>
                  <td><?= $item['pc_descrip']; ?></td>
                  <td><?= $item['tpb_keperluan']; ?></td>
                  <td><?= $item['tpb_jumlah']; ?></td>                  
                  <td><?= date('d/m/Y', strtotime($item['tpb_start_date'])) ?></td>
                  <td>
                    <?php
                    $status = $item['tpb_status'];
                    $color = '';

                    switch ($status) {
                      case 'Menunggu':
                        $color = 'warning';
                        break;
                      case 'Disetujui Atasan':
                        $color = 'info';
                        break;
                      case 'Proses':
                        $color = 'primary';
                        break;
                    }
                    ?>
                    <span class="badge rounded-pill badge-soft-<?= $color ?>"><?= $status ?></span>
                  </td>
                  <td><a class="btn btn-sm btn-primary"
                      href="<?= base_url('pinjam/setuju/ga/form/' . $item['tpb_id']) ?>">Proses</a></td>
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