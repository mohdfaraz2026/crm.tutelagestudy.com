<main class="content">
  <div class="container-fluid p-0">
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xl-12">
        <div class="tab-content">

          <div class="tab-pane fade show active" id="asignlead" role="tabpanel">
            <div class="card">
              <div class="card-header">
                <div class="mb-3">
                  <h3 style="float:left;" class="text-danger"></h3>
                  <span style="float:right;">
                    <span id="cAsignLeadCount" class="text-success">0</span>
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
                          <select name="department" class="form-control select2" id="department">
                            <option value="">Select</option>
                            <?php foreach ($departments as $row) { ?>
                              <option value="<?php echo $row->id; ?>"><?php echo $row->name; ?></option>
                            <?php } ?>
                          </select>
                          <span id="err_department" class="text-danger"></span>
                        </div>
                        <div class="form-group col-md-3 col-sm-12">
                          <label class="form-label sr-onl" for="lead_type">Lead type</label>
                          <select name="lead_type" class="form-control select2" id="lead_type">
                            <option value="">Select</option>

                          </select>
                          <span id="err_lt" class="text-danger"></span>
                        </div>
                        <div class="form-group col-md-3 col-sm-12">
                          <label class="form-label sr-onl" for="source">Source</label>
                          <select name="source" class="form-control select2" id="source">
                            <option value="">Select</option>
                            <?php foreach ($sources as $row) { ?>
                              <option value="<?php echo $row->event; ?>"><?php echo $row->event; ?></option>
                            <?php } ?>
                          </select>
                          <span id="err_source" class="text-danger"></span>
                        </div>
                        <div class="form-group col-md-3 col-sm-12">
                          <label class="form-label sr-onl" for="state">State</label>
                          <select name="state" class="form-control select2" id="state">
                            <option value="">Select</option>
                            <?php foreach ($states as $row) { ?>
                              <option value="<?php echo $row->state; ?>"><?php echo $row->state; ?></option>
                            <?php } ?>
                          </select>
                          <span id="err_state" class="text-danger"></span>
                        </div>
                        <div class="form-group col-md-3 col-sm-12">
                          <label class="form-label sr-onl" for="intrested_course">Program</label>
                          <select name="intrested_course" class="form-control select2" id="intrested_course">
                            <option value="">Select</option>
                            <?php foreach ($programs as $row) { ?>
                              <option value="<?php echo $row->intrested_course; ?>"><?php echo $row->intrested_course; ?></option>
                            <?php } ?>
                          </select>
                          <span id="err_state" class="text-danger"></span>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-12">
                    <div style="float:left;" class="mb-3">
                      <a onclick="showEmpList()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-danger" value="delete" title="Asign all leads to other emp" id="AsignBtn">
                        Asign
                      </a>

                      <a onclick="showEmpList2()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-warning" value="delete" title="un-asign all leads to other emp" id="AsignBtn">
                        Un-Asign
                      </a>

                      <a onclick="setStatus()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-info" title="Set Status Fresh" id="setStatusBtn">Set Status Fresh</a>

                      <a onclick="deleteLeads()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-danger" title="Delete Leads" id="deleteButton">Delete</a>

                    </div>

                    <div class="hidden-btn w100 float-left sbmtBtndiv" id="allEmpList">
                      <hr>
                      <h3 class="text-info">Counsellor</h3>
                      <?php
                      $cnslr = $this->mm->getAllData7(['role' => 'counsellor', 'status' => 1], 'users');
                      foreach ($cnslr as $cnslr) {
                      ?>
                        <a onclick="AsignLeads('<?php echo $cnslr->id; ?>')" href="javascript:void()" id="empBtn<?php echo $cnslr->id; ?>" data-toggle="tooltip" class="btn btn-sm btn-outline-info"> <?php echo ucwords($cnslr->name); ?></a>
                      <?php } ?>

                      <hr>
                      <h3 class="text-info">Franchisor</h3>
                      <?php
                      $frnchs = $this->mm->getAllData7(['role' => 'franchise', 'status' => 1], 'users');
                      foreach ($frnchs as $frnchs) {
                      ?>
                        <a onclick="AsignLeads('<?php echo $frnchs->id; ?>')" href="javascript:void()" id="empBtn<?php echo $frnchs->id; ?>" data-toggle="tooltip" class="btn btn-sm btn-outline-info"> <?php echo ucwords($frnchs->name); ?></a>
                      <?php } ?>
                    </div>
                    <div class="hidden-btn w100 float-left sbmtBtndiv" id="allEmpList2">
                      <hr>
                      <h3 class="text-info">Counsellor</h3>
                      <?php
                      $cnslr = $this->mm->getAllData7(['role' => 'counsellor', 'status' => 1], 'users');
                      foreach ($cnslr as $cnslr) {
                      ?>
                        <a onclick="UnAsignLeads('<?php echo $cnslr->id; ?>')" href="javascript:void()" id="empBtnT<?php echo $cnslr->id; ?>" data-toggle="tooltip" class="btn btn-sm btn-outline-info"> <?php echo ucwords($cnslr->name); ?></a>
                      <?php } ?>

                      <hr>
                      <h3 class="text-info">Franchisor</h3>
                      <?php
                      $frnchs = $this->mm->getAllData7(['role' => 'franchise', 'status' => 1], 'users');
                      foreach ($frnchs as $frnchs) {
                      ?>
                        <a onclick="UnAsignLeads('<?php echo $frnchs->id; ?>')" href="javascript:void()" id="empBtnT<?php echo $frnchs->id; ?>" data-toggle="tooltip" class="btn btn-sm btn-outline-info"> <?php echo ucwords($frnchs->name); ?></a>
                      <?php } ?>
                    </div>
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
    $('#department').change(function() {
      var department = $('#department').val();
      if (department != '') {
        $.ajax({
          url: "<?php echo base_url('BulkLeadManagementController/getLeadType'); ?>",
          method: "POST",
          data: {
            department_id: department
          },
          success: function(data) {
            $('#lead_type').html(data);
          }
        });
      }
    });
  });

  function showEmpList() {
    $("#allEmpList").toggle();
    $("#allEmpList2").hide();
  }

  function showEmpList2() {
    $("#allEmpList2").toggle();
    $("#allEmpList").hide();
  }

  function AsignLeads(to) {
    var start_date = $("#start_date").val();
    var end_date = $("#end_date").val();
    var department = $("#department").val();
    var lead_type = $("#lead_type").val();
    var source = $("#source").val();
    var state = $("#state").val();
    var intrested_course = $("#intrested_course").val();
    //alert(`${start_date} ${to}`);
    if ((start_date != '' && end_date != '') || department != '' || source != '' || state != '' || intrested_course != '') {
      var deleteConfirm = confirm("Are you sure? All leads will be assigned.");
      if (deleteConfirm == true) {
        return new Promise(function(resolve, reject) {
          $("#cAsignLeadCount").text('Asigning...');
          setTimeout(() => {
            $.ajax({
              url: "<?php echo base_url('BulkLeadManagementController/AsignAllLeadByDate'); ?>",
              method: "POST",
              data: {
                start_date: start_date,
                end_date: end_date,
                department_id: department,
                status_lead_type_id: lead_type,
                event: source,
                state: state,
                intrested_course: intrested_course,
                to: to,
              },
              success: function(data) {
                //alert(data);
                $("#cAsignLeadCount").text(data);
                $("#empBtn" + to).attr("class", "btn btn-sm btn-success");
              }
            }).fail(err => {
              console('Failed');
            });
          }, 2000);
        });
      }
    } else {
      if (start_date == '') {
        $("#errsd").text('Please select start date');
      }
      if (end_date == '') {
        $("#erred").text('Please select end date');
      }
      if (department == '') {
        $("#err_department").text('Please select Department');
      }
    }
  }

  function UnAsignLeads(to) {
    var start_date = $("#start_date").val();
    var end_date = $("#end_date").val();
    var department = $("#department").val();
    var lead_type = $("#lead_type").val();
    var source = $("#source").val();
    var state = $("#state").val();
    var intrested_course = $("#intrested_course").val();
    //alert(`${start_date} ${to}`);
    if ((start_date != '' && end_date != '') || department != '' || source != '' || state != '' || intrested_course != '') {
      var deleteConfirm = confirm("Are you sure? All leads will be un-asigned.");
      if (deleteConfirm == true) {
        return new Promise(function(resolve, reject) {
          $("#cAsignLeadCount").text('Finding...');
          setTimeout(() => {
            $.ajax({
              url: "<?php echo base_url('BulkLeadManagementController/UnAsignAllLeadByDate'); ?>",
              method: "POST",
              data: {
                start_date: start_date,
                end_date: end_date,
                department_id: department,
                status_lead_type_id: lead_type,
                event: source,
                state: state,
                intrested_course: intrested_course,
                to: to,
              },
              success: function(data) {
                //alert(data);
                $("#cAsignLeadCount").text(data);
                $("#empBtnT" + to).attr("class", "btn btn-sm btn-success");
              }
            }).fail(err => {
              console('Failed');
            });
          }, 2000);
        });
      }
    } else {
      if (start_date == '') {
        $("#errsd").text('Please select start date');
      }
      if (end_date == '') {
        $("#erred").text('Please select end date');
      }
      if (department == '') {
        $("#err_department").text('Please select Department');
      }
    }
  }

  function setStatus() {
    var start_date = $("#start_date").val();
    var end_date = $("#end_date").val();
    var department = $("#department").val();
    var lead_type = $("#lead_type").val();
    var source = $("#source").val();
    var state = $("#state").val();
    var intrested_course = $("#intrested_course").val();
    //alert(`${start_date} ${to}`);
    if ((start_date != '' && end_date != '') || department != '' || source != '' || state != '' || intrested_course != '') {
      var deleteConfirm = confirm("Are you sure? All leads will be set as Fresh.");
      if (deleteConfirm == true) {
        return new Promise(function(resolve, reject) {
          $("#cAsignLeadCount").text('Processing...');
          setTimeout(() => {
            $.ajax({
              url: "<?php echo base_url('BulkLeadManagementController/setStatusFresh'); ?>",
              method: "POST",
              data: {
                start_date: start_date,
                end_date: end_date,
                department_id: department,
                status_lead_type_id: lead_type,
                event: source,
                state: state,
                intrested_course: intrested_course,
              },
              success: function(data) {
                //alert(data);
                $("#cAsignLeadCount").text(data);
              }
            }).fail(err => {
              console('Failed');
            });
          }, 2000);
        });
      }
    } else {
      if (start_date == '') {
        $("#errsd").text('Please select start date');
      }
      if (end_date == '') {
        $("#erred").text('Please select end date');
      }
      if (department == '') {
        $("#err_department").text('Please select Department');
      }
    }
  }

  function deleteLeads() {
    var start_date = $("#start_date").val();
    var end_date = $("#end_date").val();
    var department = $("#department").val();
    var lead_type = $("#lead_type").val();
    var source = $("#source").val();
    var state = $("#state").val();
    var intrested_course = $("#intrested_course").val();
    //alert(`${start_date} ${to}`);
    if ((start_date != '' && end_date != '') || department != '' || source != '' || state != '' || intrested_course != '') {
      var deleteConfirm = confirm("Are you sure? All leads will be set as Fresh.");
      if (deleteConfirm == true) {
        return new Promise(function(resolve, reject) {
          $("#cAsignLeadCount").text('Processing...');
          setTimeout(() => {
            $.ajax({
              url: "<?php echo base_url('BulkLeadManagementController/deleteLeads'); ?>",
              method: "POST",
              data: {
                start_date: start_date,
                end_date: end_date,
                department_id: department,
                status_lead_type_id: lead_type,
                event: source,
                state: state,
                intrested_course: intrested_course,
              },
              success: function(data) {
                //alert(data);
                $("#cAsignLeadCount").text(data);
              }
            }).fail(err => {
              console('Failed');
            });
          }, 2000);
        });
      }
    } else {
      if (start_date == '') {
        $("#errsd").text('Please select start date');
      }
      if (end_date == '') {
        $("#erred").text('Please select end date');
      }
      if (department == '') {
        $("#err_department").text('Please select Department');
      }
    }
  }
</script>