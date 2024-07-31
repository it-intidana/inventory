<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?= $this->include('pages/master/barang/filter') ?>
<div class="row mt-3">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-header">
          <h4 class="card-title">Data Inventaris</h4>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table" id="history">
              <thead class="thead-light">
                <tr>
                  <th>No</th>
                  <th>No Inventaris</th>
                  <th>Nama Barang</th>
                  <th>Merek</th>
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
                foreach ($barang as $item) {
                  $tbi_noinv = $item['tbi_noinv'] ?? null;
                  $tbi_noinv_class = $tbi_noinv ? 'text-warning text-decoration-underline' : '';
                  $edit_button = $tbi_noinv ? '<a href="' . base_url('barang/inventaris/edit/' . $item['tbi_id']) . '" class="btn btn-sm btn-primary">Edit</a>' : '';
                  $proses_link = !$tbi_noinv ? '<a href="' . base_url('barang/masuk/penomoran/' . $item['tbm_id']) . '" class="btn btn-primary btn-sm me-2">Proses</a>' : '';
                  ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td class="<?= $tbi_noinv_class ?>"><?= $tbi_noinv ?? '-' ?></td>
                    <td><?= $item['tb_name'] ?? '-' ?></td>
                    <td><?= $item['tbm_merek'] ?? '-' ?></td>
                    <td><?= $item['tbi_namainv'] ?? '-' ?></td>
                    <td><?= $item['tbi_kondisi'] ?? '-' ?></td>
                    <td><?= $item['tbi_noseri'] ?? '-' ?></td>
                    <td><?= $item['tu_nama'] ?? '-' ?></td>
                    <td>
                      <?= $proses_link ?>
                      <?= $edit_button ?>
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
<script>
  const history = new simpleDatatables.DataTable("#history", {
    searchable: true,
    fixedWidth: true,
    sortable: true
  })
</script>
<?= $this->endSection() ?>