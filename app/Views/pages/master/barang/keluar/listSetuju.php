<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="page-title-box">
        <h4 class="page-title">
            Persetujuan <?= $title ?>
        </h4>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">List Barang</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table" id="list_booking">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                                <th>Keperluan</th>
                                <th>Data Entry</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($barang as $item) {
                                ?>
                                <tr class="text-center">
                                    <td><?= $no++; ?></td>
                                    <td><?= date('d/m/Y', strtotime($item['tbk_date'])) ?></td>
                                    <td><?= $item['tb_name']; ?></td>
                                    <td><?= $item['tbk_jumlahkeluar']; ?></td>
                                    <td><?= $item['tbk_keperluan']; ?></td>
                                    <td><?= $item['tbk_user'] . ' - ' ?><?= date('d/m/Y H:i:s', strtotime($item['tbk_created_at'])) ?>
                                    </td>
                                    <td>
                                        <?php
                                        $status = $item['tbk_status'];
                                        $color = '';

                                        switch ($status) {
                                            case 'Menunggu':
                                                $color = 'warning';
                                                break;
                                        }
                                        ?>
                                        <span class="badge rounded-pill badge-soft-<?= $color ?>"><?= $status ?></span>
                                    </td>
                                    <td class="row">
                                        <div class="d-flex justify-content-between">
                                            <a href="<?= base_url('barang/keluar/setuju/' . $item['tbk_id']) ?>"
                                                class="btn btn-primary btn-sm me-2">Proses</a>
                                            <a href="<?= base_url('barang/keluar/edit/' . $item['tbk_id']) ?>"
                                                class="btn btn-info btn-sm me-2">Edit</a>
                                        </div>
                                    </td>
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
    const list_booking = new simpleDatatables.DataTable("#list_booking", {
        searchable: true,
        fixedWidth: true,
        sortable: true
    })
</script>
<?= $this->endSection() ?>