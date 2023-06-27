<?php
$emails = '';
$leadtype = '';
$ids = '';
foreach ($alllead as $row1) {
  $emails .= $row1->email . ',';
  $leadtype .= $row1->lead_type . ',';
  $ids .= $row1->id . ',';
}
//print_r($ids);
?>
<style>
  div.card {
    background-color: #fff;
    border: 1px solid orange;
  }

  div.signBox {
    border: 1px solid #cc3300 !important;
  }

  div.ex3 {
    height: 555px;
    overflow: auto;
  }
</style>
<main class="content" onload="showButton()">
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
    if ($this->session->flashdata('emsg')) {
    ?>
      <div class="alert alert-danger alert-outline-coloured alert-dismissible" role="alert">
        <div class="alert-icon">
          <i class="far fa-fw fa-bell"></i>
        </div>
        <div class="alert-message">
          <strong>
            <?php echo $this->session->flashdata('emsg'); ?>
          </strong>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    <?php } ?>
    <div class="row">
      <div class="col-md-4 col-sm-12">
        <div class="card ex3">
          <div class="card-header">
            Send Email to
          </div>
          <?php
          foreach ($alllead as $row) {
          ?>
            <div class="list-group" style="font-weight:bold;color:#fff!important">
              <a href="javascript:void()" class="list-group-item" style="background-color:<?php echo $this->uri->segment(3) == $row->id ? '#ffff66' : ''; ?>;">
                <div class="row no-gutters align-items-center">
                  <div class="col-12">
                    <div class="text-dark"><?php echo ucwords($row->name); ?></div>
                  </div>
                </div>
              </a>
            </div>
          <?php } ?>
        </div>
      </div>
      <div class="col-lg-8 col-xl-8 col-sm-12 order-2 order-lg-1">
        <div class="card">
          <div class="card-body">
            <form action="<?php echo base_url('Common/SendBulkEmail/' . $this->uri->segment(3) . '/' . $this->uri->segment(4)); ?>" method="post" enctype='multipart/form-data'>
              <input id="ids" name="ids" type="hidden" class="form-control" value="<?php echo $ids; ?>">
              <div class="row">
                <div class="form-group col-md-12 col-sm-12">
                  <div class="input-group mb-1">
                    <input id="cc" name="cc" type="text" class="form-control" placeholder="Enter cc email (comma seprated)">
                  </div>
                </div>
                <div class="form-group col-md-12 col-sm-12">
                  <div class="input-group mb-1">
                    <input id="mailsubject" name="mailsubject" type="text" class="form-control" placeholder="Enter Subject" required>
                  </div>
                </div>
                <div class="form-group col-md-12 col-sm-12 grtDiv2" id="grtDiv2">
                  <div class="input-group mb-1">
                    <input id="egreeting" name="egreeting" type="text" class="form-control" placeholder="Greeting" value="Dear">
                  </div>
                </div>
                <div class="form-group col-md-6 col-sm-12">
                  <label class="form-label" for="website">Website</label>
                  <select class="form-control mb-2 mr-sm-2 select2" name="website" id="website">
                    <option value="">Select Website</option>
                    <?php
                    $tbl = 'tbl_website';
                    $program = $this->mm->getAllData($tbl);
                    foreach ($program as $row) {
                    ?>
                      <option value="<?php echo $row->website; ?>"><?php echo ucwords($row->name); ?></option>
                    <?php } ?>
                  </select>
                </div>
                <div class="form-group col-md-6 col-sm-12">
                  <label class="form-label" for="university">Select University</label>
                  <select class="form-control select2" data-toggle="select2" id="university">
                    <option value="">Select...</option>
                    <?php
                    $univ = $this->mm->getAllData('tbl_universities');
                    foreach ($univ as $row) {
                    ?>
                      <option value="<?php echo $row->uname; ?>"><?php echo $row->name; ?></option>
                    <?php } ?>
                  </select>
                </div>
                <div class="form-group col-md-12 col-sm-12">
                  <label class="form-label" for="prog_id">Program</label>
                  <select class="form-control select2" data-toggle="select2" id="prog_id" name="prog_id">
                    <option value="">Select..</option>
                    <?php
                    $tmp = $this->mm->getAllData7(array('type' => 'type2'), 'tbl_template');
                    foreach ($tmp as $row) {
                    ?>
                      <option value="<?php echo $row->prog_id; ?>"><?php echo $row->name; ?></option>
                    <?php } ?>
                  </select>
                </div>
                <div class="form-group col-md-12 col-sm-12">
                  <label class="form-label sr-only" for="p">Paragraph</label>
                  <div id="edttxrp1">
                    <textarea rows="8" class="form-control mb-2 mr-sm-2 p" id="p" name="p" placeholder="Enter Paragraph" required></textarea>
                  </div>
                </div>

                <div class="form-group col-md-12 col-sm-12">
                  <label class="form-label sr-only" for="signid">Select Sign</label>
                  <select class="form-control mb-2 mr-sm-2 select2" data-toggle="select2" id="signid" name="signid">
                    <option value="">Select..</option>
                    <?php
                    $sihnid = $this->mm->getAllData('tbl_signature');
                    foreach ($sihnid as $row) {
                    ?>
                      <option value="<?php echo $row->id; ?>" <?php if ($row->is_default == '1') {
                                                                echo 'Selected';
                                                              } ?>><?php echo $row->title; ?></option>
                    <?php } ?>
                  </select>
                </div>

                <div class="form-group col-md-12 col-sm-12" id="signVDiv">
                  <!-- dont remove this div -->
                  <div class="border p-2 mt-1 signBox" id="signdatadiv">
                    <?php
                    $col = 'is_default';
                    $val = '1';
                    $ttbl = 'tbl_signature';
                    $signData = $this->mm->getAllData3($col, $val, $ttbl);
                    ?>
                    <?php echo $signData->signature; ?>
                  </div>
                </div>
                <div class="form-group col-md-12 col-sm-12 hidden-btn">
                  <textarea rows="6" class="form-control" name="postsignature" id="postsignature"><?php echo $signData->signature; ?></textarea>
                </div>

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

                <div class="form-group col-md-6 col-sm-12">
                  <a href="javascript:void()" data-toggle="modal" data-target="#tblModel" class="btn btn-outline-faraz">Attach Brochure
                  </a>
                  <a href="javascript:void()" data-toggle="modal" data-target="#tblModel2" class="btn btn-outline-faraz">Attach Other File
                  </a>
                </div>
                <div class="form-group col-md-6 col-sm-12">
                  <input type="file" name="upload_Files[]" class="form-control" multiple>
                </div>
                <div class="form-group col-md-8 col-sm-12" id="pdiv">
                  <span id="showImgPath"></span>
                </div>
                <input type="hidden" name="pattachfile" id="pattachfile" value="">

                <div class="form-group col-md-12" id="PreviewBtn" style="display:block">
                  <button style="float:left;" type="button" class="btn btn-outline-warning" data-toggle="modal" data-target="#sizedModalLg" onclick="CopyData()">
                    <i class="align-middle" data-feather="eye" data-toggle="tooltip" title="Preview"></i>&nbsp;Preview
                  </button>
                </div>

                <div class="form-group col-md-12">
                  <button type="submit" class="btn btn-primary mb-2" style="float:right;">
                    <i class="align-middle" data-feather="send"></i> Send
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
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
              <th>university</th>
              <th>Title</th>
              <th>File type</th>
              <th>File</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $i = 1;
            $tbl = 'brochures';
            $Brochure = $this->mm->getAllData($tbl);
            foreach ($Brochure as $row) {
              $tbl = 'tbl_universities';
              $uni = $this->mm->getDataById($row->uid, $tbl);
            ?>
              <tr>
                <td><input type="checkbox" name="selected_id[]" id="selected_id" class="checkbox" value="<?php echo $row->imgpath; ?>" /></td>
                <td><?php echo $i;
                    $i++; ?></td>
                <td><?php echo $uni->name; ?></td>
                <td><?php echo $row->title; ?></td>
                <td><?php echo $row->file_type; ?></td>
                <td>
                  <a href="<?php echo $row->imgpath; ?>" target="_blank">view</a> | <a href="<?php echo $row->imgpath; ?>" download>download</a>
                </td>
                <td>
                  <a onclick="return confirm('Are you sure?')" href="<?php echo base_url("Admin/DeleteBrochure/") ?><?php echo $row->id; ?>/<?php echo $row->imgname; ?>/<?php echo $this->uri->segment(3); ?>" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
                  <a href="<?php echo base_url("Admin/Brochure") ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-faraz btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
<div class="modal fade" id="tblModel2" tabindex="-1" role="dialog" aria-hidden="true">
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
            $tbl = 'tbl_attachfile';
            $atf = $this->mm->getAllData($tbl);
            foreach ($atf as $row) {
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
        <button type="button" class="btn btn-outline-faraz" data-dismiss="modal" aria-label="Close" id="confirmBtnTwo" value="delete" title="Click to delete"><i class="align-middle" data-feather="check"></i> Confirm</button>
      </div>
      <!-- </form> -->
    </div>
  </div>
</div>

<!-- BEGIN  modal -->
<script>
  function CopyData() {
    var signature = CKEDITOR.instances['p'].getData();
    $(".preview").html(signature);
    var gt = $("#egreeting").val();
    $("#peg").text(gt);
    var pen = $("#egreetingName1").text();
    $("#pen").text(pen);
    var psigndata = $("#signdatadiv").html();
    $("#psignDiv").html(psigndata);
    //$("#greetname").val(psigndata);
  }
</script>
<div class="modal fade" id="sizedModalLg" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Large modal</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body m-3">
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
                        <span id="peg"></span> <span id="pen"></span> ,
                      </h4>
                      <div id="preview" class="preview">

                      </div>
                    </td>
                  </tr>
                  <tr>
                    <td valign="top" style="display:block;clear:both;margin:0 auto;max-width:580px;">
                      <table border="0" cellpadding="0" cellspacing="0" style="width:100%;border-collapse:collapse;">
                        <tr>
                          <td valign="top" class="content thanksMsg" style="background:white;padding:10px 35px 20px 35px;">
                            <div style="font-size:14px;font-weight:normal;margin-top:0;margin-bottom:5px;">
                              <div id="psignDiv" class="psignDiv">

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
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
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
    $('#confirmBtnTwo').click(function() {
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
  // Replace the <textarea> with a CKEditor
  CKEDITOR.replace('p');

  $(document).ready(function() {
    $('#website').change(function() {
      var website = $('#website').val();
      //alert(website);
      if (website != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/fetchUByWeb",
          method: "POST",
          data: {
            website: website
          },
          success: function(data) {
            //alert(data);
            $('#university').html(data);
          }
        });
      }
    });
    $('#university').change(function() {
      var u_id = $('#university').val();
      if (u_id != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/fetchCrsByU",
          method: "POST",
          data: {
            u_id: u_id
          },
          success: function(data) {
            $('#prog_id').html(data);
          }
        });
      }
    });
    $('#prog_id').change(function() {
      var prog_id = $('#prog_id').val();
      if (prog_id != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/fetchTemplate",
          method: "POST",
          data: {
            prog_id: prog_id
          },
          success: function(data) {
            $('#edttxrp1').html(data)
          }
        });
      }
    });

    $('#signid').change(function() {
      var signid = $('#signid').val();
      if (signid != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/fetchSign",
          method: "POST",
          data: {
            signid: signid
          },
          success: function(data) {
            $('#signdatadiv').html(data);
            $('#postsignature').val(data);
          }
        });
      }
    });

  });
</script>