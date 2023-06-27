<?php
$col1 = 'id';
$val1 = $this->uri->segment(3);
$tbl1 = 'tbl_users';
$student = $this->mm->getAllData3($col1, $val1, $tbl1);
?>
<?php
date_default_timezone_set("asia/kolkata");
$where = array(
  'readdate' => '0000-00-00 00:00:00',
  'sender' => 'user',
);
$arr = array(
  'readdate' => date('Y-m-d H:i:s')
);
$tblu = 'sent_mails';
$this->mm->updateDataWhere($where, $arr, $tblu);
?>
<style>
  div.ex3 {
    background-color: lightblue;
    /*width: 110px;*/
    height: 555px;
    overflow: auto;
  }

  /*div.card:hover {
	  background-color:#fff0b3;
	  border: 1px solid orange;
	  border-radius: 5px;
	  box-shadow: 1px 1px;
	}*/
  div.card {
    background-color: #fff;
    border: 1px solid orange;
  }

  div.adminBox {
    /*background-color:#fff!important;*/
    border: 1px solid #80ffaa !important;
    border-radius: 0px 30px 0px 0px !important;
  }

  div.adminBox:hover {
    /*background-color:#006600!important;*/
    color: #000 !important;
    font-weight: bold !important;
    border: 1px solid #99ff66 !important;
    border-radius: 30px 0px 30px 30px !important;
  }

  img.adminImg {
    /*background-color:#006600!important;*/
    /*color:#000!important;
	  font-weight: bold!important;*/
    border: 1px solid #80ffaa !important;
    /*border-radius: 30px 0px 30px 30px!important;*/
  }

  div.signBox {
    /*background-color:#fff!important;*/
    border: 1px solid #cc3300 !important;
    /*border-radius: 0px 30px 0px 30px!important;*/
  }

  div.userBox {
    /*background-color:#fff!important;*/
    /*border: 1px solid #80ffaa!important;*/
    border-radius: 10px 0px 0px 0px !important;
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
    <div class="row" id="btnsDiv">
      <div class="col-lg-12 col-xl-12 col-sm-12 order-2 order-lg-1">
        <div class="card">
          <div class="card-header">
            <div style="float:left">

              <button onclick="showMoveToDiv()" class="btn mb-1 btn-twitter" title="Move To" data-toggle="tooltip"><i class="align-middle" data-feather="move"></i></button>

              <?php if ($student->called == 0) { ?>
                <button onclick="window.location.href = '<?php echo base_url('Admin/MarkAs/' . $student->id . '/1/' . $this->uri->segment(2) . '/' . $this->uri->segment(3)) ?>';" class="btn mb-1 btn-facebook" data-toggle="tooltip" title="Click to Mark as called"><i class="align-middle fas fa-fw fa-phone-slash"></i></button>
              <?php } elseif ($student->called == 1) { ?>
                <button onclick="window.location.href = '<?php echo base_url('Admin/MarkAs/' . $student->id . '/0/' . $this->uri->segment(2) . '/' . $this->uri->segment(3)) ?>';" class="btn mb-1 btn-success" data-toggle="tooltip" title="click to Mark as not called"><i class="align-middle fas fa-fw fa-phone"></i></button>
              <?php } ?>
              <button class="btn mb-1 btn-twitter" title="Add Reminder" data-toggle="modal" data-target="#sizedModalMd"><i class="align-middle fas fa-fw fa-calendar-alt"></i></button>

              <button class="btn mb-1 btn-instagram" title="Add Comment" data-toggle="modal" data-target="#commentModel"><i class="align-middle fas fa-fw fa-marker"></i></button>


              <a href="https://api.whatsapp.com/send?phone=<?php echo $student->mobile; ?>" target="_blank" class="btn mb-1 btn-success"><i class="align-middle fab fa-fw fa-whatsapp"></i></a>

              <!-- 
							<button class="btn mb-1 btn-youtube"><i class="align-middle fab my-1 fa-youtube"></i></button>
							<button class="btn mb-1 btn-vimeo"><i class="align-middle fab my-1 fa-vimeo"></i></button>
							<button class="btn mb-1 btn-dribbble"><i class="align-middle fab my-1 fa-dribbble"></i></button>
							<button class="btn mb-1 btn-github"><i class="align-middle fab my-1 fa-github"></i></button>
							<button class="btn mb-1 btn-instagram"><i class="align-middle fab my-1 fa-instagram"></i></button>
							<button class="btn mb-1 btn-pinterest"><i class="align-middle fab my-1 fa-pinterest"></i></button>
							<button class="btn mb-1 btn-flickr"><i class="align-middle fab my-1 fa-flickr"></i></button>
							<button class="btn mb-1 btn-bitbucket"><i class="align-middle fab my-1 fa-bitbucket"></i></button> -->
            </div>
            <div style="float:right">
              <?php
              $tblur = 'tbl_reminder';
              $where = array(
                'status' => 0,
                'std_id' => $this->uri->segment(3),
              );
              $nr = $this->mm->getCount($where, $tblur);
              ?>
              <a class="nav-icon dropdown-toggle ml-2" href="#" id="alertsDropdown" data-toggle="dropdown">
                <div class="position-relative">
                  <i class="align-middle" data-feather="bell"></i>
                  <span class="indicator"><?php echo $nr; ?></span>
                </div>
              </a>
              <?php if ($nr > 0) { ?>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right py-0" aria-labelledby="alertsDropdown">
                  <?php
                  $today = date('Y-m-d');
                  $tbl = 'tbl_reminder';
                  $where = array(
                    'status' => 0,
                    'std_id' => $this->uri->segment(3),
                  );
                  $remindert = $this->mm->getAllData7($where, $tbl);
                  foreach ($remindert as $row) {
                  ?>
                    <div class="list-group">
                      <a href="javascript:void()" class="list-group-item">
                        <div class="row no-gutters align-items-center">
                          <div class="col-2">
                            <i class="text-danger" data-feather="alert-circle"></i>
                          </div>
                          <div class="col-8">
                            <div class="text-dark"><?php echo ucwords($row->comment); ?></div>
                            <div class="text-muted small mt-1">
                              <?php if ($row->followup == $today) {
                                echo "Today";
                              } elseif ($row->followup < $today) {
                                echo $row->followup . " (Expired)";
                              } elseif ($row->followup > $today) {
                                echo $row->followup;
                              } ?>
                            </div>
                          </div>
                          <div class="col-2">
                            <span onclick="window.location.href = '<?php echo base_url('Admin/DeleteReminder/' . $row->id . '/' . $this->uri->segment(2) . '/' . $this->uri->segment(3)) ?>';"><i class="text-danger" data-feather="trash-2"></i></span>
                            <span onclick="window.location.href = '<?php echo base_url('Admin/ChangeStatus/' . $row->id . '/1/tbl_reminder/' . $this->uri->segment(2) . '/' . $this->uri->segment(3)) ?>';"><i class="text-danger" data-feather="check-circle"></i></span>
                          </div>
                        </div>
                      </a>
                    </div>
                  <?php } ?>
                  <div class="dropdown-menu-footer">
                    <a href="<?php echo base_url('Admin/Reminder/') ?>" class="text-muted">Show all reminder</a>
                  </div>
                </div>
              <?php } ?>
            </div>
          </div>
          <div class="card-header" style="display:none;" id="moveBtnDiv">
            <div style="float:left">
              <a href="<?php echo base_url('Admin/MoveTo3/' . $this->uri->segment(3) . '/' . $student->id . '/new') ?>" data-toggle="tooltip" class="btn <?php echo $student->lead_type == 'new' ? 'btn-success' : 'btn-outline-warning'; ?>"> NEW</a>
              <a href="<?php echo base_url('Admin/MoveTo3/' . $this->uri->segment(3) . '/' . $student->id . '/ongoing') ?>" data-toggle="tooltip" class="btn <?php echo $student->lead_type == 'ongoing' ? 'btn-success' : 'btn-outline-warning'; ?>">
                ONGOING</a>
              <a href="<?php echo base_url('Admin/MoveTo3/' . $this->uri->segment(3) . '/' . $student->id . '/finished') ?>" data-toggle="tooltip" class="btn <?php echo $student->lead_type == 'finished' ? 'btn-success' : 'btn-outline-warning'; ?>">
                FINISHED</a>
              <?php
              $tbl = 'tbl_leadtype';
              $wlt = array('userid' => 'admin',);
              $leadtype = $this->mm->getAllData7($wlt, $tbl);
              foreach ($leadtype as $row) {
              ?>
                <a href="<?php echo base_url('Admin/MoveTo3/' . $this->uri->segment(3) . '/' . $student->id . '/' . $row->slug) ?>" data-toggle="tooltip" class="btn <?php echo $student->lead_type == $row->slug ? 'btn-success' : 'btn-outline-warning'; ?>">
                  <?php echo ucwords($row->title); ?></a>
              <?php } ?>
            </div>
          </div>
          <div class="card-body" style="display:none;">

          </div>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-4 col-xl-4 col-sm-12 order-3 order-lg-1">
        <div class="card ex3">
          <?php
          $wxl = array('lead_type' => $student->lead_type);
          $alexl = $this->mm->getAllData7($wxl, 'tbl_users');
          foreach ($alexl as $alexl) {
            $t = 'tbl_reminder';
            $wr = array('std_id' => $alexl->id, 'status' => '0');
            $setrem = $this->mm->getCount($wr, $t);
            $t2 = 'sent_mails';
            $wr2 = array('enq_id' => $alexl->id);
            $mailsent = $this->mm->getCount($wr2, $t2);
            $t3 = 'asigned_leads';
            $wr3 = array('std_id' => $alexl->id);
            $asnl = $this->mm->getCount($wr3, $t3);
            $asnl2 = $this->mm->getAllData3('std_id', $alexl->id, $t3);
            $clr_id = $asnl2->clr_id;
            $clr = $this->mm->getAllData3('id', $clr_id, 'users');
          ?>
            <div class="list-group" style="font-weight:bold;color:#fff!important">
              <a href="<?php echo base_url('Admin/Communication/' . $alexl->id); ?>" class="list-group-item" style="background-color:<?php echo $this->uri->segment(3) == $alexl->id ? '#ffff66' : ''; ?>;">
                <div class="row no-gutters align-items-center">
                  <div class="col-12">
                    <div class="text-dark"><?php echo ucwords($alexl->name); ?>
                      (<?php echo ucwords($alexl->intrested_course); ?>)</div>
                    <div class="text-dark">
                      <?php if ($alexl->called == 1) { ?>
                        <span title="Called" data-toggle="tooltip"><i style="color:green;" class="align-middle" data-feather="phone-outgoing"></i></span>
                      <?php } ?>
                      <?php if ($alexl->wapp == 1) { ?>
                        <span title="Whatsapp" data-toggle="tooltip"><i style="color:green;" class="align-middle fab fa-fw fa-whatsapp"></i></span>
                      <?php } ?>
                      <?php if ($setrem > 0) { ?>
                        <span title="On Reminder" data-toggle="tooltip"><i style="color:green;" class="align-middle" data-feather="bell"></i></span>
                      <?php } ?>
                      <?php if ($mailsent > 0) { ?>
                        <span title="Mail Sent" data-toggle="tooltip"><i style="color:green;" class="align-middle" data-feather="mail"></i></span>
                      <?php } ?>
                      <?php if ($asnl > 0) { ?>
                        <span title="Asigned to <?= $clr->name; ?> (<?= $clr->loginid; ?>)" data-toggle="tooltip"><i style="color:green;" class="align-middle" data-feather="user-plus"></i></span>
                      <?php } ?>
                    </div>
                  </div>
                </div>
              </a>
            </div>
          <?php } ?>
        </div>
      </div>
      <div class="col-lg-8 col-xl-8 col-sm-12 order-3 order-lg-1">
        <div class="card">
          <div class="card-header">
            <div>
              <a data-toggle="tooltip" onclick="showDtl()" href="javascript:void()" class="btn btn-outline-faraz btn-sm" title="View Details" id="info"><i class="align-middle" data-feather="user"></i> Info</a>
              <a data-toggle="tooltip" onclick="showDoc()" href="javascript:void()" class="btn btn-outline-faraz btn-sm" title="View Documents" id="doc"><i class="align-middle" data-feather="file"></i> Docs</a>
              <a data-toggle="tooltip" onclick="showCmn()" href="javascript:void()" class="btn btn-outline-faraz btn-sm" title="View Comments" id="cmnt"><i class="align-middle" data-feather="edit-2"></i> Comments</a>
              <a data-toggle="tooltip" onclick="showCht()" href="javascript:void()" class="btn btn-outline-faraz btn-sm" title="View Conversation" id="chat"><i class="align-middle" data-feather="message-circle"></i> View Sent
                Mail</a>
              <a data-toggle="tooltip" onclick="showSml()" href="javascript:void()" class="btn btn-outline-faraz btn-sm" title="Send Mail" id="sml"><i class="align-middle" data-feather="mail"></i> Send Mail</a>

              <a style="float:right;display:none;" data-toggle="tooltip" onclick="showAllDiv()" href="javascript:void()" class="btn btn-outline-warning btn-sm" title="View All" id="valld"><i class="align-middle" data-feather="eye"></i></a>
            </div>
          </div>
        </div>
        <div class="card" id="infoDiv">
          <div class="card-header">
            <a style="float:right;" data-toggle="tooltip" onclick="showEditForm()" href="javascript:void()" class="btn btn-outline-faraz btn-sm" title="Edit Details"><i class="align-middle" data-feather="edit-3"></i></a>
          </div>
          <div class="card-body h-100">
            <span style="float:left">
              <img src="<?php echo $student->imgpath; ?>" alt="<?php echo $student->name; ?>" class="img-fluid rounded-circle mb-2" width="128" height="128" />
            </span>
            <div>
              <h4 style="text-align:center!important">
                <center><?php echo ucwords($student->intrested_course); ?></center>
              </h4>
            </div>
            <hr />
            <table class="table" id="dtlF">
              <tbody>
                <tr>
                  <td>Name</td>
                  <td><?php echo ucwords($student->name); ?></td>

                  <td>Father</td>
                  <td><?php echo ucwords($student->father); ?></td>
                </tr>
                <tr>
                  <td>Mother</td>
                  <td><?php echo ucwords($student->mother); ?></td>

                  <td>Email</td>
                  <td>
                    <?php echo $student->email; ?><br>
                    <?php echo $student->email2; ?><br>
                    <?php echo $student->email3; ?>
                  </td>
                </tr>
                <tr>
                  <td>Phone</td>
                  <td>
                    <?php echo ucwords($student->mobile); ?><br>
                    <?php echo ucwords($student->mobile2); ?><br>
                    <?php echo ucwords($student->mobile3); ?>
                  </td>

                  <td>City</td>
                  <td><?php echo ucwords($student->city); ?></td>
                </tr>
                <tr>
                  <td>State</td>
                  <td><?php echo ucwords($student->state); ?></td>

                  <td>Country</td>
                  <td><?php echo ucwords($student->country); ?></td>
                </tr>
                <tr>
                  <td>Pincode</td>
                  <td><?php echo ucwords($student->pincode); ?></td>

                  <td>Source</td>
                  <td><?php echo $student->event; ?></td>
                </tr>

              </tbody>
            </table>
            <table class="table" id="edtF" style="display:none;">
              <tbody>
                <tr>
                  <td>Name</td>
                  <td><input type="text" id="e_name" value="<?php echo ucwords($student->name); ?>"></td>

                  <td>Father</td>
                  <td><input type="text" id="e_father" value="<?php echo ucwords($student->father); ?>"></td>
                </tr>
                <tr>
                  <td>Mother</td>
                  <td><input type="text" id="e_mother" value="<?php echo ucwords($student->mother); ?>"></td>

                  <td>Email</td>
                  <td>
                    <input type="text" id="e_email" value="<?php echo ucwords($student->email); ?>"><br>
                    <input type="text" id="e_email2" value="<?php echo ucwords($student->email2); ?>"><br>
                    <input type="text" id="e_email3" value="<?php echo ucwords($student->email3); ?>">
                  </td>
                </tr>
                <tr>
                  <td>Phone</td>
                  <td>
                    <input type="text" id="e_mobile" value="<?php echo ucwords($student->mobile); ?>"><br>
                    <input type="text" id="e_mobile2" value="<?php echo ucwords($student->mobile2); ?>"><br>
                    <input type="text" id="e_mobile3" value="<?php echo ucwords($student->mobile3); ?>">
                  </td>

                  <td>City</td>
                  <td><input type="text" id="e_city" value="<?php echo ucwords($student->city); ?>"></td>
                </tr>
                <tr>
                  <td>State</td>
                  <td><input type="text" id="e_state" value="<?php echo ucwords($student->state); ?>"></td>

                  <td>Country</td>
                  <td><select class="form-control mb-2 mr-sm-2 select2" data-toggle="select2" id="e_country" required>
                      <?php if ($this->uri->segment(3) == 'update') { ?>
                        <option value="<?php echo $rec->country; ?>"><?php echo $rec->country; ?></option>
                      <?php } else { ?>
                        <option value="">Select Country..</option>
                      <?php } ?>
                      <?php
                      $oc = 'name';
                      $ov = 'ASC';
                      $tbl = 'tbl_country';
                      $groupby = 'name';
                      $country = $this->mm->getDataByGroup3($oc, $ov, $tbl, $groupby);
                      foreach ($country as $rc) {
                      ?>
                        <option value="<?php echo $rc->iso; ?>" <?php if ($student->country == $rc->name || $student->country == $rc->iso || $student->country == $rc->iso3) {
                                                                  echo "Selected";
                                                                } ?>><?php echo $rc->name; ?></option>
                      <?php } ?>
                    </select></td>
                </tr>
                <tr>
                  <td>Source</td>
                  <td><input type="text" id="e_event" value="<?php echo ucwords($student->event); ?>"></td>
                  <td>Course</td>
                  <td><input type="text" id="e_course" value="<?php echo ucwords($student->intrested_course); ?>"></td>
                </tr>
                <tr>
                  <td colspan="2" align="right"><a href="javascript:void()" onclick="updateDtl()" data-toggle="tooltip" class="btn btn-outline-success btn-sm" title="Submit"><i class="align-middle" data-feather="check"></i> Update</a></td>
                </tr>

              </tbody>
            </table>
          </div>
        </div>
        <div class="card mb-3" id="docDiv">
          <div class="card-header">
            <h3 class="card-title mb-1">Document
              <div style="float:right">
                <button onclick="showForm();" data-toggle="tooltip" class="btn btn-outline-success btn-sm updbtn" title="Upload Document"><i class="align-middle" data-feather="upload"></i> Upload Dcument</button>
                <button onclick="showForm4();" data-toggle="tooltip" class="btn btn-outline-warning btn-sm updphotobtn" title="Update Photo"><i class="align-middle" data-feather="upload"></i> Update Photo</button>
                <button style="display: none;" onclick="showTbl();" data-toggle="tooltip" class="btn btn-outline-info btn-sm xBtn" title="Cancel"><i class="align-middle" data-feather="x"></i></button>
              </div>
            </h3>
          </div>
          <div class="card-body text-center">
            <div class="row tblDiv" style="display:block;">
              <div class="col-12 col-lg-12 col-xl-12 col-sm-12 order-2 order-lg-1 mb-0">
                <div class="row">
                  <div class="col-12 col-lg-12 col-xl-12 order-2 order-lg-1">
                    <table class="table">
                      <tbody>
                        <?php if ($student->imgpath != '') { ?>
                          <tr>
                            <td>
                              Photo
                            </td>
                            <td>
                              <a href="<?php echo $student->imgpath; ?>" target="_blank">view</a> | <a href="<?php echo $student->imgpath; ?>" download>download</a>
                            </td>
                            <td></td>
                          </tr>
                        <?php } ?>
                        <?php
                        $whered = array(
                          'std_id' => $student->id
                        );
                        $tbld = 'tbl_studentdocument';
                        $stdDoc = $this->mm->getAllData7($whered, $tbld);
                        foreach ($stdDoc as $row) {
                        ?>
                          <tr>
                            <td>
                              <?php echo $row->doc_name; ?>
                            </td>
                            <td>
                              <a href="<?php echo $row->imgpath; ?>" target="_blank">view</a> | <a href="<?php echo $row->imgpath; ?>" download>download</a>
                            </td>
                            <td>
                              <a href="<?php echo base_url('Admin/DeleteDocument/' . $row->id . '/' . $this->uri->segment(3) . '/' . $row->imgname); ?>" data-toggle="tooltip" class="btn btn-outline-success btn-sm plus" title="Upload Document"><i class="align-middle" data-feather="trash-2"></i></a>
                            </td>
                          </tr>
                        <?php } ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
            <div class="row formDiv" style="display:none;">
              <div class="col-12 col-lg-12 col-xl-12 col-sm-12 order-2 order-lg-1 mb-0">
                <div class="card-body csvDiv">
                  <form id="validation-form" action="<?php echo base_url('Admin/uploadDocument/' . $student->id) ?>" method="post" enctype="multipart/form-data">

                    <div class="row">
                      <div class="form-group col-md-6">
                        <label class="form-label sr-only" for="doc_name">doc_name</label>
                        <input type="text" class="form-control mb-2 mr-sm-2" id="doc_name" name="doc_name" placeholder="ENTER Document title">
                      </div>
                      <div class="form-group col-md-6">
                        <label class="form-label sr-only" for="files">Upload Image</label>
                        <input type="file" onChange="validate(this.value)" class="form-control mb-2 mr-sm-2 files" id="files" name="files" required>
                        <span id="imageFileError" style="color:#000;font-weight:700"></span><span id="imageFileError2" style="color:#000;font-weight:700"></span>
                      </div>

                      <div class="form-group col-md-4">

                        <button name="uploadDoc" type="submit" class="btn btn-primary mb-2"><i class="align-middle" data-feather="upload"></i> Upload</button>

                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
            <div class="row formDiv2" style="display:none;">
              <div class="col-12 col-lg-12 col-xl-12 col-sm-12 order-2 order-lg-1 mb-0">
                <div class="card-body csvDiv">
                  <form id="validation-form" action="<?php echo base_url('Admin/updatephoto/' . $student->id) ?>" method="post" enctype="multipart/form-data">

                    <div class="row">

                      <div class="form-group col-md-4">
                        <label class="form-label sr-only" for="files">Upload Image</label>
                        <input type="file" onChange="validate(this.value)" class="form-control mb-2 mr-sm-2 files" id="files" name="files" required>
                        <span id="imageFileError" style="color:#000;font-weight:700"></span><span id="imageFileError2" style="color:#000;font-weight:700"></span>
                      </div>

                      <div class="form-group col-md-4">

                        <button type="submit" class="btn btn-primary mb-2"><i class="align-middle" data-feather="upload"></i> Upload</button>

                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div id="cmntDiv">
          <?php
          $wcmnt = array('std_id' => $this->uri->segment(3));
          $oc = 'userid';
          $ov = 'admin';
          $gbycmnt = 'userid';
          $allCommenor = $this->mm->getDataByGroupOrder($wcmnt, $oc, $ov, 'lead_followups', $gbycmnt);
          foreach ($allCommenor as $allCommenor) {
            $usrid = $allCommenor->userid;
            if ($usrid != 'admin') {
              $cnsl = $this->mm->getDataById($usrid, 'users');
            }
          ?>
            <div class="card flex-fill w-100">
              <div class="card-header">
                <h5 class="card-title mb-0">Comments by <?php if ($usrid != 'admin') {
                                                          echo $cnsl->name . ' ( ' . $cnsl->loginid . ' ) ';
                                                        } else {
                                                          echo "Admin";
                                                        } ?></h5>
              </div>
              <div class="card-body">
                <ul class="timeline">
                  <?php
                  $wl = array(
                    'std_id' => $this->uri->segment(3),
                    'userid' => $allCommenor->userid
                  );
                  $tbl = 'lead_followups';
                  $sl = $this->mm->getAllData7($wl, $tbl);
                  foreach ($sl as $row) {
                  ?>
                    <li class="timeline-item">
                      <strong><?php echo date('d M , Y', strtotime($row->followup)); ?></strong>
                      <p><?php echo $row->comment; ?></p>
                    </li>
                  <?php } ?>
                </ul>
              </div>
            </div>
          <?php } ?>

        </div>
        <?php
        $col3 = 'enq_id';
        $val3 = $this->uri->segment(3);
        $whr7 = array(
          'enq_id' => $this->uri->segment(3),
          'sender' => 'admin'
        );
        $tbl3 = 'sent_mails';
        $chats = $this->mm->getAllData7($whr7, 'sent_mails');
        if ($chats > 0) {
        ?>
          <div class="card" id="chatDiv">
            <div class="card-body h-100">
              <?php
              foreach ($chats as $row) {
              ?>
                <div class="media">
                  <?php if ($row->sender == 'user') { ?>
                    <!-- <img src="<?php echo base_url('assets/admin/') ?>img/avatars/avatar-5.jpg" width="56" height="56" class="rounded-circle mr-3" alt="<?php echo $student->name; ?>" title="<?php echo $student->name; ?>" data-toggle="tooltip"> -->
                    <div class="rounded-circle mr-3" style="background-color:orange;width:50px;height:50px">
                      <h3 style="color:white;margin-top:11px" title="<?php echo $student->name; ?>" data-toggle="tooltip">
                        <center>
                          <?php
                          $words = explode(" ", $student->name);
                          $acronym = "";
                          foreach ($words as $w) {
                            $acronym .= $w[0];
                          }
                          echo $acronym;
                          ?>
                        </center>
                      </h3>
                    </div>
                  <?php } ?>
                  <div class="media-body mr-6">
                    <!-- <small class="float-right text-navy">5m ago</small> -->
                    <!-- <p class="mb-2"><strong>Kathy Davis</strong></p> -->
                    <div class="border p-2 mt-1 <?php if ($row->sender == 'admin') {
                                                  echo 'adminBox';
                                                } else {
                                                  echo 'userBox';
                                                } ?>" style="background-color:<?php if ($row->sender == 'user') {
                                                                                echo '#21437f';
                                                                              } ?>;">
                      <p class="text-muted adminMsg" style="color:white!important">
                        <?php echo $row->msg; ?>
                      </p>

                    </div>
                    <a onclick="deleteAjax('<?php echo $row->id; ?>')" style="float:right;" data-toggle="tooltip" title="Delete"><i class="align-middle" data-feather="trash-2"></i></a>
                    <small class="text-muted" title="Sent <?php echo date("M d, Y h:i A", strtotime($row->senddate)); ?>" data-toggle="tooltip">Sent <?php echo date("M d, Y h:i A", strtotime($row->senddate)); ?></small>
                    <small class="float-right text-navy" title="<?php if ($row->readdate == '0000-00-00 00:00:00') {
                                                                  echo '';
                                                                } else {
                                                                  echo 'Read ' . date("M d, Y h:i A", strtotime($row->readdate));
                                                                } ?>" data-toggle="tooltip"><?php if ($row->readdate == '0000-00-00 00:00:00') {
                                                                                              echo '';
                                                                                            } else {
                                                                                              echo 'Read ' . date("M d, Y h:i A", strtotime($row->readdate));
                                                                                            } ?></small>
                  </div>
                  <?php if ($row->sender == 'admin') { ?>
                    <img src="<?php echo base_url('assets/admin/') ?>img/icon/avatar.jpg" width="56" height="56" class="rounded-circle mr-6 adminImg" alt="Education Malaysia" title="Education Malaysia" data-toggle="tooltip">
                  <?php } ?>
                </div>
                <hr />
              <?php } ?>
            </div>
          </div>
        <?php } ?>
        <div class="card" id="cmpDiv">
          <form action="<?php echo base_url('Admin/SendReply/' . $this->uri->segment(3) . '/' . $this->uri->segment(4)); ?>" method="post">
            <input id="greetname" name="greetname" type="hidden" class="form-control" value="<?php echo ucwords($student->name); ?>">
            <input id="email" name="email" type="hidden" class="form-control" value="<?php echo ucwords($student->email); ?>">
            <input id="pmobile" name="pmobile" type="hidden" class="form-control" value="<?php echo $student->mobile; ?>">
            <input id="pleadtype" name="pleadtype" type="hidden" class="form-control" value="<?php echo $student->lead_type; ?>">
            <div class="card-body h-100">
              <div class="form-group col-md-12 col-sm-12">
                <label class="form-label sr-only" for="sg">Select Template</label>
                <select class="form-control mb-2 mr-sm-2 select2" data-toggle="select2" id="sg" name="sg">
                  <option value="">Select Template..</option>
                  <?php
                  $mailTemplate = $this->mm->getAllData('tbl_template');
                  foreach ($mailTemplate as $row) {
                  ?>
                    <option value="<?php echo $row->program; ?>"><?php echo $row->program; ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="form-group col-md-12 col-sm-12 grtDiv2" id="grtDiv2" style="display:block">
                <div class="input-group mb-1">
                  <input id="egreeting" name="egreeting" type="text" class="form-control" placeholder="Greeting" value="Dear">
                  <div class="input-group-append">
                    <span class="input-group-text egreetingName1" id="egreetingName1">
                      <!-- <?php $myvalue = $student->name;
                            $arr = explode(" ", trim($myvalue));
                            echo $arr[0]; ?> -->
                      <?php echo ucwords($student->name); ?>
                    </span>
                  </div>
                </div>
              </div>
              <!-- <div class="form-group col-md-12">
								<a style="display:none" onclick="par1f1();" role="button" title="Add Text Editor" data-toggle="tooltip" class="btn btn-outline-success btn-sm edtp1"><i class="align-middle" data-feather="edit-3"></i></a>
								<a onclick="par1f2();" role="button" title="Remove Text Editor" data-toggle="tooltip" class="btn btn-outline-danger btn-sm rmvp1"><i class="align-middle" data-feather="x"></i></a>
							</div> -->
              <div class="form-group col-md-12 col-sm-12">
                <label class="form-label sr-only" for="p">Paragraph</label>
                <div id="edttxrp1">
                  <textarea rows="8" class="form-control mb-2 mr-sm-2 p" id="p" name="p" placeholder="Enter Paragraph" required></textarea>
                </div>
                <div id="txrp1" style="display:none">
                  <!-- <textarea rows="8" class="form-control mb-2 mr-sm-2 p" id="" name="p" placeholder="Enter Paragraph"><?php echo $this->uri->segment(5) == 'update' ? $rec->p : ''; ?></textarea> -->
                </div>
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
              <!-- <input id="postsignature" name="postsignature" type="hidden" class="form-control" value="<?php echo $signData->signature; ?>"> -->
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

              <div class="form-group col-md-12 col-sm-12">
                <div class="input-group mb-1">
                  <input id="mailsubject" name="mailsubject" type="text" class="form-control" placeholder="Enter Subject" required>
                </div>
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
                <button style="float:left;" type="button" class="btn btn-outline-warning" data-toggle="modal" data-target="#sizedModalLg" onclick="CopyData()">
                  <i class="align-middle" data-feather="eye" data-toggle="tooltip" title="Preview"></i>&nbsp;Preview
                </button>
              </div>

              <div class="form-group col-md-12">
                <button type="submit" class="btn btn-primary mb-2" style="float:right;">
                  <i class="align-middle" data-feather="send"></i>&nbsp;Reply
                </button>
              </div>
            </div>
          </form>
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
<!-- END  modal -->
<!-- BEGIN  modal -->
<div class="modal fade" id="sizedModalMd" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Reminder</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body m-3">
        <div class="row">
          <div class="col-md-12">
            <div class="card">

              <div class="row">
                <div class="col-md-12">
                  <div class="card-body">
                    <form action="<?php echo base_url('Admin/AddReminder/' . $this->uri->segment(2) . '/' . $this->uri->segment(3)) ?>" method="post">
                      <input type="hidden" name="id" value="<?php echo $this->uri->segment(3); ?>">
                      <div class="row">

                        <div class="form-group col-md-12">
                          <label class="form-label sr-only" for="followup"></label>
                          <input name="followup" placeholder="Enter Date" class="form-control" type="date" id="followup">
                        </div>

                        <div class="form-group col-md-12 col-sm-12">
                          <label class="form-label sr-only" for="comment">Template </label>
                          <textarea rows="6" class="form-control mb-2 mr-sm-2" id="comment" name="comment" placeholder="Add Comment"></textarea>
                        </div>

                        <div class="form-group col-md-4">

                          <button type="submit" class="btn btn-primary mb-2">Save</button>

                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div>

            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
<!-- END  modal -->
<!-- BEGIN  modal -->
<div class="modal fade" id="commentModel" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Comment</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body m-3">
        <div class="row">
          <div class="col-md-12">
            <div class="card">

              <div class="row">
                <div class="col-md-12">
                  <div class="card-body">
                    <form action="<?php echo base_url('Admin/AddComment/' . $this->uri->segment(2) . '/' . $this->uri->segment(3)) ?>" method="post">
                      <input type="hidden" name="id" value="<?php echo $this->uri->segment(3); ?>">
                      <div class="row">

                        <div class="form-group col-md-12">
                          <label class="form-label sr-only" for="followup"></label>
                          <input name="followup" placeholder="Enter Date" class="form-control" type="date" id="followup">
                        </div>

                        <div class="form-group col-md-12 col-sm-12">
                          <label class="form-label sr-only" for="comment">comment </label>
                          <textarea rows="6" class="form-control mb-2 mr-sm-2" id="comment" name="comment" placeholder="Add Comment"></textarea>
                        </div>

                        <div class="form-group col-md-4">

                          <button type="submit" class="btn btn-primary mb-2">Save</button>

                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- END  modal -->
<!-- BEGIN  modal -->
<script>
  function updateDtl() {
    var id = <?php echo $student->id; ?>;
    var name = $('#e_name').val();
    var father = $('#e_father').val();
    var mother = $('#e_mother').val();
    var email = $('#e_email').val();
    var email2 = $('#e_email2').val();
    var email3 = $('#e_email3').val();
    var mobile = $('#e_mobile').val();
    var mobile2 = $('#e_mobile2').val();
    var mobile3 = $('#e_mobile3').val();
    var city = $('#e_city').val();
    var state = $('#e_state').val();
    var country = $('#e_country').val();
    var event = $('#e_event').val();
    var course = $('#e_course').val();
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Admin/updateDtl",
        method: "POST",
        data: {
          id: id,
          name: name,
          father: father,
          mother: mother,
          email: email,
          email2: email2,
          email3: email3,
          mobile: mobile,
          mobile2: mobile2,
          mobile3: mobile3,
          city: city,
          state: state,
          country: country,
          event: event,
          course: course
        },
        success: function(data) {
          location.reload(true);
        }
      });
    }
  }

  function deleteAjax(id) {
    //alert($id);
    // Confirm alert
    //var deleteConfirm = confirm("Are you sure?");
    //if (deleteConfirm == true) {
    //var id = id;
    var tbl = 'sent_mails';
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Admin/DeleteAjax",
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

      // Confirm alert
      //var deleteConfirm = confirm("Are you sure?");
      //if (deleteConfirm == true) {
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
      // Array length
      //var length = users_arr.length;

      // if(length > 0){
      // 	alert(users_arr);
      // 	$('#showImgPath').text(users_arr);
      //    // AJAX request
      //    // $.ajax({
      //    //    url: '<?= base_url() ?>/Admin/Attach',
      //    //    type: 'post',
      //    //    data: {user_ids: users_arr},
      //    //    success: function(response){

      //    //       // Remove <tr>
      //    //       $(".checkbox:checked").each(function(){
      //    //           var userid = $(this).val();
      //    //       			$('#showImgPath').text(alluserid);
      //    //       });
      //    //    }
      //    // });
      // }
      //} 

    });

    // $('.checkbox').on('click',function(){
    //     if($('.checkbox:checked').length > 0){
    //         $('#submitBtn').show();
    //     }else{
    //         $('#submitBtn').hide();
    //     }
    // });

    // $('#check_all').on('click',function(){
    //     if($('.checkbox:checked').length > 0){
    //         $('#submitBtn').show();
    //     }else{
    //         $('#submitBtn').hide();
    //     }
    // });

  });

  function showDtl() {
    $('#infoDiv').show();
    $('#docDiv').hide();
    $('#cmntDiv').hide();
    $('#chatDiv').hide();
    $('#cmpDiv').hide();
    $('#valld').show();
  }

  function showDoc() {
    $('#infoDiv').hide();
    $('#docDiv').show();
    $('#cmntDiv').hide();
    $('#chatDiv').hide();
    $('#cmpDiv').hide();
    $('#valld').show();
  }

  function showCmn() {
    $('#infoDiv').hide();
    $('#docDiv').hide();
    $('#cmntDiv').show();
    $('#chatDiv').hide();
    $('#cmpDiv').hide();
    $('#valld').show();
  }

  function showCht() {
    $('#infoDiv').hide();
    $('#docDiv').hide();
    $('#cmntDiv').hide();
    $('#chatDiv').show();
    $('#cmpDiv').hide();
    $('#valld').show();
  }

  function showSml() {
    $('#infoDiv').hide();
    $('#docDiv').hide();
    $('#cmntDiv').hide();
    $('#chatDiv').hide();
    $('#cmpDiv').show();
    $('#valld').show();
  }

  function showAllDiv() {
    $('#infoDiv').show();
    $('#docDiv').show();
    $('#cmntDiv').show();
    $('#chatDiv').show();
    $('#cmpDiv').show();
    $('#valld').hide();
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

  function showForm2() {
    $('.tblDiv').hide();
    $('.formDiv').show();
    $('#doc_name').val('12th');
  }

  function showForm3() {
    $('.tblDiv').hide();
    $('.formDiv').show();
    $('#doc_name').val('passport');
  }

  function showForm4() {
    $('.tblDiv').hide();
    $('.formDiv2').show();
    $('.formDiv').hide();
    $('.updphotobtn').hide();
    $('.updbtn').show();
    $('.xBtn').show();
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
<script>
  function validate(file) {
    var ext = file.split(".");
    ext = ext[ext.length - 1].toLowerCase();
    var arrayExtensions = ["jpg", "jpeg", "png", "pdf"];
    if (arrayExtensions.lastIndexOf(ext) == -1) {
      //alert("Wrong extension type.");
      $("#imageFileError2").html(
        "<p style='color:#FF0000'>Wrong extension type. Only jpg , jpeg , pdf and png allowed.</p>");
      $(".files").val("");
    } else {
      $("#imageFileError2").html("");
    }
  }
  $(document).ready(function() {
    $("#files").change(function() {
      $("#imageFileError").html("");
      $(".files").css("border-color", "#F0F0F0");
      var file_size = $('#files')[0].files[0].size;
      if (file_size > 800800) {
        $("#imageFileError").html("<p style='color:#FF0000'>File should be maximum of 800kb.</p>");
        $(".files").css("border-color", "#FF0000");
        $(".files").val("");
        return false;
      }
      return true;
    });
  });
</script>
<script>
  function par1f1() {
    $('.edtp1').hide();
    $('.rmvp1').show();
    $('#edttxrp1').show();
    $('#txrp1').hide();
  }

  function par1f2() {
    $('.rmvp1').hide();
    $('.edtp1').show();
    $('#txrp1').show();
    $('#txrp1').html(
      '<textarea rows="8" class="form-control mb-2 mr-sm-2 p" id="" name="p" placeholder="Enter Paragraph" required><?php echo $this->uri->segment(5) == 'update' ? $rec->p : ''; ?></textarea>'
    );
    $('#edttxrp1').hide();
  }
</script>
<script>
  // Replace the <textarea> with a CKEditor
  CKEDITOR.replace('p');
</script>
<script>
  $(document).ready(function() {
    $('#sg').change(function() {
      var sgid = $('#sg').val();
      if (sgid != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Admin/fetch_template",
          method: "POST",
          data: {
            sgid: sgid
          },
          success: function(data) {
            //alert(data);
            $('#edttxrp1').html(data);
          }
        });
      } else {
        $('#edttxrp1').html(
          '<textarea rows="8" class="form-control mb-2 mr-sm-2 p" id="p" name="p" placeholder="Enter Paragraph" required></textarea>'
        );
        CKEDITOR.replace("p");
      }
    });
  });
