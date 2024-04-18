<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="page-title-box">
    <h4 class="page-title">
      <?= $title ?>
    </h4>
  </div>
</div>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">List Peminjaman</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="list_booking">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>Nama Peminjam</th>
                <th>Nama Dokumen</th>
                <th>Category Dokumen</th>
                <th>Deskripsi Dokumen</th>
                <th>No Referensi Dokumen</th>
                <th>Dari Divisi</th>
                <th>Tanggal Request</th>
                <th>Tanggal Selesai</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($peminjams as $item) { ?>
                <tr>
                  <td>
                    <?= $no++; ?>
                  </td>
                  <td>
                    <?= $item['tpd_nama']; ?>
                  </td>
                  <td>
                    <?= $item['td_name']; ?>
                  </td>
                  <td>
                    <?= $item['td_category']; ?>
                  </td>
                  <td>
                    <?= $item['td_description']; ?>
                  </td>
                  <td>
                    <?= $item['td_referensi']; ?>
                  </td>
                  <td>
                    <?= $item['pc_descrip']; ?>
                  </td>
                  <td>
                    <?= date('d/m/Y', strtotime($item['tpd_start_date'])) ?>
                  </td>
                  <td>
                    <?= date('d/m/Y', strtotime($item['tpd_end_date'])) ?>
                  </td>
                  <td>
                    <?php
                    $status = $item['tpd_status'];
                    $color = '';

                    switch ($status) {
                      case 'Menunggu':
                        $color = 'warning';
                        break;
                      case 'Dipakai':
                        $color = 'danger';
                        break;
                      case 'Reject':
                        $color = 'info';
                        break;
                      case 'Dibatalkan':
                        $color = 'danger';
                        break;
                      default:
                        $color = 'success';
                    }
                    ?>
                    <span class="badge rounded-pill badge-soft-<?= $color ?>">
                      <?= $status ?>
                    </span>
                  </td>
                  <td>
                    <div class="dropdown d-inline-block">
                      <a class="dropdown-toggle arrow-none" id="dLabel11" data-bs-toggle="dropdown" href="#" role="button"
                        aria-haspopup="false" aria-expanded="false">
                        <i class="las la-ellipsis-v font-18 text-muted"></i>
                      </a>
                      <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dLabel11">
                        <?php if ($item['tpd_status'] == "Dipakai") { ?>
                          <?php
                          $tdId = $item['td_id'];
                          echo '<a class="dropdown-item" href="' . base_url('document/downloadZip/' . $tdId) . '">Download Files</a>';
                          ?>
                        <?php } ?>
                        <a class="dropdown-item" href="<?= base_url('document/detail/' . $item['tpd_id']) ?>">Detail</a>
                      </div>
                    </div>
                  </td>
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