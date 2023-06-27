<div class="modal fade" id="moveToModel" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Move To</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body m-3">
        <div class="row">
          <div class="col-md-12">
            <div class="card">

              <div class="row">
                <div class="col-md-12">
                  <div class="card-body">
                    <?php
                    $tbl = 'lead_types';
                    $whrl = array('userid !=' => 0);
                    //$leadtype = $this->mm->getAllData7($whrl, $tbl);
                    $leadtype = $this->mm->getDataByOW('order_weight', 'ASC', $whrl, $tbl);
                    foreach ($leadtype as $lt) {
                    ?>
                      <a id="moveModelId" href="javascript:void()" onclick="ajaxMoveLead('lead_type','<?php echo $lt->slug; ?>')" data-toggle="tooltip" class="btn btn-outline-warning loaderClass"> <?php echo $lt->title; ?></a>
                    <?php } ?>
                  </div>
                </div>
              </div>

            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>