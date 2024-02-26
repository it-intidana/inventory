<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">List Request Dibatalkan</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="req_cancel">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>Nama Pengaju</th>
                <th>Divisi</th>
                <th>Perihal</th>
                <th>Nomor Surat</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($req_cancel as $req) { ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $req['tsi_diminta_oleh'] ?></td>
                  <td><?= $req['pc_descrip'] ?></td>
                  <td><?= $req['tsi_perihal'] ?></td>
                  <td>No. <?= $req['tsi_nomor'] == null ? '-' : $req['tsi_nomor'] . '/Intern/' . $req['tsi_req_initial'] . '/' . $req['tsi_disetujui_oleh'] . '/' . $req['tsi_bulan'] . $req['tsi_tahun'] ?></td>
                  <td>
                    <span class="badge rounded-pill badge-soft-warning">Need Approval</span>
                  </td>
                  <td>
                    <div class="dropdown d-inline-block">
                      <a class="dropdown-toggle arrow-none" id="dLabel11" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                        <i class="las la-ellipsis-v font-16 text-muted"></i>
                      </a>
                      <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dLabel11">
                        <form action="<?= base_url('surat/internal/approve-cancel/' . $req['tsi_id']) ?>" method="POST" id="formCancel<?= $req['tsi_id'] ?>">
                          <?= csrf_field() ?>
                        </form>
                        <li>
                          <button type="button" onclick="konfirmasiBatal(<?= $req['tsi_id'] ?>)" class="dropdown-item text-primary">
                            Approve
                          </button>
                        </li>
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