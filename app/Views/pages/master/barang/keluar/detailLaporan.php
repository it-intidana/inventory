<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-sm-12">
        <div class="page-title-box">
            <h4 class="page-title"><?= $title ?></h4>
        </div>
    </div>
</div>
<?= $this->include('layout/listErrors') ?>
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Informasi Request Pemasukan Barang</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 ">
                        <div class="row">
                            <div class="col-md-6">
                                <h6><b>Nama Barang :</b> <?= $barang['tb_name'] ?></h6>
                                <h6><b>Jenis Barang :</b> <?= $barang['tb_jenis'] ?></h6>
                                <h6><b>Merek Barang :</b> <?= $room['tbk_merek'] ?></h6>
                                <h6><b>Jumlah Keluar Barang :</b> <?= $room['tbk_jumlahkeluar'] ?> </h6>
                            </div>
                            <div class="col-md-6">
                                <h6><b>Tanggal Keluar Barang :</b><?= $room['tbk_date'] ?></h6>
                                <h6><b>Keperluan Keluar :</b> <?= $room['tbk_keperluan'] ?></h6>
                                <h6><b>Input Data Oleh :</b> <?= $room['tbk_user'] ?></h6>
                                <h6><b>Detail Inventaris : </b><a class="text-warning" href="#">Lihat</a></h6>
                                <!-- Modal -->
                                <div class="modal fade" id="documentModal" tabindex="-1"
                                    aria-labelledby="documentModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="documentModalLabel">Detail Inventaris</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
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
            <div class="col-sm-12 text-end mb-3">
                <a href="<?= base_url('barang/keluar/laporan') ?>" class="btn btn-secondary px-4">Kembali</a>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">History User</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table" id="list_booking">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>User</th>
                                <th>Keterangan</th>
                                <th>Data Entry</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($histories as $item) { ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $item['tlbk_username'] ?></td>
                                    <td><?= $item['tlbk_keterangan'] ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($item['tlbk_created_at'])) ?></td>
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
<!-- <script>
  document.getElementById('konfirmasiHapus').addEventListener('click', function(event) {
    event.preventDefault();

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
        const form = document.createElement('form');
        form.method = 'post';
        form.action = ''; 

        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'action';
        input.value = 'B';

        form.appendChild(input);
        document.body.appendChild(form);
        form.submit();
      }
    });
  });
</script> -->
<script>
    function validateNumericInput(input) {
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
            fetch(`/getBarangInv/${<?= $room['tbk_id'] ?>}`)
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