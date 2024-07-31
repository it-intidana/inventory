<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row mt-3">
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Penomoran Invetaris</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table" id="datatable_1">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                                <th>Harga Satuan</th>
                                <th>Jumlah Harga</th>
                                <th>No Memo</th>
                                <th>Vendor</th>
                                <th>Data Entry</th>                                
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
                                    <td><?= date('d/m/Y', strtotime($item['tbm_date'])) ?></td>
                                    <td><?= $item['tb_name']; ?></td>                                    
                                    <td><?= $item['tbm_jumlahmasuk']; ?></td>
                                    <td><?= number_format($item['tbm_satuan'], 0, ',', '.'); ?></td>
                                    <td><?= number_format($item['tbm_jumlahharga'], 0, ',', '.'); ?></td>
                                    <td><?= $item['tbm_noorder']; ?></td>
                                    <td><?= $item['tbm_vendor']; ?></td>
                                    <td><?= $item['tbm_user'] . ' - ' ?><?= date('d/m/Y H:i:s', strtotime($item['tbm_created_at'])) ?></td>                                                                    
                                    <td class="row">
                                        <div class="d-flex justify-content-between">
                                            <a href="<?= base_url('barang/masuk/penomoran/' . $item['tbm_id']) ?>"
                                                class="btn btn-primary btn-sm me-2">Proses</a>
                                        </div>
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
            <tbody>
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