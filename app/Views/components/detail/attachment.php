<div class="col-lg-6 mt-4">
  <div class="mb-3 row">
    <label for="lampiran_1" class="col-sm-3 col-form-label text-end">Lampiran 1</label>
    <div class="col-sm-9">
      <input class="form-control" type="file" id="lampiran_1" name="lampiran_1">
      <?php if ($progress['tp_attachment_1'] != '' || $progress['tp_attachment_1'] != null) { ?>
        <div class="input-group mt-1">
          <input type="text" class="form-control" value="<?= $progress['tp_attachment_1']; ?>" disabled>
          <a class="btn btn-primary" target="_blank" href="<?= base_url('doc/' . $progress['tp_attachment_1']) ?>"><i class="ti ti-cloud-download"></i></a>
        </div>  
        
      <?php  } ?>
    </div>
  </div>
  <div class="mb-3 row">
    <label for="lampiran_2" class="col-sm-3 col-form-label text-end">Lampiran 2</label>
    <div class="col-sm-9">
      <input class="form-control" type="file" id="lampiran_2" name="lampiran_2">
      <?php if ($progress['tp_attachment_2'] != '' || $progress['tp_attachment_2'] != null) { ?>
        <div class="input-group mt-1">
          <input type="text" class="form-control" value="<?= $progress['tp_attachment_2']; ?>" disabled>
          <a class="btn btn-primary" target="_blank" href="<?= base_url('doc/' . $progress['tp_attachment_2']) ?>"><i class="ti ti-cloud-download"></i></a>
        </div>
      <?php  } ?>
    </div>
  </div>
  <div class="mb-3 row">
    <label for="lampiran_3" class="col-sm-3 col-form-label text-end">Lampiran 3</label>
    <div class="col-sm-9">
      <input class="form-control" type="file" id="lampiran_3" name="lampiran_3">
      <?php if ($progress['tp_attachment_3'] != '' || $progress['tp_attachment_3'] != null) { ?>
        <div class="input-group mt-1">
          <input type="text" class="form-control" value="<?= $progress['tp_attachment_3']; ?>" disabled>
          <a class="btn btn-primary" target="_blank" href="<?= base_url('doc/' . $progress['tp_attachment_3']) ?>"><i class="ti ti-cloud-download"></i></a>
        </div>
      <?php  } ?>
    </div>
  </div>
</div>