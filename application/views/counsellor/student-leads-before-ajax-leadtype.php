<?php
$baccess = $this->mm->getAsignBranchesByUser($this->session->userdata('userid'));
//printArray($baccess);
?>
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
        <div style="float:right;" class="mb-3">
          <a href="<?php echo base_url('counsellor/add-leads'); ?>" data-toggle="tooltip" class="btn btn-success btn-sm" title="Add Leads"><i class="align-middle" data-feather="plus"></i> Add Leads</a>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <?php $this->load->view('counsellor/student-lead-filter'); ?>
        <div class="card">
          <div class="card-header">
            <div style="float:left;" class="mb-3">
              <?php
              foreach ($leadtype as $row) {
                if (isset($_GET['search'])) {
                  $key = $_GET['search'];
                  $numoflead = $this->mm->CountStaffLeadsBySearch($c_department_id, $key, $data['staff_id']);
                } else {
                  if (isset($_SESSION['ls'])) {
                    if (isset($_SESSION['ls']['start_date'])) {
                      $wd['created_on >='] = $_SESSION['ls']['start_date'];
                    }
                    if (isset($_SESSION['ls']['end_date'])) {
                      $wd['created_on <'] = date('Y-m-d', strtotime($_SESSION['ls']['end_date'] . '+1 day'));
                    }
                    if (isset($_SESSION['ls']['intr_result'])) {
                      $wd['intr_result >='] = $_SESSION['ls']['intr_result'];
                    }


                    $sarr4 = $_SESSION['ls'];
                    unset($sarr4['start_date']);
                    unset($sarr4['end_date']);
                    unset($sarr4['asigned']);
                    unset($sarr4['intr_result']);
                    if (!empty($sarr4)) {
                      foreach ($sarr4 as $key => $value) {
                        $wd[$key] = $value;
                      }
                    }
                  }
                  $wd['lead_type'] = $row->slug;
                  $numoflead = $this->mm->CountStaffLeadsByCondition($wd, $staff_id);
                }

                if ($clt == $row->slug) {
                  $cls = 'btn-success';
                } else if ($numoflead == 0) {
                  $cls = 'btn-outline-nazia';
                } else {
                  $cls = 'btn-outline-warning';
                }

              ?>
                <a href="<?php echo base_url('staff/leads/' . $c_department_id . '/' . $row->slug); ?>" data-toggle="tooltip" class="btn btn-sm <?php echo $cls; ?> "> <?php echo ucwords($row->title); ?>
                  (<?php echo $numoflead; ?>)</a>
              <?php } ?>
            </div>

            <div style="float:left;margin-right: 1rem!important;" class="mb-3 testingLTList">
            </div>
          </div>
          <?php if ($clt || isset($_GET['search'])) { ?>
            <div class="card-header">
              <label>
                Select All
                <input type="checkbox" name="check_all" id="check_all" value="" class="check-all-chkbox" />
              </label>
              <label>
                Show
                <select name="limit_per_page" id="limit_per_page" class="">
                  <option value="10" <?php echo $limit_per_page == '10' ? 'selected' : ''; ?>>10</option>
                  <option value="25" <?php echo $limit_per_page == '25' ? 'selected' : ''; ?>>25</option>
                  <option value="50" <?php echo $limit_per_page == '50' ? 'selected' : ''; ?>>50</option>
                  <option value="100" <?php echo $limit_per_page == '100' ? 'selected' : ''; ?>>100</option>
                </select>
                entries
              </label>
              <select name="lead_oc" id="lead_oc">
                <option value="id" <?php echo $lead_oc == 'id' ? 'selected' : ''; ?>>Date</option>
                <option value="name" <?php echo $lead_oc == 'name' ? 'selected' : ''; ?>>Name</option>
                <option value="mobile" <?php echo $lead_oc == 'mobile' ? 'selected' : ''; ?>>mobile</option>
                <option value="email" <?php echo $lead_oc == 'email' ? 'selected' : ''; ?>>email</option>
              </select>
              <select name="lead_ov" id="lead_ov">
                <option value="ASC" <?php echo $lead_ov == 'ASC' ? 'selected' : ''; ?>>ASC</option>
                <option value="DESC" <?php echo $lead_ov == 'DESC' ? 'selected' : ''; ?>>DESC</option>
              </select>
            </div>
            <form name="actionForm" action="<?php echo base_url('Common/SendEmail/' . $clt . '/' . $this->uri->segment(1)); ?>" method="post" enctype="multipart/form-data">
              <div class="card-body">
                <?php
                $requiredFieldArr = ['name', 'email', 'mobile', 'father', 'mother', 'city', 'state', 'nationality', 'parent_occupation', 'dob', 'gender', 'religion', 'student_type', 'neet_passing_year', 'neet_result', 'neet_qualified', '	approximate_budget'];
                $requiredFieldArrCount = count($requiredFieldArr);
                foreach ($rows as $row) {
                  $pcs = 0;
                  foreach ($requiredFieldArr as $rfa) {
                    if ($row->rfa != null || $row->$rfa != '') {
                      $pcs += 1;
                    }
                  }
                  $pcsr = ($pcs * 100) / $requiredFieldArrCount;
                  $setrem = $this->mm->getCount(['std_id' => $row->id, 'userid' => $staff_id, 'status' => '0'], 'tbl_reminder');
                  $mailsent = $this->mm->getCount(['std_id' => $row->id], 'student_mail_histories');
                  $docd = $this->mm->getCount(['std_id' => $row->id], 'student_documents');
                  $cntry = $this->mm->getAllData9(array('iso3' => $row->website), 'countries');
                  $lfs = $this->mm->getDataById($row->lead_follow_status, 'lead_followup_statuses');
                ?>
                  <div class="row row-box" id="row<?php echo $row->id; ?>">
                    <div class="col-md-12 col-sm-12">
                      <div class="row button-row">
                        <div class="col-md-12 col-sm-12">
                          <?php echo $i;
                          $i++; ?>. <input type="checkbox" name="selected_id[]" class="checkbox check-chkbox" value="<?php echo $row->id; ?>" />

                          <?php if ($row->called == 1) { ?>
                            <span class="permCalled" title="Called" data-toggle="tooltip"><i style="color:green;" class="align-middle" data-feather="phone-outgoing"></i></span>
                          <?php } ?>

                          <span style="display:none;" class="tempCalled" title="Called" data-toggle="tooltip"><i style="color:green;" class="align-middle" data-feather="phone-outgoing"></i></span>

                          <?php if ($row->wapp == 1) { ?>
                            <a class="permWapp" href="https://api.whatsapp.com/send?phone=<?php echo $row->mobile; ?>" target="_blank"><span title="Whatsapp" data-toggle="tooltip"><i style="color:green;" class="align-middle fab fa-fw fa-whatsapp"></i></span></a>
                          <?php } ?>

                          <a style="display:none;" class="tempWapp" href="https://api.whatsapp.com/send?phone=<?php echo $row->mobile; ?>" target="_blank"><span title="Whatsapp" data-toggle="tooltip"><i style="color:green;" class="align-middle fab fa-fw fa-whatsapp"></i></span></a>

                          <?php if ($setrem > 0) { ?>
                            <span title="On Reminder" data-toggle="tooltip"><i style="color:green;" class="align-middle" data-feather="bell"></i></span>
                          <?php } ?>

                          <?php if ($mailsent > 0) { ?>
                            <span title="Mail Sent" data-toggle="tooltip"><i style="color:green;" class="align-middle" data-feather="mail"></i></span>
                          <?php } ?>

                          <?php if ($docd > 0) { ?>
                            <span title="<?php echo $docd; ?> documents uploaded" data-toggle="tooltip"><i style="color:#ff801f;" class="align-middle" data-feather="check-circle"></i></span>
                          <?php } ?>

                          <?php
                          $wr3 = ['std_id' => $row->id];
                          $ord = ['id' => 'ASC'];
                          $asnl = $this->mm->getDataByGroup2($wr3, $ord, 'asigned_leads', 'clr_id');
                          if ($asnl != false) {
                            $atc = count($asnl);
                            $nameofc = '';
                            foreach ($asnl as $altc) {
                              $cid = $altc->clr_id;
                              $clr = $this->mm->getAllData3('id', $cid, 'users');
                              $nameofc .= $clr->name;
                              if ($atc > 1) {
                                $nameofc .= ' , ';
                              }
                            }
                          ?>
                            <span class="badge badge-info" title="<?php echo $nameofc; ?>" data-toggle="tooltip"><?php echo $atc; ?></span>
                          <?php } ?>

                          <?php
                          if ($pcsr <= 50) {
                            $perc = 'danger';
                          } else if ($pcsr > 50 && $pcsr <= 70) {
                            $perc = 'warning';
                          } else if ($pcsr > 80) {
                            $perc = 'success';
                          }
                          ?>
                          <span class="badge badge-<?php echo $perc; ?>" data-toggle="tooltip" title="<?php echo (int)$pcsr; ?>% profile complete"><?php echo (int)$pcsr; ?>%</span>


                          <a target="_blank" href="<?php echo base_url('Counsellor/student/' . $row->id); ?>" data-toggle="tooltip" class="btn btn-outline-nazia btn-sm " title="Go to profile"><i class="align-middle" data-feather="user"></i></a>

                          <a href="javascript:void()" onclick="editInfoModelFunc('<?php echo $row->id; ?>')" data-toggle="modal" data-target="#updateInfoModel" class="btn btn-outline-umair btn-sm " title="Edit"><i class="align-middle" data-feather="edit"></i></a>

                          <a class="btn btn-outline-warning btn-sm" href="https://api.whatsapp.com/send?phone=<?php echo $row->mobile; ?>&text=Hello" target="_blank">
                            <span title="Whatsapp" data-toggle="tooltip"><i style="color:green;" class="align-middle fab fa-fw fa-whatsapp"></i></span>
                          </a>


                          <a class="btn btn-outline-warning btn-sm" href="tel:<?php echo $row->mobile; ?>" target="_blank">
                            <span title="make a call`" data-toggle="tooltip"><i class="fa fa-phone" aria-hidden="true"></i></span>
                          </a>
                          <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-faraz btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                              <i class="align-middle" data-feather="more-horizontal"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-left">
                              <a onclick="moveModelFunc('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-target="#moveToModel" class="dropdown-item"><i class="align-middle" data-feather="move"></i> Move to</a>
                              <?php if ($row->called == 0) { ?>
                                <a class="dropdown-item markCallSingle" onclick="ajaxMarkAsCall('<?php echo $row->id; ?>','called','1')" href="javascript:void()"><i class="align-middle" data-feather="phone-off"></i>&nbsp;Mark as called</a>
                              <?php } else if ($row->called == 1) { ?>
                                <a class="dropdown-item markNotCallSingle" onclick="ajaxMarkAsCall('<?php echo $row->id; ?>','called','0')" href="javascript:void()"><i class="align-middle" data-feather="phone-outgoing"></i>&nbsp;Unmark from called</a>
                              <?php } ?>
                              <a style="display:none;" class="dropdown-item markCallSingleTemp" onclick="ajaxMarkAsCall('<?php echo $row->id; ?>','called','1')" href="javascript:void()"><i class="align-middle" data-feather="phone-off"></i>&nbsp;Mark as called</a>
                              <a style="display:none;" class="dropdown-item markNotCallSingleTemp" onclick="ajaxMarkAsCall('<?php echo $row->id; ?>','called','0')" href="javascript:void()"><i class="align-middle" data-feather="phone-outgoing"></i>&nbsp;Unmark from called</a>

                              <?php if ($row->wapp == 0) { ?>
                                <a class="dropdown-item markWappSingle" onclick="ajaxMarkAsCall('<?php echo $row->id; ?>','wapp','1')" href="javascript:void()"><i class="align-middle fab fa-fw fa-whatsapp"></i>&nbsp;Mark as Whatsapp</a>
                              <?php } else if ($row->wapp == 1) { ?>
                                <a class="dropdown-item markNotWappSingle" onclick="ajaxMarkAsCall('<?php echo $row->id; ?>','wapp','0')" href="javascript:void()"><i class="align-middle fab fa-fw fa-whatsapp-square"></i>&nbsp;Unmark from Whatsapp</a>
                              <?php } ?>
                              <a style="display:none;" class="dropdown-item markWappSingleTemp" onclick="ajaxMarkAsCall('<?php echo $row->id; ?>','wapp','1')" href="javascript:void()"><i class="align-middle fab fa-fw fa-whatsapp"></i>&nbsp;Mark as Whatsapp</a>
                              <a style="display:none;" class="dropdown-item markNotWappSingleTemp" onclick="ajaxMarkAsCall('<?php echo $row->id; ?>','wapp','0')" href="javascript:void()"><i class="align-middle fab fa-fw fa-whatsapp-square"></i>&nbsp;Unmark from Whatsapp</a>

                              <div class="dropdown-divider"></div>
                              <span>
                                &nbsp;
                                &nbsp;
                                <span data-toggle="tooltip" title="Add Reminder">
                                  <a onclick="reminderModelFunc('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-target="#sizedModalMd" class="dropdown-ite btn btn-sm btn-outline-nazia" title="Add Reminder"><i class="align-middle" data-feather="bell"></i></a>
                                </span>&nbsp;
                                <span data-toggle="tooltip" title="Add Comment" class="hidden-btn">
                                  <a onclick="commentModelFunc('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-target="#commentModel" class="dropdown-ite btn btn-sm btn-outline-nazia" title="Add Comment"><i class="align-middle" data-feather="message-circle"></i></a>
                                </span>&nbsp;
                                <span data-toggle="tooltip" title="Add Follow-up" class="hidden-btn">
                                  <a onclick="followupModelFunc('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-target="#followUpModel" class="dropdown-ite btn btn-sm btn-outline-nazia" title="Add Folow-up"><i class="align-middle" data-feather="trending-up"></i></a>
                                </span>&nbsp;
                                <span data-toggle="tooltip" title="Add Flag">
                                  <a onclick="flagModelFunc('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-toggle="modal" data-target="#flagModel" class="dropdown-ite btn btn-sm btn-outline-nazia"><i class="align-middle" data-feather="flag"></i></a>
                                </span>
                              </span>
                            </div>
                          </div>
                          &nbsp;
                          <span id="cas<?php echo $row->id; ?>" class="btn btn-outline-danger btn-sm <?php echo $row->call_answered_status == 1 ? '' : 'hide-this'; ?>" title="Call Not Answered" data-toggle="tooltip">
                            <i class="align-middle" data-feather="phone-missed"></i>
                          </span>
                          &nbsp;
                          <div class="btn btn-sm btn-outline-info">
                            <span style="font-weight: bold;" href="javascript:void()" onclick="changeStatusModelFunc('<?php echo $row->id; ?>')" data-toggle="modal" data-target="#changeStatusModel">
                              <span id="lsspan<?php echo $row->id; ?>">
                                <?php echo $row->lead_status == '' ? 'Status' : $row->lead_status; ?> | <?php echo $row->lead_sub_status; ?>
                              </span>
                            </span>
                          </div>
                          &nbsp;
                          <?php if ($row->event != '' || $row->event != null) { ?>
                            <span class="badge badge-info" title="Source" data-toggle="tooltip"><?php echo $row->event; ?></span>
                          <?php } ?>
                          <?php if ($row->country != '' || $row->country != null) { ?>
                            <span class="badge badge-warning" title="Website" data-toggle="tooltip"><?php echo $row->country; ?></span>
                          <?php } ?>
                          &nbsp;
                          <span class="fright">
                            Created at - <span class="badge badge-info"><?php echo getFormattedDate($row->created_on, 'd M, Y'); ?></span>
                            &nbsp;
                            Asign at - <span class="badge badge-success"><?php echo getFormattedDate($row->asign_at, 'd M, Y'); ?></span>
                          </span>
                        </div>
                      </div>
                      <div class="row tb-row">
                        <div class="col-md-12 col-sm-12">
                          <table class="table table-sm table-bordered" id="quickInfoTable<?php echo $row->id; ?>">
                            <tr>
                              <th>Name</td>
                              <td><?php echo $row->name; ?></td>

                              <th>Mobile</th>
                              <td>
                                <?php echo $row->mobile; ?>
                                <?php
                                if ($row->mobile != '') {
                                  $wcmed = ['mobile' => $row->mobile];
                                  $cmed = $this->mm->getCount($wcmed, 'tbl_users');
                                  if ($cmed > 1) {
                                ?>
                                    <span class="badge badge-danger">Dup</span>
                                <?php }
                                } ?>
                              </td>

                              <th>Email</td>
                              <td>
                                <?php echo $row->email; ?>
                                <?php
                                if ($row->email != '') {
                                  $wceed = array('email' => $row->email);
                                  $ceed = $this->mm->getCount($wceed, 'tbl_users');
                                  if ($ceed > 1) {
                                ?>
                                    <span class="badge badge-danger">Dup</span>
                                <?php }
                                } ?>
                              </td>

                              <th>Course</td>
                              <td><?php echo $row->intrested_course; ?></td>
                            </tr>
                            <tr>
                              <th>City</th>
                              <td><?php echo $row->city; ?></td>

                              <th>State</th>
                              <td><?php echo $row->state; ?></td>

                              <th>Neet Qualified ?</th>
                              <td><?php echo $row->neet_qualified; ?></td>
                              <th>12th Result (%)</th>
                              <td><?php echo $row->intr_result ? $row->intr_result . ' %' : ''; ?></td>
                            </tr>
                          </table>
                        </div>
                      </div>
                      <div class="row button-row">
                        <div class="col-md-5 col-sm-12">
                          <span class="fleft">
                            <medium id="lfsb<?php echo $row->id; ?>">
                              <?php if ($lfs->status != null) { ?>
                                <b class="badge badge-warning">
                                  <?php echo $lfs->status ?? ''; ?>
                                </b>
                              <?php } ?>
                            </medium>
                          </span>
                          &nbsp;
                          <span id="commenttd<?php echo $row->id; ?>">
                            <?php
                            $wcmnt = array('std_id' => $row->id);
                            $oc = 'id';
                            $ov = 'DESC';
                            $lc = $this->mm->getAllData10($wcmnt, 'lead_followups');
                            if ($lc != false) {
                              $usrid = $lc->userid;
                              $cnsl = $this->mm->getDataById($usrid, 'users');
                            ?>
                              <medium class="fleft">
                                <b class="text-danger"><?php echo $cnsl->name; ?></b>
                              </medium>
                              <small class="fright"><?php echo date('d M , Y - h:i A', strtotime($lc->created_on)); ?></small>
                              <br>
                              <p>
                                <?php echo $lc->comment; ?>
                                &nbsp; <small><a onclick="viewAllCommentsList('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-target="#commentListModel" class="badge badge-danger" title="Comments">View All</a></small>
                              </p>
                            <?php } ?>
                          </span>
                        </div>
                        <div class="col-md-4 col-sm-12 vertical-sep">
                          <span id="followuptd<?php echo $row->id; ?>" class="">
                            <?php
                            $wcmnt = array('std_id' => $row->id);
                            $oc = 'id';
                            $ov = 'DESC';
                            //$lc = $this->mm->getDataByGroupOrder($wcmnt,$oc,$ov,'lead_followups',$gbycmnt);
                            $lr = $this->mm->getAllData10($wcmnt, 'tbl_followup');
                            if ($lr != false) {
                              $usrid = $lr->userid;
                              $cnsl = $this->mm->getDataById($usrid, 'users');
                            ?>
                              <small style="color:#000" data-toggle="tooltip" title="Next Follow UP Date : <?php echo date('d M , Y', strtotime($lr->followup_date)); ?>">Next Follow-up - <?php echo date('d M , Y', strtotime($lr->followup_date)); ?></small>
                              <?php if ($lr->type != '' || $lr->f_status != '') { ?>
                                <br>
                                <small style="color:#5e09e6" data-toggle="tooltip" title="Type : <?php echo $lr->type; ?>"><?php echo $lr->type; ?></small>&nbsp;|&nbsp;<small style="color:#04b361" data-toggle="tooltip" title="Status : <?php echo $lr->f_status; ?>"><?php echo $lr->f_status; ?></small><br>
                              <?php } ?>
                              <p>
                                <?php echo $lr->description; ?>
                                &nbsp; <small>
                                  <a onclick="viewAllFollowUp('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-target="#followupListModel" class="badge badge-danger" title="Comments">View All</a>
                                </small>
                              </p>
                            <?php } ?>
                          </span>
                        </div>
                        <div class="col-md-3 col-sm-12 vertical-sep">
                          <span class="">
                            <span id="notesSpace<?php echo $row->id; ?>">
                              <?php if ($ln != '') { ?>
                                <h4><?php echo $ln->title ?></h4>
                                <p><?php echo $ln->description ?></p>
                              <?php } else { ?>
                                <small>Not added</small>
                              <?php } ?>
                            </span>
                            <span class="app-note-space">
                              <medium>
                                <!-- <a href="javascript:void()" onclick="addNotesToApp('<?php echo $row->id; ?>')" data-toggle="modal" data-target="#addNotesToAppModel" class="badge badge-success">Add</a> |  -->
                                <a id="viewNotesBtn<?php echo $row->id; ?>" href="javascript:void()" onclick="viewAppNotes('<?php echo $row->id; ?>')" data-toggle="modal" data-target="#viewNotesToAppModel" class="badge badge-info <?php echo $ln != false ? '' : 'hidden-btn'; ?>">View</a>
                              </medium>
                            </span>
                          </span>
                          <!-- <hr>
                          <span id="remindertd<?php echo $row->id; ?>">
                            <?php
                            $wcmnt = array('std_id' => $row->id);
                            $oc = 'id';
                            $ov = 'DESC';
                            $lr = $this->mm->getAllData10($wcmnt, 'tbl_reminder');
                            if ($lr != false) {
                              $usrid = $lr->userid;
                              $cnsl = $this->mm->getDataById($usrid, 'users');
                            ?>
                              <small>
                                <b class="text-danger"><?php echo $cnsl->name; ?></b>
                              </small>
                              <br>
                              <small data-toggle="tooltip" title="created on"><?php echo date('d M , Y - h:i A', strtotime($lr->created_on)); ?></small>
                              <br>
                              <small data-toggle="tooltip" title="Follow up"><?php echo date('d M , Y', strtotime($lr->followup)); ?></small>
                              <br>
                              <p style="width:200px"><?php echo $lr->comment; ?></p>
                            <?php } ?>
                          </span> -->
                        </div>
                      </div>
                    </div>
                  </div>
                  <hr class="row-se">
                <?php } ?>
              </div>
              <?php if ($count > 0) { ?>
                <div class="card-body">
                  <div style="float:left;" class="mb-3">
                    <?php echo 'Showing ' . $start . ' to ' . $end . ' of ' . $count . ' entries'; ?>
                  </div>
                  <div style="float:right;" class="mb-3">
                    <ul class="pagination pagination-md">
                      <?php if ($ppage > 0) { ?>
                        <li class="page-item"><a class="page-link" href="javascript:void()" onclick="myfunction(<?php echo $ppage; ?>)"><i class="fas fa-angle-left"></i></a></li>
                      <?php } ?>

                      <?php if ($b1 > 0) { ?>
                        <li class="page-item"><a class="page-link" href="javascript:void()" onclick="myfunction(<?php echo $b1; ?>)"><?php echo $b1; ?></a></li>
                      <?php } ?>
                      <?php if ($b2 > 0) { ?>
                        <li class="page-item"><a class="page-link" href="javascript:void()" onclick="myfunction(<?php echo $b2; ?>)"><?php echo $b2; ?></a></li>
                      <?php } ?>
                      <?php if ($b3 > 0) { ?>
                        <li class="page-item active"><a class="page-link" href="javascript:void()" onclick="myfunction(<?php echo $b3; ?>)"><?php echo $b3; ?></a></li>
                      <?php } ?>
                      <?php if ($b4 < $tp) { ?>
                        <li class="page-item"><a class="page-link" href="javascript:void()" onclick="myfunction(<?php echo $b4; ?>)"><?php echo $b4; ?></a></li>
                      <?php } ?>
                      <?php if ($b5 < $tp) { ?>
                        <li class="page-item"><a class="page-link" href="javascript:void()" onclick="myfunction(<?php echo $b5; ?>)"><?php echo $b5; ?></a></li>
                      <?php } ?>
                      <?php if ($npage <= $tp) { ?>
                        <li class="page-item"><a class="page-link" href="javascript:void()" onclick="myfunction(<?php echo $npage; ?>)"><i class="fas fa-angle-right"></i></a></li>
                      <?php } ?>
                      <select name="c_pagenum" id="c_pagenum" onchange="myfunction(this.value)">
                        <?php for ($i = 1; $i <= $tp; $i++) { ?>
                          <option value="<?php echo $i; ?>" <?php echo $i == $page_number ? 'selected' : ''; ?>>
                            <?php echo $i; ?></option>
                        <?php } ?>
                      </select>
                    </ul>
                  </div>
                </div>
              <?php } ?>
              <div class="card-body">
                <div style="display:none;" class="mb-3" id="submitBtn">
                  <?php if ($staff->asign_lead_permission == 1) { ?>
                    <a onclick="showTeam()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-faraz actionBtn" title="Asign" value="asign" id="asignLeadBtn">
                      Asign
                    </a>
                  <?php } ?>
                  <?php if ($staff->unasign_lead_permission == 1) { ?>
                    <a onclick="showCnslrBtnDiv2()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-faraz actionBtn" title="Un Asign" value="unasign" id="unAsignLeadBtn">
                      Un Asign
                    </a>
                  <?php } ?>

                  <a onclick="showLtypeBtnDiv()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm  btn-outline-faraz actionBtn" title="Move To" value="moveto" id="moveLeadBtn">Move To <i class="align-middle" data-feather="move"></i></a>

                  <a onclick="ajaxBulkUpdate('called','1')" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm  btn-outline-faraz actionBtn" title="Mark as called" value="markcall"><i class="align-middle" data-feather="phone"></i></a>

                  <a onclick="ajaxBulkUpdate('called','0')" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm  btn-outline-faraz actionBtn" title="Mark as not called" value="marknotcall"><i class="align-middle" data-feather="phone-off"></i></a>

                  <a onclick="ajaxBulkUpdate('wapp','1')" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm  btn-outline-faraz actionBtn" title="Mark as whatsapp" value="wapp"><i class="align-middle fab fa-fw fa-whatsapp"></i></a>

                  <a onclick="ajaxBulkUpdate('wapp','0')" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm  btn-outline-faraz actionBtn" title="Remove from Whatsapp" value="uwapp"><i class="align-middle fab fa-fw fa-whatsapp-square"></i></a>

                  <a onclick="ajaxBulkDelete()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-faraz actionBtn" value="delete" title="Click to delete">
                    <i class="align-middle" data-feather="trash-2"></i> Delete
                  </a>

                </div>
                <div style="display:none;" class="mb-3" id="ltypeBtnDiv">
                  <?php
                  foreach ($leadtype as $lt) {
                  ?>
                    <a onclick="ajaxBulkUpdate('lead_type','<?php echo $lt->slug; ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-warning"> <?php echo ucwords($lt->title); ?></a>
                  <?php } ?>
                </div>

                <?php if ($staff->asign_lead_permission == 1) { ?>
                  <div class="hidden-btn mb-3" id="CnslrBtnDiv">
                    <hr>
                    <h3 class="text-info">Counsellor</h3>
                    <?php foreach ($baccess as $bar) { ?>
                      <h5><?php echo $bar->branch_name; ?></h5>
                      <?php
                      $cc = $this->mm->getAllData3('id', $this->session->userdata('userid'), 'users');
                      $cnslr = $this->mm->getAllData7(['role' => 'counsellor', 'status' => 1, 'branch_id' => $bar->id, 'id !=' => $cc->id], 'users');
                      foreach ($cnslr as $cnslr) {
                      ?>
                        <a onclick="ajaxAsignLeads('<?php echo $cnslr->id; ?>','counsellor','<?php echo $cnslr->email; ?>')" href="javascript:void()" id="<?php echo $cnslr->id; ?>" data-toggle="tooltip" class="btn btn-sm btn-outline-warning"> <?php echo ucwords($cnslr->name); ?></a>
                      <?php } ?>
                      <hr>
                    <?php } ?>
                  </div>
                <?php } ?>
                <?php if ($staff->unasign_lead_permission == 1) { ?>
                  <div class="hidden-btn mb-3" id="CnslrBtnDiv2">
                    <hr>
                    <h3 class="text-info">Counsellor</h3>
                    <?php foreach ($baccess as $bar) { ?>
                      <h5><?php echo $bar->branch_name; ?></h5>
                      <?php
                      $cnslr = $this->mm->getAllData7(['role' => 'counsellor', 'status' => 1, 'branch_id' => $bar->id, 'id !=' => $cc->id], 'users');
                      foreach ($cnslr as $cnslr) {
                      ?>
                        <a onclick="ajaxUnAsignLeads('<?php echo $cnslr->id; ?>','counsellor','<?php echo $cnslr->email; ?>')" href="javascript:void()" id="uns<?php echo $cnslr->id; ?>" data-toggle="tooltip" class="btn btn-sm btn-outline-warning"> <?php echo ucwords($cnslr->name); ?></a>
                      <?php } ?>
                      <hr>
                    <?php } ?>
                  </div>
                <?php } ?>
                <br>
              </div>
            </form>
          <?php } ?>
        </div>
      </div>
    </div>
  </div>
