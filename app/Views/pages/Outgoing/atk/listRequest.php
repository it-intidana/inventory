<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row mt-4">
  <div class="align-self-center mb-3">
    <td><a class="btn btn-sm btn-primary" href="<?= base_url('atk/form') ?>">Tambah Permintaan</a></td>
  </div>
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">List Permintaan ATK</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="list_booking">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>Nama Peminta</th>
                <th>Barang Diminta</th>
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
                  <td><?= $item['tmb_nama']; ?></td>
                  <td><?= $item['tb_name']; ?></td>
                  <td><?= $item['pc_descrip']; ?></td>
                  <td><?= $item['tmb_keperluan']; ?></td>
                  <td><?= $item['tmb_jumlah']; ?></td>
                  <td><?= date('d/m/Y', strtotime($item['tmb_start_date'])) ?></td>
                  <td>
                    <?php
                    $status = $item['tmb_status'];
                    $color = '';

                    switch ($status) {
                      case 'Menunggu':
                        $color = 'warning';
                        break;
                      case 'Disetujui':
                        $color = 'info';
                        break;
                      case 'Proses':
                        $color = 'primary';
                        break;
                    }
                    ?>
                    <span class="badge rounded-pill badge-soft-<?= $color ?>"><?= $status ?></span>
                  </td>
                  <td>
                    <?php if ($item['tmb_progress'] == 0) { ?>
                      <a class="btn btn-sm btn-primary" href="<?= base_url('atk/edit/' . $item['tmb_id']) ?>">Edit</a>
                    <?php } ?>
                    <?php if ($item['tmb_progress'] == 1 && $item['tmb_active'] == 1) { ?>
                      <a class="btn btn-sm btn-primary" href="<?= base_url('atk/edit/' . $item['tmb_id']) ?>">Detail</a>
                    <?php } ?>
                    <?php if ($item['tmb_progress'] == 2 && $item['tmb_active'] == 1) { ?>
                      <a class="btn btn-sm btn-primary"
                        href="<?= base_url('atk/terima/form/' . $item['tmb_id']) ?>">Proses</a>
                    <?php } ?>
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