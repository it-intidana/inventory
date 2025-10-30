<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?= $this->include('pages/master/barang/keluar/filter') ?>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">List <?= $title ?></h4>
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
                <th>Keperluan</th>
                <th>User Penerima</th>
                <th>User Entry</th>
                <th>User Approve</th>
                <th>Status</th>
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
                  <td><?= date('d/m/Y', strtotime($item['tbk_date'])) ?></td>
                  <td><?= $item['tb_name']; ?></td>
                  <td><?= $item['tbk_jumlahkeluar']; ?></td>
                  <td><?= $item['tbk_keperluan']; ?></td>
                  <td>
                    <a class="text-warning text-decoration-underline lihat-detail"
                      data-tbk-id="<?= $item['tbk_id']; ?>">Lihat</a>
                  </td>
                  <td><?= $item['tbk_user'] . ' - ' ?><?= date('d/m/Y H:i:s', strtotime($item['tbk_created_at'])) ?>
                  <td><?= $item['td_user_update'] . ' - ' ?><?= date('d/m/Y H:i:s', strtotime($item['tbk_updated_at'])) ?>
                  </td>
                  <td>
                    <?php
                    $status = $item['tbk_status'];
                    $color = '';

                    switch ($status) {
                      case 'Ditolak':
                        $color = 'danger';
                        break;
                      default:
                        $color = 'success';
                    }
                    ?>
                    <span class="badge rounded-pill badge-soft-<?= $color ?>"><?= $status ?></span>
                  </td>
                  <td>
                    <a href="<?= base_url('barang/keluar/detailLaporan/' . $item['tbk_id']) ?>"
                      class="btn btn-sm btn-primary">Detail</a>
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
<!-- Modal -->
<div class="modal fade" id="documentModal" tabindex="-1" aria-labelledby="documentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <!-- <h5 class="modal-title" id="documentModalLabel">Detail User</h5> -->
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="card">
          <div class="card-header">
            <h4 class="card-title">Detail User Penerima</h4>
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
  document.addEventListener("DOMContentLoaded", function () {
    const linkDetails = document.querySelectorAll('.lihat-detail');

    linkDetails.forEach(link => {
      link.addEventListener('click', function (e) {
        e.preventDefault();
        const tbkId = this.getAttribute('data-tbk-id');

        const fetchFallback = () => {
          fetch(`/getUserInfoKeluar/${tbkId}`)
            .then(response => response.json())
            .then(data => {
              const documentList = document.getElementById('documentList');
              documentList.innerHTML = '';

              if (data.length === 0) {
                documentList.innerHTML = '<p>Tidak ada data pengguna.</p>';
                return;
              }

              const tableElement = document.createElement('table');
              tableElement.classList.add('table', 'table-striped', 'table-bordered');
              tableElement.innerHTML = `
              <thead>
                <tr>
                  <th>No</th>
                  <th>Nama User</th>
                  <th>Divisi</th>
                </tr>
              </thead>
              <tbody></tbody>
            `;
              const tbodyElement = tableElement.querySelector('tbody');
              data.forEach((doc, index) => {
                const rowElement = document.createElement('tr');
                rowElement.innerHTML = `
                <td>${index + 1}</td>
                <td>${doc.tu_nama}</td>
                <td>${doc.department_name}</td>
              `;
                tbodyElement.appendChild(rowElement);
              });
              documentList.appendChild(tableElement);
            });
        };

        fetch(`/getUserKeluar/${tbkId}`)
          .then(response => response.json())
          .then(data => {
            const documentList = document.getElementById('documentList');
            documentList.innerHTML = '';

            if (data.length === 0) {
              fetchFallback();
              return;
            }

            const tableElement = document.createElement('table');
            tableElement.classList.add('table', 'table-striped', 'table-bordered');
            tableElement.innerHTML = `
            <thead>
              <tr>
                <th>No</th>
                <th>Nama User</th>
                <th>Divisi</th>
                <th>No Inventaris</th>
              </tr>
            </thead>
            <tbody></tbody>
          `;
            const tbodyElement = tableElement.querySelector('tbody');
            data.forEach((doc, index) => {
              const rowElement = document.createElement('tr');
              rowElement.innerHTML = `
              <td>${index + 1}</td>
              <td>${doc.tu_nama}</td>
              <td>${doc.department_name}</td>
              <td>${doc.tbi_noinv}</td>
            `;
              tbodyElement.appendChild(rowElement);
            });
            documentList.appendChild(tableElement);
          });

        const documentModal = new bootstrap.Modal(document.getElementById('documentModal'));
        documentModal.show();
      });
    });
  });
</script>
<?= $this->endSection() ?>