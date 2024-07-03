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
                    <table class="table" id="datatable_1">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Barang</th>
                                <th>Jenis Barang</th>
                                <th>Jumlah Masuk Barang</th>
                                <th>Harga Satuan Barang</th>
                                <th>Jumlah Harga Barang</th>
                                <th>Tanggal Masuk</th>
                                <th>Data Entry</th>
                                <th>Status Barang</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($barang as $item) {
                                ?>
                                <tr class="text-center">
                                    <td><?= $no++; ?></td>
                                    <td><?= $item['tb_name']; ?></td>
                                    <td><?= $item['tb_jenis']; ?></td>
                                    <td><?= $item['tbm_jumlahmasuk']; ?></td>
                                    <td><?= number_format($item['tbm_satuan'], 0, ',', '.'); ?></td>
                                    <td><?= number_format($item['tbm_jumlahharga'], 0, ',', '.'); ?></td>
                                    <td><?= date('d/m/Y', strtotime($item['tbm_date'])) ?></td>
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
                                    <td>                                    
                                        <div class="dropdown d-inline-block">
                                            <a class="dropdown-toggle arrow-none" id="dLabel11" data-bs-toggle="dropdown"
                                                href="#" role="button" aria-haspopup="false" aria-expanded="false">
                                                <i class="las la-ellipsis-v font-16 text-muted"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dLabel11">
                                                <a class="dropdown-item"
                                                    href="<?= base_url('barang/masuk/setuju/' . $item['tbm_id']) ?>">Review</a>
                                                <a class="dropdown-item"
                                                    href="<?= base_url('barang/masuk/edit/' . $item['tbm_id']) ?>">Edit</a>
                                            </div>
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