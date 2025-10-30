<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?= $this->include('layout/listErrors') ?>
<div class="row mt-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Informasi Permintaan ATK</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 ">
                        <div class="row">
                            <div class="col-md-6">
                                <h6><b>Nama Peminta :</b> <?= $peminjam['tmb_nama'] ?></h6>
                                <h6><b>Divisi :</b> <?= $peminjam['pc_descrip'] ?></h6>
                                <h6><b>Barang Diminta :</b> <?= $peminjam['tb_name'] ?></h6>
                                <h6><b>Barang :</b> <?= $peminjam['pc_jenis'] ?></h6>
                            </div>
                            <div class="col-md-6">
                                <h6><b>Kategori :</b> <?= $peminjam['pc_kategori'] ?></h6>
                                <h6><b>Jumlah Barang :</b> <?= $peminjam['tmb_jumlah'] ?></h6>
                                <h6><b>Tanggal Request Barang :</b> <?= $peminjam['tmb_start_date'] ?></h6>
                                <h6><b>Keperluan :</b> <?= $peminjam['tmb_keperluan'] ?></h6>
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
                        <h4 class="card-title">Konfirmasi Penerimaan Barang</h4>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form action="<?= base_url('atk/terima/form/save/' . $peminjam['tmb_id']) ?>" class="row mb-4"
                    method="POST">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea type="text" class="form-control" name="keterangan" rows="2" required></textarea>
                        </div>
                        <div class="col-sm-12 text-end">
                            <button type="submit" name="action" value="A"
                                class="btn btn-success px-4 me-2">Terima</button>
                            <!-- <button type="submit" name="action" value="B" class="btn btn-danger px-4 me-2"
                                id="cancel-btn">Tidak Sesuai</button> -->
                            <a href="<?= base_url('atk/list') ?>" class="btn btn-secondary px-4">Kembali</a>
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
                                    <td><?= $item['tlmb_username'] ?></td>
                                    <td><?= $item['tlmb_keterangan'] ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($item['tlmb_created_at'])) ?></td>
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