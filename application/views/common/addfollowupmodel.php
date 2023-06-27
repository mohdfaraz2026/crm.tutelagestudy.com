<div class="modal fade" id="followUpModel" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Follow up</h5>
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
                    <form id="add_followup" method="post">
                      <input type="hidden" id="followupId" name="std_id">
                      <input type="hidden" name="retpath" value="<?php echo $this->uri->uri_string(); ?>">
                      <div class="row">
                        <div class="form-group col-md-6 col-sm-12">
                          <label class="form-label" for="type">Type</label>
                          <select name="type" class="form-control select2">
                            <option value="">Select</option>
                            <?php
                            $fuptype = $this->mm->getAllData('tbl_followuptype');
                            foreach ($fuptype as $row) {
                            ?>
                              <option value="<?php echo $row->slug; ?>"><?php echo $row->type; ?></option>
                            <?php } ?>
                          </select>
                        </div>
                        <div class="form-group col-md-6 col-sm-12">
                          <label class="form-label" for="status">Status</label>
                          <select name="status" class="form-control select2">
                            <option value="">Select</option>
                            <?php
                            $fuptype = $this->mm->getAllData('lead_followup_statuses');
                            foreach ($fuptype as $row) {
                            ?>
                              <option value="<?php echo $row->slug; ?>"><?php echo $row->status; ?></option>
                            <?php } ?>
                          </select>
                        </div>
                        <div class="form-group col-md-12">
                          <label class="form-label" for="followup_date">Next Follow up Date</label>
                          <input name="followup_date" placeholder="Enter Date" class="form-control" type="date" id="followup_date" min="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="form-group col-md-12 col-sm-12">
                          <label class="form-label sr-only" for="description">comment </label>
                          <textarea rows="6" class="form-control mb-2 mr-sm-2" id="description" name="description" placeholder="Add Comment"></textarea>
                        </div>
                        <div class="form-group col-md-4">
                          <button type="submit" class="btn btn-primary mb-2">Save</button>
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
  </div>
</div>
<script>
  $(document).ready(function() {
    $('#add_followup').on('submit', function(event) {
      event.preventDefault();
      var std_id = $('#followupId').val();
      $.ajax({
        url: "<?php echo base_url(); ?>Common/AddFollowUpAjax",
        method: "POST",
        data: new FormData(this),
        contentType: false,
        cache: false,
        processData: false,
        success: function(data) {
          var msg = 'Follow up has been added successfully.';
          var ty = 'success';
          showToast(msg, ty);
          $('#add_followup')[0].reset();
          $("#followUpModel").modal('hide');
          fetchLastFollowup(std_id);
          //alert(this);
        }
      })
    });
  });

  function fetchLastFollowup(id) {
    //alert(id);
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/fetchLastFollowup",
        method: "POST",
        data: {
          std_id: id
        },
        success: function(data) {
          //alert(data);
          $('#followuptd' + id).html(data);
        }
      });
    }
  }
</script>