<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?= $this->include('pages/booking/document/filter') ?>
<div class="row">
  <div class="page-title-box">
    <h4 class="page-title"><?= $title ?></h4>
  </div>
</div>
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
                <th>Nama Dokumen</th>                
                <th>Category Dokumen</th>
                <th>Deskripsi Dokumen</th>
                <th>No Referensi Dokumen</th>
                <th>Dari Divisi</th>                                
                <!-- <th>Status</th> -->
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($rooms as $item) {
                $action = 'Request'; // Assume the default action is 'Booking' unless changed                
                foreach ($used as $dipakai) {
                  if ($dipakai['td_id'] == $item['td_id']) {
                    $action = 'Check'; // If the room is in use, change the action to 'Check'
                    break; // No need to continue checking once the room is found to be in use
                  }
                }
              ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= $item['td_name']; ?></td>                  
                  <td><?= $item['td_category']; ?></td>
                  <td><?= $item['td_description']; ?></td>
                  <td><?= $item['td_referensi']; ?></td>                  
                  <td><?= $item['td_descrip']; ?></td>
                  <!-- <td>
                    <?php if ($action === 'Check') { ?>                      
                      <span class="badge rounded-pill badge-soft-danger">Dipakai</span>
                    <?php } else { ?>
                      <span class="badge rounded-pill badge-soft-success">Tersedia</span>
                    <?php } ?>
                  </td> -->
                  <td>
                    <a href="<?= base_url('document/request/' . $item['td_id']) ?>" class="btn btn-sm btn-primary"><?= $action ?></a>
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