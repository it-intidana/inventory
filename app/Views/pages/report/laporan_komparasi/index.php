<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="page-title-box">
    <h4 class="page-title"><?= $title ?></h4>
  </div>
</div>
<div class="row">
  <div class="col-lg-12">
    <div class="d-flex justify-content-between mb-3">
      <div class="align-self-center">
        <a class="btn btn-sm btn-primary" href="<?= base_url('compare-report/import') ?>">Import data <?= $title ?></a>
      </div>
    </div>
  </div>
</div>
<!-- Start Chart -->
<div class="row">
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Pie Chart</h4>
      </div>
      <div class="card-body">
        <div class="chart-demo">
          <div id="apex_pie1" class="apex-charts"></div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Bar Chart</h4>
      </div>
      <div class="card-body">
        <div class="chart-demo">
          <div id="apex_column1" class="apex-charts"></div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- End Chart -->
<!-- Start data same -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">List Data Sesuai <?= $title ?></h4>
      </div><!--end card-header-->
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="same">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>Nama Debitur</th>
                <th>Cabang/Unit</th>
                <th>Progress Excel</th>
                <th>Progress IBI</th>
                <th>Status Excel</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              $progress = [
                "", "Start", "MAK", "SPPK",
                "PK", "PK Menunggu Cair", "PK Cair"
              ];
              foreach ($same as $item) : ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['name'] ?></td>
                  <td><?= $item['cabang'] ?></td>
                  <td><?= $item['progress_compare'] ?></td>
                  <td>
                    <?php if ($item['progress_ibi'] == '1A') { ?>
                      IA Positif
                    <?php } elseif ($item['progress_ibi'] == '1B') { ?>
                      Dokumen Lengkap
                    <?php  } else { ?>
                      <?= $progress[$item['progress_ibi']] ?>
                    <?php } ?>
                  </td>
                  <td><?= $item['rcp_status'] ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div> <!-- end col -->
</div>
<!-- End data same -->
<!-- Start data not same -->
<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">List Data Tidak Sesuai <?= $title ?></h4>
      </div><!--end card-header-->
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="not_same">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>Nama Debitur</th>
                <th>Cabang/Unit</th>
                <th>Progress Excel</th>
                <th>Progress IBI</th>
                <th>Status Excel</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              $progress = [
                "", "IA", "MAK", "SPPK",
                "PK", "PK Menunggu Cair", "PK Cair"
              ];
              foreach ($not_same as $item) : ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['name'] ?></td>
                  <td><?= $item['cabang'] ?></td>
                  <td><?= $item['progress_compare'] ?></td>
                  <td>
                    <?php if ($item['progress_ibi'] == '1A') { ?>
                      IA Positif
                    <?php } elseif ($item['progress_ibi'] == '1B') { ?>
                      Dokumen Lengkap
                    <?php  } else { ?>
                      <?= $progress[$item['progress_ibi']] ?>
                    <?php } ?>
                  </td>
                  <td><?= $item['rcp_status'] ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div> <!-- end col -->
</div>
<!-- End data not same -->
<!-- Start data not found -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">List Data Tidak Ditemukan <?= $title ?></h4>
      </div><!--end card-header-->
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="not_found">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>Nama Debitur</th>
                <th>Cabang/Unit</th>
                <th>Progress Excel</th>
                <th>Status Excel</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              $progress = [
                "", "IA", "MAK", "SPPK",
                "PK", "PK Menunggu Cair", "PK Cair"
              ];
              foreach ($not_found as $item) : ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['name'] ?></td>
                  <td><?= $item['cabang'] ?></td>
                  <td><?= $item['progress_compare'] ?></td>
                  <td><?= $item['rcp_status'] ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div> <!-- end col -->
</div>
<!-- Start data not found -->
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
<script src="<?= base_url(''); ?>/assets/pages/datatable.init.js"></script>
<script src="<?= base_url(''); ?>/assets/plugins/apexcharts/apexcharts.min.js"></script>
<script>
  const same = new simpleDatatables.DataTable("#same", {
    searchable: true,
    fixedWidth: true,
    sortable: false
  })

  const not_same = new simpleDatatables.DataTable("#not_same", {
    searchable: true,
    fixedWidth: true,
    sortable: false
  })

  const not_found = new simpleDatatables.DataTable("#not_found", {
    searchable: true,
    fixedWidth: true,
    sortable: false
  })
