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
                                <h6><b>Harga Satuan Barang :</b> Rp
                                    <?= number_format($room['tbm_satuan'], 0, ',', '.') ?> </h6>
                                <h6><b>Harga Jumlah Barang :</b> Rp
                                    <?= number_format($room['tbm_jumlahharga'], 0, ',', '.') ?> </h6>
                                <h6><b>Jumlah Masuk Barang :</b> <?= $room['tbm_jumlahmasuk'] ?> </h6>
                            </div>
                            <div class="col-md-6">
                                <h6><b>No Order :</b> <?= $room['tbm_noorder'] ?> </h6>
                                <h6><b>Tanggal Masuk Barang :</b><?= $room['tbm_date'] ?></h6>
                                <h6><b>Note :</b> <?= $room['tbm_keterangan'] ?></h6>
                                <h6><b>Input Data Oleh :</b> <?= $room['tbm_user'] ?></h6>
                                <?php if ($room['tb_jenis'] !== 'ATK'): ?>
                                    <h6><b>Detail Inventaris : </b><a class="text-warning" href="#">Lihat</a></h6>
                                <?php endif; ?>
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
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="card-title">Konfirmasi Pemasukan Inventaris</h4>
                    </div>
                </div>
            </div>
            <form action="<?= base_url('barang/masuk/setujui/' . $room['tbm_id']) ?>" class="mb-4" id="approval"
                method="POST">
                <?= csrf_field() ?>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea type="text" class="form-control" name="keterangan" rows="2" required></textarea>
                        </div>
                        <div class="col-sm-12 text-end">
                            <button type="submit" name="action" value="A"
                                class="btn btn-success px-4 me-2">Setujui</button>
                            <button type="submit" name="action" value="B" class="btn btn-danger px-4 me-2"
                                id="cancel-btn">Reject</button>
                            <a href="<?= base_url('barang/masuk/setuju') ?>" class="btn btn-secondary px-4">Kembali</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="col-lg-6">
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
                                    <td><?= $item['tlbm_username'] ?></td>
                                    <td><?= $item['tlbm_keterangan'] ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($item['tlbm_created_at'])) ?></td>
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
            fetch(`/getBarangInv/${<?= $room['tbm_id'] ?>}`)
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