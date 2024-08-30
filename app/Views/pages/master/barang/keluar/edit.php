<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?= $this->include('layout/listErrors') ?>
<div class="row mt-4">
  <form action="<?= base_url('barang/keluar/update/' . $room['tbk_id']) ?>" class="mb-4" method="POST"
    enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="col-lg-12">
      <div class="card">
        <div class="card-header">
          <h4 class="card-title">Edit Request Barang Keluar</h4>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
            <?php if ($barang['tb_jenis'] == "ATK - ART") { ?>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Barang</label>
                <div class="col-sm-9">
                  <select class="form-select select2" name="nama" id="pilih-barang" required>
                    <option selected disabled>-PILIH-</option>
                    <?php
                    $jenisBarang = [];
                    foreach ($atk as $item) {
                      $jenisBarang[$item['tb_jenis']][] = $item;
                    }
                    foreach ($jenisBarang as $jenis => $items): ?>
                      <optgroup label="<?= $jenis ?>">
                        <?php foreach ($items as $item): ?>
                          <option value="<?= $item['tb_id'] ?>" data-jenis="<?= $item['tb_jenis'] ?>"
                            <?= $room['tb_id'] == $item['tb_id'] ? 'selected' : '' ?>>
                            <?= $item['tb_name'] ?>
                          </option>
                        <?php endforeach; ?>
                      </optgroup>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
              <?php } ?>
              <?php if ($barang['tb_jenis'] == "NON - ATK") { ?>
                <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Barang</label>
                <div class="col-sm-9">
                  <select class="form-select select2" name="nama" id="pilih-barang" required>
                    <option selected disabled>-PILIH-</option>
                    <?php
                    $jenisBarang = [];
                    foreach ($nonatk as $item) {
                      $jenisBarang[$item['tb_jenis']][] = $item;
                    }
                    foreach ($jenisBarang as $jenis => $items): ?>
                      <optgroup label="<?= $jenis ?>">
                        <?php foreach ($items as $item): ?>
                          <option value="<?= $item['tb_id'] ?>" data-jenis="<?= $item['tb_jenis'] ?>"
                            <?= $room['tb_id'] == $item['tb_id'] ? 'selected' : '' ?>>
                            <?= $item['tb_name'] ?>
                          </option>
                        <?php endforeach; ?>
                      </optgroup>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
              <?php } ?>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Tanggal Keluar</label>
                <div class="col-sm-9">
                  <input class="form-control" name="date" type="date" id="date" value="<?= $room['tbk_date'] ?>"
                    min="<?= date('Y-m-d') ?>">
                </div>
              </div>
              <?php if ($barang['tb_jenis'] == "NON - ATK") { ?>
              <div class="mb-3 row" id="sampaiTanggalContainer">
                <label class="col-sm-3 col-form-label text-end">Sampai Tanggal</label>
                <div class="col-sm-9">
                  <input class="form-control" name="dateselesai" type="date" id="dateselesai"
                    value="<?= $room['tbk_selesai'] ?>" min="<?= date('Y-m-d') ?>">
                </div>
              </div>
              <?php } ?>
              <?php if ($barang['tb_jenis'] == "ATK - ART") { ?>
              <div class="mb-3 row" id="pengguna">
              <label class="col-sm-3 col-form-label text-end">User Penerima Barang</label>
              <div class="col-sm-9">
              <select class="form-select select2" name="pengguna" id="pengguna">
                <option selected disabled>-PILIH-</option>
                  <?php foreach ($user as $item) { ?>
                <option value="<?= $item['tu_id'] ?>" <?= in_array($item['tu_id'], $tbk_users) ? 'selected' : '' ?>>
                <?= $item['tu_nama'] ?> - <?= $item['department_name'] ?>
                </option>
                  <?php } ?>
              </select>
              </div>
              </div>
              <?php } ?>
            </div>            
            <div class="col-lg-6 mt-4">
            <?php if ($barang['tb_jenis'] == "ATK - ART") { ?>
            <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Jumlah Keluar</label>
                <div class="col-sm-9">
                  <input class="form-control" type="number" value="<?= $room['tbk_jumlahkeluar'] ?>" name="jumlah" min="1" max="100"
                    required>
                </div>
              </div>
              <?php } ?>
            <?php if ($barang['tb_jenis'] == "NON - ATK") { ?>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Jumlah Keluar</label>
                <div class="col-sm-9">
                  <input class="form-control" type="number" id="jumlahInput" value="<?= $room['tbk_jumlahkeluar'] ?>" name="jumlah" min="1" max="100"
                    readonly>
                </div>
              </div>
              <?php } ?>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Keperluan</label>
                <div class="col-sm-9">
                  <textarea class="form-control" type="text" name="desc"
                    rows="3"><?= $room['tbk_keperluan'] ?></textarea>
                </div>
              </div>
            </div>
          </div>
          <?php if ($barang['tb_jenis'] == "NON - ATK") { ?>
            <div class="container mt-5">
              <a id="addFormButton" class="btn btn-primary mb-3">+</a>
              <div id="formContainer">
                <?php foreach ($inventaris as $index => $inv): ?>
                  <div class="card mb-3" id="form-<?= $index + 1 ?>">
                    <div class="card-header">
                      <div class="row align-items-center">
                        <div class="col">
                          <h4 class="card-title">Input Data Inventaris <?= $index + 1 ?></h4>
                        </div>
                        <div class="col-auto">
                          <a type="button" class="btn btn-danger btn-md removeFormButton" data-id="<?= $index + 1 ?>">-</a>
                        </div>
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-6 mb-3">
                          <label class="form-label">No Inventaris</label>
                          <select class="form-select no-inventaris select2" name="noinv-<?= $index + 1 ?>"
                            id="no-inventaris-<?= $index + 1 ?>">
                            <option selected disabled>-PILIH-</option>
                            <?php foreach ($inventaris as $item) { ?>
                              <option value="<?= $item['tbi_noinv'] ?>" <?= $item['tbi_noinv'] == $inv['tbi_noinv'] ? 'selected' : '' ?>>
                                <?= $item['tbi_noinv'] ?>
                              </option>
                            <?php } ?>
                          </select>
                        </div>
                        <div class="col-md-6 mb-3">
                          <label class="form-label">User</label>
                          <select class="form-select select2" name="user-<?= $index + 1 ?>">
                            <option selected disabled>-PILIH-</option>
                            <?php foreach ($user as $item) { ?>
                              <option value="<?= $item['tu_id'] ?>" <?= $item['tu_id'] == $inv['tbi_user_at'] ? 'selected' : '' ?>>
                                <?= $item['tu_nama'] ?> - <?= $item['department_name'] ?>
                              </option>
                            <?php } ?>
                          </select>
                        </div>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php } ?>
          <div class="col-sm-12 text-end">
            <button type="submit" class="btn btn-primary px-4 me-2">Perbarui</button>
            <a href="<?= base_url('barang/keluar') ?>" class="btn btn-secondary px-4">Kembali</a>
          </div>
        </div>
      </div>
  </form>
