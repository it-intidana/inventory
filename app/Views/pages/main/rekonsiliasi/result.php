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
        <a class="btn btn-sm btn-primary" href="<?= base_url('rekonsiliasi/import') ?>">Import data <?= $title ?></a>
      </div>
    </div>
  </div>
</div>
<!-- Start Not Found In CB -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title fw-normal"> Ada Di <strong>Mobile Banking</strong> Tidak ada di <strong>Core Banking</strong></h4>
      </div><!--end card-header-->
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="na_cb">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>No Reff Mobile Banking</th>
                <th>Amount Mobile Banking</th>
                <th>Biaya Admin Mobile Banking</th>
                <th>No Reff Core Banking</th>
                <th>Amount Core Banking</th>
                <th>Date Mobile Banking</th>
                <th>Date Core Banking</th>
                <th>COA Core Banking</th>
                <th>Description Core Banking</th>
                <th>Department Core Banking</th>
                <th>User Core Banking</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($na_cb as $item) : ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['mb_no_reff'] ?></td>
                  <td><?= number_format($item['mb_harga_pokok'], 0, '', '.')  ?></td>
                  <td><?= number_format($item['mb_biaya_admin'], 0, '', '.')  ?></td>
                  <td class="<?= $item['cb_no_reff'] === null ? 'text-danger' : '' ?>">
                    <?= $item['cb_no_reff'] === null ? "Tidak Ditemukan" : $item['cb_no_reff'] ?>
                  </td>
                  <td class="<?= $item['cb_ghamnt'] === null ? 'text-danger' : '' ?>">
                    <?= $item['cb_ghamnt'] === null ? 'Tidak Ditemukan' :  number_format($item['cb_ghamnt'], 0, '', '.')   ?>
                  </td>
                  <td><?= date('Y-m-d', strtotime($item['mb_tgl_eksekusi']))  ?> </td>
                  <td class="text-danger">
                    <?= $item['cb_ghdtpo'] === null ? 'Tidak Ditemukan' : $item['cb_ghdtpo'] ?>
                  </td>
                  <td class="<?= $item['cb_ghglco'] === null ? 'text-danger' : '' ?>">
                    <?= $item['cb_ghglco'] === null ? 'Tidak Ditemukan' :   number_format($item['cb_ghglco'], 0, '', '.') ?>
                  </td>
                  <td class="<?= $item['cb_ghdesc'] === null ? 'text-danger' : '' ?>">
                    <?= $item['cb_ghdesc'] === null ? 'Tidak Ditemukan' : $item['cb_ghdesc'] ?>
                  </td>
                  <td class="<?= $item['cb_ghdept'] === null ? 'text-danger' : '' ?>">
                    <?= $item['cb_ghdept'] === null ? 'Tidak Ditemukan' : $item['cb_ghdept'] ?>
                  </td>
                  <td class="<?= $item['cb_ghuser'] === null ? 'text-danger' : '' ?>">
                    <?= $item['cb_ghuser'] === null ? 'Tidak Ditemukan' : $item['cb_ghuser'] ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- End Not Found In CB -->
