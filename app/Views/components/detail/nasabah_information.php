<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Informasi Nasabah</h4>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-lg-6 mt-4">
            <div class="mb-0 row">
              <label for="nomor_id" class="col-sm-3 col-form-label text-end">Nomor ID :</label>
              <div class="col-sm-9">
                <div class="my-2">
                  <span><?= $nasabah['ti_nomor_id'] ?></span>
                </div>
              </div>
            </div>
            <div class="mb-0 row">
              <label for="nama_calon_debitur" class="col-sm-3 col-form-label text-end">Nama Calon Debitur :</label>
              <div class="col-sm-9">
                <div class="my-2">
                  <span><?= $nasabah['ti_nama_calon_debitur'] ?></span>
                </div>
              </div>
            </div>
            <?php if ($nasabah['ti_date_of_birth'] != null) { ?>
              <div class="mb-0 row">
                <label for="nama_calon_debitur" class="col-sm-3 col-form-label text-end">Umur :</label>
                <div class="col-sm-9">
                  <div class="my-2">
                    <span><?php
                          $dateOfBirth = $nasabah['ti_date_of_birth'];
                          $today = new \DateTime();
                          $diff = $today->diff(new \DateTime($dateOfBirth));
                          $age = $diff->y;
                          echo  $age . ' Tahun';
                          ?>
                    </span>
                  </div>
                </div>
              </div>
            <?php } ?>
            <?php if ($nasabah['gender'] != null) { ?>
              <div class="mb-0 row">
                <label for="nama_calon_debitur" class="col-sm-3 col-form-label text-end">Jenis Kelamin :</label>
                <div class="col-sm-9">
                  <div class="my-2">
                    <span><?= $nasabah['gender'] ?></span>
                  </div>
                </div>
              </div>
            <?php } ?>
            <div class="mb-0 row">
              <label for="nama_calon_debitur" class="col-sm-3 col-form-label text-end">Kota Domisili :</label>
              <div class="col-sm-9">
                <div class="my-2">
                  <span><?= $nasabah['domisili'] ?></span>
                </div>
              </div>
            </div>
            <div class="mb-0 row">
              <label for="nama_calon_debitur" class="col-sm-3 col-form-label text-end">Jenis Nasabah :</label>
              <div class="col-sm-9">
                <div class="my-2">
                  <span><?= $nasabah['jenis_nasabah'] ?></span>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-6 mt-4">
            <div class="mb-0 row">
              <label class="col-sm-4 col-form-label text-end">Cabang :</label>
              <div class="col-sm-8">
                <div class="my-2">
                  <span><?= $nasabah['pb_brnnm'] ?></span>
                </div>
              </div>
            </div>
            <div class="mb-0 row">
              <label class="col-sm-4 col-form-label text-end">Nama AO :</label>
              <div class="col-sm-8">
                <div class="my-2">
                  <span><?= $nasabah['ac_nama_ao'] ?></span>
                </div>
              </div>
            </div>
            <div class="mb-0 row">
              <label class="col-sm-4 col-form-label text-end">Jenis Usaha :</label>
              <div class="col-sm-8">
                <div class="my-2">
                  <span><?= $nasabah['jns_usaha'] ?></span>
                </div>
              </div>
            </div>
            <div class="mb-0 row">
              <label class="col-sm-4 col-form-label text-end">Status Kredit</label>
              <div class="col-sm-8">
                <div class="my-2">
                  <span><?= $nasabah['status_credit'] ?></span>
                </div>
              </div>
            </div>
            <div class="mb-0 row">
              <label for="plafond" class="col-sm-4 col-form-label text-end">Plafond :</label>
              <div class="col-sm-8">
                <div class="my-2">
                  <span><?= number_format($nasabah['ti_plafond']) ?></span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>