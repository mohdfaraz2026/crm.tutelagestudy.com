	<?php
  $progd = $this->mm->getDataById($this->uri->segment(5), 'tbl_ucourses');
  $uni = $this->mm->getDataById($progd->u_id, 'tbl_universities');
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
	            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"><?php
                                                                                                echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add';
                                                                                                ?> Template</h5>
	            <div style="display:block;float:right;" class="mb-3">
	              <button id="show" data-toggle="tooltip" class="btn btn-outline-danger btn-sm plus hidden-btn" title="Maximize"><i class="align-middle" data-feather="maximize"></i></button>
	              <button id="hide" data-toggle="tooltip" class="btn btn-outline-danger btn-sm minus" title="Minimize"><i class="align-middle" data-feather="minimize"></i></button>
	            </div>
	          </div>
	          <div class="row mydiv">
	            <div class="col-md-6">
	              <div class="card-body">
	                <form method="post" action="<?php echo base_url('Franchise/'); ?><?php echo $this->uri->segment(3) == 'update' ? 'updateEmailTemplate2' : 'addEmailTemplate2'; ?>">
	                  <?php if ($this->uri->segment(3) == 'update') { ?>
	                    <input type="hidden" name="id" value="<?php echo $this->uri->segment(4); ?>">
	                  <?php } ?>
	                  <div class="row">
	                    <div class="form-group col-md-12">
	                      <label class="form-label" for="name">Template Name</label>
	                      <input type="text" name="name" class="form-control mb-2 mr-sm-2" placeholder="Enter template name" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->name : ''; ?>" required>
	                    </div>
	                    <div class="form-group col-md-12 col-sm-12">
	                      <label class="form-label sr-only" for="template">Template </label>
	                      <textarea rows="6" class="form-control mb-2 mr-sm-2" id="template" name="template" placeholder="Enter Template"><?php echo $this->uri->segment(3) == 'update' ? $rec->template : ''; ?></textarea>
	                    </div>

	                    <div class="form-group col-md-4">
	                      <button type="submit" class="btn btn-primary mb-2">
	                        <?php echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add';
                          ?>
	                      </button>
	                    </div>
	                  </div>
	                </form>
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
                                          $sext = $this->mm->getCount(array('userid' => $this->session->userdata('userid'), 'defaultsign' => 1, 'status' => 1), 'tbl_signature');
                                          if ($sext == 1) {
                                            $col = 'defaultsign';
                                            $val = 1;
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
	                  <th>Name</th>
	                  <th>Template</th>
	                  <th>Status</th>
	                  <th>Action</th>
	                </tr>
	              </thead>
	              <tbody>
	                <?php
                  $i = 1;
                  foreach ($template as $row) {
                  ?>
	                  <tr id="row<?php echo $row->id ?>">
	                    <td><?php echo $i;
                          $i++; ?></td>
	                    <td><?php echo $row->name; ?></td>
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
	                      <?php if ($row->status == 0) {
                          echo "<span class='badge badge-danger'>Inactive</span>";
                        }
                        if ($row->status == 1) {
                          echo "<span class='badge badge-success'>Active</span>";
                        } ?>
	                    </td>
	                    <td>
	                      <?php if ($this->session->userdata('userid') == $row->userid) { ?>
	                        <a onclick="DeleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
	                        <a href="<?php echo base_url("Franchise/EmailTemplate2") ?>/update/<?php echo $row->id; ?>/<?php echo $row->prog_id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
	<div id="dsigndata" style="display:none">
	  <?php
    $sext = $this->mm->getCount(array('userid' => $this->session->userdata('userid'), 'defaultsign' => 1, 'status' => 1), 'tbl_signature');
    if ($sext == 1) {
      $col = 'defaultsign';
      $val = 1;
    } else {
      $col = 'is_default';
      $val = '1';
    }
    $tbl = 'tbl_signature';
    $signData = $this->mm->getAllData3($col, $val, $tbl);
    echo $signData->signature;
    ?>
	</div>
	<script>
	  function DeleteAjax(id) {
	    var tbl = 'tbl_template';
	    if (id != '') {
	      $.ajax({
	        url: "<?php echo base_url(); ?>Franchise/deleteAjax",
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
	  $(document).ready(function() {
	    $('#website').change(function() {
	      var website = $('#website').val();
	      if (website != '') {
	        $.ajax({
	          url: "<?php echo base_url(); ?>Common/fetchUByWeb",
	          method: "POST",
	          data: {
	            website: website
	          },
	          success: function(data) {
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
	  });

	  function CopyData() {
	    var signature = CKEDITOR.instances['template'].getData();
	    $(".preview").html(signature);
	  }

	  $(document).ready(function() {

	    $('#signature').change(function() {
	      var signatureID = $('#signature').val();
	      if (signatureID != '') {
	        $.ajax({
	          url: "<?php echo base_url(); ?>Franchise/fetch_signature",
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

	  CKEDITOR.replace('template');

	  function showField() {
	    if (document.getElementById("stype").value == "yes") {
	      document.getElementById("sign").style.display = "none";
	      var data = $("#dsigndata").html();
	      $(".signDiv").html(data);
	      //alert('yes');
	    }
	  }

	  function showField2() {
	    //if(document.getElementById("stype").value=="no"){
	    document.getElementById("sign").style.display = "block";
	    //alert('yes');
	    //}
	  }
	</script>