<!-- Start Not Found In MB -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title fw-normal">Ada Di <strong>Core Banking</strong>Tidak ada di <strong>Mobile Banking</strong></h4>
      </div><!--end card-header-->
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="na_mb">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>No Reff Core Banking</th>
                <th>Amount Core Banking</th>
                <?php if (!empty($item['fee'])) : ?>
                  <th>Biaya Admin Core Banking</th>
                <?php endif ?>
                <th>No Reff Mobile Banking</th>
                <th>Amount Mobile Banking</th>
                <th>Date Core Banking</th>
                <th>Date Mobile Banking</th>
                <th>COA Core Banking</th>
                <th>Description Core Banking</th>
                <th>Department Core Banking</th>
                <th>User Core Banking</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($na_mb as $item) : ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td>
                    <?= $item['cb_no_reff'] ?>
                  </td>
                  <td>
                    <?= number_format($item['cb_ghamnt'], 0, '', '.')   ?>
                  </td>
                  <?php if (!empty($item['fee'])) : ?>
                    <?php foreach ($item['fee'] as $fee) { ?>
                      <td>
                        <?= $fee['cb_no_reff'] ?> <br>
                        <?= number_format($fee['cb_ghamnt'], 0, '', '.')   ?>

                      </td>
                    <?php } ?>
                  <?php endif; ?>
                  <td class="<?= $item['mb_no_reff'] === null ? 'text-danger' : '' ?>">
                    <?= $item['mb_no_reff'] === null ? "Tidak Ditemukan" : $item['mb_no_reff'] ?>
                  </td>
                  <td class="<?= $item['mb_harga_pokok'] === null ? 'text-danger' : '' ?>">
                    <?= $item['mb_harga_pokok'] === null ? 'Tidak Ditemukan' : number_format($item['mb_harga_pokok'], 0, '', '.')  ?>
                  </td>
                  <td>
                    <?= $item['cb_ghdtpo'] === null ? 'Tidak Ditemukan' : $item['cb_ghdtpo'] ?>
                  </td>
                  <td class="text-danger">
                    <?= $item['mb_tgl_eksekusi'] === null ? 'Tidak Ditemukan' : date('Y-m-d', strtotime($item['mb_tgl_eksekusi']))  ?>
                  </td>
                  <td>
                    <?= $item['cb_ghglco'] ?>
                  </td>
                  <td>
                    <?= $item['cb_ghdesc'] ?>
                  </td>
                  <td>
                    <?= $item['cb_ghdept'] ?>
                  </td>
                  <td>
                    <?= $item['cb_ghuser'] ?>
                  </td>
                </tr>

              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- End Not Found In MB -->
<!-- Start data same -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">List Data Sesuai <?= $title ?></h4>
      </div><!--end card-header-->
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="same">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>No Reff Mobile Banking</th>
                <th>Amount Mobile Banking</th>
                <th>No Reff Core Banking</th>
                <th>Amount Core Banking</th>
                <th>Date Core Banking</th>
                <th>Date Mobile Banking</th>
                <th>COA Core Banking</th>
                <th>Description Core Banking</th>
                <th>Department Core Banking</th>
                <th>User Core Banking</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($same as $item) : ?>
                <?php foreach ($item['fee'] as $fee) { ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $item['mb_no_reff'] ?></td>
                    <td>
                      <?= number_format($item['mb_harga_pokok'],  0, '', '.')  ?><br>
                      <?= number_format($item['mb_biaya_admin'],  0, '', '.')  ?>

                    </td>
                    <td><?= $item['cb_no_reff'] ?> <br>
                      <?= $fee['cb_no_reff'] ?>
                    </td>
                    <td><?= number_format($item['cb_ghamnt'],  0, '', '.') ?> <br>
                      <?= number_format($fee['cb_ghamnt'],  0, '', '.')  ?>
                    </td>
                    <td><?= date('Y-m-d', strtotime($item['mb_tgl_eksekusi'])) ?></td>
                    <td><?= $item['cb_ghdtpo'] ?></td>
                    <td><?= $item['cb_ghglco'] ?></td>
                    <td><?= $item['cb_ghdesc'] ?></td>
                    <td><?= $item['cb_ghdept'] ?></td>
                    <td><?= $item['cb_ghuser'] ?></td>
                  </tr>
                <?php } ?>
              <?php endforeach; ?>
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
<script>
  const na_cb = new simpleDatatables.DataTable("#na_cb", {
    searchable: false,
    fixedHeight: true,
    sortable: false,
    perPageSelect: false,
  })

  const na_mb = new simpleDatatables.DataTable("#na_mb", {
    searchable: false,
    fixedHeight: true,
    sortable: false,
    perPageSelect: false,
  })

  const same = new simpleDatatables.DataTable("#same", {
    searchable: false,
    fixedHeight: true,
    sortable: false,
    perPageSelect: false,
  })
</script>
<?= $this->endSection() ?>