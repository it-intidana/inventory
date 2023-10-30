<?php if (isset($validation)) { ?>
  <div class="row">
    <div class="col-12">
      <div class="alert icon-custom-alert alert-danger alert-dismissible fade show mt-4" role="alert">
        <div class="alert-text" >
          <?= $validation->listErrors() ?>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    </div>
  </div>
<?php } ?>