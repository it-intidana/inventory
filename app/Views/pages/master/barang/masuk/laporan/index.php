<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?= $this->include('pages/master/barang/masuk/laporan/filter') ?>
<div class="row mt-3">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">List Laporan <?= $title ?></h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="datatable_1">
            <thead class="thead-light text-center">
              <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Harga Satuan</th>
                <th>Jumlah Harga</th>
                <th>No Memo</th>
                <th>Vendor</th>
                <th>No Inventaris</th>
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
                <tr class="text-center">
                  <td><?= $no++; ?></td>
                  <td><?= date('d/m/Y', strtotime($item['tbm_date'])) ?></td>
                  <td><?= $item['tb_name']; ?></td>
                  <td><?= $item['tbm_jumlahmasuk']; ?></td>
                  <td><?= number_format($item['tbm_satuan'], 0, ',', '.'); ?></td>
                  <td><?= number_format($item['tbm_jumlahharga'], 0, ',', '.'); ?></td>
                  <td><?= $item['tbm_noorder']; ?></td>
                  <td><?= $item['tbm_vendor']; ?></td>
                  <td>
                    <?php if ($item['tbm_jumlahharga'] >= 500000): ?>
                      <a class="text-warning text-decoration-underline lihat-detail"
                        data-tbm-id="<?= $item['tbm_id']; ?>">Lihat</a>
                    <?php else: ?>
                      -
                    <?php endif; ?>
                  </td>
                  <td><?= $item['tbm_user'] . ' - ' ?><?= date('d/m/Y H:i:s', strtotime($item['tbm_created_at'])) ?></td>
                  <td><?= $item['td_user_update'] . ' - ' ?><?= date('d/m/Y H:i:s', strtotime($item['tbm_updated_at'])) ?>
                  </td>
                  <td>
                    <?php
                    $status = $item['tbm_status'];
                    $color = ($status === 'Reject') ? 'danger' : 'success';
                    ?>
                    <span class="badge rounded-pill badge-soft-<?= $color ?>"><?= $status ?></span>
                  </td>
                  <td>
                    <a href="<?= base_url('barang/masuk/detailLaporan/' . $item['tbm_id']) ?>"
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
        <h5 class="modal-title" id="documentModalLabel">Detail Inventaris</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="card">
          <div class="card-header">
            <h4 class="card-title">Isi Data Inventaris</h4>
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
  function konfirmasiHapus(id) {
    Swal.fire({
      title: 'Apakah anda yakin?',
      text: "Data ini akan dihapus",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya'
    }).then((result) => {
      if (result.isConfirmed) {
        $('#formDelete' + id).submit();
      }
    });
  }
</script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const linkDetails = document.querySelectorAll('.lihat-detail');

    linkDetails.forEach(link => {
      link.addEventListener('click', function (e) {
        e.preventDefault();
        const tbmId = this.getAttribute('data-tbm-id');

        fetch(`/getBarangInv/${tbmId}`)
          .then(response => response.json())
          .then(data => {
            const documentList = document.getElementById('documentList');
            documentList.innerHTML = '';

            if (data.length === 0) {
              documentList.innerHTML = '<p>Tidak ada data no inventaris</p>';
              return;
            }

            const tableElement = document.createElement('table');
            tableElement.classList.add('table', 'table-striped', 'table-bordered');
            tableElement.innerHTML = `
            <thead>
              <tr>
                <th>No</th>
                <th>No Inventaris</th>
                <th>Nama Inventaris</th>
                <th>Kondisi</th>
                <th>No Seri</th>
              </tr>
            </thead>
            <tbody></tbody>
          `;
            const tbodyElement = tableElement.querySelector('tbody');
            data.forEach((doc, index) => {
              const rowElement = document.createElement('tr');
              rowElement.innerHTML = `
              <td>${index + 1}</td>
              <td>${doc.tbi_noinv}</td>
              <td>${doc.tbi_namainv}</td>
              <td>${doc.tbi_kondisi}</td>
              <td>${doc.tbi_noseri}</td>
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