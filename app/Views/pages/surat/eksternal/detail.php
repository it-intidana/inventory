<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div>
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title">Detail Request <?= $title ?></h4>
    </div>
  </div>
</div>
<?= $this->include('layout/listErrors') ?>
<div class="row">
  <div class="col-lg-5">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Informasi Request Nomor Surat</h4>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-12 ">
            <div class="">
              <h6><b>Diajukan Oleh :</b> <?= $surat['tse_diminta_oleh'] ?></h6>
              <h6><b>Divisi :</b> <?= $surat['pc_descrip'] ?></h6>
              <h6><b>Perihal :</b> <?= $surat['tse_perihal'] ?></h6>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <div class="row align-items-center">
          <div class="col">
            <h4 class="card-title">Form Request Nomor Surat</h4>
          </div>
        </div>
      </div>
      <div class="card-body">
        <form action="<?= base_url('surat/eksternal/approve/' . $surat['tse_id']) ?>" class="mb-4" method="POST">
          <?= csrf_field() ?>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Tujuan Surat</label>
              <input class="form-control" type="text" value="Eksternal" disabled>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Tanggal Surat</label>
              <input class="form-control" type="date" value=<?= $request['tse_date'] ?> name="tanggal" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Nomor Surat</label>
              <?php if ($nomor_surat != null) { ?>
                <?php if ($surat['tse_status'] == 0) { ?>
                  <input class="form-control" type="text" oninput="validateNumericInput(this)" value="<?= str_pad($nomor_surat['tse_nomor'] + 1, 4, '0', STR_PAD_LEFT) ?>" name="nomor" maxlength="4" required>
                <?php } else { ?>
                  <input class="form-control" type="text" oninput="validateNumericInput(this)" value="<?= $surat['tse_nomor'] ?>" name="nomor" maxlength="4" required>
                <?php } ?>
              <?php } else { ?>
                <input class="form-control" type="text" oninput="validateNumericInput(this)" name="nomor" maxlength="4" required>
              <?php } ?>
            </div>
            <div class="col-sm-12 mt-3 text-end">
              <?php if ($surat['tse_status'] == 0 || $surat['tse_status'] == 1) { ?>
                <button type="submit" class="btn btn-primary px-4 me-2"><?= $surat['tse_status'] == 0 ? 'Simpan' : 'Perbarui' ?></button>
              <?php  } ?>
              <a href="javascript:window.history.go(-1);" class="btn btn-secondary px-4">Kembali</a>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-7">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Riwayat Permintaan Nomor Surat</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="history">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>User Entry</th>
                <th>Keterangan</th>
                <th>Data Entry</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($logs as $item) { ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['tlse_useride'] ?></td>
                  <td><?= $item['tlse_keterangan'] ?></td>
                  <td><?= date('d/m/y H:i', strtotime($item['tlse_created_at'])) ?></td>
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
<script>
  function validateNumericInput(input) {
    // Remove any non-numeric characters and the decimal point
    input.value = input.value.replace(/[^0-9]/g, '');
  }
</script>
<script>
  const history = new simpleDatatables.DataTable("#history", {
    searchable: true,
    fixedWidth: true,
    sortable: false,
  })
</script>
<?= $this->endSection() ?>