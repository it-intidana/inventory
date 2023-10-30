<?= $this->include('layout/header') ?>

<body id="body" class="dark-sidebar">
    <?= view('layout/sidebar') ?>
    <?= view('layout/topbar') ?>
    <div class="page-wrapper">
        <div class="page-content-tab">
            <div class="container-fluid">
                <?= $this->renderSection('content') ?>
            </div>
            <?= view('layout/footer') ?>
        </div>
    </div>
    <script src="<?= base_url(''); ?>/assets/js/app.js"></script>
    <script src="<?= base_url(''); ?>/assets/js/jquery-3.6.3.min.js"></script>
    <script src="<?= base_url(''); ?>/assets/plugins/sweet-alert2/sweetalert2.min.js"></script>

    <?= $this->include('layout/sweetAlert') ?>
    <?= $this->renderSection('script') ?>
</body>

</html>