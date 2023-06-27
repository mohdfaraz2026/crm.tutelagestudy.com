<main class="content">
  <div class="container-fluid p-0">
    <div id="smsg">

    </div>
    <?php
    if ($this->session->flashdata('smsg')) {
    ?>
      <div class="alert alert-success alert-outline-coloured alert-dismissible" role="alert">
        <div class="alert-icon">
          <i class="far fa-fw fa-bell"></i>
        </div>
        <div class="alert-message">
          <strong>
            <?php echo $this->session->flashdata('smsg'); ?>
          </strong>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    <?php } ?>

    <div class="row">
      <div class="col-md-12">

        <div class="card">
          <div class="card-body csvDiv" style="display:block;">
            <form method="post" id="import_csv" enctype="multipart/form-data">
              <div class="row">
                <div class="form-group col-md-4">
                  <label class="form-label" for="csv_file">Select CSV File</label>
                  <input type="file" name="csv_file" id="csv_file" required accept=".csv" class="form-control mb-2 mr-sm-2" />
                </div>
              </div>
              <button type="submit" name="import_csv" class="btn btn-info" id="import_csv_btn">Import CSV</button>
            </form>
          </div>
        </div>
        <div class="card">
          <div class="card-header" style="background-color:#fff">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"><?php
                                                                                              echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add';
                                                                                              ?> Students </h5>
            <div style="display:block;float:right;" class="mb-3">

              <!-- <button onclick="showCsvDiv();" data-toggle="tooltip" class="btn btn-outline-danger plus" title="Upload CSV"><i class="align-middle" data-feather="upload"></i> Upload CSV</button>
								<button onclick="showManualDiv();" style="display:none;" data-toggle="tooltip" class="btn btn-outline-danger minus" title="Add Manually"><i class="align-middle" data-feather="plus"></i> Add Manually</button> -->
            </div>
          </div>
          <div class="card-body manualDiv" style="display:block;">
            <form id="validation-form" action="<?php echo base_url() ?><?php echo $this->uri->segment(3) == 'update' ? 'Admin/updateStudentLeads/' . $this->uri->segment(5) : 'Admin/addStudentLeads' . $this->uri->segment(2); ?>" method="post">
              <?php if ($this->uri->segment(3) == 'update') { ?>
                <input type="hidden" name="id" value="<?php echo $this->uri->segment(4); ?>">
              <?php } ?>
              <div class="row">
                <div class="form-group col-md-4">
                  <label class="form-label sr-only" for="name">name</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="name" name="name" placeholder="Enter Student name" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->name : ''; ?>" pattern="([A-z\s]){2,}">
                </div>

                <div class="form-group col-md-4">
                  <label class="form-label sr-only" for="father">father</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="father" name="father" placeholder="Enter Father Name" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->father : ''; ?>" pattern="([A-z\s]){2,}">
                </div>

                <div class="form-group col-md-4">
                  <label class="form-label sr-only" for="mother">mother</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="mother" name="mother" placeholder="Enter Mother Name" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->mother : ''; ?>" pattern="([A-z\s]){2,}">
                </div>

                <div class="form-group col-md-4">
                  <label class="form-label" for="email">Emails</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="email" name="email" placeholder="Enter Student email" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->email : ''; ?>">
                </div>

                <div class="form-group col-md-4">
                  <label class="form-label" for="email2">&nbsp;</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="email2" name="email2" placeholder="Enter Father Email" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->email2 : ''; ?>">
                </div>

                <div class="form-group col-md-4">
                  <label class="form-label" for="email3">&nbsp;</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="email3" name="email3" placeholder="Enter other email (optional)" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->email3 : ''; ?>">
                </div>

                <div class="form-group col-md-4">
                  <label class="form-label" for="mobile">Mobile (with country code)</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="mobile" name="mobile" placeholder="Enter Student Mobile" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->mobile : ''; ?>">
                </div>

                <div class="form-group col-md-4">
                  <label class="form-label" for="mobile2">&nbsp;</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="mobile2" name="mobile2" placeholder="Enter Father Mobile" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->mobile2 : ''; ?>">
                </div>

                <div class="form-group col-md-4">
                  <label class="form-label" for="mobile3">&nbsp;</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="mobile3" name="mobile3" placeholder="Enter other Mobile (optional)" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->mobile3 : ''; ?>">
                </div>

                <div class="form-group col-md-4">
                  <label class="form-label" for="city">Location</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="city" name="city" placeholder="Enter City" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->city : ''; ?>">
                </div>

                <div class="form-group col-md-4">
                  <label class="form-label" for="state">&nbsp;</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="state" name="state" placeholder="Enter State" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->state : ''; ?>">
                </div>

                <div class="form-group col-md-4">
                  <label class="form-label" for="country">&nbsp;</label>
                  <select class="form-control mb-2 mr-sm-2 select2" data-toggle="select2" id="country" name="country" required>
                    <?php if ($this->uri->segment(3) == 'update') { ?>
                      <option value="<?php echo $rec->country; ?>"><?php echo $rec->country; ?></option>
                    <?php } else { ?>
                      <option value="">Select Country..</option>
                    <?php } ?>
                    <?php
                    $oc = 'name';
                    $ov = 'ASC';
                    $tbl = 'countries';
                    $groupby = 'name';
                    $country = $this->mm->getDataByGroup3($oc, $ov, $tbl, $groupby);
                    foreach ($country as $row) {
                    ?>
                      <option value="<?php echo $row->name; ?>"><?php echo $row->name; ?></option>
                    <?php } ?>
                  </select>
                </div>

                <div class="form-group col-md-4">
                  <label class="form-label" for="pincode">&nbsp;</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="pincode" name="pincode" placeholder="Enter PinCode (optional)" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->pincode : ''; ?>" pattern="[0-9]{2,30}">
                </div>

                <div class="form-group col-md-4">
                  <label class="form-label" for="intrested_course">&nbsp;</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="intrested_course" name="intrested_course" placeholder="Enter Intrested Course" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->intrested_course : ''; ?>">
                </div>
                <div class="form-group col-md-4">
                  <label class="form-label" for="event">&nbsp;</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="event" name="event" placeholder="Enter Source" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->event : ''; ?>">
                </div>
                <div class="form-group col-md-4">
                  <label class="form-label sr-only" for="lead_type">
                    LEAD TYPE</label>
                  <select name="lead_type" class="form-control mb-2 mr-sm-2 select2" id="lead_type">
                    <?php if ($this->uri->segment(3) == 'update') { ?>
                      <option value="<?php echo $rec->lead_type; ?>"><?php echo $rec->lead_type; ?></option>
                    <?php } else { ?>
                      <option value="">Select...</option>
                    <?php } ?>
                    <?php
                    $tbl = 'tbl_leadtype';
                    $leadtype = $this->mm->getAllData($tbl);
                    foreach ($leadtype as $row) {
                    ?>
                      <option value="<?php echo $row->slug; ?>" <?php if ($row->slug == $this->uri->segment(3)) {
                                                                  echo 'Selected';
                                                                } ?>><?php echo ucwords($row->title); ?></option>
                    <?php } ?>
                  </select>
                </div>

                <div class="form-group col-md-12">
                  <button type="submit" class="btn btn-primary mb-2">
                    <?php
                    echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add';
                    ?>
                  </button>

                </div>
              </div>
            </form>
          </div>

        </div>
      </div>
    </div>
  </div>
