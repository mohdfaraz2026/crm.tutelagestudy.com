<style>
.task-td {
  width: 90% !important
}

/* .float-left {
  float: left;
} */

.asign-to b {
  color: #000;
  background: #ceecfd;
  /* border-radius: 20px; */
  padding: 5px 15px
}

/* .float-right {
  float: right;
} */

.asign-by b {
  color: #000;
  background: #f2dcf5;
  /* border-radius: 20px; */
  padding: 5px 15px
}

/* .table>tbody>tr>td {
  vertical-align: top !important
} */

.table>tbody>tr>td p {
  margin-bottom: 10px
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
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xl-12">
        <div class="tab-content">
          <div class="card">
            <div class="card-header">
              <h3 style="color:#cd2122" class="card-title">Asign Task
                <div style="float:right">
                  <button onclick="toggleDiv();" data-toggle="tooltip" class="btn btn-outline-success btn-sm"
                    title="Add Task" id="addBtn"><i class="align-middle" data-feather="plus"></i></button>
                  <button style="display:none;" onclick="toggleDiv();" data-toggle="tooltip"
                    class="btn btn-outline-warning btn-sm" title="Cancel" id="tblBtn"><i class="align-middle"
                      data-feather="x"></i></button>
                </div>
              </h3>
            </div>
            <div class="card-body formDiv"
              style="display:<?php echo $this->uri->segment(3) == 'update' ? 'block' : 'none'; ?>;">
              <form
                action="<?php echo base_url('Common/'); ?><?php echo $this->uri->segment(3) == 'update' ? 'updateTask' : 'addTask'; ?>"
                method="post">
                <?php if ($this->uri->segment(3) == 'update') { ?>
                <input type="hidden" name="id" id="id" value="<?php echo $this->uri->segment('4'); ?>">
                <?php } ?>
                <input type="hidden" name="asign_by" id="asign_by" value="<?php echo $logger->id; ?>">
                <input type="hidden" name="retpath" id="retpath"
                  value="<?php echo $this->uri->segment(1) . '/' . $this->uri->segment(2); ?>">
                <div class="row">
                  <div class="form-group col-md-3 col-sm-12">
                    <label class="form-label sr-onl" for="empid">Employee</label>
                    <select name="empid" id="empid" class="form-control select2" required>
                      <option value="">Select</option>
                      <?php
                      $emp = $this->mm->getDataByOW('id', 'ASC', ['status' => '1'], 'tbl_admin');
                      foreach ($emp as $emp) {
                      ?>
                      <option value="<?php echo $emp->loginid; ?>"
                        <?php echo $rec->empid == $emp->loginid ? 'Selected' : ''; ?>><?php echo $emp->name; ?> (
                        <?php echo $emp->role; ?> )</option>
                      <?php } ?>
                    </select>
                  </div>
                  <div class="form-group col-md-3 col-sm-12">
                    <label class="form-label sr-onl" for="title">Task Title</label>
                    <input name="title" placeholder="Enter Title" class="form-control" type="text" id="title"
                      value="<?php echo $this->uri->segment(3) == 'update' ? $rec->title : ''; ?>" required>
                  </div>
                  <div class="form-group col-md-3 col-sm-12">
                    <label class="form-label sr-onl" for="task_date">Due Date</label>
                    <input name="task_date" placeholder="Enter Task Date" class="form-control" type="date"
                      id="task_date" min="<?php echo date('Y-m-d'); ?>"
                      value="<?php echo $this->uri->segment(3) == 'update' ? $rec->task_date : ''; ?>" required>
                  </div>
                  <div class="form-group col-md-3 col-sm-12">
                    <label class="form-label sr-onl" for="priority">Priority</label>
                    <select name="priority" id="priority" class="form-control select2" required>
                      <option value="">Select</option>
                      <?php
                      $pr = ['Urgent', 'Top', 'Medium', 'Low'];
                      foreach ($pr as $pr) {
                      ?>
                      <option value="<?php echo $pr; ?>" <?php echo $rec->priority == $pr ? 'Selected' : ''; ?>>
                        <?php echo $pr; ?></option>
                      <?php } ?>
                    </select>
                  </div>
                  <div class="form-group col-md-12 col-sm-12">
                    <label class="form-label sr-onl" for="task">Task Notes</label>
                    <textarea name="task" placeholder="Enter Task Description" class="form-control" id="task"
                      required><?php echo $this->uri->segment(3) == 'update' ? $rec->task : ''; ?></textarea>
                  </div>
                  <div class="form-group col-md-12 col-sm-12">
                    <button type="submit" class="btn btn-primary mb-2">
                      <?php echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add'; ?>
                    </button>
                  </div>
                </div>
              </form>
            </div>
          </div>
          <div class="card">
            <div class="card-header">
              <h3 style="color:#cd2122" class="card-title">Filter</h3>
            </div>
            <div class="card-body">
              <form action="" method="get">
                <div class="row">
                  <div class="form-group col-md-3 col-sm-12">
                    <label class="form-label sr-onl" for="asign_to">Asign To</label>
                    <select name="asign_to" id="asign_to" class="form-control select2">
                      <option value="">Select</option>
                      <?php
                      $emp = $this->mm->getDataByOW('id', 'ASC', ['status' => '1'], 'tbl_admin');
                      foreach ($emp as $emp) {
                      ?>
                      <option value="<?php echo $emp->loginid; ?>"
                        <?php echo $_GET['asign_to'] == $emp->loginid ? 'Selected' : ''; ?>><?php echo $emp->name; ?> (
                        <?php echo $emp->role; ?> )</option>
                      <?php } ?>
                    </select>
                  </div>
                  <div class="form-group col-md-3 col-sm-12">
                    <label class="form-label sr-onl" for="asign_by">Asign By</label>
                    <select name="asign_by" id="asign_by" class="form-control select2">
                      <option value="">Select</option>
                      <?php
                      $emp = $this->mm->getDataByOW('id', 'ASC', ['status' => '1'], 'tbl_admin');
                      foreach ($emp as $emp) {
                      ?>
                      <option value="<?php echo $emp->id; ?>"
                        <?php echo $_GET['asign_by'] == $emp->id ? 'Selected' : ''; ?>><?php echo $emp->name; ?> (
                        <?php echo $emp->role; ?> )</option>
                      <?php } ?>
                    </select>
                  </div>
                  <div class="form-group col-md-3 col-sm-12">
                    <label class="form-label sr-onl" for="due_date">Due Date</label>
                    <input name="due_date" placeholder="Due Date" class="form-control" type="date" id="due_date"
                      value="<?php echo $_GET['due_date']; ?>">
                  </div>
                  <div class="form-group col-md-3 col-sm-12">
                    <label class="form-label sr-onl" for="priority">Priority</label>
                    <select name="priority" id="priority" class="form-control select2">
                      <option value="">Select</option>
                      <?php
                      $pr = ['Urgent', 'Top', 'Medium', 'Low'];
                      foreach ($pr as $pr) {
                      ?>
                      <option value="<?php echo $pr; ?>" <?php echo $_GET['priority'] == $pr ? 'Selected' : ''; ?>>
                        <?php echo $pr; ?></option>
                      <?php } ?>
                    </select>
                  </div>
                  <div class="form-group col-md-3 col-sm-12">
                    <label class="form-label sr-onl" for="status">Task Status</label>
                    <select name="status" id="status" class="form-control select2">
                      <option value="">Select</option>
                      <?php
                      $pr = ['Pending'=>'0', 'Working'=>'2', 'Completed'=>'1'];
                      foreach ($pr as $key => $value) {
                      ?>
                      <option value="<?php echo $value; ?>" <?php echo $_GET['status'] == $value ? 'Selected' : ''; ?>>
                        <?php echo $key; ?></option>
                      <?php } ?>
                    </select>
                  </div>
                  <div class="form-group col-md-12 col-sm-12">
                    <button type="submit" class="btn btn-primary mb-2">Apply</button>
                    <a href="<?php echo base_url($this->uri->uri_string()); ?>" class="btn btn-danger mb-2">Reset</a>
                  </div>
                </div>
              </form>
            </div>
          </div>
          <div class="card">
            <div class="card-header">
              <h3 style="color:#cd2122" class="card-title">Task List</h3>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-12 col-lg-12 col-xl-12">
                  <table style="font-size:11px" id="datatables-basic" class="table table-sm table-striped">
                    <thead>
                      <tr>
                        <th width="20">S.No.</th>
                        <th>Asign To</th>
                        <th>Asign By</th>
                        <th>Task</th>
                        <th>Due Date</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $i = 1;
                      foreach ($rows as $row) {
                        $asby = $this->mm->getUserDetails3(['id' => $row->asign_by], 'tbl_admin');
                        $asto = $this->mm->getUserDetails3(['loginid' => $row->empid], 'tbl_admin');
                      ?>
                      <tr id="row<?php echo $row->id; ?>">
                        <td><?php echo $i; ?><?php $i++; ?></td>
                        <td>
                          <span class="asign-to"><b><?php echo $asto->name; ?></b></span>
                        </td>
                        <td>
                          <span class="asign-by"><b><?php echo $asby->name; ?></b></span>
                        </td>
                        <td style="font-size:12px">
                          <?php echo $row->title; ?><br>
                          <button type="button" class="btn btn-info btn-sm" data-toggle="modal" title="Click to view"
                            data-target="#courseOverview<?php echo $row->id; ?>">
                            view
                          </button>
                          <div class="modal fade" id="courseOverview<?php echo $row->id; ?>" tabindex="-1" role="dialog"
                            aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h5 class="modal-title">Task Description</h5>
                                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                  </button>
                                </div>
                                <div class="modal-body m-3">
                                  <p class="mb-0"><?php echo $row->task; ?></p>
                                </div>
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                              </div>
                            </div>
                          </div>
                        </td>
                        <td><?php echo date('d M Y', strtotime($row->task_date)); ?></td>
                        <td>
                          <?php
                            if ($row->priority == 'Urgent') {
                              echo '<span class="badge badge-pill badge-danger">' . $row->priority . '</span>';
                            }
                            if ($row->priority == 'Top') {
                              echo '<span class="badge badge-pill badge-warning">' . $row->priority . '</span>';
                            }
                            if ($row->priority == 'Medium') {
                              echo '<span class="badge badge-pill badge-info">' . $row->priority . '</span>';
                            }
                            if ($row->priority == 'Low') {
                              echo '<span class="badge badge-pill badge-primary">' . $row->priority . '</span>';
                            }
                            ?>
                        </td>
                        <td>
                          <?php
                            if ($row->status == 0) {
                              echo '<span class="badge badge-pill badge-danger">Pending</span>';
                            }
                            if ($row->status == 2) {
                              echo '<span class="badge badge-pill badge-primary">Working...</span>';
                            }
                            if ($row->status == 1) {
                              echo '<span class="badge badge-pill badge-success">Completed</span>';
                            }
                            ?>
                        </td>
                        <td>
                          <?php if ($row->status == 0) { ?>
                          <a onclick="DeleteAjax('<?php echo $row->id ?>','tbl_emptodolist')" href="javascript:void()"
                            data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i
                              class="align-middle" data-feather="trash"></i></a>
                          <a href="<?php echo base_url($this->uri->segment(1) . '/AsignTask/update/' . $row->id); ?>"
                            data-toggle="tooltip" class="btn btn-outline-info btn-sm" title="Edit"><i
                              class="align-middle" data-feather="edit"></i></a>
                          <?php } ?>
                          <?php if ($row->status == 1) { ?>
                          Done at : <br><small><?php echo date('d M Y', strtotime($row->updated_on)); ?></small>
                          <br><small><?php echo date('h:i A', strtotime($row->updated_on)); ?></small>
                          <?php } ?>
                        </td>
                      </tr>
                      <?php } ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>

          <!-- THIS SECTION IS FOR SHAHABUDDIN AAMIR START-->
          <!-- <div class="card">
            <div class="card-header">
              <h3 style="color:#cd2122" class="card-title">Task List</h3>
            </div>
            <div class="card-body">
              HELLO THERE
            </div>
          </div> -->
          <!-- THIS SECTION IS FOR SHAHABUDDIN AAMIR END-->
        </div>
      </div>
    </div>
  </div>
</main>
<script>
CKEDITOR.replace("task");

function DeleteAjax(id, tbl) {
  var deleteConfirm = confirm("Are you sure?");
  if (deleteConfirm == true) {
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

function toggleDiv() {
  $('#addBtn').toggle();
  $('#tblBtn').toggle();
  $('.formDiv').toggle();
  $('.tblDiv').toggle();
}
</script>