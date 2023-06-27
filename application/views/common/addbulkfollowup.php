<div class="modal fade" id="followUpModel2" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Bulk Follow up</h5>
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
                    <form method="post">
                      <div class="row">
                        <div class="form-group col-md-6 col-sm-12">
                          <label class="form-label" for="type">Type</label>
                          <select name="type" id="typebulk" class="form-control select2">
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
                          <select name="status" id="statusbulk" class="form-control select2">
                            <option value="">Select</option>
                            <?php
                            $fuptype = $this->mm->getAllData('tbl_followupstatus');
                            foreach ($fuptype as $row) {
                            ?>
                              <option value="<?php echo $row->slug; ?>"><?php echo $row->status; ?></option>
                            <?php } ?>
                          </select>
                        </div>
                        <div class="form-group col-md-12">
                          <label class="form-label" for="followup_datebulk">Next Follow up Date ( <span style="color:red">Required</span> )</label>
                          <input name="followup_date" placeholder="Enter Date" class="form-control" type="date" id="followup_datebulk" min="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="form-group col-md-12 col-sm-12">
                          <label class="form-label sr-only" for="description">comment </label>
                          <textarea rows="6" class="form-control mb-2 mr-sm-2" id="descriptionbulk" name="description" placeholder="Add Comment ( Required )"></textarea>
                        </div>
                        <div class="form-group col-md-4">
                          <button onclick="ajaxAddBulkFollowup()" type="button" class="btn btn-primary mb-2">Save</button>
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
  function ajaxAddBulkFollowup() {
    var users_arr = [];
    $(".checkbox:checked").each(function() {
      var userid = $(this).val();
      users_arr.push(userid);
    });
    var type = $('#typebulk').val();
    var status = $('#statusbulk').val();
    var followup_date = $('#followup_datebulk').val();
    var description = $('#descriptionbulk').val();
    if (followup_date != '' && description != '') {
      $.ajax({
        url: '<?= base_url() ?>/Common/ajaxAddBulkFollowup',
        type: 'post',
        data: {
          ids: users_arr,
          type: type,
          status: status,
          followup_date: followup_date,
          description: description
        },
        success: function(response) {
          location.reload(true);
        }
      });
    }
  }
</script>