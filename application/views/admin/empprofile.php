<?php
$col1 = 'loginid';
$val1 = $this->uri->segment(2);
$tbl1 = 'users';
$tutor = $this->mm->getAllData3($col1, $val1, $tbl1);
if (isset($_SESSION['emp_page_tab'])) {
	$emp_page_tab = $_SESSION['emp_page_tab'];
} else {
	$emp_page_tab = 'info';
}
?>
<style>
div.ex3 {
  height: 555px;
  overflow: auto;
}

div.card {
  background-color: #fff;
  border: 1px solid orange;
}

div.adminBox {
  border: 1px solid #80ffaa !important;
  border-radius: 0px 30px 0px 0px !important;
}

div.adminBox:hover {
  color: #000 !important;
  font-weight: bold !important;
  border: 1px solid #99ff66 !important;
  border-radius: 30px 0px 30px 30px !important;
}

img.adminImg {
  border: 1px solid #80ffaa !important;
}

div.signBox {
  border: 1px solid #cc3300 !important;
}

div.userBox {
  border-radius: 10px 0px 0px 0px !important;
}
</style>
<main class="content">
  <div class="container-fluid p-0">
    <?php if ($this->session->flashdata('smsg')) { ?>
    <div class="alert alert-success alert-outline-coloured alert-dismissible" role="alert">
      <div class="alert-icon"><i class="far fa-fw fa-bell"></i></div>
      <div class="alert-message">
        <strong><?php echo $this->session->flashdata('smsg'); ?></strong>
      </div>
      <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
          aria-hidden="true">&times;</span></button>
    </div>
    <?php } ?>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?php echo base_url('Admin'); ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo base_url('employees'); ?>">Employee List</a></li>
        <li class="breadcrumb-item active" aria-current="page">Profile</li>
      </ol>
    </nav>
    <div class="row" id="btnsDiv">
      <div class="col-lg-12 col-xl-12 col-sm-12 order-2 order-lg-1">
        <div class="card">
          <div class="card-header">
            <div style="float:left;color:#a10f05">
              <?php echo $tutor->name; ?> (<?php echo $tutor->loginid; ?>)
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-3 col-xl-3 col-sm-12 order-3 order-lg-1">
        <div class="card ex3">
          <?php
					$alexl = $this->mm->getAllData7(array('role' => 'employee'), 'users');
					foreach ($alexl as $alexl) {
					?>
          <div class="list-group" style="font-weight:bold;color:#fff!important">
            <a href="<?php echo base_url('employee/' . $alexl->loginid); ?>" class="list-group-item"
              style="background-color:<?php echo $this->uri->segment(2) == $alexl->loginid ? '#ffff66' : ''; ?>;">
              <div class="row no-gutters align-items-center">
                <div class="col-12">
                  <div class="text-dark"><?php echo ucwords($alexl->name); ?> (<?php echo ucwords($alexl->loginid); ?>)
                  </div>
                  <?php
										if ($this->uri->segment(2) == '') {
											redirect(base_url('employee/' . $alexl->loginid));
										}
										?>
                </div>
              </div>
            </a>
          </div>
          <?php } ?>
        </div>
      </div>
      <div class="col-lg-9 col-xl-9 col-sm-12 order-3 order-lg-1">
        <div class="card">
          <div class="card-header">
            <div>
              <a data-toggle="tooltip" onclick="updEmpTab('info')" href="javascript:void()"
                class="btn <?php echo $emp_page_tab == 'info' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm"
                title="View Details" id="info"><i class="align-middle" data-feather="user"></i> Info</a>
              <a data-toggle="tooltip" onclick="updEmpTab('task')" href="javascript:void()"
                class="btn <?php echo $emp_page_tab == 'task' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm"
                title="View Classes" id="cls"><i class="align-middle" data-feather="file"></i> Task</a>
              <a data-toggle="tooltip" onclick="updEmpTab('complete')" href="javascript:void()"
                class="btn <?php echo $emp_page_tab == 'complete' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm"
                title="View Classes" id="cls"><i class="align-middle" data-feather="file"></i> Complete Task</a>
              <a data-toggle="tooltip" onclick="updEmpTab('dailyreport')" href="javascript:void()"
                class="btn <?php echo $emp_page_tab == 'dailyreport' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm"
                title="View Classes" id="cls"><i class="align-middle" data-feather="file"></i> Daily Report</a>
            </div>
          </div>
        </div>
        <div class="card" style="display:<?php echo $emp_page_tab == 'info' ? 'block' : 'none'; ?>">
          <div class="card-header">
            <span style="float:left">
              <h4>Info</h4>
            </span>
            <!-- <a style="float:right;" data-toggle="tooltip" onclick="showEditForm()" href="javascript:void()" class="btn btn-outline-faraz btn-sm" title="Edit Details"><i class="align-middle" data-feather="edit-3"></i></a> -->
          </div>
          <div class="card-body h-100">
            <table class="table" id="dtlF">
              <tbody>
                <tr>
                  <td>tutorid</td>
                  <td><?php echo ucwords($tutor->loginid); ?></td>

                  <td>Password</td>
                  <td><?php echo $tutor->password; ?></td>
                </tr>
                <tr>
                  <td>Name</td>
                  <td><?php echo ucwords($tutor->name); ?></td>

                  <td>Email</td>
                  <td><?php echo $tutor->email; ?></td>
                </tr>
                <tr>
                  <td>Phone</td>
                  <td><?php echo ucwords($tutor->mobile); ?></td>
                </tr>

              </tbody>
            </table>
            <table class="table" id="edtF" style="display:none;">
              <tbody>
                <tr>
                  <td>Name</td>
                  <td><input type="text" id="e_name" value="<?php echo ucwords($tutor->name); ?>"></td>
                  <td>Email</td>
                  <td>
                    <input type="text" id="e_email" value="<?php echo ucwords($tutor->email); ?>">
                  </td>
                </tr>
                <tr>
                  <td>Phone</td>
                  <td>
                    <input type="text" id="e_mobile" value="<?php echo ucwords($tutor->mobile); ?>">
                  </td>
                </tr>
                <tr>
                  <td colspan="2" align="right"><a href="javascript:void()" onclick="updateDtl()" data-toggle="tooltip"
                      class="btn btn-outline-success btn-sm" title="Submit"><i class="align-middle"
                        data-feather="check"></i> Update</a></td>
                </tr>

              </tbody>
            </table>
          </div>
        </div>
        <div class="card"
          style="display:<?php echo $emp_page_tab == 'task' || $emp_page_tab == 'complete' ? 'block' : 'none'; ?>">
          <div class="card-header">
            <h3 style="color:#cd2122" class="card-title">Task
              <div style="float:right">
                <button onclick="showForm();" data-toggle="tooltip" class="btn btn-outline-success btn-sm updbtn"
                  title="Add Task"><i class="align-middle" data-feather="plus"></i></button>
                <button style="display:none;" onclick="showForm4();" data-toggle="tooltip"
                  class="btn btn-outline-warning btn-sm updphotobtn" title="Cancel"><i class="align-middle"
                    data-feather="x"></i></button>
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
										if ($emp_page_tab == 'complete') {
											$where = array(
												'status' => 1,
												'empid' => $tutor->loginid
											);
										} else {
											$where = array(
												'status !=' => 1,
												'empid' => $tutor->loginid
											);
										}
										$list = $this->mm->getAllData7($where, 'tbl_emptodolist');
										foreach ($list as $row) {
										?>
                    <tr id="row<?php echo $row->id; ?>">
                      <td><?php echo $i;
														$i++; ?></td>
                      <td>
                        <span data-toggle="tooltip" title="Click to edit" id="titletd<?php echo $row->id; ?>"
                          onclick="showtitleformtd('<?php echo $row->id; ?>')" style="display:block;">
                          <?php echo $row->title; ?>
                        </span>
                        <span id="titleformtd<?php echo $row->id; ?>" style="display:none;">
                          <div class="input-field s12">
                            <input type="text" class="validate" placeholder="Enter title"
                              id="titlef<?php echo $row->id; ?>" value="<?php echo $row->title; ?>">&nbsp;
                            <a href="javascript:void()" onclick="updateField('<?php echo $row->id; ?>','title')"
                              data-toggle="tooltip" class="" title="Submit"><i style="color:green;" class="align-middle"
                                data-feather="check"></i></a>&nbsp;
                            <a href="javascript:void()" onclick="showtitletd('<?php echo $row->id; ?>')"
                              data-toggle="tooltip" class="" title="Cancel"><i style="color:red;" class="align-middle"
                                data-feather="x"></i></a>
                          </div>
                        </span>
                      </td>
                      <td>
                        <span data-toggle="tooltip" title="Click to edit" id="tasktd<?php echo $row->id; ?>"
                          onclick="showtaskformtd('<?php echo $row->id; ?>')" style="display:block;">
                          <?php echo $row->task; ?>
                        </span>
                        <span id="taskformtd<?php echo $row->id; ?>" style="display:none;">
                          <div class="input-field s12">
                            <!-- <input type="text" class="validate" placeholder="Enter Task" id="taskf<?php echo $row->id; ?>" value="<?php echo $row->title; ?>" > -->
                            <textarea class="validate" placeholder="Enter Task"
                              id="taskf<?php echo $row->id; ?>"><?php echo $row->task; ?></textarea>
                            &nbsp;
                            <a href="javascript:void()" onclick="updateField('<?php echo $row->id; ?>','task')"
                              data-toggle="tooltip" class="" title="Submit"><i style="color:green;" class="align-middle"
                                data-feather="check"></i></a>&nbsp;
                            <a href="javascript:void()" onclick="showtasktd('<?php echo $row->id; ?>')"
                              data-toggle="tooltip" class="" title="Cancel"><i style="color:red;" class="align-middle"
                                data-feather="x"></i></a>
                          </div>
                        </span>
                      </td>
                      <td>
                        <span data-toggle="tooltip" title="Click to edit" id="task_datetd<?php echo $row->id; ?>"
                          onclick="showtaskdateformtd('<?php echo $row->id; ?>')" style="display:block;">
                          <?php echo date('d M Y', strtotime($row->task_date)); ?>
                        </span>
                        <span id="task_dateformtd<?php echo $row->id; ?>" style="display:none;">
                          <div class="input-field s12">
                            <input type="date" class="validate" placeholder="Enter Due date"
                              id="task_datef<?php echo $row->id; ?>"
                              value="<?php echo date('Y-m-d', strtotime($row->task_date)); ?>">
                            &nbsp;
                            <a href="javascript:void()" onclick="updateField('<?php echo $row->id; ?>','task_date')"
                              data-toggle="tooltip" class="" title="Submit"><i style="color:green;" class="align-middle"
                                data-feather="check"></i></a>&nbsp;
                            <a href="javascript:void()" onclick="showtaskdatetd('<?php echo $row->id; ?>')"
                              data-toggle="tooltip" class="" title="Cancel"><i style="color:red;" class="align-middle"
                                data-feather="x"></i></a>
                          </div>
                        </span>
                      </td>
                      <td><?php echo date('d M Y, h:i A', strtotime($row->created_on)); ?></td>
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
                        <a onclick="DeleteAjax('<?php echo $row->id ?>','tbl_emptodolist')" href="javascript:void()"
                          data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i
                            class="align-middle" data-feather="trash"></i></a>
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
                      <textarea name="task" placeholder="Enter Task Description" class="form-control"
                        id="task"></textarea>
                      <label style="display:none;color:red" id="taskerr">Enter some text</label>
                    </div>
                    <div class="form-group col-md-4 col-sm-12">
                      <label class="form-label sr-only" for="task_date"></label>
                      <input name="task_date" placeholder="Enter Task Date" class="form-control" type="date"
                        id="task_date" min="<?php echo date('Y-m-d'); ?>">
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
        <div class="card" style="display:<?php echo $emp_page_tab == 'dailyreport' ? 'block' : 'none'; ?>">
          <div class="card-header">
            <h3 style="color:#cd2122" class="card-title">Daily Report
              <div style="float:right">
                <button onclick="showForm();" data-toggle="tooltip" class="btn btn-outline-success btn-sm updbtn"
                  title="Add Task"><i class="align-middle" data-feather="plus"></i></button>
                <button style="display:none;" onclick="showForm4();" data-toggle="tooltip"
                  class="btn btn-outline-warning btn-sm updphotobtn" title="Cancel"><i class="align-middle"
                    data-feather="x"></i></button>
              </div>
            </h3>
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
										$where = array('empid' => $tutor->loginid);
										$list = $this->mm->getAllData7($where, 'tbl_dailyreport');
										$list = $this->mm->getAllDataBywhereOrder($where, 'id', 'DESC', 'tbl_dailyreport');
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
                        <a href="<?php echo $row->imgpath; ?>" target="_blank">view</a> | <a
                          href="<?php echo $row->imgpath; ?>" download>download</a>
                        <?php } ?>
                      </td>
                      <td><?php echo date('d M Y', strtotime($row->task_date)); ?></td>
                      <td><?php echo date('d M Y, h:i A', strtotime($row->created_on)); ?></td>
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
</main>
<script>
function updateField(id, col) {
  //alert(id+','+col);
  var tbl = 'tbl_emptodolist';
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
  var empid = '<?php echo $tutor->loginid; ?>';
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

function taskComplete(id) {
  //alert(id);
  var tbl = 'tbl_todolist';
  //var deleteConfirm = confirm("Are you sure?");
  //if (deleteConfirm == true) {
  if (id != '') {
    $.ajax({
      url: "<?php echo base_url(); ?>Common/taskComplete",
      method: "POST",
      data: {
        id: id,
        tbl: tbl
      },
      success: function(data) {
        location.reload(true);
      }
    });
  }
  //}
}

function DeleteAjax(id, tbl) {
  //alert(id);
  //var tbl = 'tbl_asignclass';
  //var deleteConfirm = confirm("Are you sure?");
  //if (deleteConfirm == true) {
  if (id != '') {
    $.ajax({
      url: "<?php echo base_url(); ?>Admin/DeleteAjax",
      method: "POST",
      data: {
        id: id,
        tbl: tbl
      },
      success: function(data) {
        $('#row' + id).fadeOut(500);
      }
    });
  }
  //}
}

function updEmpTab(val) {
  if (val != '') {
    $.ajax({
      url: "<?php echo base_url(); ?>Admin/updEmpTab",
      method: "POST",
      data: {
        val: val
      },
      success: function(data) {
        location.reload(true);
      }
    });
  }
}

function showEditForm() {
  $('#dtlF').toggle();
  $('#edtF').toggle();
}

function showForm() {
  $('.tblDiv').hide();
  $('.updbtn').hide();
  $('.formDiv').show();
  $('.formDiv2').hide();
  $('.xBtn').show();
  $('.updphotobtn').show();
}

function showForm4() {
  $('.tblDiv').show();
  $('.formDiv').hide();
  $('.updbtn').show();
  $('.updphotobtn').hide();
}

function showTbl() {
  $('.tblDiv').show();
  $('.formDiv').hide();
  $('.formDiv2').hide();
  $('.xBtn').hide();
  $('.updbtn').show();
  $('.updphotobtn').show();
}

function showMoveToDiv() {
  $('#moveBtnDiv').toggle();
}
</script>