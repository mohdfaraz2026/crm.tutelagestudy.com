<?php
$col1 = 'loginid';
$val1 = $this->uri->segment(2);
$tbl1 = 'tbl_apptrackstudent';
$tutor = $this->mm->getAllData3($col1, $val1, $tbl1);
if (isset($_SESSION['apptrs_page_tab'])) {
  $apptrs_page_tab = $_SESSION['apptrs_page_tab'];
} else {
  $apptrs_page_tab = 'info';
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
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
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
          $alexl = $this->mm->getAllData('tbl_apptrackstudent');
          foreach ($alexl as $alexl) {
          ?>
            <div class="list-group" style="font-weight:bold;color:#fff!important">
              <a href="<?php echo base_url('application-track-profile/' . $alexl->loginid); ?>" class="list-group-item" style="background-color:<?php echo $this->uri->segment(2) == $alexl->loginid ? '#ffff66' : ''; ?>;">
                <div class="row no-gutters align-items-center">
                  <div class="col-12">
                    <div class="text-dark"><?php echo ucwords($alexl->name); ?> (<?php echo ucwords($alexl->loginid); ?>)</div>
                    <?php
                    if ($this->uri->segment(2) == '') {
                      redirect(base_url('application-track-profile/' . $alexl->loginid));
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
              <a data-toggle="tooltip" onclick="updEmpTab('info')" href="javascript:void()" class="btn <?php echo $apptrs_page_tab == 'info' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm" title="View Details" id="info"><i class="align-middle" data-feather="user"></i> Info</a>
              <a data-toggle="tooltip" onclick="updEmpTab('doc')" href="javascript:void()" class="btn <?php echo $apptrs_page_tab == 'doc' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm" title="View Classes" id="cls"><i class="align-middle" data-feather="file"></i> Docs</a>
              <a data-toggle="tooltip" onclick="updEmpTab('senddoc')" href="javascript:void()" class="btn <?php echo $apptrs_page_tab == 'senddoc' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm" title="View Classes" id="cls"><i class="align-middle" data-feather="file"></i> Send to University</a>
            </div>
          </div>
        </div>
        <div class="card" style="display:<?php echo $apptrs_page_tab == 'info' ? 'block' : 'none'; ?>">
          <div class="card-header">
            <span style="float:left">
              <h4>Info</h4>
            </span>
            <!-- <a style="float:right;" data-toggle="tooltip" onclick="showEditForm()" href="javascript:void()" class="btn btn-outline-faraz btn-sm" title="Edit Details"><i class="align-middle" data-feather="edit-3"></i></a> -->
          </div>
          <div class="card-body h-100">
            <table class="table" id="dtlF">
              <tbody>
                <!-- <tr>
									<td>tutorid</td>
									<td><?php echo ucwords($tutor->loginid); ?></td>
								
									<td>Password</td>
									<td><?php echo $tutor->password; ?></td>
								</tr> -->
                <tr>
                  <td>Name</td>
                  <td><?php echo ucwords($tutor->name); ?></td>

                  <td>Email</td>
                  <td><?php echo $tutor->email; ?></td>
                </tr>
                <tr>
                  <td>Phone</td>
                  <td><?php echo ucwords($tutor->mobile); ?></td>
                  <td>Course</td>
                  <td><?php echo ucwords($tutor->course); ?></td>
                </tr>
                <tr>
                  <td>Country</td>
                  <td><?php echo ucwords($tutor->country); ?></td>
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
                  <td colspan="2" align="right"><a href="javascript:void()" onclick="updateDtl()" data-toggle="tooltip" class="btn btn-outline-success btn-sm" title="Submit"><i class="align-middle" data-feather="check"></i> Update</a></td>
                </tr>

              </tbody>
            </table>
          </div>
        </div>
        <div class="card" style="display:<?php echo $apptrs_page_tab == 'doc' ? 'block' : 'none'; ?>">
          <div class="card-header">
            <h3 style="color:#cd2122" class="card-title">Document
              <div style="float:right">
                <button onclick="showForm();" data-toggle="tooltip" class="btn btn-outline-success btn-sm updbtn" title="Upload Docs"><i class="align-middle" data-feather="plus"></i></button>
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
                      <!-- 	<th>university</th> -->
                      <th>Title</th>
                      <th>File type</th>
                      <th>File</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $i = 1;
                    $where = array('stdid' => $this->uri->segment(2));
                    $docs = $this->mm->getAllData7($where, 'tbl_apptrackstudentdoc');
                    foreach ($docs as $row) {
                    ?>
                      <tr id="row<?php echo $row->id; ?>">
                        <td><?php echo $i;
                            $i++; ?></td>
                        <td><?php echo $row->title; ?></td>
                        <td><?php echo $row->file_type; ?></td>
                        <td>
                          <a href="<?php echo $row->imgpath; ?>" target="_blank">view</a> | <a href="<?php echo $row->imgpath; ?>" download>download</a>
                        </td>
                        <td>
                          <a onclick="DeleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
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
                  <form action="<?php echo base_url('Admin/addAppTrackDoc'); ?>" id="filterForm" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="stdid" value="<?php echo $this->uri->segment(2); ?>">
                    <div class="row">
                      <div class="form-group col-md-4 col-sm-12">
                        <label class="form-label sr-only" for="title">Title</label>
                        <input type="text" class="form-control mb-2 mr-sm-2" id="title" name="title" placeholder="Enter title" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->title : ''; ?>">
                      </div>
                      <div class="form-group col-md-4 col-sm-12">
                        <label class="form-label sr-only" for="files">Upload Image</label>
                        <input type="file" onChange="validate(this.value)" class="form-control mb-2 mr-sm-2 files" id="files" name="upload_Files[]" multiple <?php echo $this->uri->segment(3) == 'update' ? '' : 'required'; ?>>
                        <span id="imageFileError" style="color:#000;font-weight:700"></span><span id="imageFileError2" style="color:#000;font-weight:700"></span>
                      </div>

                      <div class="form-group col-md-4">

                        <button type="submit" id="filterBtn" onclick="showLoad()" class="btn btn-primary mb-2">
                          <?php
                          echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add';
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
        <div class="card" style="display:<?php echo $apptrs_page_tab == 'senddoc' ? 'block' : 'none'; ?>">
          <div class="card-body">
            <form action="<?php echo base_url('Admin/sendToUniversity/' . $this->uri->segment(2)); ?>" method="post" enctype="multipart/form-data">
              <div class="form-group col-md-12 col-sm-12">
                <div class="input-group mb-1">
                  <div class="input-group-append">
                    <span class="input-group-text egreetingName1" id="egreetingName1">To
                    </span>
                  </div>
                  <input id="to" name="to" type="email" class="form-control" placeholder="Send to" required>
                </div>
              </div>
              <div class="form-group col-md-12 col-sm-12">
                <div class="input-group mb-1">
                  <div class="input-group-append">
                    <span class="input-group-text egreetingName1" id="egreetingName1">Subject
                    </span>
                  </div>
                  <input id="subject" name="subject" type="text" class="form-control" placeholder="Subject" required>
                </div>
              </div>
              <div class="form-group col-md-12 col-sm-12">
                <label class="form-label sr-only" for="p">Paragraph</label>
                <div id="edttxrp1">
                  <textarea rows="8" class="form-control mb-2 mr-sm-2 p" id="p" name="p" placeholder="Enter Paragraph" required></textarea>
                </div>
              </div>
              <div class="form-group col-md-12 col-sm-12" id="signVDiv">
                <!-- dont remove this div -->
                <div class="border p-2 mt-1 signBox" id="signdatadiv">
                  <?php
                  $col = 'is_default';
                  $val = '1';
                  $ttbl = 'signatures';
                  $signData = $this->mm->getAllData3($col, $val, $ttbl);
                  ?>
                  <?php echo $signData->signature; ?>
                </div>
              </div>
              <textarea hidden="hidden" name="postsignature" id="postsignature"><?php echo $signData->signature; ?></textarea>
              <div class="form-group col-md-12 col-sm-12">
                <label class="form-label sr-only" for="senderemail">Select Sender Email</label>
                <select class="form-control mb-2 mr-sm-2 select2" data-toggle="select2" id="senderemail" name="senderemail">
                  <option value="">Select Email..</option>
                  <?php
                  $mailTemplate = $this->mm->getAllData('tbl_senderemail');
                  foreach ($mailTemplate as $row) {
                  ?>
                    <option value="<?php echo $row->sender_name; ?>|<?php echo $row->email; ?>" <?php if ($row->is_default == '1') {
                                                                                                  echo 'Selected';
                                                                                                } ?>><?php echo $row->email; ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="form-group col-md-4 col-sm-12">
                <a href="javascript:void()" data-toggle="modal" data-target="#tblModel">Manage Attachment
                </a>
              </div>
              <div class="form-group col-md-8 col-sm-12" id="pdiv">
                <span id="showImgPath"></span>
              </div>
              <input type="hidden" name="pattachfile" id="pattachfile" value="">
              <div class="form-group col-md-4 col-sm-12">
                <label class="form-label sr-only" for="files">Upload Document</label>
                <input type="file" onChange="validate(this.value)" class="form-control mb-2 mr-sm-2 files" id="files" name="upload_Files[]" multiple>
                <span id="imageFileError" style="color:#000;font-weight:700"></span><span id="imageFileError2" style="color:#000;font-weight:700"></span>
              </div>
              <div class="form-group col-md-12">
                <button type="submit" class="btn btn-primary mb-2" style="float:right;">Send
                </button>
              </div>
            </form>
          </div>
        </div>

      </div>
    </div>
  </div>
</main>
<!-- BEGIN  modal -->
<div class="modal fade" id="tblModel" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Uploaded File</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <!-- <form name="actionForm" action="#" method="post" enctype="multipart/form-data" id="bigForm"/> -->
      <div class="modal-body m-3">
        <table id="datatables-basic" class="table table-striped" style="width:100%">
          <thead>
            <tr>
              <th><input type="checkbox" name="check_all" id="check_all" value="" /></th>
              <th>S.No.</th>
              <th>Title</th>
              <th>File type</th>
              <th>File</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $i = 1;
            $docw = array('stdid' => $this->uri->segment(2));
            $Brochure = $this->mm->getAllData7($docw, 'tbl_apptrackstudentdoc');
            foreach ($Brochure as $row) {
            ?>
              <tr>
                <td><input type="checkbox" name="selected_id[]" id="selected_id" class="checkbox" value="<?php echo $row->imgpath; ?>" /></td>
                <td><?php echo $i;
                    $i++; ?></td>
                <td><?php echo $row->title; ?></td>
                <td><?php echo $row->file_type; ?></td>
                <td>
                  <a href="<?php echo $row->imgpath; ?>" target="_blank">view</a> | <a href="<?php echo $row->imgpath; ?>" download>download</a>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-faraz" data-dismiss="modal" aria-label="Close" id="btn_delete1" value="delete" title="Click to delete"><i class="align-middle" data-feather="check"></i> Confirm</button>
      </div>
      <!-- </form> -->
    </div>
  </div>
</div>
<!-- END  modal -->
<script>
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
    // Delete button clicked
    $('#btn_delete1').click(function() {
      $("#showImgPath").remove();
      $("#pdiv").html('<span id="showImgPath"></span>');
      // Get userid from checked checkboxes
      var users_arr = [];
      $(".checkbox:checked").each(function() {
        var userid = $(this).val();
        //$('#showImgPath').text(userid);
        $("#showImgPath").append('<a href="' + userid + '" target="_blank"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file align-middle" style="color:orange;" data-toggle="tooltip" title="" data-original-title="file"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><polyline points="13 2 13 9 20 9"></polyline></svg></a>&nbsp;');
        users_arr.push(userid);
      });
      $('#pattachfile').val(users_arr);
    });
  });

  CKEDITOR.replace('p');

  function validate(file) {
    var ext = file.split(".");
    ext = ext[ext.length - 1].toLowerCase();
    var arrayExtensions = ["jpg", "jpeg", "png", "pdf", "gif", "doc", "docx", "mp4", "xlsm", "xlsb", "xltx", "xltm", "csv"];

    if (arrayExtensions.lastIndexOf(ext) == -1) {
      //alert("Wrong extension type.");
      $("#imageFileError2").html("<p style='color:#FF0000'>Wrong extension type. Only jpg , jpeg and png allowed.</p>");
      $(".files").val("");
    } else {
      $("#imageFileError2").html("");
    }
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
    var tbl = 'to_do_lists';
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

  function DeleteAjax(id) {
    //alert(id);
    var tbl = 'tbl_apptrackstudentdoc';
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
          $('#row' + id).hide();
        }
      });
    }
    //}
  }

  function updEmpTab(val) {
    if (val != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Admin/updApptrackStdTab",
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