</script>

<script>
  var dataSame = <?= json_encode($same); ?>;
  var dataNotSame = <?= json_encode($not_same); ?>;
  var dataNotFound = <?= json_encode($not_found); ?>;
  var countSame = dataSame.length;
  var countNotSame = dataNotSame.length;
  var countNotFound = dataNotFound.length;

  var options = {
    chart: {
      height: 412,
      type: 'pie',
      toolbar: {
        show: true
      },
    },
    stroke: {
      show: true,
      width: 2,
      colors: ['transparent']
    },
    series: [countSame, countNotSame, countNotFound],
    labels: ["Sesuai", "Tidak Sesuai", "#N/A"],
    colors: ["#3e4444", "#4a8af6", "#fbc659"],
    legend: {
      show: true,
      position: 'bottom',
      horizontalAlign: 'center',
      verticalAlign: 'middle',
      floating: false,
      fontSize: '14px',
      offsetX: 0,
      offsetY: 6
    },
    responsive: [{
      breakpoint: 600,
      options: {
        chart: {
          height: 240
        },
        legend: {
          show: true
        },
      }
    }]
  }

  var chart = new ApexCharts(
    document.querySelector("#apex_pie1"),
    options
  );

  chart.render();

  // Improvement
  const branches = [{
      name: 'KC BEKASI - AHMAD YANI',
      alias: 'Bekasi Ahmad Yani'
    },
    {
      name: 'KC BEKASI - KALIMALANG',
      alias: 'Bekasi Kalimalang'
    },
    {
      name: 'KK CIMONE',
      alias: 'Cimone'
    },
    {
      name: 'KK CIPULIR',
      alias: 'Cipulir'
    },
    {
      name: 'KC FATMAWATI',
      alias: 'Fatmawati'
    },
    {
      name: 'KC TANGERANG',
      alias: 'Tangerang'
    }
  ];

  const counts = branches.map(branch => {
    const countSame = dataSame.filter(item => item.cabang === branch.name).length;
    const countNotSame = dataNotSame.filter(item => item.cabang === branch.name).length;
    const countNotFound = dataNotFound.filter(item => item.cabang === branch.name).length;

    return {
      name: branch.alias,
      countSame,
      countNotSame,
      countNotFound
    };
  });


  var options = {
    chart: {
      height: 380,
      type: 'bar',
      toolbar: {
        show: true
      },
    },
    plotOptions: {
      bar: {
        horizontal: false,
        endingShape: 'rounded',
        columnWidth: '60%',
        dataLabels: {
          position: 'top', // top, center, bottom
        },
      },
    },
    dataLabels: {
      enabled: true,
      offsetY: -20,
    },
    stroke: {
      show: true,
      width: 2,
      colors: ['transparent']
    },
    colors: ["#3e4444", "#4a8af6", "#fbc659"],
    series: [{
      name: 'Sesuai',
      data: counts.map(branch => branch.countSame)
    }, {
      name: 'Tidak Sesuai',
      data: counts.map(branch => branch.countNotSame)
    }, {
      name: '#N/A',
      data: counts.map(branch => branch.countNotFound)
    }],
    xaxis: {
      categories: counts.map(branch => branch.name),
      axisBorder: {
        show: true,
        color: '#bec7e0',
      },
      axisTicks: {
        show: true,
        color: '#bec7e0',
      },
    },
    legend: {
      offsetY: 6,
    },
    yaxis: {
      title: {
        text: ''
      }
    },
    fill: {
      opacity: 1

    },
    legend: {
      show: true,
      position: 'bottom',
      horizontalAlign: 'center',
      verticalAlign: 'middle',
      floating: false,
      fontSize: '14px',
      offsetX: 0,
      offsetY: 6
    },
    grid: {
      row: {
        colors: ['transparent', 'transparent'], // takes an array which will be repeated on columns
        opacity: 0.2
      },
      borderColor: '#f1f3fa'
    },
    tooltip: {
      y: {
        formatter: function(val) {
          return val
        }
      }
    }
  }

  var chart = new ApexCharts(
    document.querySelector("#apex_column1"),
    options
  );

  chart.render();
</script>


<?= $this->endSection() ?>