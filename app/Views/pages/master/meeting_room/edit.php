<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-sm-12">
        <div class="page-title-box">
            <h4 class="page-title">Tambah</h4>
        </div>
    </div>
</div>
<?= $this->include('layout/listErrors') ?>
<div class="row">
    <form action="<?= base_url('room/update/'.$room['tmr_id']) ?>" class="mb-4" method="POST">
        <?= csrf_field() ?>
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-6 mt-4">
                            <div class="mb-3 row">
                                <label class="col-sm-3 col-form-label text-end">Nama Ruangan</label>
                                <div class="col-sm-9">
                                    <input class="form-control" type="text" value="<?= $room['tmr_nama'] ?>" name="nama" required>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label class="col-sm-3 col-form-label text-end">Lantai</label>
                                <div class="col-sm-9">
                                    <input class="form-control" type="text" value="<?= $room['tmr_lantai'] ?>" name="lantai" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 mt-4">
                            <div class="mb-3 row">
                                <label class="col-sm-3 col-form-label text-end">Jumlah Seat</label>
                                <div class="col-sm-9">
                                    <input class="form-control" type="text" name="seat" value="<?= $room['tmr_seat'] ?>" required>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label class="col-sm-3 col-form-label text-end">Fasilitas</label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" rows="5" type="text" name="fasilitas"  required><?= $room['tmr_fasilitas'] ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 text-end">
                        <button type="submit" class="btn btn-primary px-4 me-2">Simpan</button>
                        <a href="<?= base_url('mobil') ?>" class="btn btn-de-secondary px-4">Kembali</a>
                    </div>
                </div>
            </div>
    </form>
</div>
<?= $this->endSection() ?>