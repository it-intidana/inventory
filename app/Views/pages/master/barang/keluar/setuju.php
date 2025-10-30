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
                <h4 class="card-title">Informasi Request Pengeluaran Barang</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 ">
                        <div class="row">
                            <div class="col-md-6">
                                <h6><b>Nama Barang :</b> <?= $barang['tb_name'] ?> </h6>
                                <h6><b>Barang :</b> <?= $barang['pc_jenis'] ?> </h6>
                                <h6><b>Kategori :</b> <?= $barang['pc_category'] ?> </h6>
                                <h6><b>Stok Barang Tersisa :</b> <?= $barang['tb_stok'] ?> </h6>
                            </div>
                            <div class="col-md-6">
                                <h6><b>Jumlah Keluar :</b> <?= $room['tbk_jumlahkeluar'] ?> </h6>
                                <h6><b>Tanggal Keluar Barang :</b><?= $room['tbk_date'] ?></h6>
                                <?php if ($hasInventaris): ?>
                                    <h6><b>Tanggal Janji Pengembalian Barang :</b><?= $room['tbk_selesai'] ?></h6>
                                    <h6><b>Detail Inventaris : </b><a class="text-warning" href="#">Lihat</a></h6>
                                <?php endif; ?>
                                <?php if (!$hasInventaris): ?>
                                    <h6><b>User Penerima: </b> <?= $tbk_penerima ?></h6>
                                <?php endif; ?>
                                <h6><b>Keperluan Keluar : </b> <?= $room['tbk_keperluan'] ?></h6>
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
                        <h4 class="card-title">Konfirmasi Pengeluaran Inventaris</h4>
                    </div>
                </div>
            </div>
            <form action="<?= base_url('barang/keluar/setujui/' . $room['tbk_id']) ?>" class="mb-4" id="approval"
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
                                class="btn btn-success px-4 me-2">Setuju</button>
                            <button type="submit" name="action" value="B" class="btn btn-danger px-4 me-2"
                                id="konfirmasiHapus">Tolak</button>
                            <a href="<?= base_url('barang/keluar/setuju') ?>" class="btn btn-secondary px-4">Kembali</a>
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
            fetch(`/getbarangInvKeluar/${<?= $room['tbk_id'] ?>}`)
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
                            <th>User Penerima</th>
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
                        <td>${doc.tu_nama} - ${doc.pc_descrip}</td>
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