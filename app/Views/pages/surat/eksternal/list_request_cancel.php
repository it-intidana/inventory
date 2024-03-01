<div class="col-6">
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
              <th>Tanggal</th>
              <th>Nomor Surat</th>
              <th>Nama Pengaju</th>
              <th>Divisi</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            foreach ($req_cancel as $req) { ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= date('d/m/Y', strtotime($req['tse_created_at'])) ?></td>
                <td><?= $req['tse_nomor'] == null ? '-' : $req['tse_nomor'] ?></td>
                <td><?= $req['tse_diminta_oleh'] ?></td>
                <td><?= $req['pc_descrip'] ?></td>
                <td>
                  <div class="dropdown d-inline-block">
                    <a class="dropdown-toggle arrow-none" id="dLabel11" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                      <i class="las la-ellipsis-v font-16 text-muted"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dLabel11">
                      <form action="<?= base_url('surat/eksternal/approve-cancel/' . $req['tse_id']) ?>" method="POST" id="formCancel<?= $req['tse_id'] ?>">
                        <?= csrf_field() ?>
                      </form>
                      <li>
                        <button type="button" onclick="konfirmasiBatal(<?= $req['tse_id'] ?>)" class="dropdown-item text-primary">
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