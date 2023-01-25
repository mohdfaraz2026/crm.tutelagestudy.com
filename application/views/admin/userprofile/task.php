<div class="card">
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
            $where = ['empid' => $emp->loginid];
            $list = $this->mm->getAllDataByWO('id','DESC',$where, 'tbl_emptodolist');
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
                      data-toggle="tooltip" class="" title="Submit"><i style="color:green;"
                        class="align-middle" data-feather="check"></i></a>&nbsp;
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
                      data-toggle="tooltip" class="" title="Submit"><i style="color:green;"
                        class="align-middle" data-feather="check"></i></a>&nbsp;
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
                      data-toggle="tooltip" class="" title="Submit"><i style="color:green;"
                        class="align-middle" data-feather="check"></i></a>&nbsp;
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