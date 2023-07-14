<div class="modal fade" id="addNotesToAppModel" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add notes</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body m-3">
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <div class="card-body">
                <form id="addNotesForm" method="post">
                  <input type="hidden" id="app_id" name="app_id">
                  <input type="hidden" id="student_id" name="student_id">
                  <div class="row">
                    <div class="form-group col-md-12 col-sm-12 hidden-btn">
                      <div class="input-group mb-1">
                        <input id="title" name="title" type="text" class="form-control" placeholder="Enter Title">
                      </div>
                    </div>
                    <div class="form-group col-md-12 col-sm-12">
                      <label class="form-label sr-only" for="description">Paragraph</label>
                      <textarea rows="8" class="form-control mb-2 mr-sm-2" id="description" name="description" placeholder="Enter description" required></textarea>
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
    $('#addNotesForm').on('submit', function(event) {
      event.preventDefault();
      $("#addNotesToAppModel").modal('hide');
      var student_id = $('#student_id').val();
      $.ajax({
        url: "<?php echo base_url(); ?>Common/addNotesToApp",
        method: "POST",
        data: new FormData(this),
        contentType: false,
        cache: false,
        processData: false,
        success: function(result) {
          $('#addNotesForm')[0].reset();
          fetchLastAppNote(student_id);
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

  function fetchLastAppNote(id) {
    //alert(id);
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/fetchLastAppNote",
        method: "POST",
        data: {
          id: id
        },
        success: function(data) {
          //alert(data);
          $('#notesSpace' + id).html(data);
          $('#viewNotesBtn' + id).show();
        }
      });
    }
  }
</script>