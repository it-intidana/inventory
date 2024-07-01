<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?= $this->include('layout/listErrors') ?>
<div class="row mt-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Informasi Request Peminjaman</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 ">
                        <div class="row">
                            <div class="col-md-6">
                                <h6><b>Nama Barang :</b> <?= $barang['tb_name'] ?></h6>
                                <h6><b>Jenis Barang :</b> <?= $barang['tb_jenis'] ?></h6>
                            </div>
                            <div class="col-md-6">
                                <h6><b>Category Barang :</b> <?= $barang['tb_category'] ?></h6>
                                <h6><b>Deskripsi Barang :</b> <?= $barang['tb_desc'] ?></h6>
                                <?php if (!is_null($peminjam['user_update'] & $peminjam['tpb_updated_at'])): ?>
                                <h6><b>Last Activity :</b> <?= $peminjam['user_update'] !== null ? $peminjam['user_update'] : '-'; ?> -
                                <?=  date('d/m/Y', strtotime($peminjam['tpb_updated_at'])) ?></h6>
                                <?php endif; ?>
                                <?php if ($barang['tb_jenis'] == "NON - ATK") { ?>
                                <h6><b>Detail Inventaris : </b><a class="text-warning" href="">Lihat</a></h6>
                                <?php } ?>
                                <div class="modal fade" id="documentModal" tabindex="-1"
                                    aria-labelledby="documentModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="documentModalLabel">Detail Inventaris</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="card">
                                                <div class="card-header">
                                                    <h4 class="card-title">Data Inventaris</h4>
                                                </div>
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered">
                                                            <thead>
                                                                <tr>
                                                                    <th>Nomor</th>
                                                                    <th>Nama Inventaris</th>
                                                                    <th>No Inventaris</th>
                                                                    <th>Kondisi</th>
                                                                    <th>No Seri</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php if (!empty($inventaris)): ?>
                                                                    <?php $no = 1; foreach ($inventaris as $item): ?>
                                                                        <tr>
                                                                            <td class="text-center"><?= $no++; ?></td>
                                                                            <td><?= $item['tbi_namainv'] ?></td>
                                                                            <td><?= $item['tbi_noinv'] ?></td>
                                                                            <td><?= $item['tbi_kondisi'] ?></td>
                                                                            <td><?= $item['tbi_noseri'] ?></td>
                                                                        </tr>
                                                                    <?php endforeach; ?>
                                                                <?php else: ?>
                                                                    <tr>
                                                                        <td colspan="4" class="text-center">Tidak ada data
                                                                            inventaris yang ditemukan.</td>
                                                                    </tr>
                                                                <?php endif; ?>
                                                            </tbody>
                                                        </table>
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
                        <h4 class="card-title">Form Peminjaman Inventaris</h4>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form action="<?= base_url('pinjam/update/' . $peminjam['tpb_id']) ?>" class="mb-4" method="POST">
                    <?= csrf_field() ?>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Request Barang</label>
                            <input class="form-control" name="start_date" type="date" id="start_date"
                                value="<?= date('Y-m-d') ?>" min="<?= date('Y-m-d') ?>" disabled>
                        </div>
                        <?php if ($barang['tb_jenis'] == "NON - ATK") { ?>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Kembali Barang</label>
                                <input class="form-control" name="end_date" type="date" id="end_date"
                                    value="<?= date('Y-m-d') ?>" min="<?= date('Y-m-d') ?>" disabled>
                            </div>
                        <?php } ?>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Peminjam</label>
                            <input class="form-control" type="text" name="nama" value="<?= $peminjam['tpb_nama'] ?>"
                                disabled>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Posisi</label>
                            <input class="form-control" type="text" name="posisi" value="<?= $peminjam['tpb_posisi'] ?>"
                                disabled>
                        </div>
                        <?php if ($barang['tb_jenis'] == "NON - ATK") { ?>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">NIP</label>
                                <input class="form-control" type="text" name="nip" value="<?= $peminjam['tpb_nip'] ?>"
                                    disabled>
                            </div>
                        <?php } ?>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jumlah</label>
                            <input class="form-control" type="text" name="jumlah" value="<?= $peminjam['tpb_jumlah'] ?>"
                                disabled>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Keperluan</label>
                            <textarea class="form-control" type="text" name="keperluan" rows="3"
                                disabled><?= $peminjam['tpb_keperluan'] ?></textarea>
                        </div>
                        <div class="col-sm-12 mt-2 text-end">
                            <a href="<?= base_url('pinjam/list') ?>" class="btn btn-secondary px-4">Kembali</a>
                        </div>
                    </div>
                </form>
            </div>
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
                                    <td><?= $item['tlpb_username'] ?></td>
                                    <td><?= $item['tlpb_keterangan'] ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($item['tlpb_created_at'])) ?></td>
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
            var documentModal = new bootstrap.Modal(document.getElementById('documentModal'));
            documentModal.show();
        });
    });
</script>
<?= $this->endSection() ?>