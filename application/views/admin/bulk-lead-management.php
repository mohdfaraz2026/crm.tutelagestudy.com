<style>
  .btn.active {
    background-color: #007bff;
    color: white;
    border-color: #007bff;
  }
</style>
<main class="content">
  <div class="container-fluid p-0">
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xl-12">
        <div class="tab-content">

          <div class="tab-pane fade show active" id="asignlead" role="tabpanel">
            <div id="cAsignLeadCount">

            </div>
            <div class="card">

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
                          <span id="err_lead_type" class="text-danger"></span>
                        </div>
                        <div class="form-group col-md-3 col-sm-12">
                          <label class="form-label sr-onl" for="old_lead_status">Lead Status</label>
                          <select name="old_lead_status" class="form-control select2" id="old_lead_status">
                            <option value="">Select</option>
                            <?php foreach ($statuses as $row) { ?>
                              <option value="<?php echo $row->id; ?>"><?php echo $row->title; ?></option>
                            <?php } ?>
                          </select>
                          <span id="err_old_lead_status" class="text-danger"></span>
                        </div>
                        <div class="form-group col-md-3 col-sm-12">
                          <label class="form-label sr-onl" for="old_lead_sub_status">Lead Sub Status</label>
                          <select name="old_lead_sub_status" class="form-control select2" id="old_lead_sub_status">
                            <option value="">Select</option>

                          </select>
                          <span id="err_old_lead_sub_status" class="text-danger"></span>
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
                          <span id="err_course" class="text-danger"></span>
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
                      <a onclick="highlightButton(this); toggleList('employee')" href="javascript:void(0)" data-toggle="tooltip" class="btn btn-sm btn-outline-danger action-btn" title="Asign all leads to other emp" id="AsignBtn">
                        Asign
                      </a>

                      <a onclick="highlightButton(this); toggleList('employee2')" href="javascript:void(0)" data-toggle="tooltip" class="btn btn-sm btn-outline-warning action-btn" title="un-asign all leads to other emp" id="UnAsignBtn">
                        Un-Asign
                      </a>

                      <a onclick="highlightButton(this); toggleList('department')" href="javascript:void(0)" data-toggle="tooltip" class="btn btn-sm btn-outline-info action-btn" value="move" title="Move" id="moveBtn">
                        Move
                      </a>

                      <a onclick="highlightButton(this); toggleList('status')" href="javascript:void(0)" data-toggle="tooltip" class="btn btn-sm btn-outline-info action-btn" title="Change Status" id="StatusBtn">
                        Status
                      </a>

                      <a onclick="highlightButton(this); setStatus()" href="javascript:void(0)" data-toggle="tooltip" class="btn btn-sm btn-outline-info action-btn" title="Set Status Fresh" id="setStatusBtn">
                        Set Status Fresh
                      </a>

                      <a onclick="highlightButton(this); deleteLeads()" href="javascript:void(0)" data-toggle="tooltip" class="btn btn-sm btn-outline-danger action-btn" title="Delete Leads" id="deleteButton">
                        Delete
                      </a>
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
                    <div class="hidden-btn w100 float-left sbmtBtndiv" id="departmentListDiv">
                      <hr>
                      <h3 class="text-info">Departments : Leadtypes</h3>
                      <?php
                      foreach ($departments as $dep) {
                      ?>
                        <div>
                          <a onclick="showLeadType('<?php echo $dep->id; ?>')" href="javascript:void()" id="departmentBtn<?php echo $dep->id; ?>" data-toggle="tooltip" class="btn btn-sm btn-info"> <?php echo ucwords($dep->name); ?></a> :
                          <?php
                          $leadtypes = $this->mm->getAllData7(['department_id' => $dep->id], 'lead_department_leadtypes');
                          foreach ($leadtypes as $row) {
                          ?>
                            <a onclick="moveLeads('<?php echo $dep->id; ?>','<?php echo $row->id; ?>')" href="javascript:void()" id="ltBtn<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-sm btn-outline-umair"> <?php echo ucwords($row->name); ?></a>
                          <?php } ?>
                        </div>
                        <br>
                      <?php } ?>
                    </div>
                    <div class="hidden-btn w100 float-left sbmtBtndiv" id="statusListDiv">
                      <hr>
                      <h3 class="text-info">Status : Sub-Status</h3>
                      <?php
                      foreach ($statuses as $row) {
                      ?>
                        <div>
                          <a href="javascript:void()" id="statusBtn<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-sm btn-info"> <?php echo ucwords($row->title); ?></a> :
                          <?php
                          $substatuses = $this->mm->getAllData7(['status_id' => $row->id], 'lead_sub_statuses');
                          foreach ($substatuses as $ss) {
                          ?>
                            <a onclick="updateStatus('<?php echo $row->id; ?>','<?php echo $ss->id; ?>')" href="javascript:void()" id="ssBtn<?php echo $ss->id; ?>" data-toggle="tooltip" class="btn btn-sm btn-outline-umair"> <?php echo ucwords($ss->sub_status); ?></a>
                          <?php } ?>
                        </div>
                        <br>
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
  function highlightButton(button) {
    // Remove 'active' class from all buttons
    document.querySelectorAll('.action-btn').forEach(btn => {
      btn.classList.remove('active');
    });

    // Add 'active' class to the clicked button
    button.classList.add('active');
  }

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
        $.ajax({
          url: "<?php echo base_url('BulkLeadManagementController/getLeadStatus'); ?>",
          method: "POST",
          data: {
            department_id: department
          },
          success: function(data) {
            $('#old_lead_status').html(data);
            $('#old_lead_sub_status').html('<option value="">Select</option>');
          }
        });
      }
    });
    $('#old_lead_status').change(function() {
      var old_lead_status = $('#old_lead_status').val();
      if (old_lead_status != '') {
        $.ajax({
          url: "<?php echo base_url('BulkLeadManagementController/getLeadSubStatus'); ?>",
          method: "POST",
          data: {
            status_id: old_lead_status
          },
          success: function(data) {
            $('#old_lead_sub_status').html(data);
          }
        });
      }
    });
  });

  function showLeadType(id) {
    $("#leadTypeListDiv" + id).toggle();
  }

  function toggleList(listType) {
    var lists = {
      'department': "#departmentListDiv",
      'status': "#statusListDiv",
      'employee': "#allEmpList",
      'employee2': "#allEmpList2"
    };

    // Hide all lists
    for (var key in lists) {
      if (lists.hasOwnProperty(key) && key !== listType) {
        $(lists[key]).hide();
      }
    }

    // Toggle the selected list
    $(lists[listType]).toggle();
  }

  function showMessage(data) {
    $("#cAsignLeadCount").html('<div class="alert alert-success alert-outline-coloured alert-dismissible" role="alert"><div class="alert-icon"><i class="far fa-fw fa-bell"></i></div><div class="alert-message"><strong>' + data + '</strong></div><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
  }

  function getFormData() {
    return {
      start_date: $("#start_date").val(),
      end_date: $("#end_date").val(),
      department_id: $("#department").val(),
      status_lead_type_id: $("#lead_type").val(),
      event: $("#source").val(),
      state: $("#state").val(),
      intrested_course: $("#intrested_course").val(),
      old_lead_status: $("#old_lead_status").val(),
      old_lead_sub_status: $("#old_lead_sub_status").val(),
    };
  }

  function validateForm(data) {
    let valid = true;

    // Check if both start_date and end_date are not empty or any of the other fields are not empty
    if ((data.start_date == '' || data.end_date == '') &&
      data.intrested_course == '' &&
      data.state == '' &&
      data.event == '' &&
      data.status_lead_type_id == '' &&
      data.department_id == '' &&
      data.old_lead_status == '' &&
      data.old_lead_sub_status == '') {
      if (data.start_date == '') {
        $("#errsd").text('Please select start date');
      } else {
        $("#errsd").text('');
      }
      if (data.end_date == '') {
        $("#erred").text('Please select end date');
      } else {
        $("#erred").text('');
      }
      if (data.department_id == '') {
        $("#err_department").text('Please select Department');
      } else {
        $("#err_department").text('');
      }
      if (data.intrested_course == '') {
        $("#err_course").text('Please select interested course');
      } else {
        $("#err_course").text('');
      }
      if (data.state == '') {
        $("#err_state").text('Please select state');
      } else {
        $("#err_state").text('');
      }
      if (data.event == '') {
        $("#err_source").text('Please select source');
      } else {
        $("#err_source").text('');
      }
      if (data.status_lead_type_id == '') {
        $("#err_lead_type").text('Please select lead type');
      } else {
        $("#err_lead_type").text('');
      }
      if (data.old_lead_status == '') {
        $("#err_old_lead_status").text('Please select this field');
      } else {
        $("#err_old_lead_status").text('');
      }
      if (data.old_lead_sub_status == '') {
        $("#err_old_lead_sub_status").text('Please select this field');
      } else {
        $("#err_old_lead_sub_status").text('');
      }
      valid = false;
    } else {
      $("#errsd").text('');
      $("#erred").text('');
      $("#err_department").text('');
      $("#err_course").text('');
      $("#err_state").text('');
      $("#err_source").text('');
      $("#err_lead_type").text('');
      $("#err_old_lead_status").text('');
      $("#err_old_lead_sub_status").text('');
    }

    return valid;
  }

  function performAjaxRequest(url, data, btnId, btnClass) {
    return new Promise(function(resolve, reject) {
      $("#cAsignLeadCount").text('Processing...');
      setTimeout(() => {
        $.ajax({
          url: url,
          method: "POST",
          data: data,
          success: function(response) {
            showMessage(response);
            if (btnId) {
              $(btnId).attr("class", btnClass);
            }
          }
        }).fail(err => {
          console.log('Failed');
        });
      }, 2000);
    });
  }

  function handleLeadAction(action, additionalData, btnId, btnClass) {
    let data = getFormData();
    if (validateForm(data)) {
      let confirmationMessage;
      let url;
      switch (action) {
        case 'AsignLeads':
          confirmationMessage = "Are you sure? All leads will be assigned.";
          url = "<?php echo base_url('BulkLeadManagementController/AsignAllLeadByDate'); ?>";
          break;
        case 'UnAsignLeads':
          confirmationMessage = "Are you sure? All leads will be un-assigned.";
          url = "<?php echo base_url('BulkLeadManagementController/UnAsignAllLeadByDate'); ?>";
          break;
        case 'setStatus':
          confirmationMessage = "Are you sure? All leads will be set as Fresh.";
          url = "<?php echo base_url('BulkLeadManagementController/setStatusFresh'); ?>";
          break;
        case 'deleteLeads':
          confirmationMessage = "Are you sure? All leads will be deleted.";
          url = "<?php echo base_url('BulkLeadManagementController/deleteLeads'); ?>";
          break;
        case 'moveLeads':
          confirmationMessage = "Are you sure? All leads will be moved.";
          url = "<?php echo base_url('BulkLeadManagementController/moveLeads'); ?>";
          break;
        case 'updateStatus':
          confirmationMessage = "Are you sure? All leads will be updated.";
          url = "<?php echo base_url('BulkLeadManagementController/updateStatus'); ?>";
          break;
      }
      if (confirm(confirmationMessage)) {
        if (additionalData) {
          data = {
            ...data,
            ...additionalData
          };
        }
        return performAjaxRequest(url, data, btnId, btnClass);
      }
    }
  }

  function AsignLeads(to) {
    return handleLeadAction('AsignLeads', {
      to: to
    }, "#empBtn" + to, "btn btn-sm btn-success");
  }

  function UnAsignLeads(to) {
    return handleLeadAction('UnAsignLeads', {
      to: to
    }, "#empBtnT" + to, "btn btn-sm btn-success");
  }

  function setStatus() {
    return handleLeadAction('setStatus');
  }

  function deleteLeads() {
    return handleLeadAction('deleteLeads');
  }

  function moveLeads(m_department_id, m_status_lead_type_id) {
    return handleLeadAction('moveLeads', {
      m_department_id: m_department_id,
      m_status_lead_type_id: m_status_lead_type_id
    }, "#ltBtn" + m_status_lead_type_id, "btn btn-sm btn-success");
  }

  function updateStatus(lead_status_id, lead_sub_status_id) {
    return handleLeadAction('updateStatus', {
      lead_status_id: lead_status_id,
      lead_sub_status_id: lead_sub_status_id
    }, "#ssBtn" + lead_sub_status_id, "btn btn-sm btn-success");
  }
</script>