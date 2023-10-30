<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="page-title-box">
    <h4 class="page-title ">
      <?php
      if (isset($branch['pb_brnnm'])) {
        $branch = $branch['pb_brnnm'];
      }
      echo "{$title} {$branch} ({$start_date} - {$end_date})";
      ?></h4>
  </div>
</div>
<div class="row">
  <div class="col-lg-12">
    <div class="d-flex justify-content-between mb-3">
      <div class="align-self-center">
        <a class="btn btn-sm btn-primary" href="<?= base_url('pipeline') ?>">Kembali</a>
      </div>
    </div>
  </div>
</div>
<!-- PK cair start -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">PK Cair</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="pkCair">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>IBI ID</th>
                <th>Nama Debitur</th>
                <th>Cabang/Unit</th>
                <th>Nama AO</th>
                <th>Plafond</th>
                <th>Tanggal PK</th>
                <th>Jenis Usaha</th>
                <th>Status</th>
                <th>Keterangan</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($pkCair as $item) { ?>
                <tr>
                  <td>
                    <?= $no++ ?>
                  </td>
                  <td>
                    <a href="<?= base_url('pipeline/detail/' . $item['ti_id']) ?>" class="text-warning text-decoration-underline">
                      <?= $item['ti_id'] . '/' . date("m/Y", strtotime($item['ti_update_dte'])) ?>
                    </a>
                  </td>
                  <td><?= $item['ti_nama_calon_debitur'] ?></td>
                  <td><?= $item['pb_brnnm'] ?></td>
                  <td><?= $item['ac_nama_ao'] ?></td>
                  <td><?= number_format($item['ti_plafond']) ?></td>
                  <td><?= date("d/m/Y", strtotime($item['ti_date'])) ?></td>
                  <td><?= $item['jns_usaha'] ?></td>
                  <td><?= $item['status_credit'] ?></td>
                  <td>
                    <?= $item['ti_keterangan'] ?>
                  </td>
                </tr>
              <?php } ?>

            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- PK cair end -->
<!-- Sudah PK meunggu cair start -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Sudah PK Menunggu Cair</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="sudahPK">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>IBI ID</th>
                <th>Nama Debitur</th>
                <th>Cabang/Unit</th>
                <th>Nama AO</th>
                <th>Plafond</th>
                <th>Tanggal PK</th>
                <th>Jenis Usaha</th>
                <th>Status</th>
                <th>Keterangan</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($pkDone as $item) { ?>
                <tr>
                  <td>
                    <?= $no++ ?>
                  </td>
                  <td>
                    <a href="<?= base_url('pipeline/detail/' . $item['ti_id']) ?>" class="text-warning text-decoration-underline">
                      <?= $item['ti_id'] . '/' . date("m/Y", strtotime($item['ti_update_dte'])) ?>
                    </a>
                  </td>
                  <td><?= $item['ti_nama_calon_debitur'] ?></td>
                  <td><?= $item['pb_brnnm'] ?></td>
                  <td><?= $item['ac_nama_ao'] ?></td>
                  <td><?= number_format($item['ti_plafond']) ?></td>
                  <td><?= date("d/m/Y", strtotime($item['ti_date'])) ?></td>
                  <td><?= $item['jns_usaha'] ?></td>
                  <td><?= $item['status_credit'] ?></td>
                  <td>
                    <?= $item['ti_keterangan'] ?>
                  </td>
                </tr>
              <?php } ?>

            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Sudah PK meunggu cair end -->
