<?php
if ($this->uri->segment(4)) {
  $emp_page_tab = $this->uri->segment(4);
} else {
  $emp_page_tab = 'info';
}
?>
<main class="content">
  <div class="container-fluid p-0">
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xl-12">
        <div class="tab-content">

          <div class="tab-pane fade show active" id="asignlead" role="tabpanel">
            <div class="card">
              <div class="card-header">
                <div class="mb-3">
                  <h3 style="float:left;" class="text-danger">Asign Leads</h3>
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
                        <div class="form-group col-md-4 col-sm-12">
                          <label class="form-label sr-onl" for="start_date">From</label>
                          <input name="start_date" class="form-control" type="date" id="start_date" max="<?php echo date('Y-m-d'); ?>">
                          <span id="errsd" class="text-danger"></span>
                        </div>
                        <div class="form-group col-md-4 col-sm-12">
                          <label class="form-label sr-onl" for="end_date">To</label>
                          <input name="end_date" class="form-control" type="date" id="end_date" max="<?php echo date('Y-m-d'); ?>">
                          <span id="erred" class="text-danger"></span>
                        </div>
                        <div class="form-group col-md-4 col-sm-12">
                          <label class="form-label sr-onl" for="lead_type">Lead type</label>
                          <select name="lead_type" class="form-control select2" type="date" id="lead_type" max="<?php echo date('Y-m-d'); ?>">
                            <option value="">Select</option>
                            <?php foreach ($leadTypes as $row) { ?>
                              <option value="<?php echo $row->slug; ?>"><?php echo $row->title; ?></option>
                            <?php } ?>
                          </select>
                          <span id="err_lt" class="text-danger"></span>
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
                      <!-- <a onclick="deleteAllLead()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-danger" value="delete" title="Click to delete" id="unAsignBtn"><i class="align-middle" data-feather="trash-2"></i> Un Asign All Lead</a> -->

                      <a onclick="showEmpList()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-danger" value="delete" title="Asign all leads to other emp" id="AsignBtn">
                        Asign
                      </a>

                      <a onclick="showEmpList2()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-warning" value="delete" title="un-asign all leads to other emp" id="AsignBtn">
                        Un-Asign
                      </a>

                      <a onclick="setStatus()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-info" title="Set Status Fresh" id="setStatusBtn">Set Status Fresh</a>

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

            <div class="card">
              <div class="card-header">
                <div class="mb-3">
                  <h3 style="float:left;" class="text-danger">Change Status</h3>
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
                        <div class="form-group col-md-4 col-sm-12">
                          <label class="form-label sr-onl" for="start_date">From</label>
                          <input name="start_date" class="form-control" type="date" id="start_date" max="<?php echo date('Y-m-d'); ?>">
                          <span id="errsd2" class="text-danger"></span>
                        </div>
                        <div class="form-group col-md-4 col-sm-12">
                          <label class="form-label sr-onl" for="end_date">To</label>
                          <input name="end_date" class="form-control" type="date" id="end_date" max="<?php echo date('Y-m-d'); ?>">
                          <span id="erred2" class="text-danger"></span>
                        </div>
                        <div class="form-group col-md-4 col-sm-12">
                          <label class="form-label sr-onl" for="department">Department</label>
                          <select name="department" class="form-control select2" type="date" id="department">
                            <option value="">Select</option>
                            <?php foreach ($departments as $row) { ?>
                              <option value="<?php echo $row->id; ?>"><?php echo $row->name; ?></option>
                            <?php } ?>
                          </select>
                          <span id="err_dp" class="text-danger"></span>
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
                      <!-- <a onclick="showEmpList()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-danger" value="delete" title="Asign all leads to other emp" id="AsignBtn">
                        Asign
                      </a>

                      <a onclick="showEmpList2()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-warning" value="delete" title="un-asign all leads to other emp" id="AsignBtn">
                        Un-Asign
                      </a> -->

                      <a onclick="setStatus2()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-info" title="Set Status Fresh" id="setStatusBtn">Set Status Fresh</a>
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
    var lead_type = $("#lead_type").val();
    //alert(`${start_date} ${to}`);
    if ((start_date != '' && end_date != '') || lead_type != '') {
      var deleteConfirm = confirm("Are you sure? All leads will be assigned.");
      if (deleteConfirm == true) {
        return new Promise(function(resolve, reject) {
          $("#cAsignLeadCount").text('Asigning...');
          setTimeout(() => {
            $.ajax({
              url: "<?php echo base_url('Admin/AsignAllLeadByDate'); ?>",
              method: "POST",
              data: {
                start_date: start_date,
                end_date: end_date,
                lead_type: lead_type,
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
      if (lead_type == '') {
        $("#err_lt").text('Please select Lead type');
      }
    }
  }

  function UnAsignLeads(to) {
    var start_date = $("#start_date").val();
    var end_date = $("#end_date").val();
    var lead_type = $("#lead_type").val();
    //alert(`${start_date} ${to}`);
    if ((start_date != '' && end_date != '') || lead_type != '') {
      var deleteConfirm = confirm("Are you sure? All leads will be un-asigned.");
      if (deleteConfirm == true) {
        return new Promise(function(resolve, reject) {
          $("#cAsignLeadCount").text('Finding...');
          setTimeout(() => {
            $.ajax({
              url: "<?php echo base_url('Admin/UnAsignAllLeadByDate'); ?>",
              method: "POST",
              data: {
                start_date: start_date,
                end_date: end_date,
                lead_type: lead_type,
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
      if (lead_type == '') {
        $("#err_lt").text('Please select Lead type');
      }
    }
  }

  function deleteAllLead() {
    var clr_id = '<?php echo $emp->id; ?>';
    var deleteConfirm = confirm("Are you sure? All lead will un-asign.");
    if (deleteConfirm == true) {
      return new Promise(function(resolve, reject) {
        $("#unAsignBtn").text('Deleting...');
        setTimeout(() => {
          $.ajax({
            url: "<?php echo base_url('Admin/DeleteAllAsignLead'); ?>",
            method: "POST",
            data: {
              clr_id: clr_id,
            },
            success: function(data) {
              $("#unAsignBtn").attr('class', 'btn btn-sm btn-success');
              $("#unAsignBtn").text('Un-Asigned');
              getLeadCount();
            }
          }).fail(err => {
            $("#unAsignBtn").attr('class', 'btn btn-sm btn-danger');
            $("#unAsignBtn").text('Operation Failed');
          });
        }, 2000);
      });
    }
  }

  function getLeadCount() {
    var clr_id = '<?php echo $emp->id; ?>';
    return new Promise(function(resolve, reject) {
      $.ajax({
        url: "<?php echo base_url('Admin/cAsignLeadCount'); ?>",
        method: "POST",
        data: {
          clr_id: clr_id,
        },
        success: function(data) {
          $("#cAsignLeadCount").text(data);
        }
      }).fail(err => {
        $("#cAsignLeadCount").text('0');
      });
    });

  }

  function setStatus() {
    var start_date = $("#start_date").val();
    var end_date = $("#end_date").val();
    var lead_type = $("#lead_type").val();
    //alert(`${start_date} ${to}`);
    if ((start_date != '' && end_date != '') || lead_type != '') {
      var deleteConfirm = confirm("Are you sure? All leads will be set as Fresh.");
      if (deleteConfirm == true) {
        return new Promise(function(resolve, reject) {
          $("#cAsignLeadCount").text('Processing...');
          setTimeout(() => {
            $.ajax({
              url: "<?php echo base_url('Admin/setStatusFresh'); ?>",
              method: "POST",
              data: {
                start_date: start_date,
                end_date: end_date,
                lead_type: lead_type,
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
      if (lead_type == '') {
        $("#err_lt").text('Please select Lead type');
      }
    }
  }

  function setStatus2() {
    var start_date = $("#start_date").val();
    var end_date = $("#end_date").val();
    var department = $("#department").val();
    //alert(`${start_date} ${to}`);
    if ((start_date != '' && end_date != '') || department != '') {
      var deleteConfirm = confirm("Are you sure? All leads will be set as Fresh.");
      if (deleteConfirm == true) {
        return new Promise(function(resolve, reject) {
          $("#cAsignLeadCount").text('Processing...');
          setTimeout(() => {
            $.ajax({
              url: "<?php echo base_url('Admin/setStatusFresh2'); ?>",
              method: "POST",
              data: {
                start_date: start_date,
                end_date: end_date,
                department_id: department,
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
        $("#errsd2").text('Please select start date');
      }
      if (end_date == '') {
        $("#erred2").text('Please select end date');
      }
      if (department == '') {
        $("#err_dp").text('Please select Department');
      }
    }
  }

  //getLeadCount();
</script>