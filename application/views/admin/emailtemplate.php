<script type="text/javascript" src="<?php echo base_url('assets/'); ?>ckeditor/adapters/jquery.js"></script>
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
    <?php
    if ($this->uri->segment(3) == 'update') {
      $formv->form = 1;
    } else {
      $col = 'uri';
      $val = $this->uri->segment(2);
      $tbl = 'tbl_uri';
      $formv = $this->mm->getAllData3($col, $val, $tbl);
    }
    ?>
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header" style="background-color:#fff">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"><?php
                                                                                              echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add';
                                                                                              ?> Template</h5>
            <div style="display:<?php echo $this->uri->segment(3) == 'update' ? 'none' : 'inline-block' ?>;float:right;" class="mb-3">
              <?php if ($formv->form == 0) { ?>
                <a href="<?php echo base_url("Admin/updateForm1/"); ?><?php echo $formv->form == 0 ? 1 : 0 ?>/<?php echo $this->uri->segment(2); ?>" data-toggle="tooltip" class="btn btn-outline-danger plus" title="Maximize"><i class="align-middle" data-feather="plus"></i></a>
              <?php } elseif ($formv->form == 1) { ?>
                <a href="<?php echo base_url("Admin/updateForm1/"); ?><?php echo $formv->form == 0 ? 1 : 0 ?>/<?php echo $this->uri->segment(2); ?>" data-toggle="tooltip" class="btn btn-outline-danger minus" title="Minimize"><i class="align-middle" data-feather="minus"></i></a>
              <?php } ?>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="card-body mydiv" style="display:<?php if ($formv->form == 0) {
                                                            echo 'none';
                                                          } ?>;">
                <?php
                if ($this->uri->segment(3) == 'update') {
                  echo form_open_multipart('Admin/updateEmailTemplate/');
                ?>
                  <input type="hidden" name="id" value="<?php echo $this->uri->segment(4); ?>">
                <?php
                } else {
                  echo form_open_multipart('Admin/addEmailTemplate/');
                }
                ?>
                <div class="row">


                  <div class="form-group col-md-12">
                    <label class="form-label sr-only" for="course_name">
                      Course</label>
                    <select class="form-control mb-2 mr-sm-2 select2" id="course_name" name="course_name" onchange="showDiv()" required>
                      <?php if ($this->uri->segment(3) == 'update') { ?>
                        <option value="<?php echo $rec->program; ?>"><?php echo $rec->program; ?></option>
                      <?php } ?>
                      <option value="">Select Course..</option>
                      <option value="empty">Add Other..</option>
                      <?php
                      foreach ($courses as $row) {
                        $wp = array('program' => $row->coursename);
                        $tblp = 'tbl_template';
                        $pcount = $this->mm->getCount($wp, $tblp);
                      ?>
                        <option value="<?php echo $row->coursename; ?>" <?php if ($rec->program == $row->coursename) {
                                                                          echo 'Selected';
                                                                        } ?><?php if ($pcount > 0) {
                                                                                                                                      echo 'disabled';
                                                                                                                                    } ?>><?php echo $row->coursename; ?></option>
                      <?php } ?>
                    </select>
                  </div>
                  <div id="custumCourse" class="form-group col-md-12" style="display: none">
                    <label class="form-label sr-only" for="duration">Add Custom Course</label>
                    <input name="cuscourse" placeholder="Enter Name" class="form-control" type="text" id="cuscourse">
                  </div>

                  <div class="form-group col-md-12">
                    <div>
                      <label class="form-label" for="greeting"><b>Greeting :</b> Dear &nbsp;</label>
                      <label class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" id="greeting" name="greeting" value="first_name" onclick="showGreeting()" <?php if ($rec->greeting == 'first_name') {
                                                                                                                                                  echo 'checked';
                                                                                                                                                } ?> <?php if ($this->uri->segment(3) == '') {
                                                                                                                                                                                                            echo 'checked';
                                                                                                                                                                                                          } ?>>
                        <span class="form-check-label">
                          First Name
                        </span>
                      </label>
                      <label class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" id="greeting" name="greeting" value="full_name" onclick="showGreeting2()" <?php if ($rec->greeting == 'full_name') {
                                                                                                                                                  echo 'checked';
                                                                                                                                                } ?>>
                        <span class="form-check-label">
                          Full Name
                        </span>
                      </label>
                    </div>
                  </div>

                  <div class="form-group col-md-12 col-sm-12">
                    <label class="form-label sr-only" for="template">Template </label>
                    <textarea rows="6" class="form-control mb-2 mr-sm-2" id="template" name="template" placeholder="Enter Template"><?php echo $this->uri->segment(3) == 'update' ? $rec->template : ''; ?></textarea>
                  </div>
                  <?php
                  $where121 = array('is_default' => '0',);
                  $tbl4 = 'tbl_signature';
                  $extsign = $this->mm->getCount($where121, $tbl4);
                  ?>
                  <div class="form-group col-md-12">
                    <div>
                      <label class="form-label" for="stype"><b>Use Default Signature : </b></label>
                      <label class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" id="stype" name="stype" value="yes" onclick="showField()" <?php if ($this->uri->segment(3) == 'update') {
                                                                                                                                  if ($extsign > 0) {
                                                                                                                                    echo "";
                                                                                                                                  } else {
                                                                                                                                    echo "checked";
                                                                                                                                  }
                                                                                                                                } else {
                                                                                                                                  echo "checked";
                                                                                                                                } ?>>
                        <span class="form-check-label">
                          Yes
                        </span>
                      </label>
                      <?php
                      if ($extsign > 0) {
                      ?>
                        <label class="form-check form-check-inline">
                          <input class="form-check-input" type="radio" id="stype" name="stype" value="no" onclick="showField2()" <?php echo $this->uri->segment(3) == 'update' ? 'checked' : ''; ?>>
                          <span class="form-check-label">
                            No
                          </span>
                        </label>
                      <?php } ?>
                    </div>
                  </div>
                  <?php
                  if ($extsign > 0) {
                  ?>
                    <div class="form-group col-md-12" id="sign" style="display:  <?php echo $this->uri->segment(3) == 'update' ? 'block' : 'none'; ?>">
                      <label class="form-label" for="signature">
                        Select Signature</label>
                      <select class="form-control mb-2 mr-sm-2 select2" id="signature" name="signature" <?php echo $this->uri->segment(3) == 'update' ? 'required' : ''; ?>>
                        <option value="">Select Signature..</option>
                        <?php foreach ($signature as $row) { ?>
                          <option value="<?php echo $row->id; ?>" <?php if ($rec->signature == $row->id) {
                                                                    echo 'Selected';
                                                                  } ?>><?php echo $row->title; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                  <?php } ?>


                  <div class="form-group col-md-4">

                    <button type="submit" class="btn btn-primary mb-2">
                      <?php
                      echo $this->uri->segment(3) == 'update' ? 'Update' : 'Save';
                      ?>
                    </button>

                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="card-header" style="background-color:#fff">
                <h5>
                  <center><button type="button" onclick="CopyData()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Click to preview">Preview</button></center>
                </h5>
              </div>
              <div class="card-body">
                <div style="width:100%;height:100%;background:#efefef;-webkit-font-smoothing:antialiased;-webkit-text-size-adjust:none;color:#3E3E3E;font-family:Helvetica, Arial, sans-serif;line-height:1.65;margin:0;padding:0;">


                  <table border="0" cellpadding="0" cellspacing="0" style="width:100%;background:#efefef;-webkit-font-smoothing:antialiased;-webkit-text-size-adjust:none;color:#3E3E3E;font-family:Helvetica, Arial, sans-serif;line-height:1.65;margin:0;padding:0;">
                    <tr>
                      <td valign="top" style="display:block;clear:both;margin:0 auto;max-width:580px;">
                        <table border="0" cellpadding="0" cellspacing="0" style="width:100%;border-collapse:collapse;">
                          <tr>
                            <td valign="top" align="center" class="masthead" style="padding:0px 0px;background:#03618c;color:white;">
                              <!-- <h1 style="font-size:32px;margin:0 auto;max-width:90%;line-height:1.25;">
						                                    <a href="https://www.educationmalaysia.in/" target="_blank" style="text-decoration:none;color:#ffffff;">Education Malaysia</a>
						                                    <p style="margin-bottom:0;line-height:12px;font-weight:normal;margin-top:15px;font-size:18px;">faraz</p>

						                                </h1> -->
                              <?php
                              $col = 'status';
                              $val = '1';
                              $tbl = 'email_headers';
                              $headimg = $this->mm->getAllData3($col, $val, $tbl);
                              ?>
                              <img src="<?php echo $headimg->imgpath; ?>" height="100" width="100%">
                            </td>
                          </tr>
                          <tr>
                            <td valign="top" class="content" style="background:white;padding:20px 35px 10px 35px;">
                              <h4 style="font-size:20px;margin-bottom:10px;line-height:1.25;" class="greetingField">
                                Dear First Name ,</h4>
                              <div id="preview" class="preview">
                                <?php echo $this->uri->segment(3) == 'update' ? $rec->template : ''; ?>
                              </div>
                            </td>
                          </tr>
                          <tr>
                            <td valign="top" style="display:block;clear:both;margin:0 auto;max-width:580px;">
                              <table border="0" cellpadding="0" cellspacing="0" style="width:100%;border-collapse:collapse;">
                                <tr>
                                  <td valign="top" class="content thanksMsg" style="background:white;padding:10px 35px 20px 35px;">
                                    <div style="font-size:14px;font-weight:normal;margin-top:0;margin-bottom:5px;">
                                      <div id="signDiv" class="signDiv">
                                        <?php

                                        if ($this->uri->segment(3) == 'update') {
                                          $col = 'id';
                                          $val = $rec->signature;
                                        } else {
                                          $col = 'is_default';
                                          $val = '1';
                                        }

                                        $tbl = 'tbl_signature';
                                        $signData = $this->mm->getAllData3($col, $val, $tbl);
                                        ?>
                                        <?php echo $signData->signature; ?>
                                      </div>
                                    </div>
                                  </td>
                                </tr>
                              </table>
                            </td>
                          </tr>
                        </table>
                      </td>
                    </tr>
                  </table>
                </div>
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
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Template List</h5>

          </div>
          <div class="card-body">
            <table style="font-size:small" id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Program</th>
                  <th>Template</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                foreach ($template as $row) {
                ?>
                  <tr>
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td><?php echo $row->program; ?></td>
                    <td>
                      <button type="button" class="btn btn-outline-warning btn-sm" data-toggle="modal" title="Click to view" data-target="#courseOverview<?php echo $row->id; ?>">
                        view
                      </button>
                      <div class="modal fade" id="courseOverview<?php echo $row->id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title">Template</h5>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <div class="modal-body m-3">
                              <p class="mb-0"><?php echo $row->template; ?></p>
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

                            </div>
                          </div>
                        </div>
                      </div>
                    </td>
                    <td>
                      <a onclick="return confirm('Are you sure?')" href="<?php echo base_url("Admin/DeleteEmailTemplate/") ?>/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
                      <a href="<?php echo base_url("Admin/EmailTemplate") ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
<div id="dsigndata" style="display:none">
  <?php
  $col = 'is_default';
  $val = '1';
  $tbl = 'tbl_signature';
  $signData = $this->mm->getAllData3($col, $val, $tbl);
  echo $signData->signature;
  ?>
</div>
<script>
  function CopyData() {
    var signature = CKEDITOR.instances['template'].getData();
    $(".preview").html(signature);
  }
</script>
<script>
  $(document).ready(function() {

    $('#signature').change(function() {
      var signatureID = $('#signature').val();
      if (signatureID != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Admin/fetch_signature",
          method: "POST",
          data: {
            signatureID: signatureID
          },
          success: function(data) {
            $('#signDiv').html(data);
          }
        });
      }

    });

  });
