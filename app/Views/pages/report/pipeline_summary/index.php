<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="page-title-box">
    <h4 class="page-title"><?= $title ?></h4>
  </div>
</div>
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
                <th>Cabang</th>
                <th>Pengajuan</th>
                <th>Nominal Pengajuan</th>
                <th>Rekomendasi Plafond</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($pk_done as $item) { ?>
                <tr>
                  <td>
                    <?= $no++ ?>
                  </td>
                  <td>
                    <?= $item['pb_brnnm'] ?>
                  </td>
                  <td>
                    <?= $item['count_nasabah'] ?>
                  </td>
                  <td>
                    <?= number_format($item['plafond']) ?>
                  </td>
                  <td>
                    <?= number_format($item['rekomendasi_plafond']) ?>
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
        <h4 class="card-title">PK</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="pkHari">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>Cabang</th>
                <th>Pengajuan</th>
                <th>Nominal Pengajuan</th>
                <th>Rekomendasi Plafond</th>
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
                    <?= $item['pb_brnnm'] ?>
                  </td>
                  <td>
                    <?= $item['count_nasabah'] ?>
                  </td>
                  <td>
                    <?= number_format($item['plafond']) ?>
                  </td>
                  <td>
                    <?= number_format($item['rekomendasi_plafond']) ?>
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
                <th>Cabang</th>
                <th>Pengajuan</th>
                <th>Nominal Pengajuan</th>
                <th>Rekomendasi Plafond</th>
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
                    <?= $item['pb_brnnm'] ?>
                  </td>
                  <td>
                    <?= $item['count_nasabah'] ?>
                  </td>
                  <td>
                    <?= number_format($item['plafond']) ?>
                  </td>
                  <td>
                    <?= number_format($item['rekomendasi_plafond']) ?>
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
                <th>Cabang</th>
                <th>Pengajuan</th>
                <th>Nominal Pengajuan</th>
                <th>Rekomendasi Plafond</th>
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
                    <?= $item['pb_brnnm'] ?>
                  </td>
                  <td>
                    <?= $item['count_nasabah'] ?>
                  </td>
                  <td>
                    <?= number_format($item['plafond']) ?>
                  </td>
                  <td>
                    <?= number_format($item['rekomendasi_plafond']) ?>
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
                <th>Cabang</th>
                <th>Pengajuan</th>
                <th>Nominal Pengajuan</th>
                <th>Rekomendasi Plafond</th>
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
                    <?= $item['pb_brnnm'] ?>
                  </td>
                  <td>
                    <?= $item['count_nasabah'] ?>
                  </td>
                  <td>
                    <?= number_format($item['plafond']) ?>
                  </td>
                  <td>
                    <?= number_format($item['rekomendasi_plafond']) ?>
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
                <th>Cabang</th>
                <th>Pengajuan</th>
                <th>Nominal Pengajuan</th>
                <th>Rekomendasi Plafond</th>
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
                    <?= $item['pb_brnnm'] ?>
                  </td>
                  <td>
                    <?= $item['count_nasabah'] ?>
                  </td>
                  <td>
                    <?= number_format($item['plafond']) ?>
                  </td>
                  <td>
                    <?= number_format($item['rekomendasi_plafond']) ?>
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
                <th>Cabang</th>
                <th>Pengajuan</th>
                <th>Nominal Pengajuan</th>
                <th>Rekomendasi Plafond</th>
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
                    <?= $item['pb_brnnm'] ?>
                  </td>
                  <td>
                    <?= $item['count_nasabah'] ?>
                  </td>
                  <td>
                    <?= number_format($item['plafond']) ?>
                  </td>
                  <td>
                    <?= number_format($item['rekomendasi_plafond']) ?>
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

  const ia_p = new simpleDatatables.DataTable("#ia_p", {
    searchable: true,
    fixedHeight: false,
  })

  const ia = new simpleDatatables.DataTable("#ia", {
    searchable: true,
    fixedHeight: false,
  })
</script>
<?= $this->endSection() ?>