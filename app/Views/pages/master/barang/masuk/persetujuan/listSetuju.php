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
                                <th>Harga Satuan</th>
                                <th>Jumlah Harga</th>
                                <th>No Memo</th>
                                <th>Vendor</th>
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
                                    <td><?= date('d/m/Y', strtotime($item['tbm_date'])) ?></td>
                                    <td><?= $item['tb_name']; ?></td>                                    
                                    <td><?= $item['tbm_jumlahmasuk']; ?></td>
                                    <td><?= number_format($item['tbm_satuan'], 0, ',', '.'); ?></td>
                                    <td><?= number_format($item['tbm_jumlahharga'], 0, ',', '.'); ?></td>
                                    <td><?= $item['tbm_noorder']; ?></td>
                                    <td><?= $item['tbm_vendor']; ?></td>
                                    <td><?= $item['tbm_user'] . ' - ' ?><?= date('d/m/Y H:i:s', strtotime($item['tbm_created_at'])) ?>                                    
                                    </td>
                                    <td>
                                        <?php
                                        $status = $item['tbm_status'];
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
                                            <a href="<?= base_url('barang/masuk/setuju/' . $item['tbm_id']) ?>"
                                                class="btn btn-primary btn-sm me-2 mt-3">Proses</a>
                                            <a href="<?= base_url('barang/masuk/edit/' . $item['tbm_id']) ?>"
                                                class="btn btn-info btn-sm me-2 mt-3">Edit</a>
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