</main>
<script>
  $(document).ready(function() {

    // load_data();

    // function load_data()
    // {
    // 	$.ajax({
    // 		url:"<?php echo base_url(); ?>csv_import/load_data",
    // 		method:"POST",
    // 		success:function(data)
    // 		{
    // 			$('#imported_csv_data').html(data);
    // 		}
    // 	})
    // }

    $('#import_csv').on('submit', function(event) {
      event.preventDefault();
      $.ajax({
        url: "<?php echo base_url(); ?>Admin/import",
        method: "POST",
        data: new FormData(this),
        contentType: false,
        cache: false,
        processData: false,
        beforeSend: function() {
          $('#import_csv_btn').html('Importing...');
        },
        success: function(data) {
          $('#import_csv')[0].reset();
          $('#import_csv_btn').attr('disabled', false);
          $('#import_csv_btn').html('Import Done');
          //$('#smsg').html('<div class="alert alert-success alert-outline-coloured alert-dismissible" role="alert"><div class="alert-icon"><i class="far fa-fw fa-bell"></i></div><div class="alert-message"><strong>Data import successfully.</strong></div><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
          load_data();
        }
      })
    });

  });
</script>
<script>
  function showCsvDiv() {
    $('.minus').show();
    $('.csvDiv').show();
    $('.manualDiv').hide();
    $('.plus').hide();
  }

  function showManualDiv() {
    $('.minus').hide();
    $('.csvDiv').hide();
    $('.manualDiv').show();
    $('.plus').show();
  }
</script>
<script>
  document.addEventListener("DOMContentLoaded", function(event) {
    // Trigger validation on tagsinput change
    $('input[name="validation-bs-tagsinput"]').on('itemAdded itemRemoved', function() {
      $(this).valid();
    });
    // Initialize validation
    $('#validation-form').validate({
      ignore: '.ignore, .select2-input',
      focusInvalid: false,
      rules: {
        'name': {
          //required: true
        },
        'father': {
          //required: true
        },
        'mother': {
          //required: true
        },
        'email': {
          //required: true,
          email: true
        },
        'email2': {
          //required: true,
          email: true
        },
        'mobile': {
          //required: true
        },
        'mobile2': {
          //required: true
        },

      },
      // Errors
      errorPlacement: function errorPlacement(error, element) {
        var $parent = $(element).parents('.form-group');
        // Do not duplicate errors
        if ($parent.find('.jquery-validation-error').length) {
          return;
        }
        $parent.append(
          error.addClass('jquery-validation-error small form-text invalid-feedback')
        );
      },
      highlight: function(element) {
        var $el = $(element);
        var $parent = $el.parents('.form-group');
        $el.addClass('is-invalid');
        // Select2 and Tagsinput
        if ($el.hasClass('select2-hidden-accessible') || $el.attr('data-role') === 'tagsinput') {
          $el.parent().addClass('is-invalid');
        }
      },
      unhighlight: function(element) {
        $(element).parents('.form-group').find('.is-invalid').removeClass('is-invalid');
      }
    });
  });
</script>