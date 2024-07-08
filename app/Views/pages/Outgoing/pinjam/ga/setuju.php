
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?= $this->include('layout/listErrors') ?>
<div class="row mt-4">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Informasi Request Barang</h4>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-12 ">
            <div class="row">
              <div class="col-md-6">
                <h6><b>Nama Pengguna :</b> <?= $peminjam['tpb_nama'] ?></h6>
                <h6><b>Posisi :</b> <?= $peminjam['tpb_posisi'] ?></h6>
                <?php if (!is_null($peminjam['tpb_nip'])): ?>
                  <h6><b>NIP :</b> <?= $peminjam['tpb_nip'] ?></h6>
                <?php endif; ?>
                <h6><b>Barang Direquest :</b> <?= $barang['tb_name'] ?></h6>
                <h6><b>Jenis Barang :</b> <?= $barang['tb_jenis'] ?></h6>                
              </div>
              <div class="col-md-6">
              <h6><b>Jumlah Barang :</b> <?= $peminjam['tpb_jumlah'] ?></h6>
                <h6><b>Tanggal Request Barang :</b> <?= $peminjam['tpb_start_date'] ?></h6>
                <?php if (!is_null($peminjam['tpb_end_date'])): ?>
                  <h6><b>Tanggal Kembali Barang :</b> <?= $peminjam['tpb_end_date'] ?></h6>
                <?php endif; ?>
                <?php if (!is_null($peminjam['user_update'] & $peminjam['tpb_updated_at'])): ?>
                                <h6><b>Last Activity :</b> <?php if ($peminjam['user_update'] !== null && $peminjam['tpb_updated_at'] !== null): ?>
                      <?= $peminjam['user_update']; ?> - <?= date('d/m/Y', strtotime($peminjam['tpb_updated_at'])); ?>
                    <?php else: ?>
                      -
                    <?php endif; ?>
                              </h6>
                                <?php endif; ?>
                <h6><b>Keperluan :</b> <?= $peminjam['tpb_keperluan'] ?></h6>
                <?php if ($peminjam['tpb_progress'] === '2'): ?>
                  <h6><b>Detail Inventaris : </b><a class="text-warning" href="">Lihat</a></h6>
                                <div class="modal fade" id="documentModal" tabindex="-1"
                                    aria-labelledby="documentModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="documentModalLabel">Detail Inventaris</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="card">
                                                <div class="card-header">
                                                    <h4 class="card-title">Data Inventaris</h4>
                                                </div>
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered">
                                                            <thead>
                                                                <tr>
                                                                    <th>Nomor</th>
                                                                    <th>Nama Inventaris</th>
                                                                    <th>No Inventaris</th>
                                                                    <th>Kondisi</th>
                                                                    <th>No Seri</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php if (!empty($invenbarang)): ?>
                                                                    <?php $no = 1; foreach ($invenbarang as $item): ?>
                                                                        <tr>
                                                                            <td class="text-center"><?= $no++; ?></td>
                                                                            <td><?= $item['tbi_namainv'] ?></td>
                                                                            <td><?= $item['tbi_noinv'] ?></td>
                                                                            <td><?= $item['tbi_kondisi'] ?></td>
                                                                            <td><?= $item['tbi_noseri'] ?></td>
                                                                        </tr>
                                                                    <?php endforeach; ?>
                                                                <?php else: ?>
                                                                    <tr>
                                                                        <td colspan="4" class="text-center">Tidak ada data
                                                                            inventaris yang ditemukan.</td>
                                                                    </tr>
                                                                <?php endif; ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                  <h6><b>Status Peminjaman :</b> <span class="badge rounded-pill badge-soft-primary"><?= $peminjam['tpb_status'] ?></h6>
                  <?php endif; ?>
              </div>
              <?php if ($peminjam['tpb_progress'] === '2'): ?>
              <div class="col-sm-12 mt-2 text-end">
              <a href="<?= base_url('pinjam/setuju/ga') ?>" class="btn btn-secondary px-4">Kembali</a>
              </div>
              <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php if ($peminjam['tpb_progress'] === '1' || $peminjam['tpb_progress'] === '0'): ?>
    <form action="<?= base_url('pinjam/setuju/ga/save/' . $peminjam['tpb_id']) ?>" class="row mb-4" method="POST" enctype="multipart/form-data">
  <?php if ($barang['tb_jenis'] === 'NON - ATK'): ?>
    <?php for ($i = 0; $i < $peminjam['tpb_jumlah']; $i++): ?>
      <div class="col-lg-6">
        <div class="card">
          <div class="card-header">
            <div class="row align-items-center">
              <div class="col">
                <h4 class="card-title">Pilih Data Inventaris</h4>
              </div>
            </div>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">No Inventaris</label>
                <select class="form-select noinv" name="noinv[<?= $i ?>]" id="noinv_<?= $i ?>"
                  data-index="<?= $i ?>" required>
                  <option selected disabled>-PILIH-</option>
                  <?php foreach ($inventaris as $item) { ?>
                    <option value="<?= $item['tbi_id'] ?>" <?= set_select('noinv', $item['tbi_id']) ?>>
                      <?= $item['tbi_noinv'] ?>
                    </option>
                  <?php } ?>
                </select>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Nama Inventaris</label>
                <input class="form-control" type="text" name="inventaris[<?= $i ?>]" id="inventaris_<?= $i ?>" readonly>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Kondisi</label>                
                <input class="form-control" type="text" name="kondisi[<?= $i ?>]" id="kondisi_<?= $i ?>" readonly>                
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">No Seri</label>
                <input class="form-control" type="text" name="seri[<?= $i ?>]" id="seri_<?= $i ?>" readonly>
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php endfor; ?>
  <?php endif; ?>
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header">
        <div class="row align-items-center">
          <div class="col">
            <?php if ($barang['tb_jenis'] === 'ATK'): ?>
              <h4 class="card-title">Konfirmasi Request Barang</h4>
            <?php endif; ?>
            <?php if ($barang['tb_jenis'] === 'NON - ATK'): ?>
              <h4 class="card-title">Konfirmasi Peminjaman Barang</h4>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <div class="card-body">
        <div class="row">          
            <div class="col-md-12 mb-3">
              <label class="form-label">Keterangan</label>
              <textarea type="text" class="form-control" name="keterangan" rows="2" required></textarea>
            </div>
            <div class="col-sm-12 text-end">
              <button type="submit" name="action" value="A" class="btn btn-success px-4 me-2">Setujui</button>
              <button type="submit" name="action" value="B" class="btn btn-danger px-4 me-2"
                id="cancel-btn">Reject</button>
              <a href="<?= base_url('pinjam/setuju/ga') ?>" class="btn btn-secondary px-4">Kembali</a>
            </div>          
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">History User</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="list_booking">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>User</th>
                <th>Keterangan</th>
                <th>Data Entry</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($histories as $item) { ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['tlpb_username'] ?></td>
                  <td><?= $item['tlpb_keterangan'] ?></td>
                  <td><?= date('d/m/Y H:i', strtotime($item['tlpb_created_at'])) ?></td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  </form>
  <?php endif; ?>
  <?php if ($peminjam['tpb_progress'] === '2'): ?>
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">History User</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="list_booking">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>User</th>
                <th>Keterangan</th>
                <th>Data Entry</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($histories as $item) { ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['tlpb_username'] ?></td>
                  <td><?= $item['tlpb_keterangan'] ?></td>
                  <td><?= date('d/m/Y H:i', strtotime($item['tlpb_created_at'])) ?></td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>  
  <?php endif; ?>
</div>

<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
  function validateNumericInput(input) {
    // Remove any non-numeric characters and the decimal point
    input.value = input.value.replace(/[^0-9]/g, '');
  }
</script>
<script>
  const list_booking = new simpleDatatables.DataTable("#list_booking", {
    searchable: true,
    fixedWidth: true,
    sortable: false,
  })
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
    var jenisBarang = '<?= $barang['tb_jenis'] ?>';
    if (jenisBarang !== 'NON - ATK') {
      document.querySelectorAll("select[name^='noinv']").forEach(function (select) {
        select.removeAttribute("required");
      });
    }
  });
</script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.noinv').forEach(function(selectElement) {
        selectElement.addEventListener('change', function() {
            const index = this.getAttribute('data-index');
            const noinv = this.value;
            
            if (noinv) {
                fetch('<?= base_url('getInventarisDetail') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ noinv: noinv })
                })
                .then(response => {
                    return response.json().then(data => {
                        if (!response.ok) {
                            console.error('Error:', response.statusText);
                        }
                        return data;
                    });
                })
                .then(data => {
                    if (data) {
                        document.getElementById('inventaris_' + index).value = data.tbi_namainv;
                        document.getElementById('kondisi_' + index).value = data.tbi_kondisi;
                        document.getElementById('seri_' + index).value = data.tbi_noseri;
                    }
                })
                .catch(error => console.error('Error parsing JSON:', error));
            }
        });
    });
});
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const linkDetail = document.querySelector('.text-warning');
        linkDetail.addEventListener('click', function (e) {
            e.preventDefault();
            var documentModal = new bootstrap.Modal(document.getElementById('documentModal'));
            documentModal.show();
        });
    });
</script>
<?= $this->endSection() ?>