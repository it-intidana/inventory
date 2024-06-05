<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="page-title-box">
    <h4 class="page-title"><?= $title ?></h4>
  </div>
</div>
<div class="align-self-center mb-3">
  <a class="btn btn-md btn-primary" href="<?= base_url('barang/masuk/create') ?>">Tambah Barang Masuk</a>
</div>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">List <?= $title ?></h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="datatable_1">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Jenis Barang</th>
                <th>Jumlah Masuk Barang</th>
                <th>Harga Satuan Barang</th>
                <th>Jumlah Harga Barang</th>
                <th>Tanggal Masuk</th>  
                <th>Data Entry</th>              
                <th>Status Barang</th>                
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($barang as $item) {
                ?>
                <tr class="text-center">
                  <td><?= $no++; ?></td>
                  <td><?= $item['tb_name']; ?></td>
                  <td><?= $item['tb_jenis']; ?></td>
                  <td><?= $item['tbm_jumlahmasuk']; ?></td>
                  <td>Rp <?= number_format($item['tbm_satuan'], 0, ',', '.'); ?></td>
                  <td>Rp <?= number_format($item['tbm_jumlahharga'], 0, ',', '.'); ?></td>                  
                  <td><?= date('d/m/Y', strtotime($item['tbm_date'])) ?></td>
                  <td><?= $item['tbm_user'] . ' - '  ?><?= date('d/m/Y H:i:s', strtotime($item['tbm_created_at'])) ?></td>
                  <td>
                    <?php
                    $status = $item['tbm_status'];
                    $color = '';

                    switch ($status) {
                      case 'Menunggu':
                        $color = 'warning';
                        break;
                    }
                    ?>
                    <span class="badge rounded-pill badge-soft-<?= $color ?>"><?= $status ?></span>
                  </td>
                  <td>
                    <div class="dropdown d-inline-block">
                      <a class="dropdown-toggle arrow-none" id="dLabel11" data-bs-toggle="dropdown" href="#" role="button"
                        aria-haspopup="false" aria-expanded="false">
                        <i class="las la-ellipsis-v font-16 text-muted"></i>
                      </a>
                      <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dLabel11">
                        <a class="dropdown-item"
                          href="<?= base_url('barang/masuk/edit/' . $item['tbm_id']) ?>">Edit</a>
                        <form action="<?= base_url('barang/masuk/delete/' . $item['tbm_id']) ?>" method="POST"
                          id="formDelete<?= $item['tbm_id'] ?>">
                          <?= csrf_field() ?>
                          <input type="hidden" name="_method" value="DELETE">
                        </form>
                        <li>
                          <button type="button" onclick="konfirmasiHapus(<?= $item['tbm_id'] ?>)" id="konfirmasiHapus"
                            class="dropdown-item text-danger">
                            Hapus Data
                          </button>
                        </li>
                      </div>
                    </div>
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
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
<script src="<?= base_url(''); ?>/assets/pages/datatable.init.js"></script>
<script>
  function konfirmasiHapus(id) {
    Swal.fire({
      title: 'Apakah anda yakin?',
      text: "Data ini akan dihapus",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya'
    }).then((result) => {
      if (result.isConfirmed) {
        $('#formDelete' + id).submit();
      }
    });
  }
</script>
<?= $this->endSection() ?>