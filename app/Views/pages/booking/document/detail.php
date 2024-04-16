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
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Informasi Dokumen</h4>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-12 ">
            <div class="">
              <h6><b>Nama Dokumen :</b> <?= $room['td_name'] ?></h6>
              <h6><b>Deskripsi Dokumen :</b> <?= $room['td_description'] ?></h6>
              <h6><b>Category Dokumen :</b> <?= $room['td_category'] ?></h6>
              <h6><b>Referensi Dokumen :</b> <?= $room['td_referensi'] ?></h6>
              <?php if (!empty($room['td_kelurahan'])): ?> 
              <h6><b>Kelurahan Sertifikat Dokumen :</b> <?= $room['td_kelurahan'] ?></h6>
              <?php endif ?>
              <h6><b>Dokumen dari Divisi :</b> <?= $doc['td_descrip'] ?></h6>
              <h6><b>Dibuat oleh :</b> <?= $doc['td_user'] ?></h6>       
              <?php if (!empty($doc['td_user_update'])): ?> 
              <h6><b>Dokumen diupdate oleh :</b> <?= $doc['td_user_update'] ?></h6>
              <?php endif ?>
              <?php if (!empty($doc['td_updated_at'])): ?> 
              <h6><b>Tanggal dokumen diupdate :</b> <?= $doc['td_updated_at'] ?></h6>
              <?php endif ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Isi File Dokumen</h4>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-12 ">
            <div class="">
              <h6><b>Nama Dokumen Ke-1 :</b> <?= $doc['td_file_name_1'] ?></h6>
              <?php if (!empty($doc['td_file_name_2'])): ?> 
              <h6><b>Nama Dokumen Ke-2 :</b> <?= $doc['td_file_name_2'] ?></h6>
              <?php endif ?>
              <?php if (!empty($doc['td_file_name_3'])): ?> 
              <h6><b>Nama Dokumen Ke-3 :</b> <?= $doc['td_file_name_3'] ?></h6>
              <?php endif ?>
              <?php if (!empty($doc['td_file_name_4'])): ?> 
              <h6><b>Nama Dokumen Ke-4 :</b> <?= $doc['td_file_name_4'] ?></h6>
              <?php endif ?>
              <?php if (!empty($doc['td_file_name_5'])): ?> 
              <h6><b>Nama Dokumen Ke-5 :</b> <?= $doc['td_file_name_5'] ?></h6>                
              <?php endif ?>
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
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Informasi Dokumen</h4>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-12 ">
            <div class="">
              <h6><b>Nama Dokumen :</b> <?= $room['td_name'] ?></h6>
              <h6><b>Deskripsi Dokumen :</b> <?= $room['td_description'] ?></h6>
              <h6><b>Category Dokumen :</b> <?= $room['td_category'] ?></h6>
              <h6><b>Referensi Dokumen :</b> <?= $room['td_referensi'] ?></h6>
              <?php if (!empty($room['td_kelurahan'])): ?> 
              <h6><b>Kelurahan Sertifikat Dokumen :</b> <?= $room['td_kelurahan'] ?></h6>
              <?php endif ?>
              <h6><b>Dokumen dari Divisi :</b> <?= $doc['td_descrip'] ?></h6>
              <h6><b>Dibuat oleh :</b> <?= $doc['td_user'] ?></h6>       
              <?php if (!empty($doc['td_user_update'])): ?> 
              <h6><b>Dokumen diupdate oleh :</b> <?= $doc['td_user_update'] ?></h6>
              <?php endif ?>
              <?php if (!empty($doc['td_updated_at'])): ?> 
              <h6><b>Tanggal dokumen diupdate :</b> <?= $doc['td_updated_at'] ?></h6>
              <?php endif ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Isi File Dokumen</h4>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-12 ">
            <div class="">
              <h6 class="input-group"><b>Nama Dokumen Ke-1 :</b> <?= $doc['td_file_name_1'] ?></h6>
              <a href="<?= base_url('document/viewFile/' . $room['td_id'] . '/1') ?>" class="btn btn-primary"><i
                      class="fas fa-download"></i></a>                    
              <?php if (!empty($doc['td_file_name_2'])): ?> 
              <h6><b>Nama Dokumen Ke-2 :</b> <?= $doc['td_file_name_2'] ?></h6>
              <a href="<?= base_url('document/viewFile/' . $room['td_id'] . '/2') ?>" class="btn btn-primary"><i
                      class="fas fa-download"></i></a>   
              <?php endif ?>
              <?php if (!empty($doc['td_file_name_3'])): ?> 
              <h6><b>Nama Dokumen Ke-3 :</b> <?= $doc['td_file_name_3'] ?></h6>
              <a href="<?= base_url('document/viewFile/' . $room['td_id'] . '/3') ?>" class="btn btn-primary"><i
                      class="fas fa-download"></i></a>   
              <?php endif ?>
              <?php if (!empty($doc['td_file_name_4'])): ?> 
              <h6><b>Nama Dokumen Ke-4 :</b> <?= $doc['td_file_name_4'] ?></h6>
              <a href="<?= base_url('document/viewFile/' . $room['td_id'] . '/4') ?>" class="btn btn-primary"><i
                      class="fas fa-download"></i></a>   
              <?php endif ?>
              <?php if (!empty($doc['td_file_name_5'])): ?> 
              <h6><b>Nama Dokumen Ke-5 :</b> <?= $doc['td_file_name_5'] ?></h6>    
              <a href="<?= base_url('document/viewFile/' . $room['td_id'] . '/5') ?>" class="btn btn-primary"><i
                      class="fas fa-download"></i></a>               
              <?php endif ?>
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
        <form action="<?= base_url('document/update-request/'.$peminjam['tpd_id']) ?>" id="form" class="mb-4" method="POST">
          <?= csrf_field() ?>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Dari</label>
              <input class="form-control" value="<?= $peminjam['tpd_start_date'] ?>" name="start_date" type="datetime-local" id="start_date" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Nama Peminjam</label>
              <input class="form-control" type="text" name="nama_peminjam" value="<?= $peminjam['tpd_nama'] ?>" required>
            </div>            
            <div class="col-md-6 mb-3">
              <label class="form-label">Jabatan</label>
              <input class="form-control" type="text" name="posisi" value="<?= $peminjam['tpd_posisi'] ?>" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Keperluan</label>
              <textarea class="form-control" type="text" name="keperluan" rows="3" required><?= $peminjam['tpd_keperluan'] ?></textarea>
            </div>
            <div class="col-sm-12 mt-2 text-end">
              <div class="col-sm-12 text-end">
                <?php if ($peminjam['tpd_progress'] == 0 && $peminjam['tpd_is_active'] == 1) { ?>
                  <button type="submit" name="action" value="A" class="btn btn-primary px-4 me-2">Perbarui</button>
                  <button type="submit" name="action" value="C" class="btn btn-danger px-4 me-2" id="cancel-btn">Batalkan</button>
                  <?php } ?>
                <?php if ($peminjam['tpd_progress'] == 1 && $peminjam['tpd_is_active'] == 1) { ?>
                <button type="submit" name="action" value="B" class="btn btn-success px-4 me-2" id="cancel-btn">Selesai</button>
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
<?= $this->endSection() ?>