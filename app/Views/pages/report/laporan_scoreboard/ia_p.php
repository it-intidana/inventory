<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Target & Achievement IA +</h4>
      </div><!--end card-header-->
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="target_ia_p">
            <thead class="thead-light">
              <tr>
                <th>#</th>
                <?php for ($i = 1; $i <=  $week; $i++) { ?>
                  <th>Booking W<?= $i ?></th>
                  <th>IA + w <?= $i ?></th>
                <?php } ?>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Target</td>
                <?php for ($i = 1; $i <=  $week; $i++) {
                ?>
                  <td>
                    <?= number_format($w_booking) ?>
                  </td>
                  <td>
                    <?= number_format($w_ia_p) ?>
                  </td>
                <?php } ?>
              </tr>
              <tr>
                <td>Achievement</td>
                <?php foreach ($nasabah_ia_p as $item) { ?>
                  <?php if ($item['booking'] >= $w_booking) { ?>
                    <td class="bg-success">
                      <?= number_format($item['booking'])  ?>
                    </td>
                  <?php  } else { ?>
                    <td class="bg-danger">
                      <?= number_format($item['booking'])  ?>
                    </td>
                  <?php } ?>
                  <?php if ($item['count_nasabah'] >= $w_ia) { ?>
                    <td class="bg-success">
                      <?= $item['count_nasabah'] ?>
                    </td>
                  <?php  } else { ?>
                    <td class="bg-danger">
                      <?= $item['count_nasabah'] ?>
                    </td>
                  <?php } ?>
                <?php } ?>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title"><?= $title ?> AO IA +</h4>
      </div><!--end card-header-->
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="ao_ia_p">
            <thead class="thead-light">
              <tr>
                <th rowspan="2">No</th>
                <th rowspan="2">Nama Ao</th>
                <?php for ($i = 1; $i <=  $week; $i++) { ?>
                  <th colspan="2" class="bg-center">Minggu <?= $i ?></th>
                <?php } ?>
              </tr>
              <tr>
                <?php for ($i = 1; $i <=  $week; $i++) { ?>
                  <th>Booking</th>
                  <th>IA +</th>
                <?php } ?>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($ao_ia_p as $item) { ?>
                <tr>
                  <td>
                    <?= $no++ ?>
                  </td>
                  <td>
                    <?= $item['ac_nama_ao'] ?>
                  </td>
                  <?php foreach ($item['nasabah'] as $weekAO) { ?>
                    <td>
                      <?= number_format($weekAO['booking'])  ?>
                    </td>
                    <td>
                      <?= $weekAO['count_nasabah'] ?>
                    </td>
                  <?php } ?>
                </tr>
              <?php    } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>