<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title">Request <?= $title ?></h4>
    </div>
  </div>
</div>
<?= $this->include('layout/listErrors') ?>
<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Informasi Dokumen</h4>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-12 ">
            <div class="row">
              <div class="col-md-6">
                <h6><b>Nama Dokumen :</b> <?= $room['td_name'] ?></h6>
                <h6><b>Deskripsi Dokumen :</b> <?= $room['td_description'] ?></h6>
                <h6><b>Category Dokumen :</b> <?= $room['td_category'] ?></h6>
                <h6><b>Referensi Dokumen :</b> <?= $room['td_referensi'] ?></h6>
              </div>
              <div class="col-md-6">
                <h6><b>Dokumen dari Divisi :</b> <?= $room['td_descrip'] ?></h6>
                <h6><b>Dibuat oleh :</b> <?= $room['td_user'] ?></h6>                     
                <h6><b>Detail dokumen : </b><a class="text-warning" href="">Lihat</a></h6>
              </div>              
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>  
</div>
<div class="row">  
  <div class="col-lg-12">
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
                <th>Dari Divisi</th>
                <th>Keperluan</th>
                <th>Tanggal Request</th>
                <th>Tanggal Selesai</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($peminjams as $item) { ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= $item['tpd_nama']; ?></td>
                  <td><?= $item['pc_descrip']; ?></td>
                  <td><?= $item['tpd_keperluan']; ?></td>
                  <td><?= date('d/m/Y', strtotime($item['tpd_start_date'])) ?></td>
                  <td><?= !empty($item['tpd_actual_end']) ? date('d/m/Y', strtotime($item['tpd_actual_end'])) : '-' ?></td>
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
                    <span class="badge badge-soft-<?= $color ?>">
                      <?= $status ?>
                    </span>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
          <a href="<?= base_url('document/management-dokumen') ?>" class="btn btn-secondary px-4 text-end">Kembali</a>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Modal -->
<div class="modal fade" id="documentModal" tabindex="-1" aria-labelledby="documentModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="documentModalLabel">Detail Dokumen</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <!-- Isi File Dokumen Card -->
                  <div class="card">
                    <div class="card-header">
                      <h4 class="card-title">Isi File Dokumen</h4>
                    </div>
                    <div class="card-body">
                      <div class="row" id="documentList">
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
<script>
  function validateNumericInput(input) {
    // Remove any non-numeric characters and the decimal point
    input.value = input.value.replace(/[^0-9]/g, '');
  }
</script>
<script>
  const list_booking = new simpleDatatables.DataTable("#list_booking", {
    searchable: true,
    fixedWidth: true,
    sortable: false,
  })
</script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const linkDetail = document.querySelector('.text-warning');
    linkDetail.addEventListener('click', function (e) {
      e.preventDefault();
      fetch(`/get-documents/${<?= $room['tf_td_id'] ?>}`)
        .then(response => response.json())
        .then(data => {
          const documentList = document.getElementById('documentList');
          documentList.innerHTML = '';
          data.forEach((doc, index) => {
            const docName = document.createElement('h6');
            docName.innerHTML = `<b>Dokumen ${index + 1} :</b> <span>${doc.tf_filename}</span>`;
            documentList.appendChild(docName);
          });
        });
      var documentModal = new bootstrap.Modal(document.getElementById('documentModal'));
      documentModal.show();
    });
  });
</script>
<?= $this->endSection() ?>