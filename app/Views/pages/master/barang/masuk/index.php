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
                <th>Tanggal</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Harga Satuan</th>
                <th>Jumlah Harga</th>
                <th>No Memo</th>
                <th>Vendor</th>                
                <th>Data Entry</th>
                <th>Status</th>
                <th class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($barang as $item) {
                ?>
                <tr class="text-center">
                  <td><?= $no++; ?></td>
                  <td><?= date('d/m/Y', strtotime($item['tbm_date'])) ?></td>
                  <td><?= $item['tb_name']; ?></td>
                  <td><?= $item['tbm_jumlahmasuk']; ?></td>
                  <td><?= number_format($item['tbm_satuan'], 0, ',', '.'); ?></td>
                  <td><?= number_format($item['tbm_jumlahharga'], 0, ',', '.'); ?></td>                  
                  <td><?= $item['tbm_noorder']; ?></td>
                  <td><?= $item['tbm_vendor']; ?></td>
                  <td><?= $item['tbm_user'] . ' - ' ?><?= date('d/m/Y H:i:s', strtotime($item['tbm_created_at'])) ?></td>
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
                  <td class="row">
                    <div class="d-flex justify-content-between">                      
                        <a href="<?= base_url('barang/masuk/edit/' . $item['tbm_id']) ?>" class="btn btn-primary btn-sm me-2">
                          Edit
                        </a>                      
                      <form action="<?= base_url('barang/masuk/delete/' . $item['tbm_id']) ?>" method="POST"
                        id="formDelete<?= $item['tbm_id'] ?>" class="d-inline-block">
                        <?= csrf_field() ?>
                        <input type="hidden" name="_method" value="DELETE">
                        </form>
                        <button type="button" onclick="konfirmasiHapus(<?= $item['tbm_id'] ?>)" id="konfirmasiHapus"
                          class="btn btn-danger btn-sm me-2">
                          Delete
                        </button>                      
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