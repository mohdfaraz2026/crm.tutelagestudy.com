<div class="card">
  <div class="card-body">
    <form action="<?php echo base_url('Common/sendMail/' . $this->uri->segment(3)); ?>" method="post">
      <input name="retpath" type="hidden" class="form-control" value="<?php echo $this->uri->uri_string(); ?>">
      <input id="greetname" name="greetname" type="hidden" class="form-control"
        value="<?php echo ucwords($student->name); ?>">
      <input id="pmobile" name="pmobile" type="hidden" class="form-control"
        value="<?php echo $student->mobile; ?>">
      <input id="pleadtype" name="pleadtype" type="hidden" class="form-control"
        value="<?php echo $student->lead_type; ?>">
      <div class="row">
        <div class="form-group col-md-12 col-sm-12">
          <div class="input-group mb-1">
            <div class="input-group-append">
              <span class="input-group-text">To</span>
            </div>
            <input id="email" name="email" type="text" class="form-control"
              value="<?php echo $student->email; ?>" required>
          </div>
        </div>
        <div class="form-group col-md-12 col-sm-12">
          <div class="input-group mb-1">
            <input id="cc" name="cc" type="text" class="form-control"
              placeholder="Enter cc email (comma seprated)">
          </div>
        </div>
        <div class="form-group col-md-12 col-sm-12">
          <div class="input-group mb-1">
            <input id="mailsubject" name="mailsubject" type="text" class="form-control"
              placeholder="Enter Subject" required>
          </div>
        </div>
        <div class="form-group col-md-12 col-sm-12 grtDiv2" id="grtDiv2">
          <div class="input-group mb-1">
            <input id="egreeting" name="egreeting" type="text" class="form-control" placeholder="Greeting"
              value="Dear">
            <div class="input-group-append">
              <span class="input-group-text egreetingName1" id="egreetingName1">
                <?php echo ucwords($student->name); ?>
              </span>
            </div>
          </div>
        </div>
        <div class="form-group col-md-12 col-sm-12">
          <label class="form-label" for="prog_id">Program</label>
          <select class="form-control select2" data-toggle="select2" id="prog_id" name="prog_id">
            <option value="">Select..</option>
            <?php
              $mailTemplate = $this->mm->getAllData('tbl_template');
              foreach ($mailTemplate as $row) {
              ?>
            <option value="<?php echo $row->id; ?>"><?php echo $row->program; ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="form-group col-md-12 col-sm-12">
          <label class="form-label sr-only" for="p">Paragraph</label>
          <div id="edttxrp1">
            <textarea rows="8" class="form-control mb-2 mr-sm-2 p" id="p" name="p" placeholder="Enter Paragraph"
              required></textarea>
          </div>
        </div>

        <div class="form-group col-md-12 col-sm-12">
          <label class="form-label sr-only" for="signid">Select Sign</label>
          <select class="form-control mb-2 mr-sm-2 select2" data-toggle="select2" id="signid" name="signid">
            <option value="">Select Signature..</option>
            <?php
              $sihnid = $this->mm->getAllData('tbl_signature');
              foreach ($sihnid as $row) {
              ?>
            <option value="<?php echo $row->id; ?>" <?php echo $logger->role == 'franchise' && $sc > 0 && $row->userid == $logger->id && $row->defaultsign == '1' || $row->is_default == '1' ? 'selected' :''; ?>><?php echo $row->title; ?></option>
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
          <textarea rows="6" class="form-control" name="postsignature"
            id="postsignature"><?php echo $signData->signature; ?></textarea>
        </div>

        <div class="form-group col-md-12 col-sm-12">
          <label class="form-label sr-only" for="senderemail">Select Sender Email</label>
          <select class="form-control mb-2 mr-sm-2 select2" data-toggle="select2" id="senderemail"
            name="senderemail">
            <option value="">Select Email..</option>
            <?php
              $mailTemplate = $this->mm->getAllData('tbl_senderemail');
              foreach ($mailTemplate as $row) {
              ?>
            <option value="<?php echo $row->sender_name; ?>|<?php echo $row->email; ?>" <?php echo $logger->role == 'franchise' && $sec > 0 && $row->userid == $logger->id && $row->defaultaddrs == '1' || $row->is_default == '1' ? 'Selected' : ''; ?>><?php echo $row->email; ?></option>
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

        <div class="form-group col-md-12" id="PreviewBtn" style="display:block">
          <button style="float:left;" type="button" class="btn btn-outline-warning" data-toggle="modal"
            data-target="#sizedModalLg" onclick="CopyData()">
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
						$tbl = 'tbl_brochure';
						$Brochure = $this->mm->getAllData($tbl);
						foreach ($Brochure as $row) {
							$tbl = 'tbl_universities';
							$uni = $this->mm->getDataById($row->uid, $tbl);
						?>
            <tr>
              <td><input type="checkbox" name="selected_id[]" id="selected_id" class="checkbox"
                  value="<?php echo $row->imgpath; ?>" /></td>
              <td><?php echo $i;
										$i++; ?></td>
              <td><?php echo $uni->name; ?></td>
              <td><?php echo $row->title; ?></td>
              <td><?php echo $row->file_type; ?></td>
              <td>
                <a href="<?php echo $row->imgpath; ?>" target="_blank">view</a> | <a href="<?php echo $row->imgpath; ?>"
                  download>download</a>
              </td>
              <td>
                <a onclick="return confirm('Are you sure?')"
                  href="<?php echo base_url("Admin/DeleteBrochure/") ?><?php echo $row->id; ?>/<?php echo $row->imgname; ?>/<?php echo $this->uri->segment(3); ?>"
                  data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle"
                    data-feather="trash"></i></a>
                <a href="<?php echo base_url("Admin/Brochure") ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip"
                  class="btn btn-outline-faraz btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
              </td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-faraz" data-dismiss="modal" aria-label="Close" id="btn_delete1"
          value="delete" title="Click to delete"><i class="align-middle" data-feather="check"></i> Confirm</button>
      </div>
      <!-- </form> -->
    </div>
  </div>
</div>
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
        <div
          style="width:100%;height:100%;background:#efefef;-webkit-font-smoothing:antialiased;-webkit-text-size-adjust:none;color:#3E3E3E;font-family:Helvetica, Arial, sans-serif;line-height:1.65;margin:0;padding:0;">
          <table border="0" cellpadding="0" cellspacing="0"
            style="width:100%;background:#efefef;-webkit-font-smoothing:antialiased;-webkit-text-size-adjust:none;color:#3E3E3E;font-family:Helvetica, Arial, sans-serif;line-height:1.65;margin:0;padding:0;">
            <tr>
              <td valign="top" style="display:block;clear:both;margin:0 auto;max-width:580px;">
                <table border="0" cellpadding="0" cellspacing="0" style="width:100%;border-collapse:collapse;">
                  <tr>
                    <td valign="top" align="center" class="masthead"
                      style="padding:0px 0px;background:#03618c;color:white;">
                      <?php
											$col = 'status';
											$val = '1';
											$tbl = 'tbl_emailheader';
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
                          <td valign="top" class="content thanksMsg"
                            style="background:white;padding:10px 35px 20px 35px;">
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
        $("#showImgPath").append('<a href="' + userid +
          '" target="_blank"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file align-middle" style="color:orange;" data-toggle="tooltip" title="" data-original-title="file"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><polyline points="13 2 13 9 20 9"></polyline></svg></a>&nbsp;'
          );
        users_arr.push(userid);
      });
      $('#pattachfile').val(users_arr);
    });
  });

  $(document).ready(function() {
    $('#prog_id').change(function() {
      var prog_id = $('#prog_id').val();
      if (prog_id != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/fetchTemplate",
          method: "POST",
          data: {
            id: prog_id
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