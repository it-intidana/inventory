<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?= $this->include('layout/listErrors') ?>
<div class="row">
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
                                <h6><b>Nama Pengguna :</b> <?= $peminjam['tpb_nama'] ?></h6>
                                <h6><b>Barang Direquest :</b> <?= $barang['tb_name'] ?></h6>
                                <h6><b>Jenis Barang :</b> <?= $barang['tb_jenis'] ?></h6>
                                <h6><b>Jumlah Barang :</b> <?= $peminjam['tpb_jumlah'] ?></h6>                                
                            </div>
                            <div class="col-md-6">
                            <h6><b>Tanggal Request Barang :</b> <?= $peminjam['tpb_start_date'] ?></h6>
                                <?php if (!is_null($peminjam['tpb_end_date'])): ?>
                                    <h6><b>Tanggal Kembali Barang :</b> <?= $peminjam['tpb_end_date'] ?></h6>
                                <?php endif; ?>
                                <h6><b>Posisi :</b> <?= $peminjam['tpb_posisi'] ?></h6>
                                <?php if (!is_null($peminjam['tpb_nip'])): ?>
                                <h6><b>NIP :</b> <?= $peminjam['tpb_nip'] ?></h6>
                                <?php endif; ?>
                                <?php if (!is_null($peminjam['user_update'] & $peminjam['tpb_updated_at'])): ?>
                                <h6><b>Last Activity :</b> <?php if ($peminjam['user_update'] !== null && $peminjam['tpb_updated_at'] !== null): ?>
                      <?= $peminjam['user_update']; ?> - <?= date('d/m/Y', strtotime($peminjam['tpb_updated_at'])); ?>
                    <?php else: ?>
                      -
                    <?php endif; ?></h6>
                                <?php endif; ?>
                                <h6><b>Keperluan :</b> <?= $peminjam['tpb_keperluan'] ?></h6>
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
                        <h4 class="card-title">Konfirmasi Peminjaman Inventaris</h4>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <form action="<?= base_url('pinjam/setuju/kadiv/save/' . $peminjam['tpb_id']) ?>" class="mb-4"
                        method="POST">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea type="text" class="form-control" name="keterangan" rows="2" required></textarea>
                        </div>
                        <div class="col-sm-12 text-end">
                            <button type="submit" name="action" value="A"
                                class="btn btn-success px-4 me-2">Setujui</button>
                            <button type="submit" name="action" value="B" class="btn btn-danger px-4 me-2"
                                id="cancel-btn">Reject</button>
                            <a href="<?= base_url('pinjam/setuju') ?>" class="btn btn-secondary px-4">Kembali</a>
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