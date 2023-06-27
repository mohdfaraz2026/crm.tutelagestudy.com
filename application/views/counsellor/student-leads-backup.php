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


                    $sarr4 = $_SESSION['ls'];
                    unset($sarr4['start_date']);
                    unset($sarr4['end_date']);
                    unset($sarr4['asigned']);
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
          </div>
          <?php if ($clt || isset($_GET['search'])) { ?>
            <div class="card-header">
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
                <table id="myTable" class="table table-striped" style="font-size:12px;">
                  <thead>
                    <tr>
                      <th><input type="checkbox" name="check_all" id="check_all" value="" /></th>
                      <th>S.No.</th>
                      <th>Action</th>
                      <th>Date</th>
                      <th>Contact</th>
                      <th>Comment</th>
                      <th>Follow up</th>
                      <th>App Notes</th>
                      <th>Reminder</th>
                    </tr>
                  </thead>
                  <tbody>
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
                      <tr id="row<?php echo $row->id; ?>">
                        <td><input type="checkbox" name="selected_id[]" class="checkbox" value="<?php echo $row->id; ?>" /></td>
                        <td>
                          <?php echo $i;
                          $i++; ?>
                          <?php if ($row->c_called == 1) { ?>
                            <span class="permCalled" title="Called" data-toggle="tooltip"><i style="color:green;" class="align-middle" data-feather="phone-outgoing"></i></span>
                          <?php } ?>
                          <span style="display:none;" class="tempCalled" title="Called" data-toggle="tooltip"><i style="color:green;" class="align-middle" data-feather="phone-outgoing"></i></span>
                          <?php if ($row->c_wapp == 1) { ?>
                            <a class="permWapp" href="https://api.whatsapp.com/send?phone=<?php echo $row->mobile; ?>" target="_blank"><span title="Whatsapp" data-toggle="tooltip"><i style="color:green;" class="align-middle fab fa-fw fa-whatsapp"></i></span></a>
                          <?php } ?>
                          <a style="display:none;" class="tempWapp" href="https://api.whatsapp.com/send?phone=<?php echo $row->mobile; ?>" target="_blank"><span title="Whatsapp" data-toggle="tooltip"><i style="color:green;" class="align-middle fab fa-fw fa-whatsapp"></i></span></a>
                          <?php if ($setrem > 0) { ?>
                            <span title="On Reminder" data-toggle="tooltip"><i style="color:green;" class="align-middle" data-feather="bell"></i></span>
                          <?php } ?>
                          <?php if ($mailsent > 0) { ?>
                            <span title="Mail Sent" data-toggle="tooltip"><i style="color:green;" class="align-middle" data-feather="mail"></i></span>
                          <?php } ?>
                        </td>
                        <td>
                          <span class="badge badge-<?php echo $pcsr < 80 ? 'danger' : 'success'; ?>" data-toggle="tooltip" title="<?php echo (int)$pcsr; ?>% profile complete"><?php echo (int)$pcsr; ?>%</span>
                          <br>
                          <a target="_blank" href="<?php echo base_url('Counsellor/student/' . $row->id); ?>" data-toggle="tooltip" class="btn btn-outline-nazia btn-sm " title="Go to profile"><i class="align-middle" data-feather="user"></i></a>

                          <a class="btn btn-outline-warning btn-sm" href="tel:<?php echo $row->mobile; ?>" target="_blank">
                            <span title="Whatsapp" data-toggle="tooltip"><i class="fa fa-phone" aria-hidden="true"></i></span>
                          </a>
                          <a class="btn btn-outline-warning btn-sm" href="https://api.whatsapp.com/send?phone=<?php echo $row->mobile; ?>&text=Hello" target="_blank">
                            <span title="Whatsapp" data-toggle="tooltip"><i style="color:green;" class="align-middle fab fa-fw fa-whatsapp"></i></span>
                          </a>
                          <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-faraz btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                              <i class="align-middle" data-feather="arrow-down"></i>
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
                                  <a onclick="reminderModelFunc('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-target="#sizedModalMd" class="dropdown-ite btn btn-sm btn-outline-nazia" title="Add Reminder"><i class="align-middle" data-feather="bell"></i></a></span>&nbsp;
                                <span class="hidden-btn" data-toggle="tooltip" title="Add Comment">
                                  <a onclick="commentModelFunc('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-target="#commentModel" class="dropdown-ite btn btn-sm btn-outline-nazia" title="Add Comment"><i class="align-middle" data-feather="message-circle"></i></a></span>&nbsp;
                                <span class="hidden-btn" data-toggle="tooltip" title="Add Follow-up">
                                  <a onclick="followupModelFunc('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-target="#followUpModel" class="dropdown-ite btn btn-sm btn-outline-nazia" title="Add Folow-up"><i class="align-middle" data-feather="trending-up"></i></a></span>&nbsp;
                                <span data-toggle="tooltip" title="Add Flag">
                                  <a onclick="flagModelFunc('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-toggle="modal" data-target="#flagModel" class="dropdown-ite btn btn-sm btn-outline-nazia"><i class="align-middle" data-feather="flag"></i></a>
                                </span>
                              </span>
                            </div>
                          </div>
                        </td>
                        <td>
                          Asigned At : <?php echo getFormattedDate($row->asign_at, 'd M Y'); ?> <br>
                          Lead Date : <?php echo getFormattedDate($row->created_on, 'd M Y'); ?>
                          <span data-toggle="tooltip" title="Click to edit" id="crstd<?php echo $row->id; ?>" onclick="showcrsformtd('<?php echo $row->id; ?>')" style="display:block;">
                            <?php echo empty($row->intrested_course) ? "empty" : $row->intrested_course; ?>
                          </span>
                          <span data-toggle="tooltip" title="Click to edit city" id="citytd<?php echo $row->id; ?>" onclick="showformtd('<?php echo $row->id; ?>','city')" style="display:block;">
                            <?php echo $row->city == '' ? 'City' : $row->city; ?>
                          </span>
                          <span data-toggle="tooltip" title="Click to edit state" id="statetd<?php echo $row->id; ?>" onclick="showformtd('<?php echo $row->id; ?>','state')" style="display:block;">
                            <?php echo $row->state == '' ? 'State' : $row->state; ?>
                          </span>
                          <span data-toggle="tooltip" title="Click to edit neet qualified status" id="neet_qualifiedtd<?php echo $row->id; ?>" onclick="showformtd('<?php echo $row->id; ?>','neet_qualified')" style="display:block;">
                            <?php echo $row->neet_qualified == '' ? 'neet qualified status' : $row->neet_qualified; ?>
                          </span>
                        </td>
                        <td>
                          <span data-toggle="tooltip" title="Click to edit" id="nametd<?php echo $row->id; ?>" onclick="showformt('<?php echo $row->id; ?>','name')" style="display:block;">
                            <?php echo $row->name; ?>
                          </span>
                          <span data-toggle="tooltip" title="Click to edit" onclick="showformt('<?php echo $row->id; ?>','mobile')" style="display:block;">
                            <span id="mobiletd<?php echo $row->id; ?>"><?php echo $row->mobile == '' ? 'Mobile' : $row->mobile; ?></span>
                            <?php
                            if ($row->mobile != '') {
                              $wcmed = array('mobile' => $row->mobile);
                              $cmed = $this->mm->getCount($wcmed, 'tbl_users');
                              if ($cmed > 1) {
                            ?>
                                <span class="badge badge-danger">Dup</span>
                            <?php }
                            } ?>
                          </span>
                          <span data-toggle="tooltip" title="Click to edit" onclick="showformt('<?php echo $row->id; ?>','email')" style="display:block;">
                            <span id="emailtd<?php echo $row->id; ?>"><?php echo $row->email == '' ? 'Email' : $row->email; ?></span>
                            <?php
                            if ($row->email != '') {
                              $wceed = array('email' => $row->email);
                              $ceed = $this->mm->getCount($wceed, 'tbl_users');
                              if ($ceed > 1) {
                            ?>
                                <span class="badge badge-danger">Dup</span>
                            <?php }
                            } ?>
                          </span>
                          <span class="text-info" title="Source" data-toggle="tooltip"><?php echo $row->event; ?></span> | <span class="text-danger" title="Website" data-toggle="tooltip"><?php echo $row->country; ?></span>
                          <br>
                          <span style="font-weight: bold;" href="javascript:void()" onclick="changeStatusModelFunc('<?php echo $row->id; ?>')" data-toggle="modal" data-target="#changeStatusModel">
                            <span id="lsspan<?php echo $row->id; ?>">
                              <?php echo $row->lead_status == '' ? 'Status' : $row->lead_status; ?> | <?php echo $row->lead_sub_status; ?>
                            </span>
                          </span>
                        </td>
                        <td>
                          <medium id="lfsb<?php echo $row->id; ?>">
                            <?php if ($lfs->status != null) { ?>
                              <b class="badge badge-warning">
                                <?php echo $lfs->status ?? ''; ?>
                              </b>
                            <?php } ?>
                          </medium>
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
                              <small>
                                <b class="text-danger"><?php echo $cnsl->name; ?></b>
                              </small>
                              <br>
                              <small><?php echo date('d M , Y - h:i A', strtotime($lc->created_on)); ?></small>
                              <br>
                              <p style="width:200px"><?php echo $lc->comment; ?></p>
                              <a onclick="viewAllCommentsList('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-target="#commentListModel" class="" title="Comments">View All</a>
                            <?php } ?>
                          </span>
                        </td>
                        <td id="followuptd<?php echo $row->id; ?>">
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
                            <small>
                              <b class="text-danger"><?php echo $cnsl->name; ?></b>
                            </small>
                            <br>
                            <small style="color:#000" data-toggle="tooltip" title="created on : <?php echo date('d M , Y - h:i A', strtotime($lr->created_on)); ?>"><?php echo date('d M , Y - h:i A', strtotime($lr->created_on)); ?></small>
                            <br>
                            <small style="color:#000" data-toggle="tooltip" title="Next Follow UP Date : <?php echo date('d M , Y', strtotime($lr->followup_date)); ?>"><?php echo date('d M , Y', strtotime($lr->followup_date)); ?></small>
                            <br>
                            <small style="color:#5e09e6" data-toggle="tooltip" title="Type : <?php echo $lr->type; ?>"><?php echo $lr->type; ?></small>&nbsp;|&nbsp;<small style="color:#04b361" data-toggle="tooltip" title="Status : <?php echo $lr->f_status; ?>"><?php echo $lr->f_status; ?></small><br>
                            <p style="width:200px"><?php echo $lr->description; ?></p>
                            <a onclick="viewAllFollowUp('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-target="#followupListModel" class="" title="Comments">View All</a>
                          <?php } ?>
                        </td>
                        <td>
                          <span id="notesSpace<?php echo $row->id; ?>">
                            <?php if ($ln != '') { ?>
                              <h4><?php echo $ln->title ?></h4>
                              <p><?php echo $ln->description ?></p>
                            <?php } else { ?>
                              Not added
                            <?php } ?>
                          </span>
                          <?php if ($ln != false) { ?>
                            <br>
                            <a href="javascript:void()" onclick="viewAppNotes('<?php echo $row->id; ?>')" data-toggle="modal" data-target="#viewNotesToAppModel" class="btn btn-sm btn-info">View</a>
                          <?php } ?>
                        </td>
                        <td id="remindertd<?php echo $row->id; ?>">
                          <?php
                          $wcmnt = array('std_id' => $row->id);
                          $oc = 'id';
                          $ov = 'DESC';
                          //$lc = $this->mm->getDataByGroupOrder($wcmnt,$oc,$ov,'lead_followups',$gbycmnt);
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
                        </td>
                      </tr>
                    <?php } ?>
                  </tbody>
                </table>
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
                  <a onclick="showLtypeBtnDiv()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm  btn-outline-faraz" title="Move To" value="moveto">Move To <i class="align-middle" data-feather="move"></i></a>
                  <button type="submit" data-toggle="tooltip" class="btn btn-sm  btn-outline-faraz" name="btn_delete1" value="view" title="Send Email">Send Email</button>
                  <a onclick="ajaxBulkUpdate('called','1')" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm  btn-outline-faraz" title="Mark as called" value="markcall"><i class="align-middle" data-feather="phone"></i></a>

                  <a onclick="ajaxBulkUpdate('called','0')" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm  btn-outline-faraz" title="Mark as not called" value="marknotcall"><i class="align-middle" data-feather="phone-off"></i></a>

                  <a onclick="ajaxBulkUpdate('wapp','1')" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm  btn-outline-faraz" title="Mark as whatsapp" value="wapp"><i class="align-middle fab fa-fw fa-whatsapp"></i></a>

                  <a onclick="ajaxBulkUpdate('wapp','0')" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm  btn-outline-faraz" title="Remove from Whatsapp" value="uwapp"><i class="align-middle fab fa-fw fa-whatsapp-square"></i></a>

                  <!-- <span class="hidden-btn" title="Add Comment" data-toggle="tooltip"><a href="javascript:void()" data-toggle="modal" data-target="#commentModel2" class="dropdown-ite btn  btn-sm btn-outline-nazia"><i class="align-middle" data-feather="message-circle"></i></a></span>

                <span class="hidden-btn" title="Add Follow-up" data-toggle="tooltip"><a href="javascript:void()" data-toggle="modal" data-target="#followUpModel2" class="dropdown-ite btn  btn-sm btn-outline-nazia" title="Add Comment"><i class="align-middle" data-feather="trending-up"></i></a></span>

                <span class="hidden-btn" title="Change Status" data-toggle="tooltip"><a href="javascript:void()" data-toggle="modal" data-target="#changeStatusModelBulk" class="btn btn-sm  btn-sm btn-outline-info" title="Update Status">Status</a></span> -->

                  <!-- <span title="Change Status" data-toggle="tooltip"><a href="javascript:void()" data-toggle="modal" data-target="#bulkFollowUp" class="btn btn-sm btn-outline-info" title="Update Status">Status</a></span> -->
                </div>
                <div style="display:none;" class="mb-3" id="ltypeBtnDiv">
                  <?php
                  foreach ($leadtype as $lt) {
                  ?>
                    <a onclick="ajaxBulkUpdate('lead_type','<?php echo $lt->slug; ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-warning"> <?php echo ucwords($lt->title); ?></a>
                  <?php } ?>
                </div>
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
?>
<script>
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
            $('tr#row' + id + ' span.tempCalled').fadeIn(500);
            $('tr#row' + id + ' span.permCalled').hide(500);
            $('tr#row' + id + ' a.markCallSingle').hide();
            $('tr#row' + id + ' a.markCallSingleTemp').hide();
            $('tr#row' + id + ' a.markNotCallSingleTemp').show();
          } else if (col == 'called' && val == 0) {
            $('tr#row' + id + ' span.tempCalled').fadeOut(500);
            $('tr#row' + id + ' span.permCalled').fadeOut(500);
            $('tr#row' + id + ' a.markNotCallSingle').hide();
            $('tr#row' + id + ' a.markNotCallSingleTemp').hide();
            $('tr#row' + id + ' a.markCallSingleTemp').show();
          } else if (col == 'wapp' && val == 1) {
            $('tr#row' + id + ' a.tempWapp').fadeIn(500);
            $('tr#row' + id + ' a.permWapp').hide(500);
            $('tr#row' + id + ' a.markWappSingle').hide();
            $('tr#row' + id + ' a.markWappSingleTemp').hide();
            $('tr#row' + id + ' a.markNotWappSingleTemp').show();
          } else if (col == 'wapp' && val == 0) {
            $('tr#row' + id + ' a.tempWapp').fadeOut(500);
            $('tr#row' + id + ' a.permWapp').fadeOut(500);
            $('tr#row' + id + ' a.markNotWappSingle').hide();
            $('tr#row' + id + ' a.markNotWappSingleTemp').hide();
            $('tr#row' + id + ' a.markWappSingleTemp').show();
          } else {
            location.reload(true);
          }
        }
      });
    }
  }

  function showLtypeBtnDiv() {
    $('#ltypeBtnDiv').toggle();
  }

  function ajaxBulkUpdate(col, val) {
    if (val == 'trash') {
      var deleteConfirm = confirm("Are you sure?");
    } else {
      var deleteConfirm = true;
    }
    if (deleteConfirm == true) {
      var tbl = 'asigned_leads';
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
            $('tr.selectedRow span.tempCalled').fadeIn(500);
            $('tr.selectedRow span.permCalled').hide(500);
          } else if (col == 'called' && val == 0) {
            $('tr.selectedRow span.tempCalled').fadeOut(500);
            $('tr.selectedRow span.permCalled').fadeOut(500);
          } else if (col == 'wapp' && val == 1) {
            $('tr.selectedRow a.tempWapp').fadeIn(500);
            $('tr.selectedRow a.permWapp').hide(500);
          } else if (col == 'wapp' && val == 0) {
            $('tr.selectedRow a.tempWapp').fadeOut(500);
            $('tr.selectedRow a.permWapp').fadeOut(500);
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
          $(this).closest('tr').addClass('selectedRow');
        });
      } else {
        $('.checkbox').each(function() {
          this.checked = false;
          $(this).closest('tr').removeClass('selectedRow');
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
        $(this).closest('tr').addClass('selectedRow');
      } else {
        $(this).closest('tr').removeClass('selectedRow');
      }
    });

  });
</script>