<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">
          History Nasabah : <?= $nasabah['ti_nama_calon_debitur'] ?> <br>
          Cabang : <?= $nasabah['pb_brnnm'] ?> <br>
          User Entry : <?= $nasabah['ti_useride'] ?>
        </h4>
      </div><!--end card-header-->
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="datatable_1">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>Flow Proses</th>
                <th>Plafond / Rekomendasi Plafond</th>
                <th>Dokumen Masuk</th>
                <th>Tanggal</th>
                <th>Keterangan</th>
                <th>Proses</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              $divisi = [
                "", "Pengajuan IA", "MAK", "SPPK",
                "PK Hari Ini", "Sudah PK Menunggu Cair", "PK Cair"
              ];
              foreach ($history as $item) { ?>
                <tr>
                  <td>
                    <?= $no++ ?>
                  </td>
                  <td>
                    <?php if ($item['tp_progress_id'] == '1A') { ?>
                      Pengajuan IA Positif
                    <?php } else if ($item['tp_progress_id'] == '1B') { ?>
                      Dokumen Lengkap
                    <?php } else if ($item['tp_progress_id'] == '1S') { ?>
                      Slik
                    <?php  } else { ?>
                      <?= $divisi[$item['tp_progress_id']] ?>
                      <?php if ($item['tp_progress_id'] == '3') { ?>
                        <?php if ($item['tp_businesscd'] == 'S') { ?>
                          SME
                        <?php } else { ?>
                          KCU
                        <?php } ?>
                      <?php } ?>
                    <?php } ?>
                  </td>
                  <td><?= number_format($item['tp_plafond']) == 0 ? number_format($item['ti_plafond']) : number_format($item['tp_plafond'])  ?></td>
                  <td>
                    <?= $item['tp_document_in'] == null ? '-' : date("d/m/Y", strtotime($item['tp_document_in'])) ?>
                  </td>
                  <td>
                    <?php if ($item['tp_progress_id'] == '1' && $item['tp_date'] == null) { ?>
                      <?= date("d/m/Y", strtotime($item['ti_tanggal_submit_dokumen'])) ?>
                    <?php } elseif ($item['tp_progress_id'] == '1A') { ?>
                      <?= date("d/m/Y", strtotime($item['ti_chg_iap'])) ?>
                    <?php } else { ?>
                      <?= $item['tp_date'] == null ? '-' : date("d/m/Y", strtotime($item['tp_date'])) ?>
                    <?php     } ?>

                  </td>
                  <td><?= $item['tp_keterangan'] == null ? '-' : $item['tp_keterangan'] ?></td>
                  <td><?= $item['tp_useridu'] == null ? $item['tp_useride'] . '-' . date('d/m/Y H:i:s', strtotime($item['tp_update_dte']))  : $item['tp_useridu'] . ' - updated - ' . date('d/m/Y H:i:s', strtotime($item['tp_update_dtu'])) ?></td>
                  <td><?php if ($item['tp_status'] == NULL) { ?>
                      Start
                    <?php } else { ?>
                      <?= $item['tp_status'] == 'A' ? 'Approve' : (($item['tp_status'] == 'B') ? 'Need More Info' : 'Reject')  ?>
                    <?php } ?>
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