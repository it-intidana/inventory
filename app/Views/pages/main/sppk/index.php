<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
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
      </div><!--end card-header-->
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="datatable_1">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>IBI ID</th>
                <th>Nama Debitur</th>
                <th>Cabang/Unit</th>
                <th>Nama AO</th>
                <th>Plafond</th>
                <th>Tanggal MAK</th>
                <th>Jenis Usaha</th>
                <th>Status</th>
                <th>Keterangan</th>
                <th>Diproses oleh</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($nasabah as $item) { ?>
                <tr>
                  <td>
                    <?= $no++ ?>
                  </td>
                  <td>
                    <?php if ($item['ti_progress_id'] == '2') { ?>
                      <?php if ($item['ti_status'] == 'R') { ?>
                        <a href="<?= base_url($route . '/detail/' . $item['ti_id'] . '/' . $item['ti_status']) ?>" class="text-warning text-decoration-underline">
                          <?= $item['ti_id'] . '/' . date("m/Y", strtotime($item['ti_update_dte'])) ?>
                        </a>
                      <?php  } else { ?>
                        <a href="<?= base_url($route . '/create/' . $item['ti_id']) ?>" class="text-warning text-decoration-underline">
                          <?= $item['ti_id'] . '/' . date("m/Y", strtotime($item['ti_update_dte'])) ?>
                        </a>
                      <?php } ?>
                    <?php  } else { ?>
                      <a href="<?= base_url($route . '/detail/' . $item['ti_id'] . '/' . $item['ti_status']) ?>" class="text-warning text-decoration-underline">
                        <?= $item['ti_id'] . '/' . date("m/Y", strtotime($item['ti_update_dte'])) ?>
                      </a>
                    <?php  } ?>
                  </td>
                  <td><?= $item['ti_nama_calon_debitur'] ?></td>
                  <td><?= $item['pb_brnnm'] ?></td>
                  <td><?= $item['ac_nama_ao'] ?></td>
                  <td><?= number_format($item['ti_plafond']) ?></td>
                  <td><?= date("d/m/Y", strtotime($item['ti_date'])) ?></td>
                  <td><?= $item['jns_usaha'] ?></td>
                  <td><?= $item['status_credit'] ?></td>
                  <td>
                    <?= $item['tp_keterangan'] ?>
                  </td>
                  <td>
                    <?= $item['tp_useridu'] == null ? $item['tp_useride'] :
                      $item['tp_useridu'] . ' - updated - ' . date('d/m/Y H:i:s', strtotime($item['tp_update_dtu'])) ?>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div> <!-- end col -->
</div>


<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
<script src="<?= base_url(''); ?>/assets/pages/datatable.init.js"></script>
<?= $this->endSection() ?>