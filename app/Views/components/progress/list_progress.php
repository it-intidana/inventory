<?php $divisi = [
    "", "Pengajuan IA", "MAK", "SPPK",
    "PK Hari Ini", "Sudah PK Menunggu Cair", "PK Cair"
];

?>

<?php if ($progress['tp_progress_id'] == '1A') { ?>
    Pengajuan IA Positif
<?php } else if ($progress['tp_progress_id'] == '1B') { ?>
    Dokumen Lengkap
<?php } else if ($progress['tp_progress_id'] == '1S') { ?>
    Slik
<?php  } else { ?>
    <?= $divisi[$progress['tp_progress_id']] ?>
    <?php if ($progress['tp_progress_id'] == '3') { ?>
        <?php if ($progress['tp_businesscd'] == 'S') { ?>
            SME
        <?php } else { ?>
            KCU
        <?php } ?>
    <?php } ?>
<?php } ?>