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
                <h6><b>Jenis Barang :</b> <?= $room['tb_jenis'] ?></h6>
              </div>
              <div class="col-md-6">
                <h6><b>Stok Barang Yang Tersisa :</b> <?= $room['tb_stok'] ?></h6>
                <h6><b>Minimum Stok :</b> <?= $room['tb_minstok'] ?></h6>
                <?php if ($room['tb_jenis'] !== 'ATK'): ?>
                  <h6><b>Detail Inventaris : </b><a class="text-warning" href="#">Lihat</a></h6>
                <?php endif; ?>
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
<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">History Barang</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="history">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>User</th>
                <th>Keterangan</th>
                <th>Status</th>
                <th>Data Entry</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($histories as $item) { ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['tlb_username'] ?></td>
                  <td><?= $item['tlb_keterangan'] ?></td>
                  <td><?= $item['tlb_status'] ?></td>
                  <td><?= date('d/m/Y H:i:s', strtotime($item['tlb_created_at'])) ?></td>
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
        fetch(`/getBarang/${<?= $room['tb_id'] ?>}`)
            .then(response => response.json())
            .then(data => {
                const documentList = document.getElementById('documentList');
                documentList.innerHTML = '';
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
                            <th>Status Barang</th>
                            <th>User Peminjam</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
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
                        <td>${doc.tbi_status}</td>
                        <td>${doc.tu_nama ?? "-"}</td>
                    `;
                    tbodyElement.appendChild(rowElement);
                });
                documentList.appendChild(tableElement);
            });
        var documentModal = new bootstrap.Modal(document.getElementById('documentModal'));
        documentModal.show();
    });
});
</script>
<?= $this->endSection() ?>