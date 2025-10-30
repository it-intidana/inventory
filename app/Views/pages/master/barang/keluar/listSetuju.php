<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="page-title-box">
        <h4 class="page-title">
            Persetujuan <?= $title ?>
        </h4>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">List Barang</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table" id="list_booking">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                                <th>User Penerima</th>
                                <th>Keperluan</th>
                                <th>Data Entry</th>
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
                                    <td>
                                        <a class="text-warning text-decoration-underline lihat-detail"
                                            data-tbk-id="<?= $item['tbk_id']; ?>">Lihat</a>
                                    </td>
                                    <td><?= $item['tbk_keperluan']; ?></td>
                                    <td><?= $item['tu_nama'] . ' - ' ?><?= date('d/m/Y H:i:s', strtotime($item['tbk_created_at'])) ?>
                                    </td>
                                    <td>
                                        <?php
                                        $status = $item['tbk_status'];
                                        $color = '';

                                        switch ($status) {
                                            case 'Menunggu':
                                                $color = 'warning';
                                                break;
                                        }
                                        ?>
                                        <span class="badge rounded-pill badge-soft-<?= $color ?>"><?= $status ?></span>
                                    </td>
                                    <td class="row">
                                        <div class="d-flex">
                                            <a href="<?= base_url('barang/keluar/setuju/' . $item['tbk_id']) ?>"
                                                class="btn btn-primary btn-sm me-2">Proses</a>
                                            <a href="<?= base_url('barang/keluar/edit/' . $item['tbk_id']) ?>"
                                                class="btn btn-info btn-sm me-2">Edit</a>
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
<script>
    const list_booking = new simpleDatatables.DataTable("#list_booking", {
        searchable: true,
        fixedWidth: true,
        sortable: true
    })
</script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const linkDetails = document.querySelectorAll('.lihat-detail');

    linkDetails.forEach(link => {
      link.addEventListener('click', function (e) {
        e.preventDefault();
        const tbkId = this.getAttribute('data-tbk-id');

        fetch(`getUserInfoKeluar/${tbkId}`)
          .then(response => response.json())
          .then(data => {
            const documentList = document.getElementById('documentList');
            documentList.innerHTML = '';

            if (data.error) {
              documentList.innerHTML = `<p>${data.error}</p>`;
              return;
            }

            if (data.length === 0) {
              documentList.innerHTML = '<p>Tidak ada data user</p>';
              return;
            }

            const tableElement = document.createElement('table');
            tableElement.classList.add('table', 'table-striped', 'table-bordered');
            tableElement.innerHTML = `
      <thead>
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>Divisi</th>
        </tr>
      </thead>
      <tbody></tbody>
    `;
            const tbodyElement = tableElement.querySelector('tbody');
            data.forEach((user, index) => {
              const rowElement = document.createElement('tr');
              rowElement.innerHTML = `
        <td>${index + 1}</td>
        <td>${user.tu_nama}</td>
        <td>${user.department_name}</td>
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