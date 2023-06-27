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
      <div class="col-md-12">
        <div class="card">
          <div class="card-header" style="background-color:#fff">
            <h5 style="font-size:20px;color:#cd2122" class="card-title"><?php
                                                                        echo $this->uri->segment(2) == 'update' ? 'Update' : 'Add New';
                                                                        ?> Report</h5>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="card-body">
                <form action="<?php echo base_url($this->uri->segment(2) == 'update' ? 'Counsellor/updateDailyReport/' : 'Counsellor/addDailyReport/'); ?>" method="post" enctype="multipart/form-data">
                  <?php if ($this->uri->segment(2) == 'update') { ?>
                    <input type="hidden" name="id" value="<?php echo $this->uri->segment(3); ?>">
                  <?php } ?>
                  <div class="row">
                    <div class="form-group col-md-4 col-sm-12">
                      <label class="form-label sr-only" for="title"></label>
                      <input name="title" placeholder="Enter title" class="form-control" type="text" id="title" value="<?php echo $this->uri->segment(2) == 'update' ? $rec->title : ''; ?>" required>
                    </div>
                    <div class="form-group col-md-4 col-sm-12">
                      <label class="form-label sr-only" for="task_date"></label>
                      <input name="task_date" placeholder="Enter task_date" class="form-control" type="date" id="task_date" value="<?php echo $this->uri->segment(2) == 'update' ? $rec->task_date : date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group col-md-12 col-sm-12">
                      <label class="form-label sr-only" for="task"></label>
                      <textarea rows="6" name="task" placeholder="Enter Task Description" class="form-control" id="task"><?php echo $this->uri->segment(2) == 'update' ? $rec->task : ''; ?></textarea>
                      <label style="display:none;color:red" id="taskerr">Enter some text</label>
                    </div>
                    <?php if ($this->uri->segment(2) != 'update') { ?>
                      <div class="form-group col-md-4 col-sm-12">
                        <label class="form-label sr-only" for="files">Upload Document</label>
                        <input type="file" onChange="validate(this.value)" class="form-control mb-2 mr-sm-2 files" id="files" name="upload_Files[]" multiple>
                        <span id="imageFileError" style="color:#000;font-weight:700"></span><span id="imageFileError2" style="color:#000;font-weight:700"></span>
                      </div>
                    <?php } ?>
                    <div class="form-group col-md-12 col-sm-12">
                      <button type="submit" class="btn btn-primary mb-2">
                        <?php
                        echo $this->uri->segment(2) == 'update' ? 'Update' : 'Save';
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
    </div>
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Report List</h5>
          </div>
          <div class="card-body">
            <table id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Title</th>
                  <th>Description</th>
                  <th>File</th>
                  <th>Report Date</th>
                  <th>Created On</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                $where = array('empid' => $this->session->userdata('loginid'));
                $list = $this->mm->getDataByOW('id', 'DESC', $where, 'work_reports');
                foreach ($list as $row) {
                ?>
                  <tr id="row<?php echo $row->id; ?>">
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td><?php echo $row->title; ?></td>
                    <td><?php echo $row->task; ?></td>
                    <td>
                      <a href="<?php echo $row->imgpath; ?>" target="_blank">view</a> | <a href="<?php echo $row->imgpath; ?>" download>download</a>
                    </td>
                    <td><?php echo date('d M Y', strtotime($row->task_date)); ?></td>
                    <td><?php echo date('d M Y, h:i A', strtotime($row->created_on)); ?></td>
                    <td>
                      <a onclick="DeleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
                      <a href="<?php echo base_url("counsellor-report") ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
  function validate(file) {
    var ext = file.split(".");
    ext = ext[ext.length - 1].toLowerCase();
    var arrayExtensions = ["jpg", "jpeg", "png", "pdf", "gif", "doc", "docx", "mp4", "xlsm", "xlsb", "xltx", "xltm", "csv", "xlsx"];
    if (arrayExtensions.lastIndexOf(ext) == -1) {
      //alert("Wrong extension type.");
      $("#imageFileError2").html("<p style='color:#FF0000'>Wrong extension type. Only jpg , jpeg and png allowed.</p>");
      $(".files").val("");
    } else {
      $("#imageFileError2").html("");
    }
  }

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
        url: "<?php echo base_url(); ?>Counsellor/addReport",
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
    var tbl = 'work_reports';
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
</script>
<script>
  // Replace the <textarea> with a CKEditor
  CKEDITOR.replace('task');
</script>