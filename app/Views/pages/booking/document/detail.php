<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title">Request <?= $title ?></h4>
    </div>
  </div>
</div>
<?= $this->include('layout/listErrors') ?>
<?php if ($peminjam['tpd_progress'] == 0 && $peminjam['tpd_is_active'] == 1) { ?>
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
<?php } ?>
<?php if ($peminjam['tpd_progress'] == 1 && $peminjam['tpd_is_active'] == 1) { ?>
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
                  <h6><b>Detail dokumen : </b><a class="text-info" href="">Lihat</a></h6>
                </div>
              </div>
            </div>
          </div>
          <!-- Modal -->
          <div class="modal fade" id="documentModal" tabindex="-1" aria-labelledby="documentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="documentModalLabel">Detail Dokumen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Isi File Dokumen Table -->
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Dokumen</th>
                                <th>Download</th>
                            </tr>
                        </thead>
                        <tbody id="documentList">
                            <!-- Data Dokumen akan dirender disini -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
        </div>
      </div>
    </div>
  </div>
<?php } ?>
<div class="row">
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header">
        <div class="row align-items-center">
          <div class="col">
            <h4 class="card-title">Form Request Dokumen</h4>
          </div>
        </div>
      </div>
      <div class="card-body">
        <form action="<?= base_url('document/update-request/' . $peminjam['tpd_id']) ?>" id="form" class="mb-4"
          method="POST">
          <?= csrf_field() ?>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Tanggal Request Dokumen</label>
              <input class="form-control" value="<?= $peminjam['tpd_start_date'] ?>" min="<?= date('Y-m-d') ?>"
                name="start_date" type="date" id="start_date" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Tanggal Selesai Dokumen</label>
              <input class="form-control" value="<?= $peminjam['tpd_end_date'] ?>" min="<?= date('Y-m-d') ?>"
                name="end_date" type="date" id="end_date" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Nama Peminjam</label>
              <input class="form-control" type="text" name="nama_peminjam" value="<?= $peminjam['tpd_nama'] ?>"
                required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Jabatan</label>
              <input class="form-control" type="text" name="posisi" value="<?= $peminjam['tpd_posisi'] ?>" required>
            </div>
            <div class="col-md-12 mb-3">
              <label class="form-label">Keterangan</label>
              <textarea class="form-control" type="text" name="keperluan" rows="3"
                required><?= $peminjam['tpd_keperluan'] ?></textarea>
            </div>
            <div class="col-sm-12 mt-2 text-end">
              <div class="col-sm-12 text-end">
                <?php if ($peminjam['tpd_progress'] == 0 && $peminjam['tpd_is_active'] == 1) { ?>
                  <button type="submit" name="action" value="A" class="btn btn-primary px-4 me-2">Perbarui</button>
                  <button type="submit" name="action" value="C" class="btn btn-danger px-4 me-2"
                    id="cancel-btn">Batalkan</button>
                <?php } ?>
                <?php if ($peminjam['tpd_progress'] == 1 && $peminjam['tpd_is_active'] == 1) { ?>
                  <button type="submit" name="action" value="B" class="btn btn-success px-4 me-2"
                    id="cancel-btn">Selesai</button>
                <?php } ?>
                <a href="<?= base_url('document/list') ?>" class="btn btn-secondary px-4">Kembali</a>
              </div>
            </div>
          </div>
        </form>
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
  const list_booking = new simpleDatatables.DataTable("#list_booking", {
    searchable: true,
    fixedWidth: true,
    sortable: false,
  })
</script>
<script>
  var form = document.getElementById('form');
  var progress_peminjam = <?= json_encode($peminjam['tpd_progress']) ?>;
  var is_active = <?= json_encode($peminjam['tpd_is_active']) ?>;
  if (progress_peminjam != 0 || is_active != 1) {
    var inputs = form.getElementsByTagName('input');
    for (var i = 0; i < inputs.length; i++) {
      inputs[i].readOnly = true; // Use readOnly property directly
    }

    var textareas = form.getElementsByTagName('textarea');
    for (var i = 0; i < textareas.length; i++) {
      textareas[i].readOnly = true;
    }

    var seleted = form.getElementsByTagName('select');
    for (var i = 0; i < seleted.length; i++) {
      seleted[i].disabled = true;
    }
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
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const linkDetail = document.querySelector('.text-info');
        linkDetail.addEventListener('click', function (e) {
            e.preventDefault();
            fetch(`/get-documents/${<?= $doc['tf_td_id'] ?>}`)
                .then(response => response.json())
                .then(data => {
                    const documentList = document.getElementById('documentList');
                    documentList.innerHTML = '';
                    data.forEach((doc, index) => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${index + 1}</td>
                            <td>${doc.tf_filename}</td>
                            <td class="text-center">
                                <a href="/document/viewFile/${doc.tf_td_id}/${doc.tf_id}" class="btn btn-primary btn-sm" download>
                                    <i class="fas fa-download"></i>
                                </a>
                            </td>
                        `;
                        documentList.appendChild(row);
                    });
                });
            var documentModal = new bootstrap.Modal(document.getElementById('documentModal'));
            documentModal.show();
        });
    });
</script>
<?= $this->endSection() ?>