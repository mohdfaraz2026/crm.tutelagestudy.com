<div class="modal fade" id="changeStatusModelBulk" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Update Status</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body m-3">
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <div class="card-body">
                <form id="leadStatusForm2" method="post">
                  <div class="row">
                    <div class="form-group col-md-6">
                      <label class="form-label sr-only" for="lead_status2"></label>
                      <select name="lead_status" id="lead_status2" class="form-control select2">
                        <option value="">Select...</option>
                        <?php
                        $ls = $this->mm->getAllData('tbl_leadstatus');
                        foreach ($ls as $ls) {
                        ?>
                          <option value="<?php echo $ls->id; ?>"><?php echo $ls->title; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class=" form-group col-md-6">
                      <label class="form-label sr-only" for="lead_sub_status2"></label>
                      <select name="lead_sub_status" id="lead_sub_status2" class="form-control select2">
                        <option value="">Select...</option>
                      </select>
                    </div>
                    <div class="form-group col-md-4">
                      <button type="submit" id="changeStatusForm_btn" class="btn btn-primary mb-2">Save</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
  $(document).ready(function() {
    $('#leadStatusForm2').on('submit', function(event) {
      event.preventDefault();
      var fd = new FormData(this)
      var users_arr = [];
      $(".checkbox:checked").each(function() {
        var userid = $(this).val();
        users_arr.push(userid);
      });
      fd.append('ids', users_arr);
      $.ajax({
        url: "<?php echo base_url(); ?>Common/changeStatusAjaxBulk",
        method: "POST",
        data: fd,
        contentType: false,
        cache: false,
        processData: false,
        success: function(result) {
          location.reload(true);
        }
      })
    });

    $('#lead_status2').on('change', function(event) {
      var lead_status = $('#lead_status2').val();
      $.ajax({
        url: "<?php echo base_url(); ?>Common/getLeadSubStatus",
        method: "POST",
        data: {
          lead_status: lead_status
        },
        success: function(result) {
          $('#lead_sub_status2').html(result);
        }
      })
    });
  });
</script>