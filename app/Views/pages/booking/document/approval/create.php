<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title">
        <?= $title ?>
      </h4>
    </div>
  </div>
</div>
<?= $this->include('layout/listErrors') ?>
<div class="row">
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Informasi Dokumen</h4>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-12 ">
            <div class="">
              <h6><b>Nama Dokument :</b>
                <?= $room['td_name'] ?>
              </h6>
              <h6><b>Deskripsi Dokument :</b>
                <?= $room['td_description'] ?>
              </h6>
              <h6><b>Category Dokument :</b>
                <?= $room['td_category'] ?>
              </h6>
              <h6><b>Referensi Dokument :</b>
                <?= $room['td_referensi'] ?>
              </h6>
              <h6><b>Dokument dari Divisi :</b>
                <?= $doc['td_descrip'] ?>
              </h6>
              <h6><b>Dibuat oleh :</b>
                <?= $doc['td_user'] ?>
              </h6>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">History User</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="list_booking">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>User</th>
                <th>Keterangan</th>
                <th>Data Entry</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($histories as $item) { ?>
                <tr>
                  <td>
                    <?= $no++ ?>
                  </td>
                  <td>
                    <?= $item['tlpd_useride'] ?>
                  </td>
                  <td>
                    <?= $item['tlpd_keterangan'] ?>
                  </td>
                  <td>
                    <?= date('d/m/Y H:i', strtotime($item['tlpd_created_at'])) ?>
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
<div class="row">
  <form action="<?= base_url('document/approval-save/' . $peminjam['tpd_id']) ?>" class="mb-4" id="approval"
    method="POST">
    <?= csrf_field() ?>
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">
          <div class="row align-items-center">
            <div class="col">
              <h4 class="card-title">Form Approval Peminjaman Dokumen</h4>
            </div>
          </div>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-3 mb-3">
              <label class="form-label">Pemakaian Dokumen</label>
              <input class="form-control" name="actual_start" type="datetime-local" value="<?= date('Y-m-d H:i') ?>"
                min="<?= date('Y-m-d H:i') ?>">
            </div>
          </div>
          <div class="col-sm-12 mb-3 mt-5  text-end">
            <button type="submit" name="action" onclick="setRequired()" value="A"
              class="btn btn-primary px-4 me-2">Approve</button>
            <button type="submit" name="action" onclick="unsetRequired()" value="R"
              class="btn btn-danger px-4">Reject</button>
            <a href="<?= base_url('document/approval') ?>" class="btn btn-secondary px-4">Kembali</a>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>
</div>
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datepicker/datepicker-full.min.js"></script>
<script src="<?= base_url(''); ?>/assets/plugins/ui-slider/nouislider.min.js"></script>
<script src="<?= base_url(''); ?>/assets/plugins/ui-slider/wNumb.js"></script>
<script>
  function setRequired() {
    var form = document.getElementById('approval');
    var inputs = form.getElementsByTagName('input');

    for (var i = 0; i < inputs.length; i++) {
      inputs[i].setAttribute('required', 'true');
    }

    var textareas = form.getElementsByTagName('textarea');
    for (var i = 0; i < textareas.length; i++) {
      textareas[i].setAttribute('required', 'true');
    }
  }

  function unsetRequired() {
    var form = document.getElementById('approval');
    var inputs = form.getElementsByTagName('input');

    for (var i = 0; i < inputs.length; i++) {
      inputs[i].removeAttribute('required');
    }

    var textareas = form.getElementsByTagName('textarea');
    for (var i = 0; i < textareas.length; i++) {
      textareas[i].removeAttribute('required');
    }
  }
</script>
<script>
  function validateNumericInput(input) {
    // Remove any non-numeric characters and the decimal point
    input.value = input.value.replace(/[^0-9]/g, '');
  }
</script>
<?= $this->endSection() ?>