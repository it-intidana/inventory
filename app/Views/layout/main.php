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
    <script>
        function showNotification(title, options, url) {
            if (!("Notification" in window)) {
                alert("This browser does not support desktop notification");
            } else if (Notification.permission === "granted") {
                let notification = new Notification(title, options);

                notification.onclick = function (event) {
                    event.preventDefault();
                    window.location.href = url;
                };

            } else if (Notification.permission !== "denied") {
                Notification.requestPermission().then(function (permission) {
                    if (permission === "granted") {
                        let notification = new Notification(title, options);

                        notification.onclick = function (event) {
                            event.preventDefault();
                            window.location.href = url;
                        };
                    }
                });
            }
        }

        function checkNewPinjam() {
            $.ajax({
                url: '<?= base_url('cekpinjam') ?>',
                method: 'GET',
                dataType: 'json',
                success: function (response) {
                    if (response.newData) {
                        showNotification('Data Baru!', {
                            body: 'Terdapat peminjaman barang.',
                            icon: '<?= base_url('assets/images/favicon.ico') ?>'
                        }, '<?= base_url('pinjam/list') ?>');
                    }
                }
            });
        }

        setInterval(checkNewPinjam, 5000);        
    </script>
    <?= $this->include('layout/sweetAlert') ?>
    <?= $this->renderSection('script') ?>
</body>

</html>