</script>
<script>
  $(document).ready(function() {
    $('#sg').change(function() {
      var sgid = $('#sg').val();
      if (sgid != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Admin/fetch_template2",
          method: "POST",
          data: {
            sgid: sgid
          },
          success: function(data) {
            //alert(data);
            $('#grtDiv2').show();
            //$('#grtDiv').html(data);
            if (data == 'first_name') {
              $('#egreetingName1').html('<?php $myvalue = $student->name;
                                          $arr = explode(" ", trim($myvalue));
                                          echo $arr[0]; ?>');
              $("#greetname").val('<?php $myvalue = $student->name;
                                    $arr = explode(" ", trim($myvalue));
                                    echo $arr[0]; ?>');
              //$('#egreetingName2').hide();
            } else if (data == 'full_name') {
              $('#egreetingName1').html('<?php echo $student->name; ?>');
              $("#greetname").val('<?php echo $student->name; ?>');
              //$('#egreetingName1').hide();
            }
          }
        });
      } else {
        //$('#grtDiv2').hide();
      }
    });
  });
</script>
<script>
  $(document).ready(function() {
    $('#sg').change(function() {
      var sgid = $('#sg').val();
      if (sgid != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Admin/fetch_template3",
          method: "POST",
          data: {
            sgid: sgid
          },
          success: function(data) {
            //alert(data);
            //$('#grtDiv').show();
            $('#signVDiv').show();
            $('#signVDiv').html(data);
            $('#PreviewBtn').show();
            $('#postsignature').val(data);
          }
        });
      } else {
        //$('#signVDiv').hide();
        //$('#PreviewBtn').hide();
      }
    });
  });
</script>