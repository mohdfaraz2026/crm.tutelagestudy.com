<div class="content-body">
  <!-- row -->
  <div class="col-xl-12">
    <div class="card">
      <div class="card-header d-block">
        <h1 class="card-title">DOWNLOADS</h1>
        <h3 class="m-0 pt-3">Feel free to use these pictures and materials of IBS in your recruitment!</h3>
      </div>
    </div>
    <div class="row">
      <div class="col-xl-12">
        <div id="accordion-one" class="accordion doctor-list ">
          <?php
          $whr = array('userid' => $this->session->userdata('agentid'));
          $alluni = $this->mm->getAllData7($whr, 'asign_brochures');
          foreach ($alluni as $alluni) {
            $unidet = $this->mm->getDataById($alluni->unid, 'tbl_universities');
            $cw = array('uid' => $alluni->unid);
            $countB = $this->mm->getCount($cw, 'brochures');
            if ($countB > 0) {
          ?>
              <div class="accordion__item pt-4">
                <div class="accordion__header rounded-lg" data-toggle="collapse" data-target="#un<?php echo $alluni->unid; ?>">
                  <span class="accordion__header-alphabet"><i class="fa fa-folder text-primary"></i></span>
                  <span class="accordion__header-line flex-grow-1">
                    <h6 class="pt-2" style="float: left!important;"><?php echo $unidet->name; ?></h6>
                    <br><span class="accordion__header--text" style="color: #cd2122"><?php echo $countB; ?> items</span>
                  </span>
                  <span class="accordion__header--indicator style_two"></span>
                </div>

                <div id="un<?php echo $alluni->unid; ?>" class="collapse accordion__body" data-parent="#accordion-one">
                  <div class="col-lg-12">
                    <div class="card">
                      <?php
                      $bw = array('uid' => $alluni->unid);
                      $allbro = $this->mm->getAllData7($bw, 'brochures');
                      foreach ($allbro as $allbro) {
                      ?>
                        <div class="card-body">
                          <p class="mb-0">
                            <?php echo $allbro->title; ?><br>
                            <span><?php echo date('M d, Y , h:i:s A', strtotime($allbro->created_on)); ?></span>
                            <a href="<?php echo $allbro->imgpath; ?>" target="_blank" style="float:right;" class="btn btn-rounded btn-warning" download>
                              <span class="btn-icon-left text-warning"><i class="fa fa-download color-warning"></i></span>Download
                            </a>
                          </p>
                        </div>
                      <?php } ?>
                    </div>
                  </div>
                </div>
              </div>
          <?php }
          } ?>
        </div>
      </div>
    </div>
  </div>
</div>