<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?= $this->include('layout/listErrors') ?>
<div class="row mt-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Informasi Peminjaman</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 ">
                        <div class="row">
                            <div class="col-md-6">
                                <h6><b>Nama Peminjam :</b> <?= $info['tbk_username'] ?? $info['tu_nama'] ?></h6>
                                <h6><b>Divisi :</b> <?= $info['department_name'] ?></h6>
                                <h6><b>Posisi :</b> <?= $info['level_name'] ?? "-" ?></h6>
                                <h6><b>Barang Dipinjam :</b> <?= $barang['tb_name'] ?></h6>
                                <h6><b>Barang :</b> <?= $barang['pc_jenis'] ?></h6>
                                <h6><b>Kategori :</b> <?= $barang['pc_category'] ?></h6>
                            </div>
                            <div class="col-md-6">
                            <h6><b>Nama Inventaris Barang :</b> <?= $info['tbi_namainv'] ?></h6>
                            <h6><b>No Inventaris Barang :</b> <?= $info['tbi_noinv'] ?></h6>
                            <h6><b>No Seri Barang :</b> <?= $info['tbi_noseri'] ?? "-" ?></h6>
                            <h6><b>Tanggal Request Barang :</b> <?= $info['tbk_date'] ?></h6>
                            <h6><b>Tanggal Request Barang :</b> <?= $info['tbk_selesai'] ?? "-" ?></h6>
                            <h6><b>Keperluan :</b> <?= $info['tbk_keperluan'] ?></h6>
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
                        <h4 class="card-title">Konfirmasi Pengembalian Inventaris</h4>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <form action="<?= base_url('barang/masuk/pengembalian/setuju/' . $inventaris['tbi_id']) ?>" class="mb-4"
                        method="POST" >
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea type="text" class="form-control" name="keterangan" rows="2" required></textarea>
                        </div>
                        <div class="col-sm-12 text-end">
                            <button type="submit" name="action" value="A"
                                class="btn btn-success px-4 me-2">Setujui</button>
                            <a href="<?= base_url('barang/masuk/pengembalian') ?>" class="btn btn-secondary px-4">Kembali</a>
                        </div>
                    </form>
                </div>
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
<?= $this->endSection() ?>