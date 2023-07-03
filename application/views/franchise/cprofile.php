<?php
$col1 = 'loginid';
$val1 = $this->uri->segment(3);
$tbl1 = 'users';
$counsellor = $this->mm->getAllData3($col1, $val1, $tbl1);

if (isset($_SESSION['cl_leadtype'])) {
  $cl_leadtype = $_SESSION['cl_leadtype'];
} else {
  $cl_leadtype = 'new';
}

if (isset($_SESSION['c_page_tab'])) {
  $c_page_tab = $_SESSION['c_page_tab'];
} else {
  $c_page_tab = 'account';
}
?>
<main class="content">
  <div class="container-fluid p-0">
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xl-12">
        <div class="tab-content">
          <div class="card">
            <div class="card-header">
              <div style="float:left;">
                <select class="form-control select2 mb-2 mr-sm-2" id="empid" onchange="goToEmpProfile()">
                  <?php
                  $whr = array('role' => 'counsellor', 'created_by' => $this->session->userdata('userid'));
                  $alexl = $this->mm->getAllData7($whr, 'users');
                  foreach ($alexl as $alexl) {
                  ?>
                    <option value="<?php echo $alexl->loginid; ?>" <?php echo $this->uri->segment(3) == $alexl->loginid ? 'Selected' : ''; ?>>
                      <?php echo ucwords($alexl->name); ?> (<?php echo ucwords($alexl->loginid); ?>)</option>
                  <?php } ?>
                </select>
              </div>
              <div style="float:right;">
                <a data-toggle="tooltip" onclick="setPageTab('account')" href="javascript:void()" class="btn <?php echo $c_page_tab == 'account' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm" title="View Details" id="info"><i class="align-middle" data-feather="user"></i> Account</a>

                <a data-toggle="tooltip" onclick="setPageTab('login-detail')" href="javascript:void()" class="hidden-btn btn <?php echo $c_page_tab == 'login-detail' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm" title="View Classes" id="cls"><i class="align-middle" data-feather="file"></i> Login Detail</a>

                <a data-toggle="tooltip" onclick="setPageTab('asign-lead')" href="javascript:void()" class="btn <?php echo $c_page_tab == 'asign-lead' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm" title="View Classes" id="cls"><i class="align-middle" data-feather="file"></i> Asign Lead</a>

                <a data-toggle="tooltip" onclick="setPageTab('task')" href="javascript:void()" class="btn <?php echo $c_page_tab == 'task' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm" title="View Classes" id="cls"><i class="align-middle" data-feather="file"></i> Task</a>

                <a data-toggle="tooltip" onclick="setPageTab('complete')" href="javascript:void()" class=" btn <?php echo $c_page_tab == 'complete' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm" title="View Classes" id="cls"><i class="align-middle" data-feather="file"></i> Complete Task</a>

                <a data-toggle="tooltip" onclick="setPageTab('dailyreport')" href="javascript:void()" class=" btn <?php echo $c_page_tab == 'dailyreport' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm" title="View Classes" id="cls"><i class="align-middle" data-feather="file"></i> Daily Report</a>
              </div>
            </div>
          </div>
          <?php
          if ($c_page_tab == 'account') {
            $this->load->view('franchise/caccount');
          }
          if ($c_page_tab == 'login-detail') {
            $this->load->view('franchise/clogindetail');
          }
          if ($c_page_tab == 'asign-lead') {
            $this->load->view('franchise/casignlead');
          }
          ?>
          <div class="card" style="display:<?php echo $c_page_tab == 'task' || $c_page_tab == 'complete' ? 'block' : 'none'; ?>">
            <div class="card-header">
              <h3 style="color:#cd2122" class="card-title">Task
                <div style="float:right">
                  <button onclick="showForm();" data-toggle="tooltip" class="btn btn-outline-success btn-sm updbtn" title="Add Task"><i class="align-middle" data-feather="plus"></i></button>
                  <button style="display:none;" onclick="showForm4();" data-toggle="tooltip" class="btn btn-outline-warning btn-sm updphotobtn" title="Cancel"><i class="align-middle" data-feather="x"></i></button>
                </div>
              </h3>
            </div>
            <div class="card-body">
              <div class="row tblDiv" style="display:block;">
                <div class="col-md-12 col-lg-12 col-xl-12">
                  <table id="datatables-basic" class="table table-striped">
                    <thead>
                      <tr>
                        <th>S.No.</th>
                        <th>Title.</th>
                        <th>Task</th>
                        <th>Due Date</th>
                        <th>Created On</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $i = 1;
                      if ($c_page_tab == 'complete') {
                        $where = array(
                          'status' => 1,
                          'empid' => $counsellor->loginid
                        );
                      } else {
                        $where = array(
                          'status !=' => 1,
                          'empid' => $counsellor->loginid
                        );
                      }
                      $list = $this->mm->getAllData7($where, 'to_do_lists');
                      foreach ($list as $row) {
                      ?>
                        <tr id="row<?php echo $row->id; ?>">
                          <td><?php echo $i;
                              $i++; ?></td>
                          <td>
                            <span data-toggle="tooltip" title="Click to edit" id="titletd<?php echo $row->id; ?>" onclick="showtitleformtd('<?php echo $row->id; ?>')" style="display:block;">
                              <?php echo $row->title; ?>
                            </span>
                            <span id="titleformtd<?php echo $row->id; ?>" style="display:none;">
                              <div class="input-field s12">
                                <input type="text" class="validate" placeholder="Enter title" id="titlef<?php echo $row->id; ?>" value="<?php echo $row->title; ?>">&nbsp;
                                <a href="javascript:void()" onclick="updateField('<?php echo $row->id; ?>','title')" data-toggle="tooltip" class="" title="Submit"><i style="color:green;" class="align-middle" data-feather="check"></i></a>&nbsp;
                                <a href="javascript:void()" onclick="showtitletd('<?php echo $row->id; ?>')" data-toggle="tooltip" class="" title="Cancel"><i style="color:red;" class="align-middle" data-feather="x"></i></a>
                              </div>
                            </span>
                          </td>
                          <td>
                            <span data-toggle="tooltip" title="Click to edit" id="tasktd<?php echo $row->id; ?>" onclick="showtaskformtd('<?php echo $row->id; ?>')" style="display:block;">
                              <?php echo $row->task; ?>
                            </span>
                            <span id="taskformtd<?php echo $row->id; ?>" style="display:none;">
                              <div class="input-field s12">
                                <!-- <input type="text" class="validate" placeholder="Enter Task" id="taskf<?php echo $row->id; ?>" value="<?php echo $row->title; ?>" > -->
                                <textarea class="validate" placeholder="Enter Task" id="taskf<?php echo $row->id; ?>"><?php echo $row->task; ?></textarea>
                                &nbsp;
                                <a href="javascript:void()" onclick="updateField('<?php echo $row->id; ?>','task')" data-toggle="tooltip" class="" title="Submit"><i style="color:green;" class="align-middle" data-feather="check"></i></a>&nbsp;
                                <a href="javascript:void()" onclick="showtasktd('<?php echo $row->id; ?>')" data-toggle="tooltip" class="" title="Cancel"><i style="color:red;" class="align-middle" data-feather="x"></i></a>
                              </div>
                            </span>
                          </td>
                          <td>
                            <span data-toggle="tooltip" title="Click to edit" id="task_datetd<?php echo $row->id; ?>" onclick="showtaskdateformtd('<?php echo $row->id; ?>')" style="display:block;">
                              <?php echo date('d M Y', strtotime($row->task_date)); ?>
                            </span>
                            <span id="task_dateformtd<?php echo $row->id; ?>" style="display:none;">
                              <div class="input-field s12">
                                <input type="date" class="validate" placeholder="Enter Due date" id="task_datef<?php echo $row->id; ?>" value="<?php echo date('Y-m-d', strtotime($row->task_date)); ?>">
                                &nbsp;
                                <a href="javascript:void()" onclick="updateField('<?php echo $row->id; ?>','task_date')" data-toggle="tooltip" class="" title="Submit"><i style="color:green;" class="align-middle" data-feather="check"></i></a>&nbsp;
                                <a href="javascript:void()" onclick="showtaskdatetd('<?php echo $row->id; ?>')" data-toggle="tooltip" class="" title="Cancel"><i style="color:red;" class="align-middle" data-feather="x"></i></a>
                              </div>
                            </span>
                          </td>
                          <td><?php echo date('d M Y, h:i A', strtotime($row->created_at)); ?></td>
                          <td>
                            <?php
                            if ($row->status == 0) {
                              echo '<span class="badge badge-pill badge-danger">Pending</span>';
                            }
                            if ($row->status == 2) {
                              echo '<span class="badge badge-pill badge-primary">Working...</span>';
                            }
                            if ($row->status == 1) {
                              echo '<span class="badge badge-pill badge-success">completed</span>';
                            }
                            ?>
                          </td>
                          <td>
                            <?php if ($row->status == 0) { ?>
                              <a onclick="DeleteAjax('<?php echo $row->id ?>','to_do_lists')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
                            <?php } ?>
                            <?php if ($row->status == 1) { ?>
                              Done On : <?php echo date('d M Y, h:i A', strtotime($row->updated_on)); ?>
                            <?php } ?>
                          </td>
                        </tr>
                      <?php } ?>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="row formDiv" style="display:none;">
                <div class="col-12 col-lg-12 col-xl-12 col-sm-12 order-2 order-lg-1 mb-0">
                  <div class="card-body csvDiv">
                    <div class="row">
                      <div class="form-group col-md-4 col-sm-12">
                        <label class="form-label sr-only" for="title"></label>
                        <input name="title" placeholder="Enter Title" class="form-control" type="text" id="title">
                        <label style="display:none;color:red" id="titleerr">Enter some text</label>
                      </div>
                      <div class="form-group col-md-12 col-sm-12">
                        <label class="form-label sr-only" for="task"></label>
                        <textarea name="task" placeholder="Enter Task Description" class="form-control" id="task"></textarea>
                        <label style="display:none;color:red" id="taskerr">Enter some text</label>
                      </div>
                      <div class="form-group col-md-4 col-sm-12">
                        <label class="form-label sr-only" for="task_date"></label>
                        <input name="task_date" placeholder="Enter Task Date" class="form-control" type="date" id="task_date" min="<?php echo date('Y-m-d'); ?>">
                        <label style="display:none;color:red" id="taskdateerr">Enter due date</label>
                      </div>
                      <div class="form-group col-md-12 col-sm-12">
                        <button type="button" onclick="addTask()" class="btn btn-primary mb-2">Add
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="card" style="display:<?php echo $c_page_tab == 'dailyreport' ? 'block' : 'none'; ?>">
            <div class="card-header">
              <h3 style="color:#cd2122" class="card-title">Daily Report</h3>
            </div>
            <div class="card-body">
              <div class="row tblDiv" style="display:block;">
                <div class="col-md-12 col-lg-12 col-xl-12">
                  <table id="datatables-basic-dailyreport" class="table table-striped">
                    <thead>
                      <tr>
                        <th>S.No.</th>
                        <th>Title.</th>
                        <th>Report</th>
                        <th>File</th>
                        <th>Date</th>
                        <th>Created on</th>
                        <!-- <th>Action</th> -->
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $i = 1;
                      $where = array('empid' => $counsellor->loginid);
                      $list = $this->mm->getDataByOW('id', 'DESC', $where, 'work_reports');
                      foreach ($list as $row) {
                      ?>
                        <tr id="row<?php echo $row->id; ?>">
                          <td><?php echo $i;
                              $i++; ?></td>
                          <td><?php echo $row->title; ?></td>
                          <td><?php echo $row->task; ?></td>
                          <td>
                            <?php if ($row->imgpath == '' || empty($row->imgpath)) { ?>
                              No File Attach
                            <?php } else { ?>
                              <a href="<?php echo $row->imgpath; ?>" target="_blank">view</a> | <a href="<?php echo $row->imgpath; ?>" download>download</a>
                            <?php } ?>
                          </td>
                          <td><?php echo date('d M Y', strtotime($row->task_date)); ?></td>
                          <td><?php echo date('d M Y, h:i A', strtotime($row->created_at)); ?></td>
                        </tr>
                      <?php } ?>
                    </tbody>
                  </table>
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
  function DeleteAjax(id, tbl) {
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/DeleteAjax",
        method: "POST",
        data: {
          id: id,
          tbl: tbl
        },
        success: function(data) {
          $('#row' + id).remove();
        }
      });
    }
  }

  function showtitleformtd(id) {
    $('#titletd' + id).hide();
    $('#titleformtd' + id).show();
  }

  function showtitletd(id) {
    $('#titletd' + id).show();
    $('#titleformtd' + id).hide();
  }

  function showtaskformtd(id) {
    $('#tasktd' + id).hide();
    $('#taskformtd' + id).show();
  }

  function showtasktd(id) {
    $('#tasktd' + id).show();
    $('#taskformtd' + id).hide();
  }

  function showtaskdateformtd(id) {
    $('#task_datetd' + id).hide();
    $('#task_dateformtd' + id).show();
  }

  function showtaskdatetd(id) {
    $('#task_datetd' + id).show();
    $('#task_dateformtd' + id).hide();
  }

  function addTask() {
    var empid = '<?php echo $counsellor->loginid; ?>';
    var title = $('#title').val();
    var task = $('#task').val();
    var task_date = $('#task_date').val();
    //alert(task_date);
    if (task != '' && task_date != '') {
      if (task != '') {
        $('#taskerr').hide();
      }
      if (task_date != '') {
        $('#taskdateerr').hide();
      }
      if (title != '') {
        $('#titleerr').hide();
      }
      $.ajax({
        url: "<?php echo base_url(); ?>Common/addEmpTask",
        method: "POST",
        data: {
          task: task,
          empid: empid,
          task_date: task_date,
          title: title
        },
        success: function(data) {
          location.reload(true);
        }
      });
    } else {
      if (task == '') {
        $('#taskerr').show();
      } else {
        $('#taskerr').hide();
      }
      if (task_date == '') {
        $('#taskdateerr').show();
      } else {
        $('#taskdateerr').hide();
      }
      if (title == '') {
        $('#titleerr').show();
      } else {
        $('#titleerr').hide();
      }
    }
  }

  function updateField(id, col) {
    //alert(id+','+col);
    var tbl = 'to_do_lists';
    var val = $('#' + col + 'f' + id).val();
    //alert(id+','+col+','+val);
    if (val != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Admin/updateField",
        method: "POST",
        data: {
          id: id,
          col: col,
          val: val,
          tbl: tbl
        },
        success: function(data) {
          $('#' + col + 'td' + id).text(val);
          $('#' + col + 'td' + id).show();
          $('#' + col + 'formtd' + id).hide();
          //location.reload(true);
        }
      });
    }
  }

  function showForm4() {
    $('.tblDiv').show();
    $('.formDiv').hide();
    $('.updbtn').show();
    $('.updphotobtn').hide();
  }

  function showForm() {
    $('.tblDiv').hide();
    $('.updbtn').hide();
    $('.formDiv').show();
    $('.formDiv2').hide();
    $('.xBtn').show();
    $('.updphotobtn').show();
  }

  function showLoginHis() {
    $('#hisTbl').toggle();
    $('#llTbl').toggle();
    $('#hisbtn').toggle();
    $('#llbtn').toggle();
  }

  $(document).ready(function() {
    $('#check_all').on('click', function() {
      if (this.checked) {
        $('.checkbox').each(function() {
          this.checked = true;
        });
      } else {
        $('.checkbox').each(function() {
          this.checked = false;
        });
      }
    });
    $('.checkbox').on('click', function() {
      if ($('.checkbox:checked').length == $('.checkbox').length) {
        $('#check_all').prop('checked', true);
      } else {
        $('#check_all').prop('checked', false);
      }
    });
    $('.checkbox').on('click', function() {
      if ($('.checkbox:checked').length > 0) {
        $('#submitBtn').show();
      } else {
        $('#submitBtn').hide();
      }
    });
    $('#check_all').on('click', function() {
      if ($('.checkbox:checked').length > 0) {
        $('#submitBtn').show();
      } else {
        $('#submitBtn').hide();
      }
    });
  });

  function showLoad() {
    $('#filterBtn').html('Loading....');
  }
  $(document).ready(function() {
    $('#filterBtn').on('click', function() {
      var myForm = $("#filterForm");
      if (myForm) {
        $(this).prop('disabled', true);
        $(myForm).submit();
      }
    });
  });

  function myfunction(id1) {
    //var limit_per_page = $('#limit_per_page').val();
    if (id1 != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Franchise/setPageNumber",
        method: "POST",
        data: {
          id1: id1
        },
        success: function(data) {
          location.reload(true);
        }
      });
    }
  }

  function myfunction2(uri3) {
    //alert(uri3);
    //var limit_per_page = $('#limit_per_page').val();
    if (uri3 != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Franchise/setPageNumberCl",
        method: "POST",
        data: {
          uri3: uri3
        },
        success: function(data) {
          //location.reload(true);
          window.open('<?php echo base_url('Franchise/empProfile/' . $this->uri->segment(3) . '/'); ?>', '_SELF');
        }
      });
    }
  }

  function myfunction3(sval) {
    //alert(uri3);
    //var limit_per_page = $('#limit_per_page').val();
    if (sval != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Franchise/ClearCl",
        method: "POST",
        data: {
          sval: sval
        },
        success: function(data) {
          location.reload(true);
          //window.open('<?php echo base_url('Franchise/empProfile/' . $this->uri->segment(3) . '/'); ?>','_SELF');
        }
      });
    }
  }

  function myfunction4() {

    $.ajax({
      url: "<?php echo base_url(); ?>Franchise/ClearAllCl",
      method: "POST",
      //data:{sval:sval},
      success: function() {
        location.reload(true);
        //window.open('<?php echo base_url('Franchise/empProfile/' . $this->uri->segment(3) . '/'); ?>','_SELF');
      }
    });
  }

  function setPageTab(val) {
    //alert(val);
    $.ajax({
      url: "<?php echo base_url(); ?>Franchise/setPageTab",
      method: "POST",
      data: {
        val: val
      },
      success: function(data) {
        location.reload(true);
      }
    });
  }

  $(document).ready(function() {
    $('#empid').change(function() {
      var empid = $('#empid').val();
      if (empid != '') {
        window.location.href = "<?php echo base_url('Franchise/empProfile/');  ?>" + empid;
      }
    });
  });

  $(document).ready(function() {
    $('#limit_per_page').change(function() {
      var limit_per_page = $('#limit_per_page').val();
      if (limit_per_page != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Franchise/setNumber",
          method: "POST",
          data: {
            limit_per_page: limit_per_page
          },
          success: function(data) {
            location.reload(true);
          }
        });
      }
    });
  });
</script>