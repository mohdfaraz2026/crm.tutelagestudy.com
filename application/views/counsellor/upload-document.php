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
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header" style="background-color:#fff">
            <h5 style="font-size:20px;color:#cd2122" class="card-title">
              <?php echo $this->uri->segment(2) == 'update' ? 'Update' : 'Add New'; ?> Report
            </h5>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="card-body">
                <form action="<?php echo base_url($this->uri->segment(2) == 'update' ? 'Counsellor/updateDocument/' : 'Counsellor/addDocument/'); ?>" method="post" enctype="multipart/form-data">
                  <?php if ($this->uri->segment(2) == 'update') { ?>
                    <input type="hidden" name="id" value="<?php echo $this->uri->segment(3); ?>">
                  <?php } ?>
                  <div class="row">
                    <div class="form-group col-md-4 col-sm-12">
                      <label class="form-label sr-only" for="document_name"></label>
                      <input name="document_name" placeholder="Enter document name" class="form-control" type="text" id="document_name" value="<?php echo $this->uri->segment(2) == 'update' ? $rec->document_name : ''; ?>" required>
                    </div>
                    <div class="form-group col-md-4 col-sm-12">
                      <label class="form-label sr-only" for="files">Upload Document</label>
                      <input type="file" onChange="validate(this.value)" class="form-control mb-2 mr-sm-2 files" id="files" name="upload_Files[]" multiple>
                      <span id="imageFileError" style="color:#000;font-weight:700"></span><span id="imageFileError2" style="color:#000;font-weight:700"></span>
                    </div>
                    <div class="form-group col-md-12 col-sm-12">
                      <button type="submit" class="btn btn-primary mb-2">
                        <?php echo $this->uri->segment(2) == 'update' ? 'Update' : 'Save'; ?>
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
                  <th>Doc Name</th>
                  <th>File</th>
                  <th>Date</th>
                  <!-- <th>Action</th> -->
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                foreach ($rows as $row) {
                ?>
                  <tr id="row<?php echo $row->id; ?>">
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td><?php echo $row->document_name; ?></td>
                    <td>
                      <a href="<?php echo base_url($row->file_path); ?>" target="_blank">view</a> | <a href="<?php echo base_url($row->file_path); ?>" download>download</a>
                    </td>
                    <td><?php echo date('d M Y, h:i A', strtotime($row->created_at)); ?></td>
                    <!-- <td>
                    <a onclick="DeleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
                    <a href="<?php echo base_url("counsellor-report") ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
                  </td> -->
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