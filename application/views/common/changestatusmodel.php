<div class="modal fade" id="changeStatusModel" tabindex="-1" role="dialog" aria-hidden="true">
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
                <form id="leadStatusForm" method="post">
                  <input type="hidden" id="csId" name="id" value="<?php echo $row->id; ?>">
                  <input type="hidden" name="retpath" value="<?php echo $this->uri->uri_string(); ?>">
                  <h5>Lead Status</h5>
                  <div class="row">
                    <div class="form-group col-md-6">
                      <label class="form-label sr-onl" for="lead_status">Lead Status <span class="text-danger">*</span></label>
                      <select name="lead_status" id="lead_status" class="form-control select2" required>
                        <option value="">Select...</option>
                      </select>
                    </div>
                    <div class=" form-group col-md-6">
                      <label class="form-label sr-onl" for="lead_sub_status">Lead Sub Status <span class="text-danger">*</span></label>
                      <select name="lead_sub_status" id="lead_sub_status" class="form-control select2" required>
                        <option value="">Select...</option>
                      </select>
                    </div>
                    <div class="form-group col-md-6">
                      <label class="form-label sr-onl" for="lead_follow_status">Lead Followup Status <span class="text-danger">*</span></label>
                      <select name="lead_follow_status" id="lead_follow_status" class="form-control select2" required>
                        <option value="">Select</option>
                      </select>
                    </div>
                    <div class="form-group col-md-6">
                      <label class="form-label sr-onl" for="call_answered_status">Call Answer Status <span class="text-danger">*</span></label>
                      <select name="call_answered_status" id="call_answered_status" class="form-control select2" required>
                        <option value="">Select</option>
                        <option value="1">Call Answered</option>
                        <option value="0">Call Not Answered</option>
                      </select>
                    </div>
                    <!-- <div class="form-group col-md-6">
                      <label class="form-label sr-onl" for="call_answered_status">&nbsp</label>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" name="call_answered_status" id="call_answered_status" value="1">
                        <span class="form-check-label">
                          Call Not Answered
                        </span>
                      </label>
                    </div> -->
                  </div>
                  <hr>
                  <h5>Follow Up</h5>
                  <div class="row">
                    <div class="form-group col-md-12">
                      <label class="form-label" for="followup_date">Next Follow up Date <span class="text-danger">*</span></label>
                      <input name="followup_date" placeholder="Enter Date" class="form-control" type="date" id="followup_date" min="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group col-md-6 col-sm-12">
                      <label class="form-label" for="type">Reminder</label>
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
                        $fuptype = $this->mm->getAllData('lead_followup_statuses');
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
                      <label class="form-label sr-onl" for="form_comment">comment <span class="text-danger">*</span></label>
                      <textarea rows="6" class="form-control mb-2 mr-sm-2" id="form_comment" name="comment" placeholder="Add Comment" required></textarea>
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
  function changeStatusModelFunc(id) {
    $('#leadStatusForm')[0].reset();
    //$('#leadStatusForm').reset();
    var department_id = '<?php echo $this->uri->segment(3); ?>';
    $('#csId').val(id);
    //alert(id);
    $.ajax({
      url: "<?php echo base_url('CommonLeadFollowupController/getLeadStatusesByDepartments'); ?>",
      method: "POST",
      data: {
        id: id,
        department_id: department_id,
      },
      success: function(result) {
        //alert(result);
        $('#lead_status').html(result);
        $('#lead_sub_status').html('<option value="">Select</option>');
        getLeadSubStatus();

        getLastComment(id);

        getLeadFollowupStatuses(id);
      }
    })
  }

  $(document).ready(function() {
    $('#leadStatusForm').on('submit', function(event) {
      event.preventDefault();
      var std_id = $('#csId').val();
      $.ajax({
        url: "<?php echo base_url('CommonLeadFollowupController/addLeadFollowup'); ?>",
        method: "POST",
        data: new FormData(this),
        contentType: false,
        cache: false,
        processData: false,
        success: function(result) {
          $('#leadStatusForm')[0].reset();
          $("#changeStatusModel").modal('hide');
          getUpdatedStatus(std_id);
          getUpdatedLeadFollowupStatus(std_id);
          getUpdatedFollowupDate(std_id);
          getUpdatedComment(std_id);
          getLastCallAnsweredStatus(std_id);
          if (result == 'success') {
            var msg = 'Status has been updated successfully.';
            var ty = 'success';
          } else {
            var msg = 'Failed !. Status not changed.';
            var ty = 'danger';
          }
          showToast(msg, ty);
        }
      })
    });
    $('#lead_status').on('change', function(event) {
      getLeadSubStatus();
    });
  });

  function getLeadSubStatus() {
    var lead_status_id = $('#lead_status').val();
    var student_id = $('#csId').val();
    //alert(student_id);
    $.ajax({
      url: "<?php echo base_url('CommonLeadFollowupController/getLeadSubStatus'); ?>",
      method: "POST",
      data: {
        student_id: student_id,
        lead_status_id: lead_status_id,
      },
      success: function(result) {
        $('#lead_sub_status').html(result);
      }
    })
  }

  function getLastCallAnsweredStatus(id) {
    //alert(id);
    $.ajax({
      url: "<?php echo base_url('CommonLeadFollowupController/getLastCallAnsweredStatus'); ?>",
      method: "POST",
      data: {
        std_id: id
      },
      success: function(data) {
        //alert(data);
        if (data == 1) {
          $('#cas' + id).show();
        } else {
          $('#cas' + id).hide();
        }
      }
    });
  }

  function getLeadFollowupStatuses(id) {
    //alert(id);
    $.ajax({
      url: "<?php echo base_url('CommonLeadFollowupController/getLeadFollowupStatuses'); ?>",
      method: "POST",
      data: {
        id: id,
      },
      success: function(result) {
        //alert(result);
        $('#lead_follow_status').html(result);
      }
    })
  }

  function getUpdatedStatus(id) {
    //alert(id);
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url('CommonLeadFollowupController/getUpdatedStatus'); ?>",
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

  function getUpdatedLeadFollowupStatus(id) {
    //alert(id);
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url('CommonLeadFollowupController/getUpdatedLeadFollowupStatus'); ?>",
        method: "POST",
        data: {
          std_id: id
        },
        success: function(data) {
          //alert(data);
          $('#lfsb' + id).html(data);
        }
      });
    }
  }

  function getUpdatedFollowupDate(id) {
    //alert(id);
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url('CommonLeadFollowupController/getUpdatedFollowupDate'); ?>",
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

  function getUpdatedComment(id) {
    //alert(id);
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url('CommonLeadFollowupController/getUpdatedComment'); ?>",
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

  function getLastComment(id) {
    //alert(id);
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url('CommonLeadFollowupController/getLastComment'); ?>",
        method: "POST",
        data: {
          std_id: id
        },
        success: function(data) {
          //alert(data);
          $('#form_comment').val(data);
        }
      });
    }
  }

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
</script>