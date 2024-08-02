<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?= $this->include('layout/listErrors') ?>
<div class="row mt-3">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Informasi Barang Masuk</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 ">
                        <div class="row">
                            <div class="col-md-6">
                                <h6><b>Nama Barang :</b> <?= $barang['tb_name'] ?></h6>
                                <h6><b>Kode Barang :</b> <?= $barang['tb_kode'] ?></h6>
                                <h6><b>Merek :</b> <?= $room['tbm_merek'] ?></h6>
                                <h6><b>Kantor :</b> <?= $room['pb_brnnm'] ?></h6>
                                <h6><b>Harga Satuan :</b> <?= number_format($room['tbm_satuan'], 0, ',', '.') ?>
                                </h6>
                                <h6><b>Harga Jumlah :</b>
                                    <?= number_format($room['tbm_jumlahharga'], 0, ',', '.') ?> </h6>                                
                            </div>
                            <div class="col-md-6">
                            <h6><b>Jumlah Masuk :</b> <?= $room['tbm_jumlahmasuk'] ?> </h6>
                                <h6><b>No Memo :</b> <?= $room['tbm_noorder'] ?> </h6>
                                <h6><b>Vendor :</b> <?= $room['tbm_vendor'] ?> </h6>
                                <h6><b>Tanggal Masuk :</b> <?= date('d/m/Y', strtotime($room['tbm_date'])) ?></h6>
                                <h6><b>Catatan :</b> <?= $room['tbm_keterangan'] ?></h6>
                                <h6><b>Proses :</b>
                                    <?= $room['tbm_user'] . ' - ' . date('d/m/Y H:i:s', strtotime($room['tbm_created_at'])) ?>
                                </h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <form action="<?= base_url('barang/masuk/penomoran/setuju/' . $room['tbm_id']) ?>" method="post"
        enctype="multipart/form-data">
        <div class="card mb-3" id="form">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="card-title">Input Data Inventaris</h4>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">No Inventaris</label>
                        <input class="form-control" type="text" name="noinv[]" id="noinv">
                        <small class="text-danger mt-2">* Notes :</small><small class="text-muted mt-2"> Jika tidak
                            diisi maka sistem akan generate nomor inventaris</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Inventaris</label>
                        <input class="form-control" type="text" name="namainv[]" id="namainv" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kondisi</label>
                        <select class="form-select" name="kondisi[]" id="kondisi" required>
                            <option selected disabled>-PILIH-</option>
                            <option value="Baru">Baru</option>
                            <option value="Bekas">Bekas</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">No Seri</label>
                        <input class="form-control" type="text" name="noseri[]" id="noseri">
                    </div>
                    <?php if ($shouldApplyToAll): ?>
                        <div class="col-md-12 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="apply_to_all" id="applyToAll" checked>
                                <label class="form-check-label" for="applyToAll">
                                    Terapkan untuk semua barang
                                </label>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div id="additionalForms"></div>

        <div class="col-sm-12 text-end">
            <button type="submit" class="btn btn-primary px-4 me-2">Simpan</button>
            <a href="<?= base_url('barang/inventaris') ?>" class="btn btn-secondary px-4">Kembali</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const shouldApplyToAll = <?= json_encode($shouldApplyToAll) ?>;
        const applyToAllCheckbox = document.getElementById('applyToAll');
        const additionalFormsContainer = document.getElementById('additionalForms');
        const jumlahMasuk = <?= $room['tbm_jumlahmasuk'] ?>;

        if (!shouldApplyToAll) {
            let formsHTML = '';
            for (let i = 1; i < jumlahMasuk; i++) {
                formsHTML += `
            <div class="card mb-3">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="card-title">Input Data Inventaris ${i + 1}</h4>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No Inventaris</label>
                            <input class="form-control" type="text" name="noinv[]">
                            <small class="text-danger mt-2">* Notes :</small><small class="text-muted mt-2"> Jika tidak diisi maka sistem akan generate nomor inventaris</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Inventaris</label>
                            <input class="form-control" type="text" name="namainv[]" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kondisi</label>
                            <select class="form-select" name="kondisi[]" required>
                                <option selected disabled>-PILIH-</option>
                                <option value="Baru">Baru</option>
                                <option value="Bekas">Bekas</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No Seri</label>
                            <input class="form-control" type="text" name="noseri[]">
                        </div>
                    </div>
                </div>
            </div>`;
            }
            additionalFormsContainer.innerHTML = formsHTML;
        } else {
            applyToAllCheckbox.addEventListener('change', function () {
                if (this.checked) {
                    additionalFormsContainer.innerHTML = '';
                } else {
                    let formsHTML = '';
                    for (let i = 1; i < jumlahMasuk; i++) {
                        formsHTML += `
                    <div class="card mb-3">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col">
                                    <h4 class="card-title">Input Data Inventaris ${i + 1}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">No Inventaris</label>
                                    <input class="form-control" type="text" name="noinv[]">
                                    <small class="text-danger mt-2">* Notes :</small><small class="text-muted mt-2"> Jika tidak diisi maka sistem akan generate nomor inventaris</small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Inventaris</label>
                                    <input class="form-control" type="text" name="namainv[]" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Kondisi</label>
                                    <select class="form-select" name="kondisi[]" required>
                                        <option selected disabled>-PILIH-</option>
                                        <option value="Baru">Baru</option>
                                        <option value="Bekas">Bekas</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">No Seri</label>
                                    <input class="form-control" type="text" name="noseri[]">
                                </div>
                            </div>
                        </div>
                    </div>`;
                    }
                    additionalFormsContainer.innerHTML = formsHTML;
                }
            });
        }
    });
</script>
<?= $this->endSection() ?>