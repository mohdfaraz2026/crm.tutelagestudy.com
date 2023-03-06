<div class="modal fade" id="updateInfoModel" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Update Info</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body m-3">
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <div class="card-body">
                <form id="editInfoForm" method="post">
                  <input type="hidden" id="updinfo_student_id" name="id" value="<?php echo $row->id; ?>">
                  <div class="row" id="rowDivUpdateInfo">
                    
                  </div>
                  <div class="row">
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
<script>
  function editInfoModelFunc(id) {
    $('#editInfoForm')[0].reset();
    //$('#editInfoForm').reset();
    $('#updinfo_student_id').val(id);
    //alert(id);
    $.ajax({
      url: "<?php echo base_url('Common/getUpdInfo'); ?>",
      method: "POST",
      data: {
        id: id
      },
      success: function(result) {
        //alert(result);
        $('#rowDivUpdateInfo').html(result);
      }
    })
  }
  $(document).ready(function() {
    $('#editInfoForm').on('submit', function(event) {
      event.preventDefault();
      var std_id = $('#updinfo_student_id').val();
      $.ajax({
        url: "<?php echo base_url(); ?>Common/updateStudentDetail",
        method: "POST",
        data: new FormData(this),
        contentType: false,
        cache: false,
        processData: false,
        success: function(result) {
          $('#editInfoForm')[0].reset();
          $("#updateInfoModel").modal('hide');
          fetchLastUpdatedRecord(std_id);
          if (result == 'success') {
            var msg = 'Record updated successfully.';
            var ty = 'success';
          } else {
            var msg = 'Failed !.';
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

  function fetchLastUpdatedRecord(id) {
    //alert(id);
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/fetchLastUpdatedRecord",
        method: "POST",
        data: {
          id: id
        },
        success: function(data) {
          //alert(data);
          $('#quickInfoTable' + id).html(data);
        }
      });
    }
  }
</script>