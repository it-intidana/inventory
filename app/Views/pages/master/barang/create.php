<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title">Tambah Data Barang</h4>
    </div>
  </div>
</div>
<?= $this->include('layout/listErrors') ?>
<div class="row">
  <form action="<?= base_url('barang/save') ?>" class="mb-4" method="POST" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">  
            <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Nama Barang</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" value="<?= set_value('name') ?>" name="name" required>
                </div>
              </div>                        
              <div class="mb-3 row">
              <label class="col-sm-3 col-form-label text-end">Category Barang</label>
              <div class="col-sm-9">
                <select class="form-select" name="category" required>
                  <option value="">-Pilih-</option>
                  <?php foreach ($category as $item) { ?>
                    <option value="<?= $item['pc_descrip'] ?>" <?= set_select('category', $item['pc_fieldcd']) ?>><?= $item['pc_descrip'] ?></option>
                  <?php  } ?>
                </select>
              </div>
            </div>
            <div class="mb-3 row">
              <label class="col-sm-3 col-form-label text-end">Kode Barang</label>
              <div class="col-sm-9">
                <select class="form-select" name="kode" required>
                  <option value="">-Pilih-</option>
                  <?php foreach ($kode as $item) { ?>
                    <option value="<?= $item['pc_fieldcd'] ?>" <?= set_select('kode', $item['pc_fieldcd']) ?>><?= $item['pc_descrip'] ?></option>
                  <?php  } ?>
                </select>
              </div>
            </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Stok Barang</label>
                <div class="col-sm-9">
                  <input class="form-control" type="number" value="0" name="stok" required>
                </div>
              </div>                                         
            </div>
            <div class="col-lg-6 mt-4">            
            <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Min Stock Barang</label>
                <div class="col-sm-9">
                  <input class="form-control" type="number" value="<?= set_value('minstok') ?>" name="minstok" required>
                </div>
              </div>        
              <div class="mb-3 row">
              <label class="col-sm-3 col-form-label text-end">Barang</label>
              <div class="col-sm-9">
              <select class="form-select" name="jenis" required>
                  <option value="">-Pilih-</option>
                  <?php foreach ($jenis as $item) { ?>
                    <option value="<?= $item['pc_descrip'] ?>" <?= set_select('jenis', $item['pc_descrip']) ?>><?= $item['pc_descrip'] ?></option>
                  <?php  } ?>
                </select>
              </div>
            </div>                    
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Deskripsi Barang</label>
                <div class="col-sm-9">
                  <textarea class="form-control" type="text" value="<?= set_value('desc') ?>" name="desc" rows="3" required></textarea>
                </div>
              </div>           
            </div>
          </div>
          <div class="col-sm-12 text-end">
            <button type="submit" class="btn btn-primary px-4 me-2">Simpan</button>
            <a href="<?= base_url('barang') ?>" class="btn btn-secondary px-4">Kembali</a>
          </div>
        </div>
      </div>
  </form>
</div>

<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<?= $this->endSection() ?>