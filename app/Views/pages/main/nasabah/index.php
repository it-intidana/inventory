<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="page-title-box">
    <h4 class="page-title"><?= $title ?></h4>
  </div>
</div>
<div class="row">
  <div class="col-lg-12">
    <div class="d-flex justify-content-between mb-3">
      <div class="align-self-center">
        <a class="btn btn-sm btn-primary" href="<?= base_url('nasabah/create') ?>">Form Pengajuan <?= $title ?></a>
      </div>
    </div>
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
                <th>Jenis Usaha</th>
                <th>Status</th>
                <th>Keterangan</th>
                <th>Last Process</th>
                <th>Last Updated</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($nasabah as $item) : ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td>
                    <?php if ($item['ti_progress_id'] == 1 || $item['ti_progress_id'] == 0) { ?>
                      <a href="<?= base_url('nasabah/edit/' . $item['ti_id']) ?>" class="text-warning text-decoration-underline">
                        <?= $item['ti_id'] . '/' . date("m/Y", strtotime($item['ti_update_dte'])) ?>
                      </a>
                    <?php  } else { ?>
                      <?= $item['ti_id'] . '/' . date("m/Y", strtotime($item['ti_update_dte'])) ?>
                    <?php  } ?>
                  </td>
                  <td><?= $item['ti_nama_calon_debitur'] ?></td>
                  <td><?= $item['pb_brnnm'] ?></td>
                  <td><?= $item['ac_nama_ao'] ?></td>
                  <td><?= number_format($item['ti_plafond']) ?></td>
                  <td><?= $item['jns_usaha'] ?></td>
                  <td><?= $item['status_credit'] ?></td>
                  <td><?= $item['ti_keterangan']?></td>
                  <td>
                    <?php $divisi = [
                      "", "Pengajuan IA", "MAK", "SPPK",
                      "PK Hari Ini", "Sudah PK Menunggu Cair"
                    ];

                    ?>

                    <?php if ($item['ti_progress_id'] == '1A') { ?>
                      Pengajuan IA Positif
                    <?php } else if ($item['ti_progress_id'] == '1B') { ?>
                      Dokumen Lengkap
                    <?php } else if ($item['ti_progress_id'] == '1S') { ?>
                      Slik
                    <?php  } else { ?>
                      <?= $divisi[$item['ti_progress_id']] ?>
                      <?php if ($item['ti_progress_id'] == '3') { ?>
                        <?php if ($item['tp_businesscd'] == 'S') { ?>
                          SME
                        <?php } else { ?>
                          KCU
                        <?php } ?>
                      <?php } ?>
                    <?php } ?>
                  </td>
                  <td><?= $item['tp_useridu'] == null ? $item['tp_useride'] : $item['tp_useridu'] . ' - updated - ' . date('d/m/Y H:i:s', strtotime($item['tp_update_dtu'])) ?></td>
                </tr>
              <?php endforeach; ?>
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