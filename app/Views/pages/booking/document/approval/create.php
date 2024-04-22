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
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Informasi Dokumen</h4>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-12 ">
            <div class="row">
              <div class="col-md-6">
                <h6><b>Nama Dokumen :</b> <?= $room['td_name'] ?></h6>
                <h6><b>Deskripsi Dokumen :</b> <?= $room['td_description'] ?></h6>
                <h6><b>Category Dokumen :</b> <?= $room['td_category'] ?></h6>
                <h6><b>Referensi Dokumen :</b> <?= $room['td_referensi'] ?></h6>
              </div>
              <div class="col-md-6">
                <h6><b>Dokumen dari Divisi :</b> <?= $doc['td_descrip'] ?></h6>
                <h6><b>Dibuat oleh :</b> <?= $doc['td_user'] ?></h6>
                <h6><b>Detail dokumen : </b><a class="text-warning" href="">Lihat</a></h6>
                <!-- Modal -->
                <div class="modal fade" id="documentModal" tabindex="-1" aria-labelledby="documentModalLabel"
                  aria-hidden="true">
                  <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="documentModalLabel">Detail Dokumen</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        <!-- Isi File Dokumen Card -->
                        <div class="card">
                          <div class="card-header">
                            <h4 class="card-title">Isi File Dokumen</h4>
                          </div>
                          <div class="card-body">
                            <div class="row" id="documentList">
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="row">  
    <div class="col-lg-6">
    <form action="<?= base_url('document/approval-save/' . $peminjam['tpd_id']) ?>" class="mb-4" id="approval"
    method="POST">
    <?= csrf_field() ?>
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
            <div class="col-md-12 mb-3">
              <label class="form-label">Approval Pemakaian Dokumen</label>
              <input class="form-control" name="actual_start" type="date" value="<?= date('Y-m-d') ?>"
                min="<?= date('Y-m-d') ?>">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Tanggal Request Dokumen</label>
              <input class="form-control" value="<?= date('d/m/Y', strtotime($peminjam['tpd_start_date'])) ?>"
                name="start_date" type="text" id="start_date" required readOnly>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Tanggal Selesai Dokumen</label>
              <input class="form-control" name="end_date" type="text"
                value="<?= date('d/m/Y', strtotime($peminjam['tpd_end_date'])) ?>" id="end_date" required readOnly>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Nama Peminjam</label>
              <input class="form-control" type="text" name="nama_peminjam" value="<?= $peminjam['tpd_nama'] ?>"readOnly
                required>
            </div>            
            <div class="col-md-6 mb-3">
              <label class="form-label">Jabatan</label>
              <input class="form-control" type="text" name="posisi" value="<?= $peminjam['tpd_posisi'] ?>" required readOnly>
            </div>
            <div class="col-md-12 mb-3">
              <label class="form-label">Keterangan</label>
              <textarea class="form-control" type="text" name="keperluan" rows="3" readonly
                required><?= $peminjam['tpd_keperluan'] ?></textarea>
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
                  <td><?= $no++ ?></td>
                  <td><?= $item['tlpd_useride'] ?></td>
                  <td><?= $item['tlpd_keterangan'] ?></td>
                  <td><?= date('d/m/Y H:i', strtotime($item['tlpd_created_at'])) ?></td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>  
</div>
</div>
<div class="modal fade" id="documentModal" tabindex="-1" aria-labelledby="documentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="documentModalLabel">Detail Dokumen</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- Isi File Dokumen Card -->
        <div class="card">
          <div class="card-header">
            <h4 class="card-title">Isi File Dokumen</h4>
          </div>
          <div class="card-body">
            <div class="row" id="documentList">
            </div>
          </div>
        </div>
      </div>
    </div>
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
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const linkDetail = document.querySelector('.text-warning');
    linkDetail.addEventListener('click', function (e) {
      e.preventDefault();
      fetch(`/get-documents/${<?= $doc['tf_td_id'] ?>}`)
        .then(response => response.json())
        .then(data => {
          const documentList = document.getElementById('documentList');
          documentList.innerHTML = '';
          data.forEach((doc, index) => {
            const docName = document.createElement('h6');
            docName.innerHTML = `<b>Dokumen ${index + 1} :</b> <span>${doc.tf_filename}</span>`;
            documentList.appendChild(docName);
          });
        });
      var documentModal = new bootstrap.Modal(document.getElementById('documentModal'));
      documentModal.show();
    });
  });
</script>
<?= $this->endSection() ?>