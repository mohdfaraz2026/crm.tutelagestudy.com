<div class="modal fade" id="bulkFollowUp" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Bulk Follow Up</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body m-3">
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <div class="card-body">
                <form id="bulkFollowUpForm" method="post">
                  <!-- <input type="hidden" id="csId" name="id" value="<?php echo $row->id; ?>"> -->
                  <input type="hidden" name="retpath" value="<?php echo $this->uri->uri_string(); ?>">
                  <h5>Lead Status</h5>
                  <div class="row">
                    <div class="form-group col-md-6">
                      <label class="form-label sr-onl" for="b_lead_status">Lead Status <span class="text-danger">*</span></label>
                      <select name="lead_status" id="b_lead_status" class="form-control select2" required>
                        <option value="">Select...</option>
                        <?php
                        $ls = $this->mm->getDataByOW('priority', 'ASC', ['department_id !=' => 0], 'lead_statuses');
                        foreach ($ls as $ls) {
                        ?>
                          <option value="<?php echo $ls->id; ?>"><?php echo $ls->title; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class=" form-group col-md-6">
                      <label class="form-label sr-onl" for="b_lead_sub_status">Lead Sub Status</label>
                      <select name="lead_sub_status" id="b_lead_sub_status" class="form-control select2">
                        <option value="">Select...</option>
                      </select>
                    </div>
                    <div class="form-group col-md-6">
                      <label class="form-label sr-onl" for="lead_follow_status">Lead Followup Status <span class="text-danger">*</span></label>
                      <select name="lead_follow_status" id="lead_follow_status" class="form-control select2" required>
                        <option value="">Select</option>
                        <?php
                        $lfs = $this->mm->getDataByOW('id', 'ASC', ['id !=' => 0], 'lead_followup_statuses');
                        foreach ($lfs as $row) {
                        ?>
                          <option value="<?php echo $row->id; ?>"><?php echo $row->status; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-6">
                      <label class="form-label sr-onl" for="call_answered_status">&nbsp</label>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" name="call_answered_status" id="call_answered_status" value="1">
                        <span class="form-check-label">
                          Call Not Answered
                        </span>
                      </label>
                    </div>
                  </div>
                  <hr>
                  <h5>Follow Up</h5>
                  <div class="row">
                    <div class="form-group col-md-12">
                      <label class="form-label" for="followup_date">Next Follow up Date </label>
                      <input name="followup_date" placeholder="Enter Date" class="form-control" type="date" id="followup_date" min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="form-group col-md-6 col-sm-12">
                      <label class="form-label" for="type">Type</label>
                      <select id="type" name="type" class="form-control select2">
                        <option value="">Select</option>
                        <?php
                        $fuptype = $this->mm->getAllData('followup_types');
                        foreach ($fuptype as $row) {
                        ?>
                          <option value="<?php echo $row->slug; ?>"><?php echo $row->type; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-6 col-sm-12">
                      <label class="form-label" for="status">Status</label>
                      <select id="status" name="status" class="form-control select2">
                        <option value="">Select</option>
                        <?php
                        $fuptype = $this->mm->getAllData('followup_statuses');
                        foreach ($fuptype as $row) {
                        ?>
                          <option value="<?php echo $row->slug; ?>"><?php echo $row->status; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-12 col-sm-12">
                      <label class="form-label sr-only" for="description">Follow Up Note </label>
                      <textarea rows="2" class="form-control mb-2 mr-sm-2" id="description" name="description" placeholder="Add notes"></textarea>
                    </div>
                  </div>
                  <hr>
                  <h5>Comments</h5>
                  <div class="row">
                    <div class="form-group col-md-12 col-sm-12">
                      <label class="form-label sr-onl" for="comment">Comment</label>
                      <textarea rows="6" class="form-control mb-2 mr-sm-2" id="comment" name="comment" placeholder="Add Comment"></textarea>
                    </div>
                  </div>
                  <div class="row">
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
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>
  $(document).ready(function() {
    $('#bulkFollowUpForm').on('submit', function(event) {
      event.preventDefault();
      var fd = new FormData(this)
      var users_arr = [];
      $(".checkbox:checked").each(function() {
        var userid = $(this).val();
        users_arr.push(userid);
      });
      fd.append('ids', users_arr);
      $.ajax({
        url: "<?php echo base_url(); ?>Common/bulkFollowUp",
        method: "POST",
        data: fd,
        contentType: false,
        cache: false,
        processData: false,
        success: function(result) {
          //alert(result);
          location.reload(true);
        }
      })
    });
    $('#b_lead_status').on('change', function(event) {
      var lead_status = $('#b_lead_status').val();
      $.ajax({
        url: "<?php echo base_url(); ?>Common/getLeadSubStatus",
        method: "POST",
        data: {
          lead_status: lead_status
        },
        success: function(result) {
          $('#b_lead_sub_status').html(result);
        }
      })
    });
  });

  function showToast(msg, ty) {
    var message = msg;
    var title = '';
    var type = ty;
    toastr[type](message, title, {
      positionClass: 'toast-top-center',
      closeButton: 'checked',
      progressBar: 'checked',
      newestOnTop: 'checked',
      rtl: $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl',
      timeOut: '5000'
    });
  }

  function fetchLastStatus(id) {
    //alert(id);
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/fetchLastStatus",
        method: "POST",
        data: {
          std_id: id
        },
        success: function(data) {
          //alert(data);
          $('#lsspan' + id).text(data);
        }
      });
    }
  }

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

  function fetchLastComment(id) {
    //alert(id);
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/fetchLastComment",
        method: "POST",
        data: {
          std_id: id
        },
        success: function(data) {
          //alert(data);
          $('#commenttd' + id).html(data);
        }
      });
    }
  }
</script>