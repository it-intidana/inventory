<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?= $this->include('pages/outgoing/pinjam/laporan/filter') ?>
<div class="row">
<div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Laporan Peminjaman Barang</h4>        
      </div>      
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="list_booking">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>User Penerima</th>
                <th>Barang</th>
                <th>Barang Diminta</th>
                <th>Divisi</th>
                <th>Keperluan</th>
                <th>Jumlah</th>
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
                  <td><?= $item['tpb_nama']; ?> - <?= date('d/m/Y', strtotime($item['tpb_start_date'])) ?></td>
                  <td><?= $item['pc_jenis']; ?></td>
                  <td><?= $item['tb_name']; ?></td>
                  <td><?= $item['pc_descrip']; ?></td>
                  <td><?= $item['tpb_keperluan']; ?></td>
                  <td><?= $item['tpb_jumlah']; ?></td>                                    
                  <td>
                    <?php
                    $status = $item['tpb_status'];
                    $color = '';

                    switch ($status) {                      
                        case 'Selesai':
                        $color = 'success';
                        break;
                        case 'Ditolak':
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
<script src="<?= base_url(''); ?>/assets/pages/datatable.init.js"></script>
<script src="<?= base_url(''); ?>/assets/plugins/datepicker/datepicker-full.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
  $(function() {
    $(".datepicker").datepicker({
      dateFormat: "dd/mm/yy"
    });
  });
</script>
<script>
  const list_booking = new simpleDatatables.DataTable("#list_booking", {
    searchable: true,
    fixedWidth: true,
    sortable: true
  })
</script>
<script>
  $(document).ready(function () {
    $('.select2').select2({
      placeholder: '-Pilih-',
      allowClear: true
    });
  });
</script>
<?= $this->endSection() ?>