<?php
if (isset($_SESSION['todo_tab'])) {
  $todo_tab = $_SESSION['todo_tab'];
} else {
  $todo_tab = 'new';
}
?>
<main class="content">
  <div class="container-fluid p-0">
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
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Todo List</h5>
            <div style="float:right;" class="mb-3">
              <a href="javascript:void()" onclick="changeTab('new')" data-toggle="tooltip" class="btn <?php echo $todo_tab == 'new' ? 'btn-success' : 'btn-outline-danger'; ?> loaderClass">NEW</a>
              <a href="javascript:void()" onclick="changeTab('complete')" data-toggle="tooltip" class="btn <?php echo $todo_tab == 'complete' ? 'btn-success' : 'btn-outline-danger'; ?> loaderClass">Completed</a>
            </div>
          </div>
          <div class="card-body">
            <table id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Asign By</th>
                  <th>Task</th>
                  <th>Due Date</th>
                  <th>Asign on</th>
                  <?php if ($todo_tab == 'complete') { ?>
                    <th>Complete On</th>
                  <?php } ?>
                  <th>Priority</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                if ($todo_tab == 'complete') {
                  $where = array(
                    'status' => 1,
                    'empid' => $this->session->userdata('loginid')
                  );
                  $oc = 'updated_on';
                  $ov = 'DESC';
                } else {
                  $where = array(
                    'status !=' => 1,
                    'empid' => $this->session->userdata('loginid')
                  );
                  $oc = 'created_on';
                  $ov = 'DESC';
                }
                //$list = $this->mm->getAllData7($where, 'tbl_emptodolist');
                $list = $this->mm->getDataByOW($oc, $ov, $where, 'tbl_emptodolist');
                foreach ($list as $row) {
                  $asby = $this->mm->getUserDetails3(['id' => $row->asign_by], 'tbl_admin');
                  //$asto = $this->mm->getUserDetails3(['loginid' => $row->empid], 'tbl_admin');
                ?>
                  <tr id="row<?php echo $row->id; ?>">
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td><?php echo $asby->name; ?></td>
                    <td>
                      <h3><?php echo $row->title; ?></h3>
                      <p><?php echo $row->task; ?></p>
                    </td>
                    <td><?php echo date('d M Y', strtotime($row->task_date)); ?></td>
                    <td><?php echo date('d M Y : h:i:s A', strtotime($row->created_on)); ?></td>
                    <?php if ($todo_tab == 'complete') { ?>
                      <td><?php echo date('d M Y', strtotime($row->updated_on)); ?></td>
                    <?php } ?>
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
                        echo '<span class="badge badge-pill badge-success">completed</span>';
                      }
                      ?>
                    </td>
                    <td>
                      <?php if ($row->status != '1') { ?>
                        <a onclick="taskComplete('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-success btn-sm" title="Clear"><i class="align-middle" data-feather="check-circle"></i>Complete</a>
                      <?php } ?>
                      <?php if ($row->status != '2') { ?>
                        <a onclick="taskComplete2('<?php echo $row->id ?>','2')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-warning btn-sm" title="Clear"><i class="align-middle" data-feather="edit-3"></i>Working</a>
                      <?php } ?>
                      <?php if ($row->status != '0') { ?>
                        <a onclick="taskComplete2('<?php echo $row->id ?>','0')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Clear"><i class="align-middle" data-feather="alert-circle"></i>Pending</a>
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
  </div>
</main>
<script>
  function addTask() {
    //alert(id+,+val);
    var title = $('#title').val();
    var task = $('#task').val();
    var task_date = $('#task_date').val();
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
        url: "<?php echo base_url(); ?>Common/addNewTodo",
        method: "POST",
        data: {
          task: task,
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

  function DeleteAjax(id) {
    //alert(id);
    var tbl = 'tbl_todolist';
    //var deleteConfirm = confirm("Are you sure?");
    //if (deleteConfirm == true) {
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
    //}
  }

  function taskComplete(id) {
    //alert(id);
    var tbl = 'tbl_emptodolist';
    var deleteConfirm = confirm("Are you sure?");
    if (deleteConfirm == true) {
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
    }
  }

  function taskComplete2(id, val) {
    var tbl = 'tbl_emptodolist';
    var deleteConfirm = confirm("Are you sure?");
    if (deleteConfirm == true) {
      if (id != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/taskComplete2",
          method: "POST",
          data: {
            id: id,
            tbl: tbl,
            val: val
          },
          success: function(data) {
            location.reload(true);
          }
        });
      }
    }
  }

  function changeTab(tab) {
    //alert(tab);
    //var limit_per_page = $('#limit_per_page').val();
    if (tab != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/changeTab",
        method: "POST",
        data: {
          tab: tab
        },
        success: function(data) {
          location.reload(true);
        }
      });
    }
  }
</script>