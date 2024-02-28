<div class="col-6">
  <div class="card">
    <div class="card-header">
      <h4 class="card-title">List Dibatalkan</h4>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table" id="cancel">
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
            foreach ($cancels as $cancel) { ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= date('d/m/Y', strtotime($cancel['tse_created_at'])) ?></td>
                <td><?= $cancel['tse_nomor'] == null ? '-' : $cancel['tse_nomor'] ?></td>
                <td><?= $cancel['tse_diminta_oleh'] ?></td>
                <td><?= $cancel['pc_descrip'] ?></td>
                <td>
                  <div class="dropdown d-inline-block">
                    <a class="dropdown-toggle arrow-none" id="dLabel11" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                      <i class="las la-ellipsis-v font-16 text-muted"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dLabel11">
                      <a class="dropdown-item" href="<?= base_url('surat/eksternal/detail/' . $cancel['tse_id']) ?>">Detail</a>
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