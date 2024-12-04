<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row mt-3">
  <div class="align-self-center mb-3">
    <a class="btn btn-md btn-primary" href="<?= base_url('barang/keluar/create') ?>">Tambah Barang Keluar</a>
  </div>
</div>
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
                  <td><?= $item['tu_nama'] . ' - ' ?><?= date('d/m/Y H:i:s', strtotime($item['tbk_created_at'])) ?></td>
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
                    <div class="d-flex ">
                      <a href="<?= base_url('barang/keluar/edit/' . $item['tbk_id']) ?>"
                        class="btn btn-primary btn-sm me-2">
                        Edit
                      </a>
                      <form action="<?= base_url('barang/keluar/delete/' . $item['tbk_id']) ?>" method="POST"
                        id="formDelete<?= $item['tbk_id'] ?>" class="d-inline-block">
                        <?= csrf_field() ?>
                        <input type="hidden" name="_method" value="DELETE">
                      </form>
                      <button type="button" onclick="konfirmasiHapus(<?= $item['tbk_id'] ?>)" id="konfirmasiHapus"
                        class="btn btn-danger btn-sm me-2">
                        Delete
                      </button>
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
<script src="<?= base_url(''); ?>/assets/pages/datatable.init.js"></script>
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