<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="page-title-box">
    <h4 class="page-title"><?= $title ?></h4>
  </div>
</div>
<div class="align-self-center mb-3">
  <a class="btn btn-md btn-primary" href="<?= base_url('barang/create') ?>">Tambah Barang</a>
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
                <th>Barang</th>
                <th>Category Barang</th>
                <th>Jumlah Stok</th>
                <th>Min Stok</th>
                <!-- <th>Barang Keluar</th> -->
                <th>Deskripsi Barang</th>
                <th>Entry Barang</th>
                <th>Update Barang</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($barang as $item) {
                ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= $item['tb_name']; ?></td>
                  <td><?= $item['tb_jenis']; ?></td>
                  <td><?= $item['tb_category']; ?></td>
                  <td><?= $item['tb_stok'] !== null ? $item['tb_stok'] : '-'; ?>
                  </td>
                  <td><?= $item['tb_minstok'] !== null ? $item['tb_minstok'] : '-'; ?></td>
                  <!-- <td><?= $item['tb_dipinjam'] !== null ? $item['tb_dipinjam'] : '-'; ?></td> -->
                  <td><?= $item['tb_desc']; ?></td>
                  <td>
                    <?php
                    $date = new DateTime($item['tb_created_at']);
                    echo $item['tb_user'] . ' - ' . $date->format('H:i:s d/m/Y');
                    ?>
                  </td>
                  <td>
                    <?= $item['td_user_update'] !== null ? $item['td_user_update'] : '-'; ?> -
                    <?php
                    if (!empty($item['tb_updated_at'])) {
                      $date = new DateTime($item['tb_updated_at']);
                      echo $date->format('H:i:s d/m/Y');
                    } else {
                      echo '-';
                    }
                    ?>
                  </td>

                  <td>
                    <div class="dropdown d-inline-block">
                      <a class="dropdown-toggle arrow-none" id="dLabel11" data-bs-toggle="dropdown" href="#" role="button"
                        aria-haspopup="false" aria-expanded="false">
                        <i class="las la-ellipsis-v font-16 text-muted"></i>
                      </a>
                      <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dLabel11">
                        <a class="dropdown-item" href="<?= base_url('barang/edit/' . $item['tb_id']) ?>">Edit</a>
                        <a class="dropdown-item" href="<?= base_url('barang/detail/' . $item['tb_id']) ?>">Detail</a>
                        <form action="<?= base_url('barang/delete/' . $item['tb_id']) ?>" method="POST"
                          id="formDelete<?= $item['tb_id'] ?>">
                          <?= csrf_field() ?>
                          <input type="hidden" name="_method" value="DELETE">
                        </form>
                        <li>
                          <button type="button" onclick="konfirmasiHapus(<?= $item['tb_id'] ?>)" id="konfirmasiHapus"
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