<?php if (session()->has('message')) : ?>
  <script>
    Swal.fire({
      title: 'Success!',
      text: '<?= session()->getFlashdata("message"); ?>',
      icon: 'success',
      confirmButtonText: 'OK'
    });
  </script>
<?php endif; ?>
<?php if (session()->has('error')) : ?>
  <script>
    Swal.fire({
      title: 'Oops...',
      text: '<?= session()->getFlashdata("error"); ?>',
      icon: 'error',
      confirmButtonText: 'OK'
    });
  </script>
<?php endif; ?>
<?php if (session()->has('info')) : ?>
  <script>
    Swal.fire({
      title: 'Information',
      text: '<?= session()->getFlashdata("info"); ?>',
      icon: 'info',
      confirmButtonText: 'OK'
    });
  </script>
<?php endif; ?>