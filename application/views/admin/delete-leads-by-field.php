<main class="content">
  <div class="container-fluid p-0">
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xl-12">
        <div class="tab-content">
          <div class="tab-pane fade show active" id="asignlead" role="tabpanel">
            <div class="card">
              <div class="card-header">
                <div class="mb-3">
                  <h3 style="float:left;" class="text-danger">Delete Leads By Fields</h3>
                  <span style="float:right;">
                    <span id="result" class="text-info"></span>
                  </span>
                </div>
              </div>
              <div class="row">
                <div class="col-md-12">
                  <div class="card-body">
                    <form>
                      <div class="row">
                        <div class="form-group col-md-3 col-sm-12">
                          <label class="form-label sr-onl" for="start_date">From</label>
                          <input name="start_date" class="form-control" type="date" id="start_date" max="<?php echo date('Y-m-d'); ?>">
                          <span id="errsd" class="text-danger"></span>
                        </div>
                        <div class="form-group col-md-3 col-sm-12">
                          <label class="form-label sr-onl" for="end_date">To</label>
                          <input name="end_date" class="form-control" type="date" id="end_date" max="<?php echo date('Y-m-d'); ?>">
                          <span id="erred" class="text-danger"></span>
                        </div>
                        <div class="form-group col-md-3 col-sm-12">
                          <label class="form-label sr-onl" for="department">Department</label>
                          <select name="department" class="form-control select2" type="date" id="department">
                            <option value="">Select</option>
                            <?php foreach ($departments as $row) { ?>
                              <option value="<?php echo $row->id; ?>"><?php echo $row->name; ?></option>
                            <?php } ?>
                          </select>
                          <span id="err_dp" class="text-danger"></span>
                        </div>
                        <div class="form-group col-md-3 col-sm-12">
                          <label class="form-label sr-onl" for="leadtype">Select Lead Type</label>
                          <select name="leadtype[]" id="leadtype" class="form-control select2 mb-2" multiple required>
                            <option value="">Select</option>

                          </select>
                          <span id="leadtype-err" class="text-danger"></span>
                        </div>
                        <div class="form-group col-md-3 col-sm-12">
                          <button type="submit" class="btn btn-sm btn-success set-btn">Submit</button>
                          <button onclick="resetForm()" type="button" class="btn btn-sm btn-info set-btn">Reset</button>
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
</main>

<script>
  $(document).ready(function() {
    $('#field').change(function() {
      var field = $('#field').val();
      if (field != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>LeadUpdateController/getOldDataList",
          method: "POST",
          data: {
            field: field
          },
          success: function(data) {
            $('#old').html(data);
          }
        });
      }
    });
    $('form').on('submit', function(e) {
      e.preventDefault();
      var confirmed = confirm("Are you sure you want to submit?");
      if (confirmed) {
        var formData = $(this).serializeArray();
        $.ajax({
          type: 'POST',
          url: "<?php echo base_url('LeadUpdateController/update_leads'); ?>",
          data: formData,
          success: function(response) {
            //alert(response);
            $('#result').text(response);
            // Show result notification
            $('#result').text('Number of leads updated: ' + response).show();
            // Reset the form
            resetForm();
            // Hide result after 3 seconds
            setTimeout(function() {
              $('#result').fadeOut('slow');
            }, 12000);
          },
          error: function(xhr, status, error) {
            console.error(error);
          }
        });
      }
    });
  });

  function resetForm() {
    $('form')[0].reset();
    // Reset source_old field
    $('#old').val([]).trigger('change');
    $('#old').html('<option value="">Select</option>');
    $('#field').val([]).trigger('change');
  }
</script>