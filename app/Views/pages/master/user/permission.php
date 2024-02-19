<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="page-title-box">
    <h4 class="page-title"><?= $title ?></h4>
  </div>
</div>
<div class="row">
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">List <?= $title ?></h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="datatable_1">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Divisi</th>
                <th>Level</th>                
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
    <?php $no = 1;
    foreach ($users as $item) { ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $item['tu_nama'] ?></td>
            <td><?= $item['pc_descrip'] ?></td>
            <td>
                <?php 
                $level_description = 0;
                foreach ($level as $l) {
                    if ($l['tu_id'] == $item['tu_id']) {
                        $level_description = $l['tu_level_description'];
                        break;
                    }
                }
                echo $level_description ? $level_description : '-';
                ?>
            </td>
            <td>
                <a href="<?= base_url('user/akses/' . $item['tu_id']) ?>" class="btn btn-sm btn-warning">Beri Akses Permission</a>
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
<script src="<?= base_url(''); ?>/assets/pages/datatable.init.js"></script>
<?= $this->endSection() ?>