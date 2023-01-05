<div class="modal fade" id="changeAppStatusModel" tabindex="-1" role="dialog" aria-hidden="true">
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
                <form id="AppStatusForm" method="post">
                  <input type="hidden" id="stdid" name="id">
                  <input type="hidden" name="retpath" value="<?php echo $this->uri->uri_string(); ?>">
                  <div class="row">
                    <div class="form-group col-md-6">
                      <label class="form-label sr-only" for="app_status"></label>
                      <select name="app_status" id="app_status" class="form-control select2" required>
                        <option value="">Select...</option>
                        <option value="Not-Paid">Not-Paid</option>
                        <option value="Paid">Paid</option>
                        <option value="Cancelled">Cancelled</option>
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
    $('#AppStatusForm').on('submit', function(event) {
      event.preventDefault();
      $("#changeAppStatusModel").modal('hide');
      var id = $('#stdid').val();
      $.ajax({
        url: "<?php echo base_url(); ?>Common/changeAppStatus",
        method: "POST",
        data: new FormData(this),
        contentType: false,
        cache: false,
        processData: false,
        success: function(result) {
          $('#AppStatusForm')[0].reset();
          fetchLastAppStatus(id);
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

  function fetchLastAppStatus(id) {
    //alert(id);
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/fetchLastAppStatus",
        method: "POST",
        data: {
          id: id
        },
        success: function(data) {
          //alert(data);
          $('#appststd' + id).text(data);
        }
      });
    }
  }
</script>
