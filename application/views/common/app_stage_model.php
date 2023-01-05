<div class="modal fade" id="changeAppStageModel" tabindex="-1" role="dialog" aria-hidden="true">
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
                <form id="AppStageForm" method="post">
                  <input type="hidden" id="appid" name="id">
                  <input type="hidden" name="retpath" value="<?php echo $this->uri->uri_string(); ?>">
                  <div class="row">
                    <div class="form-group col-md-6">
                      <label class="form-label sr-only" for="stage"></label>
                      <select name="stage" id="stage" class="form-control select2" required>
                        <option value="">Select...</option>
                        <option value="Pre-Payment">Pre-Payment</option>
                        <option value="Pre-Submission">Pre-Submission</option>
                        <option value="Submission">Submission</option>
                        <option value="Post-Submission">Post-Submission</option>
                        <option value="Admission">Admission</option>
                        <option value="Visa-Application">Visa-Application</option>
                        <option value="Pre-Arrival">Pre-Arrival</option>
                        <option value="Post-Arrival">Post-Arrival</option>
                        <option value="Arrival">Arrival</option>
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
    $('#AppStageForm').on('submit', function(event) {
      event.preventDefault();
      $("#changeAppStageModel").modal('hide');
      var id = $('#appid').val();
      $.ajax({
        url: "<?php echo base_url(); ?>Common/changeAppStage",
        method: "POST",
        data: new FormData(this),
        contentType: false,
        cache: false,
        processData: false,
        success: function(result) {
          $('#AppStageForm')[0].reset();
          fetchLastAppStage(id);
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

  function fetchLastAppStage(id) {
    //alert(id);
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/fetchLastAppStage",
        method: "POST",
        data: {
          id: id
        },
        success: function(data) {
          //alert(data);
          $('#appstagetd' + id).text(data);
        }
      });
    }
  }
</script>
