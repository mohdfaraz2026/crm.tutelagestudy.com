<?php
$whrlt = ['userid !=' => 0];
$leadtype = $this->mm->getDataByOW('order_weight', 'ASC', $whrlt, 'lead_types');
?>
<main class="content">
  <div class="container-fluid p-0">
    <?php if ($this->session->flashdata('smsg')) { ?>
      <div class="alert alert-success alert-outline-coloured alert-dismissible" role="alert">
        <div class="alert-icon"><i class="far fa-fw fa-bell"></i></div>
        <div class="alert-message">
          <strong><?php echo $this->session->flashdata('smsg'); ?></strong>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
    <?php } ?>
    <?php if ($this->session->flashdata('emsg')) { ?>
      <div class="alert alert-danger alert-outline-coloured alert-dismissible" role="alert">
        <div class="alert-icon"><i class="far fa-fw fa-bell"></i></div>
        <div class="alert-message">
          <strong><?php echo $this->session->flashdata('emsg'); ?></strong>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
    <?php } ?>
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header" style="background-color:#fff">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">Add Students</h5>
          </div>
          <div class="card-body csvDiv mydiv">
            <form method="post" id="import_csv" enctype="multipart/form-data">
              <div class="row">
                <div class="form-group col-md-4">
                  <label class="form-label" for="csv_file">Select CSV File</label>
                  <input type="file" name="csv_file" id="csv_file" required accept=".csv" class="form-control mb-2 mr-sm-2" />
                </div>
                <div class="form-group col-md-4">
                  <label class="form-label sr-only" for="csv_file">&nbsp;&nbsp;</label>
                  <button style="margin-top:28px" type="submit" name="import_csv" class="btn btn-info" id="import_csv_btn">Import CSV</button>
                  <a href="<?php echo base_url('format/import-leads-format.csv') ?>" style="margin-top:28px" class="btn btn-success">Format</a>
                </div>
              </div>
            </form>
            <hr>
          </div>
          <div class="card-body mydiv">
            <form id="validation-form" action="<?php echo base_url() ?><?php echo $this->uri->segment(3) == 'update' ? 'Admin/updateStudentLeads/' : 'Admin/addStudentLeads/'; ?>" method="post">
              <?php if ($this->uri->segment(3) == 'update') { ?>
                <input type="hidden" name="id" value="<?php echo $this->uri->segment(4); ?>">
              <?php } ?>
              <div class="row">
                <div class="form-group col-md-3">
                  <label class="form-label " for="name">Name</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="name" name="name" placeholder="Enter Student name" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->name : ''; ?>" pattern="([A-z\s]){2,}" onchange="showFormBtnDiv()">
                </div>
                <div class="form-group col-md-3">
                  <label class="form-label " for="father">Father</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="father" name="father" placeholder="Enter Father Name" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->father : ''; ?>" pattern="([A-z\s]){2,}" onchange="showFormBtnDiv()">
                </div>
                <div class="form-group col-md-3">
                  <label class="form-label " for="mother">Mother</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="mother" name="mother" placeholder="Enter Mother Name" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->mother : ''; ?>" pattern="([A-z\s]){2,}">
                </div>
                <div class="form-group col-md-3">
                  <label class="form-label" for="email">Email</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="email" name="email" placeholder="Enter Student email" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->email : ''; ?>" onchange="showFormBtnDiv()">
                </div>
                <div class="form-group col-md-3">
                  <label class="form-label" for="email2">Email 2</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="email2" name="email2" placeholder="Enter Father Email" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->email2 : ''; ?>">
                </div>
                <div class="form-group col-md-3">
                  <label class="form-label" for="email3">Email 3</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="email3" name="email3" placeholder="Enter other email (optional)" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->email3 : ''; ?>">
                </div>
                <div class="form-group col-md-3">
                  <label class="form-label" for="mobile">Mobile (with country code)</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="mobile" name="mobile" placeholder="Enter Student Mobile" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->mobile : ''; ?>" onchange="showFormBtnDiv()">
                </div>
                <div class="form-group col-md-3">
                  <label class="form-label" for="mobile2">Mobile 2</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="mobile2" name="mobile2" placeholder="Enter Father Mobile" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->mobile2 : ''; ?>">
                </div>
                <div class="form-group col-md-3">
                  <label class="form-label" for="mobile3">Mobile 3</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="mobile3" name="mobile3" placeholder="Enter other Mobile (optional)" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->mobile3 : ''; ?>">
                </div>
                <div class="form-group col-md-3">
                  <label class="form-label" for="city">City</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="city" name="city" placeholder="Enter City" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->city : ''; ?>">
                </div>
                <div class="form-group col-md-3 col-sm-12">
                  <label class="form-label" for="state">State</label>
                  <select name="state" class="form-control mb-2 mr-sm-2 select2" id="state">
                    <option value="">Select State</option>
                    <?php
                    $tbl = 'states';
                    $program = $this->mm->getAllData($tbl);
                    foreach ($program as $row) {
                    ?>
                      <option value="<?php echo $row->statename; ?>"><?php echo ucwords($row->statename); ?></option>
                    <?php } ?>
                  </select>
                </div>
                <div class="form-group col-md-3">
                  <label class="form-label" for="country">Country</label>
                  <select class="form-control select2" id="country" name="country">

                    <option value="">Select Country..</option>

                    <?php
                    $oc = 'name';
                    $ov = 'ASC';
                    $tbl = 'countries';
                    $groupby = 'name';
                    $country = $this->mm->getDataByGroup3($oc, $ov, $tbl, $groupby);
                    foreach ($country as $row) {
                    ?>
                      <option value="<?php echo $row->name; ?>" <?php echo $row->name == 'INDIA' ? 'selected' : ''; ?>><?php echo $row->name; ?></option>
                    <?php } ?>
                  </select>
                </div>
                <div class="form-group col-md-3">
                  <label class="form-label" for="pincode">Pincode</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="pincode" name="pincode" placeholder="Enter PinCode (optional)" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->pincode : ''; ?>" pattern="[0-9]{2,30}">
                </div>
                <div class="form-group col-md-3">
                  <label class="form-label" for="intrested_course">Course</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="intrested_course" name="intrested_course" placeholder="Enter Intrested Course" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->intrested_course : ''; ?>">
                </div>
                <div class="form-group col-md-3">
                  <label class="form-label" for="event">Source</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="event" name="event" list="sourceList" placeholder="Enter Source"
                    value="<?php echo $this->uri->segment(3) == 'update' ? $rec->event : ''; ?>">
                  <!-- Datalist element -->
                  <datalist id="sourceList">
                    <?php if (!empty($sources)): ?>
                      <?php foreach ($sources as $source): ?>
                        <option value="<?php echo htmlspecialchars($source->event); ?>">
                        <?php endforeach; ?>
                      <?php endif; ?>
                  </datalist>
                </div>

                <div class="form-group col-md-3">
                  <label class="form-label " for="lead_type">
                    LEAD TYPE</label>
                  <select name="lead_type" class="form-control mb-2 mr-sm-2 select2" id="lead_type">
                    <?php
                    foreach ($leadtype as $row) {
                    ?>
                      <option value="<?php echo $row->slug; ?>" <?php echo $row->slug == $this->uri->segment(3) ? 'Selected' : ''; ?>><?php echo ucwords($row->title); ?></option>
                    <?php } ?>
                  </select>
                </div>
                <div class="form-group col-md-12 col-sm-12">
                  <label class="form-label" for="comment">Comment</label>
                  <textarea cols="6" class="form-control" name="comment" placeholder="Type here"></textarea>
                </div>
                <div class="form-group col-md-12" id="formBtnDiv">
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
<!-- END  modal -->
<script>
  $(document).ready(function() {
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
          try {
            var response = JSON.parse(data);
            if (response.status === 'success') {
              alert('Success: ' + response.message);
            } else {
              alert('Error: ' + response.message);
            }
          } catch (e) {
            // If not JSON, assume old behavior or error
            alert('Import completed. Reloading page...');
          }
          $('#import_csv')[0].reset();
          $('#import_csv_btn').attr('disabled', false);
          $('#import_csv_btn').html('Import CSV');
          location.reload(true);
        },
        error: function(xhr, status, error) {
          alert('AJAX Error: ' + error);
          $('#import_csv_btn').attr('disabled', false);
          $('#import_csv_btn').html('Import CSV');
        }
      })
    });
  });
</script>