</div>

<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
  $(document).ready(function () {
    $('input[name="satuan"]').on('input', function () {
      var num = $(this).val().replace(/\./g, '');
      if (num != '' && !isNaN(num)) {
        $(this).val(formatNumber(num));
      }
    });
  });

  function formatNumber(num) {
    return num.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.');
  }
</script>
<script>
  $(document).ready(function () {
    $('.select2').select2({
      placeholder: '-Pilih-',
      allowClear: true
    });
  });
</script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    let formContainer = document.getElementById("formContainer");
    let jumlahBarangMasuk = document.getElementById("jumlahBarangMasuk");
    let pilihBarang = document.getElementById("pilih-barang");
    let hasInventaris = <?= json_encode($hasInventaris) ?>; // Mendapatkan nilai dari PHP

    pilihBarang.addEventListener("change", function () {
        updateForms();
    });

    jumlahBarangMasuk.addEventListener("input", function () {
        updateForms();
    });

    function updateForms() {
        formContainer.innerHTML = '';
        let selectedOption = pilihBarang.options[pilihBarang.selectedIndex];
        let tb_id = selectedOption.value;
        let jumlah = parseInt(jumlahBarangMasuk.value) || 0;
        let tb_jenis = selectedOption.getAttribute("data-jenis");

        // Kondisi untuk memunculkan form sesuai dengan jenis barang dan apakah ada data di tBarangInv
        if (tb_jenis === "ATK - ART" && hasInventaris) {
            for (let i = 1; i <= jumlah; i++) {
                formContainer.insertAdjacentHTML('beforeend', createInventarisForm(i));
                fetchInventarisOptions(tb_id, i);
            }
            initializeSelect2();
        } else if (tb_jenis === "NON - ATK") {
            for (let i = 1; i <= jumlah; i++) {
                formContainer.insertAdjacentHTML('beforeend', createInventarisForm(i));
                fetchInventarisOptions(tb_id, i);
            }
            initializeSelect2();
        }
        // Jika tidak, form tidak muncul atau munculkan form yang sesuai dengan kondisi lain
    }

    function createInventarisForm(number) {
        return `
        <div class="card mb-3" id="form-${number}">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="card-title">Input Data Inventaris ${number}</h4>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">No Inventaris</label>
                        <select class="form-select no-inventaris" name="no_inventaris_${number}" id="no-inventaris-${number}" required>
                            <option selected disabled>-PILIH-</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">User Penerima Barang</label>
                        <select class="form-select select2" name="user_${number}" id="user-${number}" required>
                            <option selected disabled>-PILIH-</option>
                            <?php foreach ($user as $item) { ?>
                                  <option value="<?= $item['tu_id'] ?>" <?= set_select('user', $item['tu_id']) ?>><?= $item['tu_nama'] ?> - <?= $item['department_name'] ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        `;
    }

    function fetchInventarisOptions(tb_id, formNumber) {
        $.ajax({
            url: '<?= base_url('getNoInventarisOptions') ?>',
            type: 'POST',
            data: { tb_id: tb_id },
            success: function (response) {
                let options = '<option selected disabled>-PILIH-</option>';
                response.forEach(function (item) {
                    options += `<option value="${item.tbi_id}">${item.tbi_noinv}</option>`;
                });
                document.getElementById(`no-inventaris-${formNumber}`).innerHTML = options;
                $(`#no-inventaris-${formNumber}`).select2();
            },
            error: function () {
                document.getElementById(`no-inventaris-${formNumber}`).innerHTML = '<option selected disabled>Error loading options</option>';
            }
        });
    }

    function initializeSelect2() {
        setTimeout(() => {
            $('.select2').select2();
        }, 0);
    }

    initializeSelect2();
});

</script>
<?= $this->endSection() ?>