</script>
<script>
  function validate(file) {
    var ext = file.split(".");
    ext = ext[ext.length - 1].toLowerCase();
    var arrayExtensions = ["jpg", "jpeg", "png"];

    if (arrayExtensions.lastIndexOf(ext) == -1) {
      //alert("Wrong extension type.");
      $("#imageFileError2").html("<p style='color:#FF0000'>Wrong extension type. Only jpg , jpeg and png allowed.</p>");
      $(".files").val("");
    } else {
      $("#imageFileError2").html("");
    }
  }
</script>
<script>
  $(document).ready(function() {
    $("#files").change(function() {
      $("#imageFileError").html("");
      $(".files").css("border-color", "#F0F0F0");
      var file_size = $('#files')[0].files[0].size;
      if (file_size > 204800) {
        $("#imageFileError").html("<p style='color:#FF0000'>File should be maximum of 200kb.</p>");
        $(".files").css("border-color", "#FF0000");
        $(".files").val("");
        return false;
      }
      return true;
    });
  });
</script>
<script type="text/javascript">
  CKEDITOR.replace('template');
</script>
<script type="text/javascript">
  function showDiv() {
    if (document.getElementById("course_name").value == "empty") {
      document.getElementById("custumCourse").style.display = "block";
    } else {
      document.getElementById("custumCourse").style.display = "none";
    }
  }
</script>
<script type="text/javascript">
  function showField() {
    if (document.getElementById("stype").value == "yes") {
      document.getElementById("sign").style.display = "none";
      var data = $("#dsigndata").html();
      $(".signDiv").html(data);
      $("#signature").prop("required", false);
      //alert('yes');
    }
  }

  function showField2() {
    //if(document.getElementById("stype").value=="no"){
    document.getElementById("sign").style.display = "block";
    $("#signature").prop("required", true);
    //alert('yes');
    //}
  }
</script>
<script type="text/javascript">
  function showGreeting() {
    var sid = $('#greeting').val();
    $(".greetingField").html('Dear First Name ,');
  }

  function showGreeting2() {
    var sid = $('#greeting').val();
    $(".greetingField").html('Dear First Name Last Name ,');
  }
</script>