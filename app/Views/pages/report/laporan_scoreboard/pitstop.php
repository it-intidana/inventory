<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Pitstop</h4>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-lg-6 mt-2">
            <div class="mb-0 row">
              <label class="col-sm-4 col-form-label text-end">Cabang :</label>
              <div class="col-sm-8">
                <div class="my-2">
                  <span><?= $cabang['pb_brnnm'] ?></span>
                </div>
              </div>
            </div>
            <div class="mb-0 row">
              <label class="col-sm-4 col-form-label text-end">Bulan :</label>
              <div class="col-sm-8">
                <div class="my-2">
                  <span><?= $date ?></span>
                </div>
              </div>
            </div>
            <div class="mb-0 row">
              <label class="col-sm-4 col-form-label text-end">Week in month :</label>
              <div class="col-sm-8">
                <div class="my-2">
                  <span><?= $week ?> weeks</span>
                </div>
              </div>
            </div>
            <div class="mb-0 row">
              <label class="col-sm-4 col-form-label text-end">Plan Booking Pertahun :</label>
              <div class="col-sm-8">
                <div class="my-2">
                  <span><?= number_format($year_b) ?></span>
                </div>
              </div>
            </div>
            <div class="mb-0 row">
              <label class="col-sm-4 col-form-label text-end">Plan Booking Perbulan :</label>
              <div class="col-sm-8">
                <div class="my-2">
                  <span><?= number_format($cabang['pb_target']) ?></span>
                </div>
              </div>
            </div>
            <div class="mb-0 row">
              <label class="col-sm-4 col-form-label text-end">Plan Booking Perminggu :</label>
              <div class="col-sm-8">
                <div class="my-2">
                  <span><?= number_format($w_booking) ?></span>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-6 mt-2">
            <div class="mb-0 row">
              <label class="col-sm-4 col-form-label text-end">Plan IA Pertahun :</label>
              <div class="col-sm-8">
                <div class="my-2">
                  <span><?= number_format($year_ia) ?></span>
                </div>
              </div>
            </div>
            <div class="mb-0 row">
              <label class="col-sm-4 col-form-label text-end">Plan IA Perbulan :</label>
              <div class="col-sm-8">
                <div class="my-2">
                  <span><?= number_format($cabang['pb_target_ia']) ?></span>
                </div>
              </div>
            </div>
            <div class="mb-0 row">
              <label class="col-sm-4 col-form-label text-end">Plan IA Perminggu :</label>
              <div class="col-sm-8">
                <div class="my-2">
                  <span><?= number_format($w_ia) ?></span>
                </div>
              </div>
            </div>
            <!-- IA_P -->
            <div class="mb-0 row">
              <label class="col-sm-4 col-form-label text-end">Plan IA+ Pertahun :</label>
              <div class="col-sm-8">
                <div class="my-2">
                  <span><?= number_format($year_ia_p) ?></span>
                </div>
              </div>
            </div>
            <div class="mb-0 row">
              <label class="col-sm-4 col-form-label text-end">Plan IA+ Perbulan :</label>
              <div class="col-sm-8">
                <div class="my-2">
                  <span><?= number_format($cabang['pb_target_ia_p']) ?></span>
                </div>
              </div>
            </div>
            <div class="mb-0 row">
              <label class="col-sm-4 col-form-label text-end">Plan IA+ Perminggu :</label>
              <div class="col-sm-8">
                <div class="my-2">
                  <span><?= number_format($w_ia_p) ?></span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>