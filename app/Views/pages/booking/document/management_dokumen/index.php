<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?= $this->include('pages/booking/document/management_dokumen/filter') ?>
<div class="row">
  <div class="page-title-box">
    <h4 class="page-title">
      <?= $title ?>
    </h4>
  </div>
</div>
<div class="align-self-center mb-3">
  <a class="btn btn-md btn-primary" href="<?= base_url('document/create') ?>">Tambah Dokumen</a>
</div>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Dokumen</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="list_booking">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>User Pembuat</th>
                <th>Nama Dokumen</th>
                <th>Category Dokumen</th>
                <th>Deskripsi Dokumen</th>
                <th>No Referensi Dokumen</th>
                <th>Dari Divisi</th>
                <th>User Pengupdate</th>
                <th>Tanggal Dibuat</th>
                <th>Tanggal Diupdate</th>
                <th>Lihat Dokumen</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($rooms as $item) { ?>
                <tr>
                  <td>
                    <?= $no++; ?>
                  </td>
                  <td>
                    <?= $item['td_user']; ?>
                  </td>
                  <td>
                    <?= $item['td_name']; ?>
                  </td>
                  <td>
                    <?= $item['td_category']; ?>
                  </td>
                  <td>
                    <?= $item['td_description']; ?>
                  </td>
                  <td>
                    <?= $item['td_referensi']; ?>
                  </td>
                  <td>
                    <?= $item['td_descrip']; ?>
                  </td>
                  <td>
                    <?= $item['td_user_update'] !== null ? $item['td_user_update'] : '-'; ?>
                  </td>
                  <td>
                    <?= $item['td_created_at'] ? date('d/m/Y', strtotime($item['td_created_at'])) : '-'; ?>
                  </td>
                  <td>
                    <?= $item['td_updated_at'] ? date('d/m/Y', strtotime($item['td_updated_at'])) : '-'; ?>
                  </td>
                  <td class="btn btn-soft-primary">
                    <?php
                    $filePaths = [];
                    $zipFileName = 'Download Files';
                    $tdId = $item['td_id'];
                    for ($i = 1; $i <= 5; $i++) {
                      $fileField = 'td_file_' . $i;
                      if (!empty($item[$fileField])) {
                        $filePaths[] = ROOTPATH . 'public/files/' . $item[$fileField];
                      }
                    }
                    if (count($filePaths) > 1) {
                      $zip = new ZipArchive();
                      $zipPath = ROOTPATH . 'public/files/' . $zipFileName . '_' . $tdId . '.zip';

                      if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
                        foreach ($filePaths as $filePath) {
                          $zip->addFile($filePath, basename($filePath));
                        }
                        $zip->close();
                        echo '<a class="dropdown-item" href="' . base_url('public/files/' . $zipFileName . '_' . $tdId . '.zip') . '" target="_blank">Download Files</a>';
                      } else {
                        echo 'Failed to create ZIP file.';
                      }
                    } elseif (count($filePaths) === 1) {
                      $fileName = 'Download File';
                      echo '<a class="dropdown-item" href="' . base_url('public/files/' . basename($filePaths[0])) . '" target="_blank">' . $fileName . '</a>';
                    } else {
                      echo 'No files available for download.';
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
                        <a class="dropdown-item" href="<?= base_url('document/edit/' . $item['td_id']) ?>">Edit</a>
                        <a class="dropdown-item"
                          href="<?= base_url('document/detailDokumen/' . $item['td_id']) ?>">Detail</a>
                        <div class="dropdown-divider">

                        </div>
                        <form action="<?= base_url('document/delete/' . $item['td_id']) ?>" method="POST"
                          id="formDelete<?= $item['td_id'] ?>">
                          <?= csrf_field() ?>
                          <input type="hidden" name="_method" value="DELETE">
                        </form>
                        <li>
                          <button type="button" onclick="konfirmasiHapus(<?= $item['td_id'] ?>)" id="konfirmasiHapus"
                            class="dropdown-item text-danger">
                            Hapus Data
                          </button>
                        </li>
                      </div>
                    </div>
                  </td>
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
<script src="<?= base_url(''); ?>/assets/plugins/datepicker/datepicker-full.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<script>
  $(function () {
    $(".datepicker").datepicker({
      dateFormat: "dd/mm/yy"
    });
  });
</script>
<script>
  const list_booking = new simpleDatatables.DataTable("#list_booking", {
    searchable: true,
    fixedWidth: true,
  })
</script>
<script>
  $('#delete-btn').click(function (event) {
    event.preventDefault();

    var form = $('#formDelete');
    var url = form.attr('action');

    Swal.fire({
      title: 'Are you sure?',
      text: "You won't be able to revert this!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        form.submit();
      }
    });
  });
</script>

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