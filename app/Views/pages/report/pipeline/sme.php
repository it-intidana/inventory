<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">SPPK SME</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="sme">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>IBI ID</th>
                <th>Nama Debitur</th>
                <th>Cabang/Unit</th>
                <th>Nama AO</th>
                <th>Plafond</th>
                <th>Tanggal SPPK</th>
                <th>Jenis Usaha</th>
                <th>Status</th>
                <th>Rencana PK</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($sme as $item) { ?>
                <tr>
                  <td>
                    <?= $no++ ?>
                  </td>
                  <td>
                    <a href="<?= base_url('pipeline/detail/' . $item['ti_id']) ?>" class="text-warning text-decoration-underline">
                      <?= $item['ti_id'] . '/' . date("m/Y", strtotime($item['ti_update_dte'])) ?>
                    </a>
                  </td>
                  <td><?= $item['ti_nama_calon_debitur'] ?></td>
                  <td><?= $item['pb_brnnm'] ?></td>
                  <td><?= $item['ac_nama_ao'] ?></td>
                  <td><?= $item['ti_plan'] == "IA_P" ? "IA +" : $item['ti_plan']  ?></td>
                  <td><?= $item['ti_chg_iap'] == null ? '-' : date('d/m/Y', strtotime($item['ti_chg_iap'])) ?></td>
                  <td><?= number_format($item['ti_plafond']) ?></td>
                  <td><?= date("d/m/Y", strtotime($item['ti_date'])) ?></td>
                  <td><?= $item['jns_usaha'] ?></td>
                  <td><?= $item['status_credit'] ?></td>
                  <td>
                    <?= $item['ti_keterangan'] ?>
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