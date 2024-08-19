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
                  <th>Vendor</th>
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
                  $edit_button = $tbi_noinv ? '<a href="' . base_url('barang/inventaris/edit/' . $item['tbi_id']) . '" class="btn btn-sm btn-primary">Edit</a>' : '';
                  $proses_link = !$tbi_noinv ? '<a href="' . base_url('barang/masuk/penomoran/' . $item['tbm_id']) . '" class="btn btn-primary btn-sm me-2">Proses</a>' : '';
                  $status_message = !$tbi_noinv ? '<span class="badge rounded-pill badge-soft-warning">Butuh Penomoran</span>' : '';
                  ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td>
                      <?= $tbi_noinv ?>
                      <?= $status_message ?>
                    </td>
                    <td><?= $item['tb_name'] ?? '-' ?></td>
                    <td><?= $item['tbm_vendor'] ?? '-' ?></td>
                    <td><?= $item['tbm_merek'] ?? '-' ?></td>
                    <td><?= $item['tbi_namainv'] ?? '-' ?></td>
                    <td><?= $item['tbi_kondisi'] ?? '-' ?></td>
                    <td><?= $item['tbi_noseri'] ?? '-' ?></td>
                    <td><?= $item['tbk_username'] ?? $item['tbi_user'] ?? '-' ?></td>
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
<script src="<?= base_url(''); ?>/assets/plugins/datepicker/datepicker-full.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
  $(function () {
    $(".datepicker").datepicker({
      dateFormat: "dd/mm/yy"
    });
  });
</script>
<script>
  $(document).ready(function () {
    $('.select2').select2({
      placeholder: '-Pilih-',
      allowClear: true
    });
  });
</script>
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