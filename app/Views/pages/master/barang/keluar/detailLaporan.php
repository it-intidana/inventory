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
                                <h6><b>Jumlah Keluar Barang :</b> <?= $room['tbk_jumlahkeluar'] ?> </h6>
                            </div>
                            <div class="col-md-6">                                
                                <?php
                                $status = $room['tbk_status'];
                                $color = '';

                                switch ($status) {
                                    case 'Ditolak':
                                        $color = 'danger';
                                        break;
                                    default:
                                        $color = 'success';
                                }
                                ?>
                                <h6><b>Status Laporan : </b> <span class="badge rounded badge-soft-<?= $color ?>">
                                        <?= $status ?></span></h6>
                                <h6><b>Tanggal Keluar Barang :</b><?= $room['tbk_date'] ?></h6>
                                <?php if ($barang['tb_jenis'] === 'JB1'): ?>
                                    <h6><b>User Penerima: </b> <?= $tbk_penerima ?></h6>
                                <?php endif; ?>
                                <?php if ($barang['tb_jenis'] === 'JB2'): ?>
                                    <h6><b>Tanggal Janji Pengembalian Barang :</b><?= $room['tbk_selesai'] ?></h6>
                                    <h6><b>Detail Inventaris : </b><a class="text-warning" href="">Lihat</a></h6>
                                <?php endif; ?>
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
                                                                    <th>Pemakai</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php if (!empty($inventaris)): ?>
                                                                    <?php $no = 1;
                                                                    foreach ($inventaris as $index => $item): ?>
                                                                        <tr>
                                                                            <td><?= $no++; ?></td>
                                                                            <td><?= $item['tbi_namainv'] ?></td>
                                                                            <td><?= $item['tbi_noinv'] ?></td>
                                                                            <td><?= $item['tbi_kondisi'] ?></td>
                                                                            <td><?= $item['tbi_noseri'] ?></td>
                                                                            <td>
                                                                                <?php if (isset($user[$index])): ?>
                                                                                    <?= $user[$index]['tu_nama']; ?>
                                                                                <?php else: ?>
                                                                                    Tidak ada pengguna
                                                                                <?php endif; ?>
                                                                            </td>
                                                                        </tr>
                                                                    <?php endforeach; ?>
                                                                <?php else: ?>
                                                                    <tr>
                                                                        <td colspan="6" class="text-center">Tidak ada data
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
                                <h6><b>Keperluan Keluar :</b> <?= $room['tbk_keperluan'] ?></h6>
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
                                <th>Status</th>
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
                                    <td><?= $item['tlbk_status'] ?></td>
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
            var documentModal = new bootstrap.Modal(document.getElementById('documentModal'));
            documentModal.show();
        });
    });
</script>
<?= $this->endSection() ?>