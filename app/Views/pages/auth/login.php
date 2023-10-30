<?= $this->extend('pages/auth/main') ?>
<?= $this->section('content') ?>
<?php if (session()->getFlashdata('message') !== NULL) { ?>
  <div class="row">
    <div class="col-12 ">
      <div class="alert icon-custom-alert alert-danger alert-dismissible fade show mt-4 p-4" role="alert">
        <div class="alert-text">
          <?= session()->getFlashdata('message') ?>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    </div>
  </div>
<?php  } ?>
<div class="card">
  <div class="card-body p-0 auth-header-box">
    <div class="text-center p-3">
      <a href="index.html" class="logo logo-admin">
        <img src="assets/images/logo-intidana.png" height="50" alt="logo" class="auth-logo">
      </a>
      <p class="mt-3 mb-1 fw-semibold text-dark font-14">IBI (Intidana Business Integration)</p>
    </div>
  </div>
  <div class="card-body pt-0">
    <form class="my-4" action="<?= base_url('auth') ?>" method="POST">
      <div class="form-group mb-2">
        <label class="form-label" for="email">User ID</label>
        <input type="text" class="form-control" id="email" name="email" placeholder="Masukkan User ID">
      </div>
      <div class="form-group mb-2">
        <label class="form-label" for="password">Password</label>
        <input type="password" class="form-control" name="password" id="password" placeholder="Masukkan Password">
      </div>
      <div class="form-group mb-0 row">
        <div class="col-12">
          <div class="d-grid mt-3">
            <button class="btn btn-primary" type="submit">Log In <i class="fas fa-sign-in-alt ms-1"></i></button>
          </div>
        </div><!--end col-->
      </div> <!--end form-group-->
    </form><!--end form-->
  </div>
</div>
<?= $this->endSection() ?>