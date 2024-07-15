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
                <?php if ($room['tb_jenis'] !== 'ATK - ART'): ?>
                  <h6><b>Detail Inventaris : </b><a class="text-warning" href="#">Lihat</a></h6>
                <?php endif; ?>
                <h6><b>Data Di input Oleh :</b> <?= $room['tb_user'] ?></h6>
                <!-- Modal -->
                <div class="modal fade" id="documentModal" tabindex="-1" aria-labelledby="documentModalLabel"
                  aria-hidden="true">
                  <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="documentModalLabel">History Inventaris</h5>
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
                  <td><?= $item['tu_nama'] ?></td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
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
                <th>Status</th>
                <th>Keterangan</th>
                <th>Proses</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($histories as $item) { ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['tlb_status'] ?></td>
                  <td><?= $item['tlb_keterangan'] ?></td>
                  <td><?= $item['tlb_username'] ?> - <?= date('d/m/Y H:i:s', strtotime($item['tlb_created_at'])) ?></td>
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
  const history = new simpleDatatables.DataTable("#history", {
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

            const tableElement = document.createElement('table');
            tableElement.classList.add('table', 'table-striped', 'table-bordered');
            tableElement.setAttribute('id', 'list_booking');

            const theadElement = document.createElement('thead');
            theadElement.innerHTML = `
              <tr>
                <th>No Inventaris</th>
                <th>Nama Inventaris</th>
                <th>Kondisi</th>
                <th>No Seri</th>
              </tr>
              <tr>
                <td>${data.length > 0 ? data[0].tbi_noinv : 'N/A'}</td>
                <td>${data.length > 0 ? data[0].tbi_namainv : 'N/A'}</td>
                <td>${data.length > 0 ? data[0].tbi_kondisi : 'N/A'}</td>
                <td>${data.length > 0 ? data[0].tbi_noseri : 'N/A'}</td>
              </tr>
              <tr>
                <th colspan="4">Laporan Inventaris</th>
              </tr>
              <tr>
                <th>No</th>
                <th>Username</th>
                <th>Keterangan</th>
                <th>Tanggal</th>
              </tr>
            `;
            tableElement.appendChild(theadElement);

            const tbodyElement = document.createElement('tbody');

            if (data.length > 0 && data[0].tli_username && data[0].tli_keterangan && data[0].tli_created_at) {
              data.forEach((doc, index) => {
                const formattedDate = new Date(doc.tli_created_at).toLocaleDateString('id-ID', {
                  day: '2-digit',
                  month: '2-digit',
                  year: 'numeric',                  
                  hour: '2-digit',
                  minute: '2-digit',
                  second: '2-digit',
                });
                const rowElement = document.createElement('tr');
                rowElement.innerHTML = `
                  <td>${index + 1}</td>
                  <td>${doc.tli_username}</td>
                  <td>${doc.tli_keterangan}</td>
                  <td>${formattedDate}</td>
                `;
                tbodyElement.appendChild(rowElement);
              });
            } else {
              const rowElement = document.createElement('tr');
              rowElement.innerHTML = `
                <td colspan="4" class="text-center">Belum ada history</td>
              `;
              tbodyElement.appendChild(rowElement);
            }

            tableElement.appendChild(tbodyElement);
            documentList.appendChild(tableElement);
          });
        var documentModal = new bootstrap.Modal(document.getElementById('documentModal'));
        documentModal.show();
      });
    });
  });
</script>

<?= $this->endSection() ?>