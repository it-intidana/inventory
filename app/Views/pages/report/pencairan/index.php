<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="page-title-box">
    <h4 class="page-title"><?= $title ?></h4>
  </div>
</div>
<!-- Filter start  -->
<?= $this->include('pages/report/pencairan/filter') ?>
<!-- Filter end -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered" id="pencairan">
            <thead class="thead-light">
              <tr>
                <th rowspan="2" class="text-center">No</th>
                <th rowspan="2" class="text-center" id="unit">Unit</th>
                <th rowspan="2" class="text-center">Komitmen</th>
                <th rowspan="2" class="text-center">Pencairan</th>
                <th rowspan="2" class="text-center">NOA</th>
                <th rowspan="2" class="text-center">%</th>
                <th rowspan="2" class="text-center">FL</th>
                <th colspan="3" class="text-center">PK menunggu cair</th>
                <th colspan="3" class="text-center">PK</th>
                <th colspan="3" class="text-center">SPPK</th>
                <th colspan="2" class="text-center">MAK</th>
                <th colspan="2" class="text-center">Dokumen Lengkap</th>
                <th colspan="2" class="text-center">IA +</th>
                <th colspan="2" class="text-center">SLIK</th>
                <th colspan="2" class="text-center">IA</th>
              </tr>
              <tr>
                <th>Plafond</th>
                <th>Rekomendasi Plafond</th>
                <th>NOA</th>
                <th>Plafond</th>
                <th>Rekomendasi Plafond</th>
                <th>NOA</th>
                <th>Plafond</th>
                <th>Rekomendasi Plafond</th>
                <th>NOA</th>
                <th>Plafond</th>
                <th>NOA</th>
                <th>Plafond</th>
                <th>NOA</th>
                <th>Plafond</th>
                <th>NOA</th>
                <th>Plafond</th>
                <th>NOA</th>
                <th>Plafond</th>
                <th>NOA</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              $total_pb_target = 0;
              $total_fl = 0;
              $total_noa_ia = 0;
              $total_plafond_ia = 0;
              $total_noa_slik = 0;
              $total_plafond_slik = 0;
              $total_noa_iap = 0;
              $total_plafond_iap = 0;
              $total_noa_doc = 0;
              $total_plafond_doc = 0;
              $total_noa_mak = 0;
              $total_plafond_mak = 0;
              $total_noa_sppk = 0;
              $total_plafond_sppk = 0;
              $total_rek_plafond_sppk = 0;
              $total_noa_pk = 0;
              $total_plafond_pk = 0;
              $total_rek_plafond_pk = 0;
              $total_noa_pk_menunggu_cair = 0;
              $total_plafond_pk_menunggu_cair = 0;
              $total_rek_plafond_pk_menunggu_cair = 0;
              $total_noa_pk_cair = 0;
              $total_plafond_pk_cair = 0;
              $total_rek_plafond_pk_cair = 0;
              foreach ($pencairan as $item) {
                $total_pb_target += $item['pb_target'];
                $total_fl += $item['count_ao'];
                foreach ($item['nasabah'] as $nasabah) {
                  if ($nasabah['ti_progress_id'] == '1' && $nasabah['ti_plan'] == 'IA') {
                    $total_noa_ia++;
                    $total_plafond_ia += floatval($nasabah['ti_plafond']);
                  }
                  if ($nasabah['ti_progress_id'] == '1S') {
                    $total_noa_slik++;
                    $total_plafond_slik += floatval($nasabah['ti_plafond']);
                  }
                  if ($nasabah['ti_progress_id'] == '1A' && $nasabah['ti_plan'] == 'IA_P') {
                    $total_noa_iap++;
                    $total_plafond_iap += floatval($nasabah['ti_plafond']);
                  }
                  if ($nasabah['ti_progress_id'] == '1B') {
                    $total_noa_doc++;
                    $total_plafond_doc += floatval($nasabah['ti_plafond']);
                  }
                  if ($nasabah['ti_progress_id'] == '2') {
                    $total_noa_mak++;
                    $total_plafond_mak += floatval($nasabah['ti_plafond']);
                  }
                  if ($nasabah['ti_progress_id'] == '3') {
                    $total_noa_sppk++;
                    $total_plafond_sppk += floatval($nasabah['ti_plafond']);
                    $total_rek_plafond_sppk += floatval($nasabah['progress']['tp_plafond']);
                  }
                  if ($nasabah['ti_progress_id'] == '4') {
                    $total_noa_pk++;
                    $total_plafond_pk += floatval($nasabah['ti_plafond']);
                    $total_rek_plafond_pk += floatval($nasabah['progress']['tp_plafond']);
                  }
                  if ($nasabah['ti_progress_id'] == '5') {
                    $total_noa_pk_menunggu_cair++;
                    $total_plafond_pk_menunggu_cair += floatval($nasabah['ti_plafond']);
                    $total_rek_plafond_pk_menunggu_cair += floatval($nasabah['progress']['tp_plafond']);
                  }
                  if ($nasabah['ti_progress_id'] == '6') {
                    $total_noa_pk_cair++;
                    $total_plafond_pk_cair += floatval($nasabah['ti_plafond']);
                    $total_rek_plafond_pk_cair += floatval($nasabah['progress']['tp_plafond']);
                  }
                }
              ?>
                <?php
                $plafondIA = 0;
                $countIA = 0;
                $plafondSLIK = 0;
                $countSLIK = 0;
                $plafondIA_P = 0;
                $countIA_P = 0;
                $plafondDoc = 0;
                $countDoc = 0;
                $plafondMak = 0;
                $countMak = 0;
                $plafondMak = 0;
                $countMak = 0;
                $plafondSPPK = 0;
                $countSPPK = 0;
                $rekPlafondSPPK = 0;
                $plafondPK = 0;
                $countPK = 0;
                $rekPlafondPK = 0;
                $plafondPKMenungguCair = 0;
                $countPKMenungguCair = 0;
                $rekPlafondPKMenungguCair = 0;
                $plafond_pk_cair = 0;
                $count_pk_cair = 0;
                $rekPlafond_pk_cair = 0;
                foreach ($item['nasabah'] as $nasabah) {
                  if ($nasabah['ti_progress_id'] == '1' && $nasabah['ti_plan'] == 'IA') { // IA 
                    $plafondIA +=  $nasabah['ti_plafond'];
                    $countIA++;
                  }
                  if ($nasabah['ti_progress_id'] == '1S') { // IA 
                    $plafondSLIK +=  $nasabah['ti_plafond'];
                    $countSLIK++;
                  }
                  if ($nasabah['ti_progress_id'] == '1A' && $nasabah['ti_plan'] == 'IA_P') { // IA +
                    $plafondIA_P +=  $nasabah['ti_plafond'];
                    $countIA_P++;
                  }
                  if ($nasabah['ti_progress_id'] == '1B') { // Dokumen Lengkap
                    $plafondDoc +=  $nasabah['ti_plafond'];
                    $countDoc++;
                  }
                  if ($nasabah['ti_progress_id'] == '2') { // MAK
                    $plafondMak +=  $nasabah['ti_plafond'];
                    $countMak++;
                  }
                  if ($nasabah['ti_progress_id'] == '3') { // SPPK
                    $plafondSPPK +=  $nasabah['ti_plafond'];
                    $countSPPK++;
                    $rekPlafondSPPK += $nasabah['progress']['tp_plafond'];
                  }
                  if ($nasabah['ti_progress_id'] == '4') { // PK
                    $plafondPK +=  $nasabah['ti_plafond'];
                    $countPK++;
                    $rekPlafondPK += $nasabah['progress']['tp_plafond'];
                  }
                  if ($nasabah['ti_progress_id'] == '5') { // PK Menunggu Cair
                    $plafondPKMenungguCair +=  $nasabah['ti_plafond'];
                    $countPKMenungguCair++;
                    $rekPlafondPKMenungguCair +=  $nasabah['progress']['tp_plafond'];
                  }
                  if ($nasabah['ti_progress_id'] == '6') { // PK  Cair
                    $plafond_pk_cair +=  $nasabah['ti_plafond'];
                    $count_pk_cair++;
                    $rekPlafond_pk_cair +=  $nasabah['progress']['tp_plafond'];
                  }
                ?>
                <?php  } ?>
                <tr>
                  <td>
                    <?= $no++ ?>
                  </td>
                  <td>
                    <?= $item['pb_brncd'] . '-' . $item['pb_brnnm'] ?>
                  </td>
                  <td class="text-end">
                    <?= $item['pb_target'] == 0 ? '-' : number_format($item['pb_target'])  ?>
                  </td>
                  <?php if ($plafond_pk_cair >= $item['pb_target']) { ?>
                    <td class="text-end bg-success"><?= number_format($plafond_pk_cair) ?></td>
                  <?php } else { ?>
                    <td class="text-end bg-danger"><?= number_format($plafond_pk_cair) ?></td>
                  <?php } ?>
                  <td class="text-end"><?= $count_pk_cair ?></td>
                  <td class="text-end">-</td>
                  <td>
                    <?= $item['count_ao'] == 0 ? '-' : $item['count_ao']  ?>
                  </td>

                  <!-- End Nasabah (T_IBI) -->
                  <td class="text-end"><?= number_format($plafondPKMenungguCair) ?></td>
                  <td class="text-end"> <?= number_format($rekPlafondPKMenungguCair) ?></td>
                  <td class="text-end"> <?= $countPKMenungguCair ?></td>
                  <td class="text-end"> <?= number_format($plafondPK) ?></td>
                  <td class="text-end"> <?= number_format($rekPlafondPK)  ?></td>
                  <td class="text-end"> <?= $countPK ?></td>
                  <td class="text-end"><?= number_format($plafondSPPK) ?> </td>
                  <td class="text-end"> <?= number_format($rekPlafondSPPK)  ?></td>
                  <td class="text-end"> <?= $countSPPK ?></td>
                  <td class="text-end"><?= number_format($plafondMak); ?> </td>
                  <td class="text-end"><?= $countMak; ?></td>
                  <td class="text-end"><?= number_format($plafondDoc); ?> </td>
                  <td class="text-end"><?= $countDoc; ?></td>
                  <td class="text-end"><?= number_format($plafondIA_P); ?> </td>
                  <td class="text-end"><?= $countIA_P; ?></td>
                  <td class="text-end"><?= number_format($plafondSLIK); ?> </td>
                  <td class="text-end"><?= $countSLIK; ?></td>
                  <td class="text-end"><?= number_format($plafondIA); ?> </td>
                  <td class="text-end"><?= $countIA; ?></td>
                </tr>
              <?php } ?>
              <tr>
                <th colspan="2" class="text-center fw-bold">Total</th>
                <td class="text-end"><?= number_format($total_pb_target) ?></td>
                <?php if ($total_plafond_pk_cair >= $total_pb_target) { ?>
                  <td class="text-end bg-success"><?= number_format($total_plafond_pk_cair) ?></td>
                <?php } else { ?>
                  <td class="text-end bg-danger"><?= number_format($total_plafond_pk_cair) ?></td>
                <?php } ?>
                <td class="text-end"><?= $total_noa_pk_cair ?></td>
                <td class="text-end">-</td>
                <td class="text-end"><?= $total_fl ?></td>
                <td class="text-end"><?= number_format($total_plafond_pk_menunggu_cair) ?></td>
                <td class="text-end"><?= number_format($total_rek_plafond_pk_menunggu_cair) ?></td>
                <td class="text-end"><?= $total_noa_pk_menunggu_cair ?></td>
                <td class="text-end"><?= number_format($total_plafond_pk) ?></td>
                <td class="text-end"><?= number_format($total_rek_plafond_pk) ?></td>
                <td class="text-end"><?= $total_noa_pk ?></td>
                <td class="text-end"><?= number_format($total_plafond_sppk) ?></td>
                <td class="text-end"><?= number_format($total_rek_plafond_sppk) ?></td>
                <td class="text-end"><?= $total_noa_sppk ?></td>
                <td class="text-end"><?= number_format($total_plafond_mak);  ?></td>
                <td class="text-end"><?= $total_noa_mak ?></td>
                <td class="text-end"><?= number_format($total_plafond_doc);  ?></td>
                <td class="text-end"><?= $total_noa_doc ?></td>
                <td class="text-end"><?= number_format($total_plafond_iap) ?></td>
                <td class="text-end"><?= $total_noa_iap ?></td>
                <td class="text-end"><?= number_format($total_plafond_slik) ?></td>
                <td class="text-end"><?= $total_noa_slik ?></td>
                <td class="text-end"><?= number_format($total_plafond_ia) ?></td>
                <td class="text-end"><?= $total_noa_ia ?></td>
              </tr>
            </tbody>
          </table>

        </div>
      </div>
    </div>
  </div>
</div>
<style>
  #pencairan {
    table-layout: auto;
    width: 100%;
  }

  #pencairan td:nth-child(2) {
    position: sticky;
    left: 0;
    background-color: white;
    z-index: 1;
  }

  #pencairan th:nth-child(2) {
    position: sticky;
    left: 0;
    z-index: 1;
  }
</style>
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
<script src="<?= base_url(''); ?>/assets/pages/datatable.init.js"></script>
<script src="<?= base_url(''); ?>/assets/plugins/datepicker/datepicker-full.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
  $(function() {
    $("#start_date").datepicker({
      "dateFormat": "dd/mm/yy"
    });
  });
  $(function() {
    $("#end_date").datepicker({
      "dateFormat": "dd/mm/yy"
    });
  });
</script>

<?= $this->endSection() ?>