</main>
<!-- BEGIN  modal -->
<?php
$this->load->view('common/addremindermodel');
$this->load->view('common/movetomodel');
$this->load->view('common/addflagmodel');
$this->load->view('common/viewfollowupmodel');
$this->load->view('common/viewcommentsmodel');
$this->load->view('common/changestatusmodel');
$this->load->view('common/bulk-follow-up');

$this->load->view('common/update-info-model');
?>
<script>
  getLeadTypeCount();

  function getLeadTypeCount() {
    var c_department_id = '<?php echo $c_department_id; ?>';
    var clt = '<?php echo $clt; ?>';
    var staff_id = '<?php echo $staff_id; ?>';
    //alert(c_department_id);
    $.ajax({
      url: "<?= base_url('StaffStudentLeads/getLeadTypeCount'); ?>",
      type: "post",
      data: {
        c_department_id: c_department_id,
        clt: clt,
        staff_id: staff_id,
      },
      success: function(response) {
        $('.testingLTList').html(response);
        //alert(response);
      }
    });
  }


  function toggleBtnClass(id) {
    $('.actionBtn').removeClass('btn-success');
    $('.actionBtn').addClass('btn-outline-faraz');

    $('#' + id).toggleClass('btn-outline-faraz');
    $('#' + id).toggleClass('btn-success');
  }

  function showTeam() {
    $('#CnslrBtnDiv').toggle();
    $('#CnslrBtnDiv2').hide();
    toggleBtnClass('asignLeadBtn');
  }

  function showCnslrBtnDiv2() {
    $('#CnslrBtnDiv').hide();
    $('#CnslrBtnDiv2').toggle();
    toggleBtnClass('unAsignLeadBtn');
  }

  function ajaxBulkDelete() {
    var deleteConfirm = confirm("Are you sure?");
    var clr_id = '<?php echo $this->session->userdata('userid'); ?>';
    var users_arr = [];
    $(".checkbox:checked").each(function() {
      var userid = $(this).val();
      //$('#showImgPath').text(userid);
      users_arr.push(userid);
    });
    if (deleteConfirm == true) {
      $.ajax({
        url: '<?= base_url() ?>/Counsellor/ajaxBulkDelete',
        type: 'post',
        data: {
          ids: users_arr,
          clr_id: clr_id,
        },
        success: function(response) {
          var msg = 'Deleted successfully.';
          var ty = 'success';
          showToast(msg, ty);
          location.reload(true);
        }
      });
    }
  }

  function ajaxAsignLeads(clr_id, role, email_to) {
    var users_arr = [];
    $(".checkbox:checked").each(function() {
      var userid = $(this).val();
      //$('#showImgPath').text(userid);
      users_arr.push(userid);
    });
    $.ajax({
      url: '<?= base_url() ?>/Counsellor/ajaxAsignLeads',
      type: 'post',
      data: {
        ids: users_arr,
        clr_id: clr_id,
        role: role,
        email_to: email_to
      },
      success: function(response) {
        if (response > '0') {
          $("#" + clr_id).attr("class", "btn btn-success");
          var msg = response + ' leads has been asigned successfully.';
          var ty = 'success';
        } else if (response == 0) {
          $("#" + clr_id).attr("class", "btn btn-sm btn-danger");
          var msg = 'Leads already asigned.';
          var ty = 'warning';
        }
        showToast(msg, ty);
        //location.reload(true);
      }
    });
  }

  function ajaxUnAsignLeads(clr_id, role, email_to) {
    var users_arr = [];
    $(".checkbox:checked").each(function() {
      var userid = $(this).val();
      //$('#showImgPath').text(userid);
      users_arr.push(userid);
    });
    $.ajax({
      url: '<?= base_url() ?>/Counsellor/ajaxUnAsignLeads',
      type: 'post',
      data: {
        ids: users_arr,
        clr_id: clr_id,
        role: role,
        email_to: email_to
      },
      success: function(result) {
        //alert(result);
        $("#uns" + clr_id).attr("class", "btn btn-success");
        if (result > '0') {
          var msg = result + ' leads un-asigned successfully.';
          var ty = 'success';
        } else {
          var msg = 'Failed !. Lead not asigned to this user.';
          var ty = 'error';
        }
        showToast(msg, ty);
        //location.reload(true);
      }
    });
  }

  function viewAllFollowUp(id) {
    //alert(id);
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/viewAllFollowUp",
        method: "POST",
        data: {
          std_id: id
        },
        success: function(data) {
          //alert(data);
          $('#allfollowupmodelid').html(data);
        }
      });
    }
  }

  function viewAllCommentsList(id) {
    //alert(id);
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/viewAllCommentsList",
        method: "POST",
        data: {
          std_id: id
        },
        success: function(data) {
          //alert(data);
          $('#allcommentsmodelid').html(data);
        }
      });
    }
  }

  function showformtd(id, col) {
    $('#' + col + 'td' + id).hide();
    $('#' + col + 'formtd' + id).show();
  }

  function showtd(id, col) {
    $('#' + col + 'td' + id).show();
    $('#' + col + 'formtd' + id).hide();
  }

  function updateField(id, col) {
    //$("#loaderIcon").show();
    var id = id;
    var val = $('#' + col + 'f' + id).val();
    var tbl = 'tbl_users';
    if (val != '' || col == 'c_code') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/updateField",
        method: "POST",
        data: {
          id: id,
          col: col,
          val: val,
          tbl: tbl
        },
        success: function(data) {
          //alert(data);
          $('#' + col + 'td' + id).text(val);
          $('#' + col + 'td' + id).show();
          $('#' + col + 'formtd' + id).hide();
          //location.reload(true);
        }
      });
    }
  }

  function showcrsformtd(id) {
    $('#crstd' + id).hide();
    $('#crsformtd' + id).show();
  }

  function showcrstd(id) {
    $('#crstd' + id).show();
    $('#crsformtd' + id).hide();
  }

  function updateCourse(id) {
    //$("#loaderIcon").show();
    var id = id;
    var course = $('#crsf' + id).val();
    if (course != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/updateCourse",
        method: "POST",
        data: {
          id: id,
          course: course
        },
        success: function(data) {
          $('#crstd' + id).text(course);
          $('#crstd' + id).show();
          $('#crsformtd' + id).hide();
          //location.reload(true);
        }
      });
    }
  }

  function myNewF() {
    var input, filter, table, tr, td, i, txtValue;
    input = document.getElementById("myInput");
    filter = input.value.toUpperCase();
    table = document.getElementById("myTable");
    tr = table.getElementsByTagName("tr");
    for (i = 0; i < tr.length; i++) {
      td = tr[i].getElementsByTagName("td")[4];
      if (td) {
        txtValue = td.textContent || td.innerText;
        if (txtValue.toUpperCase().indexOf(filter) > -1) {
          tr[i].style.display = "";
        } else {
          tr[i].style.display = "none";
        }
      }
    }
  }

  function showFilterBtnDiv() {
    var f_program = $('#f_program').val();
    var f_country = $('#f_country').val();
    var f_website = $('#f_website').val();
    var f_source = $('#f_source').val();
    var start_date = $('#start_date').val();
    var end_date = $('#end_date').val();
    var followup_date = $('#followup_date').val();
    var comment_date = $('#comment_date').val();
    var reminder_date = $('#reminder_date').val();
    if (f_program != '' || f_country != '' || f_website != '' || f_source != '' || start_date != '' || end_date != '' ||
      followup_date != '' || comment_date != '' || reminder_date != '') {
      $('#filterBtnDiv').show();
    } else {
      $('#filterBtnDiv').hide();
    }
  }

  function flagModelFunc(id) {
    //alert(id);
    $('#addflagId').val(id);
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/flagList",
        method: "POST",
        data: {
          std_id: id
        },
        success: function(data) {
          //alert(data);
          $('#flaglist').html(data);
        }
      });
    }
  }

  function followupModelFunc(id) {
    $('#followupId').val(id);
  }

  function commentModelFunc(id) {
    $('#commentId').val(id);
  }

  function reminderModelFunc(id) {
    $('#reminderId').val(id);
  }

  var moveToModelId;

  function moveModelFunc(id) {
    moveToModelId = id;
  }

  function ajaxMoveLead(col, val) {
    //alert(id+' '+val);
    var tbl = 'asigned_leads';
    var id = moveToModelId;
    //alert(id+' '+col+' '+val);
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Counsellor/ajaxUpdate",
        method: "POST",
        data: {
          id: id,
          val: val,
          tbl: tbl,
          col: col
        },
        success: function(data) {
          location.reload(true);
        }
      });
    }
  }

  function ajaxMarkAsCall(id, col, val) {
    //alert(id+' '+val);
    var tbl = 'asigned_leads';
    //var tbl = 'tbl_users';
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Counsellor/ajaxUpdate",
        method: "POST",
        data: {
          id: id,
          val: val,
          tbl: tbl,
          col: col
        },
        success: function(data) {
          if (col == 'called' && val == 1) {
            $('div#row' + id + ' span.tempCalled').fadeIn(500);
            $('div#row' + id + ' span.permCalled').hide(500);
            $('div#row' + id + ' a.markCallSingle').hide();
            $('div#row' + id + ' a.markCallSingleTemp').hide();
            $('div#row' + id + ' a.markNotCallSingleTemp').show();
          } else if (col == 'called' && val == 0) {
            $('div#row' + id + ' span.tempCalled').fadeOut(500);
            $('div#row' + id + ' span.permCalled').fadeOut(500);
            $('div#row' + id + ' a.markNotCallSingle').hide();
            $('div#row' + id + ' a.markNotCallSingleTemp').hide();
            $('div#row' + id + ' a.markCallSingleTemp').show();
          } else if (col == 'wapp' && val == 1) {
            $('div#row' + id + ' a.tempWapp').fadeIn(500);
            $('div#row' + id + ' a.permWapp').hide(500);
            $('div#row' + id + ' a.markWappSingle').hide();
            $('div#row' + id + ' a.markWappSingleTemp').hide();
            $('div#row' + id + ' a.markNotWappSingleTemp').show();
          } else if (col == 'wapp' && val == 0) {
            $('div#row' + id + ' a.tempWapp').fadeOut(500);
            $('div#row' + id + ' a.permWapp').fadeOut(500);
            $('div#row' + id + ' a.markNotWappSingle').hide();
            $('div#row' + id + ' a.markNotWappSingleTemp').hide();
            $('div#row' + id + ' a.markWappSingleTemp').show();
          } else {
            location.reload(true);
          }
        }
      });
    }
  }

  function showLtypeBtnDiv() {
    $('#ltypeBtnDiv').toggle();
    toggleBtnClass('moveLeadBtn');
  }

  function ajaxBulkUpdate(col, val) {
    if (val == 'trash') {
      var deleteConfirm = confirm("Are you sure?");
    } else {
      var deleteConfirm = true;
    }
    if (deleteConfirm == true) {
      var tbl = 'asigned_leads';
      //var tbl = 'tbl_users';
      var users_arr = [];
      $(".checkbox:checked").each(function() {
        var userid = $(this).val();
        //$('#showImgPath').text(userid);
        users_arr.push(userid);
      });
      $.ajax({
        url: '<?= base_url() ?>/Counsellor/ajaxBulkUpdate',
        type: 'post',
        data: {
          ids: users_arr,
          val: val,
          col: col,
          tbl: tbl
        },
        success: function(response) {
          if (col == 'called' && val == 1) {
            $('div.selectedRow span.tempCalled').fadeIn(500);
            $('div.selectedRow span.permCalled').hide(500);
          } else if (col == 'called' && val == 0) {
            $('div.selectedRow span.tempCalled').fadeOut(500);
            $('div.selectedRow span.permCalled').fadeOut(500);
          } else if (col == 'wapp' && val == 1) {
            $('div.selectedRow a.tempWapp').fadeIn(500);
            $('div.selectedRow a.permWapp').hide(500);
          } else if (col == 'wapp' && val == 0) {
            $('div.selectedRow a.tempWapp').fadeOut(500);
            $('div.selectedRow a.permWapp').fadeOut(500);
          } else {
            location.reload(true);
          }
        }
      });
    }
  }

  function myfunction(id1) {
    if (id1 != '') {
      window.open('<?php echo base_url($this->uri->uri_string() . '/?pn='); ?>' + id1, '_SELF');
    }
  }

  $(document).ready(function() {
    $('#limit_per_page').change(function() {
      var limit_per_page = $('#limit_per_page').val();
      if (limit_per_page != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Counsellor/setNumber",
          method: "POST",
          data: {
            limit_per_page: limit_per_page
          },
          success: function(data) {
            location.reload(true);
          }
        });
      }
    });
    $('#lead_oc').change(function() {
      var sv = $('#lead_oc').val();
      var sn = 'lead_oc';
      if (sv != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/setSession",
          method: "POST",
          data: {
            sn: sn,
            sv: sv,
          },
          success: function(data) {
            location.reload(true);
          }
        });
      }
    });
    $('#lead_ov').change(function() {
      var sv = $('#lead_ov').val();
      var sn = 'lead_ov';
      if (sv != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/setSession",
          method: "POST",
          data: {
            sn: sn,
            sv: sv,
          },
          success: function(data) {
            location.reload(true);
          }
        });
      }
    });
  });

  function showLoad() {
    $('#filterBtn').html('Loading....');
  }

  $(document).ready(function() {
    $('#filterBtn').on('click', function() {
      var myForm = $("#filterForm");
      if (myForm) {
        $(this).prop('disabled', true);
        $(myForm).submit();
      }
    });
  });

  $(document).ready(function() {
    $('#check_all').on('click', function() {
      if (this.checked) {
        $('.checkbox').each(function() {
          this.checked = true;
          $(this).closest('div').addClass('selectedRow');
        });
      } else {
        $('.checkbox').each(function() {
          this.checked = false;
          $(this).closest('div').removeClass('selectedRow');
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

    $('.checkbox').on('click', function() {
      if ($('.checkbox:checked').length > 0) {
        $('#submitBtn').show();
      } else {
        $('#submitBtn').hide();
      }
    });

    $('#check_all').on('click', function() {
      if ($('.checkbox:checked').length > 0) {
        $('#submitBtn').show();
      } else {
        $('#submitBtn').hide();
      }
    });
    $('.checkbox').click(function() {
      if ($(this).is(':checked')) {
        $(this).closest('div').addClass('selectedRow');
      } else {
        $(this).closest('div').removeClass('selectedRow');
      }
    });

  });
</script>