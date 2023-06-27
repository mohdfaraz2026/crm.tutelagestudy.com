<div class="modal fade" id="sendDocToUniModel" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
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
                <form action="<?php echo base_url('Common/sendDocsToUniversity'); ?>" id="" method="post">
                  <input type="hidden" id="std_id" name="std_id">
                  <input type="hidden" name="retpath" value="<?php echo $this->uri->uri_string(); ?>">
                  <div class="row">
                    <div class="form-group col-md-12 col-sm-12">
                      <label class="form-label sr-onl" for="university_id">University</label>
                      <select class="form-control mb-2 mr-sm-2 select2" data-toggle="select2" id="university_id" name="university_id" required>
                        <option value="">Select..</option>
                        <?php
                        $uni = $this->mm->getAllData('universities');
                        foreach ($uni as $row) {
                        ?>
                          <option value="<?php echo $row->id; ?>"><?php echo $row->name; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-6">
                      <label class="form-label sr-onl" for="to">Send to</label>
                      <input type="email" name="to" id="to" class="form-control" placeholder="Enter Email Id" required>
                    </div>
                    <div class="form-group col-md-6">
                      <label class="form-label sr-onl" for="cc">CC</label>
                      <input type="text" name="cc" id="cc" class="form-control" placeholder="Enter Email Id">
                    </div>
                    <div class="form-group col-md-6">
                      <label class="form-label sr-onl" for="cc">Greeting</label>
                      <input id="egreeting" name="egreeting" type="text" class="form-control" placeholder="Greeting" value="Dear">
                    </div>
                    <div class="form-group col-md-6">
                      <label class="form-label sr-onl" for="cc">Recipient Name</label>
                      <input id="greetname" name="greetname" type="text" class="form-control" placeholder="recipient Name">
                    </div>
                    <div class="form-group col-md-12 col-sm-12">
                      <label class="form-label sr-only" for="p">Paragraph</label>
                      <div id="edttxrp1">
                        <textarea rows="8" class="form-control mb-2 mr-sm-2 p" id="p" name="p" placeholder="Enter Paragraph" required></textarea>
                      </div>
                    </div>
                    <div class="form-group col-md-12 col-sm-12">
                      <label class="form-label sr-onl" for="signid">Select Sign</label>
                      <select class="form-control mb-2 mr-sm-2 select2" data-toggle="select2" id="signid" name="signid">
                        <option value="">Select..</option>
                        <?php
                        $sihnid = $this->mm->getAllData('signatures');
                        foreach ($sihnid as $row) {
                        ?>
                          <option value="<?php echo $row->id; ?>" <?php echo $row->is_default == '1' ? 'Selected' : ''; ?>><?php echo $row->title; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                  </div>
                  <hr>
                  <div class="row">
                    <div class="col-md-12">
                      <table id="myTable" class="table table-striped">
                        <thead>
                          <tr>
                            <th><input type="checkbox" name="check_all2" id="check_all2" value="" /></th>
                            <th>Name</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody id="docsListDiv">
                          <tr>
                            <td>
                              <div class="form-group col-md-6">
                                <input type="checkbox" name="docs[]" class="form-contro checkbox2" value="faraz">
                              </div>
                            </td>
                            <td>
                              Name
                            </td>
                            <td>
                              View
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <div class="form-group col-md-4">
                    <button type="submit" id="changeStatusForm_btn" class="btn btn-primary mb-2">Send</button>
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
  CKEDITOR.replace("p");

  $(document).ready(function() {
    $('#check_all2').on('click', function() {
      if (this.checked) {
        $('.checkbox2').each(function() {
          this.checked = true;
          $(this).closest('tr').addClass('selectedRow');
        });
      } else {
        $('.checkbox2').each(function() {
          this.checked = false;
          $(this).closest('tr').removeClass('selectedRow');
        });
      }
    });
    $('.checkbox2').on('click', function() {
      if ($('.checkbox2:checked').length == $('.checkbox2').length) {
        $('#check_all2').prop('checked', true);
      } else {
        $('#check_all2').prop('checked', false);
      }
    });
    $('.checkbox2').on('click', function() {
      if ($('.checkbox2:checked').length > 0) {
        $('#submitBtn').show();
      } else {
        $('#submitBtn').hide();
        $('.sbmtBtndiv').hide();
      }
    });
    $('#check_all2').on('click', function() {
      if ($('.checkbox2:checked').length > 0) {
        $('#submitBtn').show();
      } else {
        $('#submitBtn').hide();
        $('.sbmtBtndiv').hide();
      }
    });
    $('.checkbox2').click(function() {
      if ($(this).is(':checked')) {
        $(this).closest('tr').addClass('selectedRow');
      } else {
        $(this).closest('tr').removeClass('selectedRow');
      }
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
</script>