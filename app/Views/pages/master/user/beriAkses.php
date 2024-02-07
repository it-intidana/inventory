<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title"><?= $title ?></h4>
    </div>
  </div>
</div>
<?= $this->include('layout/listErrors') ?>
<div class="row">
  <form action="<?php echo base_url('user/update/' . $user['tu_id']) ?>" class="mb-4" method="POST">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-4 row">
                <label for="nama" class="col-sm-3 col-form-label text-end">Nama Lengkap</label>
                <div class="col-sm-8">
                  <input class="form-control" type="text" value="<?= $user['tu_nama'] ?>" disabled placeholder="Masukkan Nama Lengkap" id="nama" name="nama" required>
                </div>
              </div>
              <div class="mb-4 row">
                <label for="email" class="col-sm-3 col-form-label text-end">Email</label>
                <div class="col-sm-8">
                  <input class="form-control" type="text" value="<?= $user['tu_email'] ?>" disabled id="email" name="email" placeholder="Masukkan Email">
                </div>
              </div>
            </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-4 row">
                <label for="password" class="col-sm-3 col-form-label text-end">Password Baru</label>
                <div class="col-sm-8">
                  <input class="form-control" type="password" id="password" name="password" placeholder="Masukkan Password Baru">
                </div>
              </div>
              <div class="mb-4 row">
                <label for="confpassword" class="col-sm-3 col-form-label text-end">Konfirmasi Password Baru</label>
                <div class="col-sm-8">
                  <input class="form-control" type="password" id="confpassword" name="confpassword" placeholder="Masukkan Konfirmasi Password Baru">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-12 text-end">
        <button class="btn btn-primary px-4" type="submit">Simpan</button>
      </div>
  </form>
</div>
</div>
<?= $this->endSection() ?>