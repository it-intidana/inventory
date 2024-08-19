<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?= $this->include('layout/listErrors') ?>
<div class="row mt-3">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Informasi Barang</h4>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-12 ">
            <div class="row">
              <div class="col-md-6">
                <h6><b>Nama Barang :</b> <?= $room['tb_name'] ?></h6>
                <h6><b>Deskripsi Barang :</b> <?= $room['tb_desc'] ?></h6>
                <h6><b>Category Barang :</b> <?= $room['tb_category'] ?></h6>
                <h6><b>Kode Barang :</b> <?= $room['tb_kode'] ?></h6>
                <h6><b>Barang :</b> <?= $room['tb_jenis'] ?></h6>
              </div>
              <div class="col-md-6">
                <h6><b>Stok Barang Yang Tersisa :</b> <?= $room['tb_stok'] ?></h6>
                <h6><b>Minimum Stok :</b> <?= $room['tb_minstok'] ?></h6>
                <h6><b>Data Di input Oleh :</b> <?= $room['tb_user'] ?></h6>
                <!-- Modal -->
                <div class="modal fade" id="documentModal" tabindex="-1" aria-labelledby="documentModalLabel"
                  aria-hidden="true">
                  <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="documentModalLabel">Detail Inventaris</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        <div class="card" id="documentList">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-sm-12 text-end mb-3 mr-3">
          <a href="<?= base_url('barang') ?>" class="btn btn-secondary px-4">Kembali</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php if ($showInventaris): ?>
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-header">
          <h4 class="card-title">Inventaris Barang</h4>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table" id="list_booking">
              <thead class="thead-light">
                <tr>
                  <th>No</th>
                  <th>No Inventaris</th>
                  <th>Nama Inventaris</th>
                  <th>Kondisi</th>
                  <th>No Seri</th>
                  <th>Status</th>
                  <th>Peminjam</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $no = 1;
                foreach ($inventaris as $item) { ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td><a href="#" class="text-warning text-decoration-underline"
                        data-id="<?= $item['tbi_id'] ?>"><?= $item['tbi_noinv'] ?></a></td>
                    <td><?= $item['tbi_namainv'] ?></td>
                    <td><?= $item['tbi_kondisi'] ?></td>
                    <td><?= $item['tbi_noseri'] ?></td>
                    <td><?= $item['tbi_status'] ?></td>
                    <td><?= $item['tbk_username'] ?? $item['tu_nama'] ?? "-" ?></td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php else: ?>
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-header">
          <h4 class="card-title">Laporan Pengambilan ATK</h4>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table" id="list_booking">
              <thead class="thead-light">
                <tr>
                  <th>No</th>
                  <th>User Request</th>
                  <th>Jumlah</th>
                  <th>Keperluan</th>
                  <th>User Approve</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $no = 1;
                foreach ($atk as $item) { ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $item['tpb_nama'] . " - " . date('d-m-Y H:i:s', strtotime($item['tpb_created_at'])) ?></td>
                    <td><?= $item['tpb_jumlah'] ?></td>
                    <td><?= $item['tpb_keperluan'] ?></td>
                    <td><?= $item['user_update'] . " - " . date('d-m-Y H:i:s', strtotime($item['tpb_updated_at'])) ?></td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>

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
  const history = new simpleDatatables.DataTable("#list_booking", {
    searchable: true,
    fixedWidth: true,
    sortable: false,
  })
</script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const linksDetail = document.querySelectorAll('.text-warning');
    linksDetail.forEach(link => {
      link.addEventListener('click', function (e) {
        e.preventDefault();
        const tbi_id = this.getAttribute('data-id');
        fetch(`/getLaporanInventaris/${tbi_id}`)
          .then(response => response.json())
          .then(data => {
            const documentList = document.getElementById('documentList');
            documentList.innerHTML = '';

            const cardElement = document.createElement('div');
            cardElement.classList.add('card', 'mb-3', 'border', 'shadow-none');
            cardElement.innerHTML = `
              <div class="card-header">
                <h4 class="card-title">Informasi Inventaris</h4>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6">
                    <h6><b>No. Inventaris :</b> ${data.inventaris.tbi_noinv}</h6>
                    <h6><b>Nama :</b> ${data.inventaris.tbi_namainv}</h6>
                  </div>
                  <div class="col-md-6">
                    <h6><b>Kondisi :</b> ${data.inventaris.tbi_kondisi}</h6>
                    <h6><b>No. Seri :</b> ${data.inventaris.tbi_noseri}</h6>
                  </div>
                </div>
              </div>
            `;
            const divTable = document.createElement('div');
            divTable.classList.add('card', 'mb-3', 'border', 'shadow-none');

            // Create card header
            const cardHeader = document.createElement('div');
            cardHeader.classList.add('card-header');
            cardHeader.innerHTML = `<h4 class="card-title">Riwayat Inventaris</h4>`;
            divTable.appendChild(cardHeader);

            // Create card body
            const cardBody = document.createElement('div');
            cardBody.classList.add('card-body');
            divTable.appendChild(cardBody);

            // Create table and append to card body
            const tableElement = document.createElement('table');
            tableElement.classList.add('table', 'table-bordered');
            tableElement.setAttribute('id', 'list_booking');
            cardBody.appendChild(tableElement);

            const theadElement = document.createElement('thead');
            theadElement.innerHTML = `
                <tr>
                    <th>No</th>
                    <th>Status</th>
                    <th>Proses</th>
                </tr>
            `;
            tableElement.appendChild(theadElement);

            const tbodyElement = document.createElement('tbody');
            tableElement.appendChild(tbodyElement);
            if (data.histories.length) {
              data.histories.forEach((history, index) => {
                const formattedDate = new Date(history.hi_created_at).toLocaleString('id-ID', {
                  day: '2-digit',
                  month: '2-digit',
                  year: 'numeric',
                  hour: '2-digit',
                  minute: '2-digit',
                  second: '2-digit',
                }).replace(/\D/g, ':').replace(/(\d+:\d+:\d+:\d+:\d+:\d+:\d+):(\d+):(\d+)/, '$1 $2:$3');
                const rowElement = document.createElement('tr');
                rowElement.innerHTML = `
                  <td>${index + 1}</td>
                  <td>${history.hi_keterangan}</td>
                  <td>${history.hi_username} - ${formattedDate}</td>
                `;
                tbodyElement.appendChild(rowElement);
              });
            } else {
              const rowElement = document.createElement('tr');
              rowElement.innerHTML = `
                <td colspan="3" class="text-center">Belum ada history</td>
              `;
              tbodyElement.appendChild(rowElement);
            }

            documentList.appendChild(cardElement);
            tableElement.appendChild(tbodyElement);
            documentList.appendChild(divTable);
          });
        var documentModal = new bootstrap.Modal(document.getElementById('documentModal'));
        documentModal.show();
      });
    });
  });
</script>

<?= $this->endSection() ?>