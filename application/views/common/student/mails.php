<div class="row">
  <div class="col-lg-12 col-xl-12 col-sm-12">
    <div class="card">
      <div class="card-header">
        <h4>
          <a href="javascript:void()" onclick="ToggleDiv()" id="addBtn" class="btn btn-sm btn-outline-primary"><i data-feather="plus"></i>Send Mail</a>
          <a href="javascript:void()" onclick="ToggleDiv()" id="viewBtn" class="btn btn-sm btn-outline-primary hidden-btn"><i data-feather="eye"></i>View Mails</a>
        </h4>
      </div>
      <div class="card-body hidden-btn" id="formDiv">
        <form action="<?php echo base_url('Common/sendMail/' . $this->uri->segment(3)); ?>" method="post">
          <input name="retpath" type="hidden" class="form-control" value="<?php echo $this->uri->uri_string(); ?>">
          <input id="greetname" name="greetname" type="hidden" class="form-control" value="<?php echo ucwords($student->name); ?>">
          <input id="pmobile" name="pmobile" type="hidden" class="form-control" value="<?php echo $student->mobile; ?>">
          <input id="pleadtype" name="pleadtype" type="hidden" class="form-control" value="<?php echo $student->lead_type; ?>">
          <div class="row">
            <div class="form-group col-md-12 col-sm-12">
              <div class="input-group mb-1">
                <div class="input-group-append">
                  <span class="input-group-text">To</span>
                </div>
                <input id="email" name="email" type="text" class="form-control" value="<?php echo $student->email; ?>" required>
              </div>
            </div>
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
                <div class="input-group-append">
                  <span class="input-group-text egreetingName1" id="egreetingName1">
                    <?php echo ucwords($student->name); ?>
                  </span>
                </div>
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
                $tmp = $this->mm->getAllData7(array('type' => 'type2', 'status' => '1'), 'tbl_template');
                foreach ($tmp as $row) {
                  $ur = $this->mm->getDataById($row->userid, 'tbl_admin');
                ?>
                  <option value="<?php echo $row->prog_id; ?>"><?php echo $row->name; ?> (<?php echo $ur->name; ?>)</option>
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
                <option value="">Select Signature..</option>
                <?php
                $sihnid = $this->mm->getAllData7(['status' => 1], 'tbl_signature');
                foreach ($sihnid as $row) {
                ?>
                  <option value="<?php echo $row->id; ?>" <?php echo ($logger->role == 'franchise' && $sc > 0 && $row->userid == $logger->id && $row->defaultsign == '1') || $row->is_default == '1' ? 'Selected' : ''; ?>><?php echo $row->title; ?></option>
                <?php } ?>

              </select>
            </div>

            <div class="form-group col-md-12 col-sm-12" id="signVDiv">
              <!-- dont remove this div -->
              <div class="border p-2 mt-1 signBox" id="signdatadiv">
                <?php
                if ($logger->role == 'franchise') {
                  if ($sc > 0) {
                    $where = array('defaultsign' => 1, 'userid' => $logger->id);
                  } else {
                    $where = array('is_default' => 1);
                  }
                } else {
                  $where = array('is_default' => 1);
                }
                $val = '1';
                $ttbl = 'tbl_signature';
                $signData = $this->mm->getAllData9($where, $ttbl);
                //$signData = $this->mm->getAllData3($col,$val,$ttbl);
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
                  <option value="<?php echo $row->sender_name; ?>|<?php echo $row->email; ?>|<?php echo $row->smtp_host; ?>|<?php echo $row->smtp_pass; ?>|<?php echo $row->protocol; ?>" <?php if ($logger->role == 'franchise') {
                                                                                                                                                                                            if ($sec > 0) {
                                                                                                                                                                                              if ($row->userid == $logger->id && $row->defaultaddrs == '1') {
                                                                                                                                                                                                echo 'Selected';
                                                                                                                                                                                              }
                                                                                                                                                                                            } else {
                                                                                                                                                                                              if ($row->is_default == '1') {
                                                                                                                                                                                                echo 'Selected';
                                                                                                                                                                                              }
                                                                                                                                                                                            }
                                                                                                                                                                                          } else {
                                                                                                                                                                                            if ($row->is_default == '1') {
                                                                                                                                                                                              echo 'Selected';
                                                                                                                                                                                            }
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

            <!-- <div class="form-group col-md-12" id="PreviewBtn" style="display:block">
              <button style="float:left;" type="button" class="btn btn-outline-warning" data-toggle="modal" data-target="#sizedModalLg" onclick="CopyData()">
                <i class="align-middle" data-feather="eye" data-toggle="tooltip" title="Preview"></i>&nbsp;Preview
              </button>
            </div> -->

            <div class="form-group col-md-12">
              <button type="submit" class="btn btn-primary mb-2" style="float:right;">
                <i class="align-middle" data-feather="send"></i> Send
              </button>
            </div>
          </div>
        </form>
      </div>
      <div class="card-body" id="tblDiv">
        <table class="table table-striped">
          <thead>
            <th>Date</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Status</th>
          </thead>
          <tbody>
            <?php
            $slw = array(
              'std_id' => $student->id
            );
            $sl = $this->mm->getAllData7($slw, 'tbl_mails');
            foreach ($sl as $slr) {
            ?>
              <tr>
                <td><?php echo date('d/m/Y - H:i A', strtotime($slr->senddate)) ?></td>
                <td><?php echo $slr->subject; ?></td>
                <td>
                  <button type="button" class="btn btn-outline-warning btn-sm" data-toggle="modal" title="Click to view" data-target="#courseOverview<?php echo $slr->id; ?>">
                    view
                  </button>
                  <div class="modal fade" id="courseOverview<?php echo $slr->id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title">Description</h5>
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                          </button>
                        </div>
                        <div class="modal-body m-3">
                          <p class="mb-0"><?php echo $slr->message; ?></p>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

                        </div>
                      </div>
                    </div>
                  </div>
                </td>
                <td><?php if ($slr->seen == 1) { ?><span class="badge badge-success">delivered/seen</span><?php } ?></td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- UPLOAD FILE MODEL -->
<div class="modal fade" id="tblModel" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Uploaded File</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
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
    </div>
  </div>
</div>
<script>
  function ToggleDiv() {
    $('#addBtn').toggle();
    $('#viewBtn').toggle();
    $('#formDiv').toggle();
    $('#tblDiv').toggle();
  }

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

  function goToUser(id) {
    window.open('<?php echo base_url($this->uri->segment(1) . '/User/'); ?>' + id, '_SELF');
  }
  $(document).ready(function() {
    var uri3 = '<?php echo $this->uri->segment(3); ?>';
    $("#bg" + uri3).css("background-color", "yellow");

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


  function deleteAjax(id, tbl) {
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/deleteAjax",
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
  }
</script>