<!-- PK hari ini start -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">PK Hari Ini</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="pkHari">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>IBI ID</th>
                <th>Nama Debitur</th>
                <th>Cabang/Unit</th>
                <th>Nama AO</th>
                <th>Plafond</th>
                <th>Tanggal PK</th>
                <th>Jenis Usaha</th>
                <th>Status</th>
                <th>Keterangan</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($pkHari as $item) { ?>
                <tr>
                  <td>
                    <?= $no++ ?>
                  </td>
                  <td>
                    <a href="<?= base_url('pipeline/detail/' . $item['ti_id']) ?>" class="text-warning text-decoration-underline">
                      <?= $item['ti_id'] . '/' . date("m/Y", strtotime($item['ti_update_dte'])) ?>
                    </a>
                  </td>
                  <td><?= $item['ti_nama_calon_debitur'] ?></td>
                  <td><?= $item['pb_brnnm'] ?></td>
                  <td><?= $item['ac_nama_ao'] ?></td>
                  <td><?= number_format($item['ti_plafond']) ?></td>
                  <td><?= date("d/m/Y", strtotime($item['ti_date'])) ?></td>
                  <td><?= $item['jns_usaha'] ?></td>
                  <td><?= $item['status_credit'] ?></td>
                  <td>
                    <?= $item['ti_keterangan'] ?>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- PK hari ini end -->
<!-- SPPK KCU start -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">SPPK KCU</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="kcu">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>IBI ID</th>
                <th>Nama Debitur</th>
                <th>Cabang/Unit</th>
                <th>Nama AO</th>
                <th>Plafond</th>
                <th>Tanggal SPPK</th>
                <th>Jenis Usaha</th>
                <th>Status</th>
                <th>Rencana PK</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($kcu as $item) { ?>
                <tr>
                  <td>
                    <?= $no++ ?>
                  </td>
                  <td>
                    <a href="<?= base_url('pipeline/detail/' . $item['ti_id']) ?>" class="text-warning text-decoration-underline">
                      <?= $item['ti_id'] . '/' . date("m/Y", strtotime($item['ti_update_dte'])) ?>
                    </a>
                  </td>
                  <td><?= $item['ti_nama_calon_debitur'] ?></td>
                  <td><?= $item['pb_brnnm'] ?></td>
                  <td><?= $item['ac_nama_ao'] ?></td>
                  <td><?= number_format($item['ti_plafond']) ?></td>
                  <td><?= date("d/m/Y", strtotime($item['ti_date'])) ?></td>
                  <td><?= $item['jns_usaha'] ?></td>
                  <td><?= $item['status_credit'] ?></td>
                  <td>
                    <?= $item['ti_keterangan'] ?>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- SPPK KCU end -->
<!-- SPPK SME start -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">SPPK SME</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="sme">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>IBI ID</th>
                <th>Nama Debitur</th>
                <th>Cabang/Unit</th>
                <th>Nama AO</th>
                <th>Plafond</th>
                <th>Tanggal SPPK</th>
                <th>Jenis Usaha</th>
                <th>Status</th>
                <th>Rencana PK</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($sme as $item) { ?>
                <tr>
                  <td>
                    <?= $no++ ?>
                  </td>
                  <td>
                    <a href="<?= base_url('pipeline/detail/' . $item['ti_id']) ?>" class="text-warning text-decoration-underline">
                      <?= $item['ti_id'] . '/' . date("m/Y", strtotime($item['ti_update_dte'])) ?>
                    </a>
                  </td>
                  <td><?= $item['ti_nama_calon_debitur'] ?></td>
                  <td><?= $item['pb_brnnm'] ?></td>
                  <td><?= $item['ac_nama_ao'] ?></td>
                  <td><?= $item['ti_plan'] == "IA_P" ? "IA +" : $item['ti_plan']  ?></td>
                  <td><?= $item['ti_chg_iap'] == null ? '-' : date('d/m/Y', strtotime($item['ti_chg_iap'])) ?></td>
                  <td><?= number_format($item['ti_plafond']) ?></td>
                  <td><?= date("d/m/Y", strtotime($item['ti_date'])) ?></td>
                  <td><?= $item['jns_usaha'] ?></td>
                  <td><?= $item['status_credit'] ?></td>
                  <td>
                    <?= $item['ti_keterangan'] ?>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- SPPK SME end -->
<!-- MAK start -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">MAK</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="mak">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>IBI ID</th>
                <th>Nama Debitur</th>
                <th>Cabang/Unit</th>
                <th>Nama AO</th>
                <th>Plafond</th>
                <th>Tanggal MAK</th>
                <th>Jenis Usaha</th>
                <th>Status</th>
                <th>Keterangan</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($mak as $item) { ?>
                <tr>
                  <td>
                    <?= $no++ ?>
                  </td>
                  <td>
                    <a href="<?= base_url('pipeline/detail/' . $item['ti_id']) ?>" class="text-warning text-decoration-underline">
                      <?= $item['ti_id'] . '/' . date("m/Y", strtotime($item['ti_update_dte'])) ?>
                    </a>
                  </td>
                  <td><?= $item['ti_nama_calon_debitur'] ?></td>
                  <td><?= $item['pb_brnnm'] ?></td>
                  <td><?= $item['ac_nama_ao'] ?></td>
                  <td><?= number_format($item['ti_plafond']) ?></td>
                  <td><?= date("d/m/Y", strtotime($item['ti_date'])) ?></td>
                  <td><?= $item['jns_usaha'] ?></td>
                  <td><?= $item['status_credit'] ?></td>
                  <td>
                    <?= $item['ti_keterangan'] ?>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- MAK end -->
<!-- Dokumen lengkap start -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Dokumen Lengkap</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="doc_lengkap">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>IBI ID</th>
                <th>Nama Debitur</th>
                <th>Cabang/Unit</th>
                <th>Nama AO</th>
                <th>Plafond</th>
                <th>Jenis Usaha</th>
                <th>Status</th>
                <th>Keterangan</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($doc as $item) { ?>
                <tr>
                  <td>
                    <?= $no++ ?>
                  </td>
                  <td>
                    <a href="<?= base_url('pipeline/detail/' . $item['ti_id']) ?>" class="text-warning text-decoration-underline">
                      <?= $item['ti_id'] . '/' . date("m/Y", strtotime($item['ti_update_dte'])) ?>
                    </a>
                  </td>
                  <td><?= $item['ti_nama_calon_debitur'] ?></td>
                  <td><?= $item['pb_brnnm'] ?></td>
                  <td><?= $item['ac_nama_ao'] ?></td>
                  <td><?= number_format($item['ti_plafond']) ?></td>
                  <td><?= $item['jns_usaha'] ?></td>
                  <td><?= $item['status_credit'] ?></td>
                  <td>
                    <?= $item['ti_keterangan'] ?>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Dokumen lengkap end -->
<!-- IA + Start -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">IA +</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="ia_p">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>IBI ID</th>
                <th>Nama Debitur</th>
                <th>Cabang/Unit</th>
                <th>Nama AO</th>
                <th>Plafond</th>
                <th>Jenis Usaha</th>
                <th>Status</th>
                <th>Keterangan</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($ia_p as $item) { ?>
                <tr>
                  <td>
                    <?= $no++ ?>
                  </td>
                  <td>
                    <a href="<?= base_url('pipeline/detail/' . $item['ti_id']) ?>" class="text-warning text-decoration-underline">
                      <?= $item['ti_id'] . '/' . date("m/Y", strtotime($item['ti_update_dte'])) ?>
                    </a>
                  </td>
                  <td><?= $item['ti_nama_calon_debitur'] ?></td>
                  <td><?= $item['pb_brnnm'] ?></td>
                  <td><?= $item['ac_nama_ao'] ?></td>
                  <td><?= number_format($item['ti_plafond']) ?></td>
                  <td><?= $item['jns_usaha'] ?></td>
                  <td><?= $item['status_credit'] ?></td>
                  <td>
                    <?= $item['ti_keterangan'] ?>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- IA + End -->
<!-- Slik  Start -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Slik</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="slik">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>IBI ID</th>
                <th>Nama Debitur</th>
                <th>Cabang/Unit</th>
                <th>Nama AO</th>
                <th>Plafond</th>
                <th>Jenis Usaha</th>
                <th>Status</th>
                <th>Keterangan</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($slik as $item) { ?>
                <tr>
                  <td>
                    <?= $no++ ?>
                  </td>
                  <td>
                    <a href="<?= base_url('pipeline/detail/' . $item['ti_id']) ?>" class="text-warning text-decoration-underline">
                      <?= $item['ti_id'] . '/' . date("m/Y", strtotime($item['ti_update_dte'])) ?>
                    </a>
                  </td>
                  <td><?= $item['ti_nama_calon_debitur'] ?></td>
                  <td><?= $item['pb_brnnm'] ?></td>
                  <td><?= $item['ac_nama_ao'] ?></td>
                  <td><?= number_format($item['ti_plafond']) ?></td>
                  <td><?= $item['jns_usaha'] ?></td>
                  <td><?= $item['status_credit'] ?></td>
                  <td>
                    <?= $item['ti_keterangan'] ?>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Slik  End -->
<!-- IA  Start -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">IA</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="ia">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>IBI ID</th>
                <th>Nama Debitur</th>
                <th>Cabang/Unit</th>
                <th>Nama AO</th>
                <th>Plafond</th>
                <th>Jenis Usaha</th>
                <th>Status</th>
                <th>Keterangan</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($ia as $item) { ?>
                <tr>
                  <td>
                    <?= $no++ ?>
                  </td>
                  <td>
                    <a href="<?= base_url('pipeline/detail/' . $item['ti_id']) ?>" class="text-warning text-decoration-underline">
                      <?= $item['ti_id'] . '/' . date("m/Y", strtotime($item['ti_update_dte'])) ?>
                    </a>
                  </td>
                  <td><?= $item['ti_nama_calon_debitur'] ?></td>
                  <td><?= $item['pb_brnnm'] ?></td>
                  <td><?= $item['ac_nama_ao'] ?></td>
                  <td><?= number_format($item['ti_plafond']) ?></td>
                  <td><?= $item['jns_usaha'] ?></td>
                  <td><?= $item['status_credit'] ?></td>
                  <td>
                    <?= $item['ti_keterangan'] ?>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- IA  End -->

<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
<script>
  const pkCair = new simpleDatatables.DataTable("#pkCair", {
    searchable: true,
    fixedHeight: false,
  })
  const sudahPK = new simpleDatatables.DataTable("#sudahPK", {
    searchable: true,
    fixedHeight: false,
  })
  const pkHari = new simpleDatatables.DataTable("#pkHari", {
    searchable: true,
    fixedHeight: false,
  })
  const kcu = new simpleDatatables.DataTable("#kcu", {
    searchable: true,
    fixedHeight: false,
  })
  const sme = new simpleDatatables.DataTable("#sme", {
    searchable: true,
    fixedHeight: false,
  })
  const mak = new simpleDatatables.DataTable("#mak", {
    searchable: true,
    fixedHeight: false,
  })

  const doc_lengkap = new simpleDatatables.DataTable("#doc_lengkap", {
    searchable: true,
    fixedHeight: false,
  })
  const ia_p = new simpleDatatables.DataTable("#ia_p", {
    searchable: true,
    fixedHeight: false,
  })

  const slik = new simpleDatatables.DataTable("#slik  ", {
    searchable: true,
    fixedHeight: false,
  })

  const ia = new simpleDatatables.DataTable("#ia", {
    searchable: true,
    fixedHeight: false,
  })
</script>
<?= $this->endSection() ?>