<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?= $this->include('layout/listErrors') ?>
<div class="row">
    <div class="col-lg-12 mt-4">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Informasi Barang</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 ">
                        <div class="row">
                            <div class="col-md-6">
                                <h6><b>Nama Barang :</b> <?= $barang['tb_name'] ?></h6>
                                <h6><b>Kode Barang :</b> <?= $barang['tb_kode'] ?></h6>
                                <h6><b>Deskripsi Barang :</b> <?= $barang['tb_desc'] ?></h6>
                                <h6><b>Category Barang :</b> <?= $barang['tb_category'] ?></h6>
                            </div>
                            <div class="col-md-6">
                                <h6><b>Barang :</b> <?= $barang['tb_jenis'] ?></h6>
                                <h6><b>Stok Barang Yang Tersisa :</b> <?= $barang['tb_stok'] ?></h6>
                                <h6><b>Minimum Stok :</b> <?= $barang['tb_minstok'] ?></h6>
                                <h6><b>Data Di input Oleh :</b> <?= $barang['tb_user'] ?></h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <form action="<?= base_url('barang/inventaris/update/' . $room['tbi_id']) ?>" class="mb-4" method="POST"
        enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Edit Data Inventaris Barang</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-6 mt-4">
                            <div class="mb-3 row">
                                <label class="col-sm-3 col-form-label text-end">No inventaris</label>
                                <div class="col-sm-9">
                                    <input class="form-control" type="text" value="<?= $room['tbi_noinv'] ?>"
                                        name="nomor" required>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label class="col-sm-3 col-form-label text-end">Nama inventaris</label>
                                <div class="col-sm-9">
                                    <input class="form-control" type="text" value="<?= $room['tbi_namainv'] ?>"
                                        name="name" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 mt-4">
                            <div class="mb-3 row">
                                <label class="col-sm-3 col-form-label text-end">Kondisi</label>
                                <div class="col-sm-9">
                                    <select class="form-select" name="kondisi">
                                        <option value="Baru" <?= $room['tbi_kondisi'] == 'Baru' ? 'selected' : '' ?>>Baru
                                        </option>
                                        <option value="Bekas" <?= $room['tbi_kondisi'] == 'Bekas' ? 'selected' : '' ?>>
                                            Bekas
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label class="col-sm-3 col-form-label text-end">No Seri Inventaris</label>
                                <div class="col-sm-9">
                                    <input class="form-control" type="text" value="<?= $room['tbi_noseri'] ?>"
                                        name="seri" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 text-end">
                        <button type="submit" class="btn btn-primary px-4 me-2">Simpan</button>
                        <a href="javascript:history.back()" class="btn btn-secondary px-4">Kembali</a>
                    </div>
                </div>
            </div>
    </form>
</div>

<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<?= $this->endSection() ?>