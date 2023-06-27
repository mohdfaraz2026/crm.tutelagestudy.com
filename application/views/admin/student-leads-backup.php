<main class="content">
  <div class="container-fluid p-0">
    <?php if ($this->session->flashdata('smsg')) { ?>
      <div class="alert alert-success alert-outline-coloured alert-dismissible" role="alert">
        <div class="alert-icon"><i class="far fa-fw fa-bell"></i></div>
        <div class="alert-message">
          <strong><?php echo $this->session->flashdata('smsg'); ?></strong>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    <?php } ?>
    <div class="row">
      <div class="col-md-12 col-sm-12 col-lg-12">
        <div class="card">
          <div class="card-header">
            <h2><?php echo $department->name; ?> Leads</h2>
          </div>
        </div>
        <?php $this->load->view('admin/student-leads-filters'); ?>
        <div class="card">
          <div class="card-header">
            <div style="float:left;" class="mb-3">
              <?php
              foreach ($leadtype as $row) {
                $tbl2d = 'tbl_users';
                if (isset($_SESSION['ls']['start_date'])) {
                  $wc['created_on >='] = $_SESSION['ls']['start_date'];
                }
                if (isset($_SESSION['ls']['end_date'])) {
                  $wc['created_on <'] = date('Y-m-d', strtotime($_SESSION['ls']['end_date'] . '+1 day'));
                }
                if (isset($_SESSION['ls']['asigned'])) {
                  $whr = ['clr_id' => $_SESSION['ls']['asigned']];
                  $tbllead = 'asigned_leads';
                  $al = $this->mm->getAllData7($whr, $tbllead);
                  $room_id = array();
                  foreach ($al as $row1) {
                    $room_id[] = $row1->std_id;
                  }
                  $room = implode(",", $room_id);
                  $ids = explode(",", $room);
                }
                $sarr2 = $_SESSION['ls'];
                unset($sarr2['start_date']);
                unset($sarr2['end_date']);
                unset($sarr2['asigned']);
                if (!empty($sarr2)) {
                  foreach ($sarr2 as $key => $value) {
                    $wc[$key] = $value;
                  }
                }
                //$wc['event !='] = '';
                $wc['lead_type'] = $row->slug;
                if (isset($_SESSION['ls']['asigned'])) {
                  $numoflead = $this->mm->getCount3($ids, $wc, $tbl2d);
                } else {
                  $numoflead = $this->mm->getCount($wc, $tbl2d);
                }
                if ($clt == $row->slug) {
                  $cls = 'btn-success';
                } else if ($numoflead == 0) {
                  $cls = 'btn-outline-nazia';
                } else {
                  $cls = 'btn-outline-warning';
                }
              ?>
                <a href="<?php echo base_url('admin/leads/' . $c_department_id . '/' . $row->slug); ?>" data-toggle="tooltip" class="btn btn-sm <?php echo $cls; ?> "> <?php echo ucwords($row->title); ?>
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
              <div style="float:right;">
                <div class="btn-group btn-group-sm">
                  <button class="btn btn-outline-warning btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Export <i class="align-middle" data-feather="chevron-down"></i>
                  </button>
                  <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="<?php echo base_url('Admin/export_csv/') ?>"><i class="align-middle" data-feather="download"></i>&nbsp;Download All</a>

                    <?php if (isset($_SESSION['ls']['intrested_course']) || isset($_SESSION['ls']['website']) || isset($_SESSION['ls']['nationality']) || isset($_SESSION['ls']['event']) || isset($_SESSION['ls']['start_date']) || isset($_SESSION['ls']['end_date'])) { ?>
                      <a class="dropdown-item" href="<?php echo base_url('Admin/export_csv4/' . $clt); ?>"><i class="align-middle" data-feather="download"></i>&nbsp;Download all Filtered</a>
                    <?php } ?>

                    <a class="dropdown-item" href="<?php echo base_url('Admin/export_csv2/' . $clt) ?>"><i class="align-middle" data-feather="download"></i>&nbsp;Download all from <?php echo $clt; ?></a>

                    <?php if (isset($_SESSION['ls']['intrested_course']) || isset($_SESSION['ls']['website']) || isset($_SESSION['ls']['nationality']) || isset($_SESSION['ls']['event']) || isset($_SESSION['ls']['start_date']) || isset($_SESSION['ls']['end_date'])) { ?>
                      <a class="dropdown-item" href="<?php echo base_url('Admin/export_csv3/' . $clt); ?>"><i class="align-middle" data-feather="download"></i>&nbsp;download all from
                        <?php echo $clt; ?> Filtered</a>
                    <?php } ?>
                  </div>
                </div>
              </div>
              <div style="float:right;" class="mb-0">
                <input class="form-control" onkeyup="myNewF()" type="text" id="myInput" placeholder="Search">
              </div>
            </div>
            <form name="actionForm" action="<?php echo base_url('Common/SendEmail/' . $clt . '/' . $this->uri->segment(1)); ?>" method="post" enctype="multipart/form-data" id="bigForm">
              <div class="card-body">
                <table id="myTable" class="table table-striped">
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
                    $requiredFieldArr = ['name', 'email', 'mobile', 'father', 'mother', 'city', 'state', 'nationality', 'parent_occupation', 'dob', 'gender', 'religion', 'student_type', 'neet_passing_year', 'neet_result', 'neet_qualified', 'approximate_budget'];
                    $requiredFieldArrCount = count($requiredFieldArr);
                    foreach ($rows as $row) {
                      $pcs = 0;
                      foreach ($requiredFieldArr as $rfa) {
                        if ($row->rfa != null || $row->$rfa != '') {
                          $pcs = $pcs + 1;
                        }
                      }
                      $pcsr = ($pcs * 100) / $requiredFieldArrCount;
                      // echo $requiredFieldArrCount;
                      // echo '<br>';
                      // echo $pcs;
                      $setrem = $this->mm->getCount(['std_id' => $row->id, 'status' => '0'], 'tbl_reminder');
                      $docd = $this->mm->getCount(['std_id' => $row->id], 'student_documents');
                      $mailsent = $this->mm->getCount(['std_id' => $row->id], 'student_mail_histories');
                      $cntry = $this->mm->getAllData9(['iso3' => $row->website], 'countries');
                      $ln = $this->mm->getAllData10(['student_id' => $row->id], 'lead_notes');
                      $lfs = $this->mm->getDataById($row->lead_follow_status, 'lead_followup_statuses');
                    ?>
                      <tr id="row<?php echo $row->id; ?>">
                        <td><input type="checkbox" name="selected_id[]" class="checkbox" value="<?php echo $row->id; ?>" /></td>
                        <td>
                          <?php echo $i;
                          $i++; ?>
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
                        </td>
                        <td>
                          <span class="badge badge-<?php echo $pcsr < 80 ? 'danger' : 'success'; ?>" data-toggle="tooltip" title="<?php echo (int)$pcsr; ?>% profile complete"><?php echo (int)$pcsr; ?>%</span>
                          <br>
                          <a target="_blank" href="<?php echo base_url('Admin/student/' . $row->id); ?>" data-toggle="tooltip" class="btn btn-outline-nazia btn-sm " title="Go to profile"><i class="align-middle" data-feather="user"></i></a>

                          <a class="btn btn-outline-warning btn-sm" href="https://api.whatsapp.com/send?phone=<?php echo $row->mobile; ?>&text=Hello" target="_blank">
                            <span title="Whatsapp" data-toggle="tooltip"><i style="color:green;" class="align-middle fab fa-fw fa-whatsapp"></i></span>
                          </a>
                          <br>
                          <a class="btn btn-outline-warning btn-sm" href="tel:<?php echo $row->mobile; ?>" target="_blank">
                            <span title="make a call`" data-toggle="tooltip"><i class="fa fa-phone" aria-hidden="true"></i></span>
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
                          <!-- <a href="javascript:void()" onclick="sendDocToUni('<?php echo $row->id; ?>')" data-toggle="modal" data-target="#sendDocToUniModel" id="sendMailBtn<?php echo $row->id; ?>" class="btn btn-sm btn-outline-success">Send Doc</a> -->
                        </td>
                        <td>
                          <?php echo date('d M Y', strtotime($row->created_on)); ?>

                          <span data-toggle="tooltip" title="Click to edit" id="crstd<?php echo $row->id; ?>" onclick="showcrsformtd('<?php echo $row->id; ?>')" style="display:block;">
                            <?php if (empty($row->intrested_course)) {
                              echo "empty";
                            } else {
                              echo $row->intrested_course;
                            } ?>
                          </span>
                          <span id="crsformtd<?php echo $row->id; ?>" style="display:none;">
                            <div class="input-field s12">
                              <input type="text" class="validate" placeholder="Course" id="crsf<?php echo $row->id; ?>" value="<?php echo $row->intrested_course; ?>">&nbsp;
                              <a href="javascript:void()" onclick="updateCourse('<?php echo $row->id; ?>')" data-toggle="tooltip" class="" title="Submit"><i style="color:green;" class="align-middle" data-feather="check"></i></a>&nbsp;
                              <a href="javascript:void()" onclick="showcrstd('<?php echo $row->id; ?>')" data-toggle="tooltip" class="" title="Cancel"><i style="color:red;" class="align-middle" data-feather="x"></i></a>
                            </div>
                          </span>

                          <span data-toggle="tooltip" title="Click to edit city" id="citytd<?php echo $row->id; ?>" onclick="showformtd('<?php echo $row->id; ?>','city')" style="display:block;">
                            <?php echo $row->city == '' ? 'City' : $row->city; ?>
                          </span>
                          <span id="cityformtd<?php echo $row->id; ?>" style="display:none;">
                            <div class="input-field s12">
                              <input type="text" class="validate" placeholder="Enter city" id="cityf<?php echo $row->id; ?>" value="<?php echo $row->city; ?>">&nbsp;
                              <a href="javascript:void()" onclick="updateField('<?php echo $row->id; ?>','city')" data-toggle="tooltip" class="" title="Submit"><i style="color:green;" class="align-middle" data-feather="check"></i></a>&nbsp;
                              <a href="javascript:void()" onclick="showtd('<?php echo $row->id; ?>','city')" data-toggle="tooltip" class="" title="Cancel"><i style="color:red;" class="align-middle" data-feather="x"></i></a>
                            </div>
                          </span>
                          <span data-toggle="tooltip" title="Click to edit state" id="statetd<?php echo $row->id; ?>" onclick="showformtd('<?php echo $row->id; ?>','state')" style="display:block;">
                            <?php echo $row->state == '' ? 'State' : $row->state; ?>
                          </span>
                          <span id="stateformtd<?php echo $row->id; ?>" style="display:none;">
                            <div class="input-field s12">
                              <input type="text" class="validate" placeholder="Enter state" id="statef<?php echo $row->id; ?>" value="<?php echo $row->state; ?>">&nbsp;
                              <a href="javascript:void()" onclick="updateField('<?php echo $row->id; ?>','state')" data-toggle="tooltip" class="" title="Submit"><i style="color:green;" class="align-middle" data-feather="check"></i></a>&nbsp;
                              <a href="javascript:void()" onclick="showtd('<?php echo $row->id; ?>','state')" data-toggle="tooltip" class="" title="Cancel"><i style="color:red;" class="align-middle" data-feather="x"></i></a>
                            </div>
                          </span>

                          <span data-toggle="tooltip" title="Click to edit neet qualified" id="neet_qualifiedtd<?php echo $row->id; ?>" onclick="showformtd('<?php echo $row->id; ?>','neet_qualified')" style="display:block;">
                            <b><?php echo $row->neet_qualified == '' ? 'Neet Qualified Status' : $row->neet_qualified; ?></b>
                          </span>
                          <span id="neet_qualifiedformtd<?php echo $row->id; ?>" style="display:none;">
                            <div class="input-field s12">
                              <input type="text" class="validate" placeholder="Enter neet qualified Status" id="neet_qualifiedf<?php echo $row->id; ?>" value="<?php echo $row->neet_qualified; ?>">&nbsp;
                              <a href="javascript:void()" onclick="updateField('<?php echo $row->id; ?>','neet_qualified')" data-toggle="tooltip" class="" title="Submit"><i style="color:green;" class="align-middle" data-feather="check"></i></a>&nbsp;
                              <a href="javascript:void()" onclick="showtd('<?php echo $row->id; ?>','neet_qualified')" data-toggle="tooltip" class="" title="Cancel"><i style="color:red;" class="align-middle" data-feather="x"></i></a>
                            </div>
                          </span>
                        </td>
                        <td>
                          <span data-toggle="tooltip" title="Click to edit" id="nametd<?php echo $row->id; ?>" onclick="showformtd('<?php echo $row->id; ?>','name')" style="display:block;">
                            <?php echo $row->name; ?>
                          </span>
                          <span id="nameformtd<?php echo $row->id; ?>" style="display:none;">
                            <div class="input-field s12">
                              <input type="text" class="validate" placeholder="Enter name" id="namef<?php echo $row->id; ?>" value="<?php echo $row->name; ?>">&nbsp;
                              <a href="javascript:void()" onclick="updateField('<?php echo $row->id; ?>','name')" data-toggle="tooltip" class="" title="Submit"><i style="color:green;" class="align-middle" data-feather="check"></i></a>&nbsp;
                              <a href="javascript:void()" onclick="showtd('<?php echo $row->id; ?>','name')" data-toggle="tooltip" class="" title="Cancel"><i style="color:red;" class="align-middle" data-feather="x"></i></a>
                            </div>
                          </span>

                          <span data-toggle="tooltip" title="Click to edit" onclick="showformtd('<?php echo $row->id; ?>','mobile')" style="display:block;">
                            <span id="mobiletd<?php echo $row->id; ?>"><?php echo $row->mobile; ?></span>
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
                          <span id="mobileformtd<?php echo $row->id; ?>" style="display:none;">
                            <div class="input-field s12">
                              <input type="text" class="validate" placeholder="enter mobile" id="mobilef<?php echo $row->id; ?>" value="<?php echo $row->mobile; ?>">&nbsp;
                              <a href="javascript:void()" onclick="updateField('<?php echo $row->id; ?>','mobile')" data-toggle="tooltip" class="" title="Submit"><i style="color:green;" class="align-middle" data-feather="check"></i></a>&nbsp;
                              <a href="javascript:void()" onclick="showtd('<?php echo $row->id; ?>','mobile')" data-toggle="tooltip" class="" title="Cancel"><i style="color:red;" class="align-middle" data-feather="x"></i></a>
                            </div>
                          </span>
                          <span data-toggle="tooltip" title="Click to edit" onclick="showformtd('<?php echo $row->id; ?>','email')" style="display:block;">
                            <span id="emailtd<?php echo $row->id; ?>"><?php echo $row->email; ?></span>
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
                          <span id="emailformtd<?php echo $row->id; ?>" style="display:none;">
                            <div class="input-field s12">
                              <input type="text" class="validate" placeholder="Email ID" id="emailf<?php echo $row->id; ?>" value="<?php echo $row->email; ?>">&nbsp;
                              <a href="javascript:void()" onclick="updateField('<?php echo $row->id; ?>','email')" data-toggle="tooltip" class="" title="Submit"><i style="color:green;" class="align-middle" data-feather="check"></i></a>&nbsp;
                              <a href="javascript:void()" onclick="showtd('<?php echo $row->id; ?>','email')" data-toggle="tooltip" class="" title="Cancel"><i style="color:red;" class="align-middle" data-feather="x"></i></a>
                            </div>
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
                          <br>
                          <a href="javascript:void()" onclick="addNotesToApp('<?php echo $row->id; ?>')" data-toggle="modal" data-target="#addNotesToAppModel" class="btn btn-sm btn-success">Add</a> | <a id="viewNotesBtn<?php echo $row->id; ?>" href="javascript:void()" onclick="viewAppNotes('<?php echo $row->id; ?>')" data-toggle="modal" data-target="#viewNotesToAppModel" class="btn btn-sm btn-info <?php echo $ln != false ? '' : 'hidden-btn'; ?>">View</a>
                        </td>
                        <td id="remindertd<?php echo $row->id; ?>">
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
                        <li class="page-item"><a class="page-link " href="javascript:void()" onclick="myfunction(<?php echo $ppage; ?>)"><i class="fas fa-angle-left"></i></a></li>
                      <?php } ?>
                      <?php if ($b1 > 0) { ?>
                        <li class="page-item"><a class="page-link " href="javascript:void()" onclick="myfunction(<?php echo $b1; ?>)"><?php echo $b1; ?></a></li>
                      <?php } ?>
                      <?php if ($b2 > 0) { ?>
                        <li class="page-item"><a class="page-link " href="javascript:void()" onclick="myfunction(<?php echo $b2; ?>)"><?php echo $b2; ?></a></li>
                      <?php } ?>
                      <?php if ($b3 > 0) { ?>
                        <li class="page-item active"><a class="page-link " href="javascript:void()" onclick="myfunction(<?php echo $b3; ?>)"><?php echo $b3; ?></a></li>
                      <?php } ?>
                      <?php if ($b4 <= $tp) { ?>
                        <li class="page-item"><a class="page-link " href="javascript:void()" onclick="myfunction(<?php echo $b4; ?>)"><?php echo $b4; ?></a></li>
                      <?php } ?>
                      <?php if ($b5 <= $tp) { ?>
                        <li class="page-item"><a class="page-link " href="javascript:void()" onclick="myfunction(<?php echo $b5; ?>)"><?php echo $b5; ?></a></li>
                      <?php } ?>
                      <?php if ($npage <= $tp) { ?>
                        <li class="page-item"><a class="page-link " href="javascript:void()" onclick="myfunction(<?php echo $npage; ?>)"><i class="fas fa-angle-right"></i></a></li>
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
                <div class="hidden-btn w100 float-left sbmtBtndiv" id="submitBtn">
                  <a onclick="showLtypeBtnDiv()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-faraz" title="Move To" value="moveto">Move To <i class="align-middle" data-feather="move"></i></a>
                  <a onclick="moveToBritannica()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-umair" title="Move To Tutelage">Move To Tutelage<i class="align-middle" data-feather="move"></i></a>
                  <a onclick="moveToCoaching()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-umair" title="Move To Coaching">Move To Coaching<i class="align-middle" data-feather="move"></i></a>
                  <a onclick="showTeam()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-faraz" title="Asign" value="moveto"> Asign <i class="align-middle" data-feather="move"></i></a>
                  <a onclick="showCnslrBtnDiv2()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-faraz" title="Un Asign" value="moveto">Un Asign <i class="align-middle" data-feather="move"></i></a>
                  <a onclick="ajaxBulkUpdate('lead_type','trash')" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-faraz" value="delete" title="Click to delete"><i class="align-middle" data-feather="trash-2"></i> Delete</a>

                  <button type="submit" data-toggle="tooltip" class="btn btn-sm btn-outline-faraz" name="btn_delete1" value="view" title="Send Email">Send Email</button>


                  <a onclick="ajaxBulkUpdate('called','1')" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-faraz" title="Mark as called" value="markcall"><i class="align-middle" data-feather="phone"></i></a>

                  <a onclick="ajaxBulkUpdate('called','0')" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-faraz" title="Mark as not called" value="marknotcall"><i class="align-middle" data-feather="phone-off"></i></a>

                  <a onclick="ajaxBulkUpdate('wapp','1')" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-faraz" title="Mark as whatsapp" value="wapp"><i class="align-middle fab fa-fw fa-whatsapp"></i></a>

                  <a onclick="ajaxBulkUpdate('wapp','0')" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-faraz" title="Remove from Whatsapp" value="uwapp"><i class="align-middle fab fa-fw fa-whatsapp-square"></i></a>

                  <span title="Change Status" data-toggle="tooltip">
                    <a href="javascript:void()" data-toggle="modal" data-target="#bulkFollowUp" class="btn btn-sm btn-outline-info" title="Update Status">Status</a>
                  </span>
                </div>
                <div class="hidden-btn w100 float-left sbmtBtndiv" id="ltypeBtnDiv">
                  <?php foreach ($leadtype as $lt) { ?>
                    <a onclick="ajaxBulkUpdate('lead_type','<?php echo $lt->slug; ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-warning "> <?php echo ucwords($lt->title); ?></a>
                  <?php } ?>
                </div>
                <div class="hidden-btn w100 float-left sbmtBtndiv" id="CnslrBtnDiv">
                  <hr>
                  <h3 class="text-info">Counsellor</h3>
                  <?php
                  $cnslr = $this->mm->getAllData7(['role' => 'counsellor', 'created_by' => $this->session->userdata('userid'), 'status' => 1], 'users');
                  foreach ($cnslr as $cnslr) {
                  ?>
                    <a onclick="ajaxAsignLeads('<?php echo $cnslr->id; ?>','counsellor','<?php echo $cnslr->email; ?>')" href="javascript:void()" id="<?php echo $cnslr->id; ?>" data-toggle="tooltip" class="btn btn-sm btn-outline-warning"> <?php echo ucwords($cnslr->name); ?></a>
                  <?php } ?>
                </div>
                <div class="hidden-btn w100 float-left sbmtBtndiv" id="frnchsBtnDiv">
                  <hr>
                  <h3 class="text-info">Franchisor</h3>
                  <?php
                  $frnchs = $this->mm->getAllData7(['role' => 'franchise', 'status' => 1], 'users');
                  foreach ($frnchs as $frnchs) {
                  ?>
                    <a onclick="ajaxAsignLeads('<?php echo $frnchs->id; ?>','franchise','<?php echo $frnchs->email; ?>')" href="javascript:void()" id="<?php echo $frnchs->id; ?>" data-toggle="tooltip" class="btn btn-sm btn-outline-nazia"> <?php echo ucwords($frnchs->name); ?></a> --->
                    <?php
                    $cnslr = $this->mm->getAllData7(['role' => 'counsellor', 'created_by' => $frnchs->id, 'status' => 1], 'users');
                    foreach ($cnslr as $cnslr) {
                    ?>
                      <a onclick="ajaxAsignLeads('<?php echo $cnslr->id; ?>','counsellor','<?php echo $cnslr->email; ?>')" href="javascript:void()" id="<?php echo $cnslr->id; ?>" data-toggle="tooltip" class="btn btn-sm btn-outline-warning"> <?php echo ucwords($cnslr->name); ?></a>
                    <?php } ?><br>
                  <?php } ?>
                </div>
                <div class="hidden-btn w100 float-left sbmtBtndiv" id="UniBtnDiv">
                  <hr>
                  <h3 class="text-info">University</h3>
                  <?php
                  $cnslr = $this->mm->getAllData7(array('role' => 'uni-admin'), 'users');
                  foreach ($cnslr as $cnslr) {
                  ?>
                    <a onclick="ajaxAsignLeads('<?php echo $cnslr->id; ?>','uni-admin','<?php echo $cnslr->email; ?>')" href="javascript:void()" id="<?php echo $cnslr->id; ?>" data-toggle="tooltip" class="btn btn-sm btn-outline-warning"> <?php echo ucwords($cnslr->name); ?></a>
                  <?php } ?>
                  <br><br>
                </div>
                <div class="hidden-btn w100 float-left sbmtBtndiv" id="CnslrBtnDiv2">
                  <hr>
                  <h3 class="text-info">Counsellor</h3>
                  <?php
                  $cnslr = $this->mm->getAllData7(array('role' => 'counsellor', 'created_by' => $this->session->userdata('userid')), 'users');
                  foreach ($cnslr as $cnslr) {
                  ?>
                    <a onclick="ajaxUnAsignLeads('<?php echo $cnslr->id; ?>','counsellor','<?php echo $cnslr->email; ?>')" href="javascript:void()" id="uns<?php echo $cnslr->id; ?>" data-toggle="tooltip" class="btn btn-sm btn-outline-warning"> <?php echo ucwords($cnslr->name); ?></a>
                  <?php } ?>
                </div>
                <div class="hidden-btn w100 float-left sbmtBtndiv" id="frnchsBtnDiv2">
                  <hr>
                  <h3 class="text-info">Franchisor</h3>
                  <?php
                  $frnchs = $this->mm->getAllData7(array('role' => 'franchise'), 'users');
                  foreach ($frnchs as $frnchs) {
                  ?>
                    <a onclick="ajaxUnAsignLeads('<?php echo $frnchs->id; ?>','franchise','<?php echo $frnchs->email; ?>')" href="javascript:void()" id="uns<?php echo $frnchs->id; ?>" data-toggle="tooltip" class="btn btn-sm btn-outline-nazia"> <?php echo ucwords($frnchs->name); ?></a>
                    <?php
                    $cnslr = $this->mm->getAllData7(array('role' => 'counsellor', 'created_by' => $frnchs->id), 'users');
                    foreach ($cnslr as $cnslr) {
                    ?>
                      <a onclick="ajaxUnAsignLeads('<?php echo $cnslr->id; ?>','counsellor','<?php echo $cnslr->email; ?>')" href="javascript:void()" id="uns<?php echo $cnslr->id; ?>" data-toggle="tooltip" class="btn btn-sm btn-outline-warning"> <?php echo ucwords($cnslr->name); ?></a>
                    <?php } ?><br>
                  <?php } ?>
                </div>
                <br><br>
              </div>
            </form>
          <?php } ?>
        </div>
      </div>
    </div>
  </div>
</main>
<!-- BEGIN  modal -->
<div class="modal fade" id="notcsv" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Note</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body m-3">
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <div class="card-body">
                <table class="table table-striped">
                  <thead>
                    <tr>
                      <th>website</th>
                      <th>name</th>
                      <th>email</th>
                      <th>c_code</th>
                      <th>mobile</th>
                      <th>country</th>
                      <th>course</th>
                      <th>event</th>
                      <th>state</th>
                      <th>city</th>
                      <th>lead_type</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>iso3 of country<br>example : MYS for malaysia, CAN for canada, DEU for Germany</td>
                      <td>student full name</td>
                      <td>email</td>
                      <td>country code</td>
                      <td>mobile</td>
                      <td>country</td>
                      <td>intrested course or subject</td>
                      <td>event</td>
                      <td>state</td>
                      <td>city</td>
                      <td>lead type</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php
//$this->load->view('common/addcommentmodel');
$this->load->view('common/addremindermodel');
//$this->load->view('common/addfollowupmodel');
$this->load->view('common/movetomodel');
$this->load->view('common/changestatusmodel');
$this->load->view('common/addflagmodel');
//$this->load->view('common/addbulkcommentmodel');
//$this->load->view('common/addbulkfollowup');
$this->load->view('common/viewfollowupmodel');
$this->load->view('common/viewcommentsmodel');
//$this->load->view('common/changestatusmodelbulk');
$this->load->view('common/add-app-notes');
$this->load->view('common/view-app-notes');
$this->load->view('common/bulk-follow-up');
?>
<!-- END  modal -->
<script>
  function addNotesToApp(student_id) {
    //$('#app_id').val(id);
    $('#student_id').val(student_id);
  }

  function viewAppNotes(id) {
    //alert(id);
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/viewAppNotesAll",
        method: "POST",
        data: {
          id: id
        },
        success: function(data) {
          //alert(data);
          $('#allnotesmodelid').html(data);
        }
      });
    }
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

  function showCnslrBtnDiv2() {
    $('#CnslrBtnDiv2').toggle();
    $('#frnchsBtnDiv2').toggle();
  }

  function ajaxUnAsignLeads(clr_id, role, email_to) {
    var users_arr = [];
    $(".checkbox:checked").each(function() {
      var userid = $(this).val();
      //$('#showImgPath').text(userid);
      users_arr.push(userid);
    });
    $.ajax({
      url: '<?= base_url() ?>/Admin/ajaxUnAsignLeads',
      type: 'post',
      data: {
        ids: users_arr,
        clr_id: clr_id,
        role: role,
        email_to: email_to
      },
      success: function(response) {
        $("#uns" + clr_id).attr("class", "btn btn-success");
        //location.reload(true);
      }
    });
  }

  function moveToBritannica() {
    var deleteConfirm = confirm("Are you sure?");
    if (deleteConfirm == true) {
      var tbl = 'tbl_users';
      var users_arr = [];
      $(".checkbox:checked").each(function() {
        var userid = $(this).val();
        //$('#showImgPath').text(userid);
        users_arr.push(userid);
      });
      //alert(users_arr);
      $.ajax({
        url: '<?= base_url() ?>/test_api/moveToBritannica',
        type: 'post',
        data: {
          ids: users_arr
        },
        success: function(data) {
          ajaxBulkUpdate2(users_arr, 'lead_type', 'trash');
        }
      });
    }
  }

  function moveToCoaching() {
    var deleteConfirm = confirm("Are you sure?");
    if (deleteConfirm == true) {
      var tbl = 'tbl_users';
      var users_arr = [];
      $(".checkbox:checked").each(function() {
        var userid = $(this).val();
        //$('#showImgPath').text(userid);
        users_arr.push(userid);
      });
      //alert(users_arr);
      $.ajax({
        url: '<?= base_url() ?>/Test_api/moveToCoaching',
        type: 'post',
        data: {
          ids: users_arr
        },
        success: function(data) {
          ajaxBulkUpdate2(users_arr, 'lead_type', 'trash');
          location.reload(true);
        }
      });
    }
  }

  function ajaxBulkUpdate2(users_arr, col, val) {
    //alert(users_arr + ' , ' + col + ' , ' + val);
    var deleteConfirm = true;
    if (deleteConfirm == true) {
      var tbl = 'tbl_users';
      $.ajax({
        url: '<?= base_url() ?>/Admin/ajaxBulkUpdate',
        type: 'post',
        data: {
          ids: users_arr,
          val: val,
          col: col,
          tbl: tbl
        },
        success: function(response) {
          location.reload(true);
        }
      });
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
    var asigned = $('#asigned').val();
    if (f_program != '' || f_country != '' || f_website != '' || f_source != '' || start_date != '' || end_date != '' ||
      followup_date != '' || comment_date != '' || reminder_date != '' || asigned != '') {
      $('#filterBtnDiv').show();
    } else {
      $('#filterBtnDiv').hide();
    }
  }

  function showFormBtnDiv() {
    var name = $('#name').val();
    var father = $('#father').val();
    var email = $('#email').val();
    var mobile = $('#mobile').val();
    if (name != '' || father != '' || email != '' || mobile != '') {
      $('#formBtnDiv').show();
    } else {
      $('#formBtnDiv').hide();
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
        url: "<?php echo base_url(); ?>Admin/updateCourse",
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
    var tbl = 'tbl_users';
    var id = moveToModelId;
    //alert(id+' '+col+' '+val);
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Admin/ajaxUpdate",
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

  function showLtypeBtnDiv() {
    $('#ltypeBtnDiv').toggle();
  }

  function showTeam() {
    $('#CnslrBtnDiv').toggle();
    $('#UniBtnDiv').toggle();
    $('#frnchsBtnDiv').toggle();
  }

  function showCnslrBtnDiv() {
    $('#CnslrBtnDiv').toggle();
  }

  function showUniBtnDiv() {
    $('#UniBtnDiv').toggle();
  }

  function showFrnchsBtnDiv() {
    $('#frnchsBtnDiv').toggle();
  }

  function ajaxBulkUpdate(col, val) {
    if (val == 'trash') {
      var deleteConfirm = confirm("Are you sure?");
    } else {
      var deleteConfirm = true;
    }
    if (deleteConfirm == true) {
      var tbl = 'tbl_users';
      var users_arr = [];
      $(".checkbox:checked").each(function() {
        var userid = $(this).val();
        //$('#showImgPath').text(userid);
        users_arr.push(userid);
      });
      $.ajax({
        url: '<?= base_url() ?>/Admin/ajaxBulkUpdate',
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
          //location.reload(true);
          //$('.selectedRow').fadeOut(1500);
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
      url: '<?= base_url() ?>/Admin/ajaxAsignLeads',
      type: 'post',
      data: {
        ids: users_arr,
        clr_id: clr_id,
        role: role,
        email_to: email_to
      },
      success: function(response) {
        $("#" + clr_id).attr("class", "btn btn-success");
        //location.reload(true);
      }
    });
  }

  function ajaxMarkAsCall(id, col, val) {
    //alert(id+' '+val);
    var tbl = 'tbl_users';
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Admin/ajaxUpdate",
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
          url: "<?php echo base_url(); ?>Admin/setNumber",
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
        $('.sbmtBtndiv').hide();
      }
    });
    $('#check_all').on('click', function() {
      if ($('.checkbox:checked').length > 0) {
        $('#submitBtn').show();
      } else {
        $('#submitBtn').hide();
        $('.sbmtBtndiv').hide();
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

  $(document).ready(function() {
    $('#import_csv').on('submit', function(event) {
      event.preventDefault();
      $.ajax({
        url: "<?php echo base_url(); ?>Admin/import",
        method: "POST",
        data: new FormData(this),
        contentType: false,
        cache: false,
        processData: false,
        beforeSend: function() {
          $('#import_csv_btn').html('Importing...');
        },
        success: function(data) {
          $('#import_csv')[0].reset();
          $('#import_csv_btn').attr('disabled', false);
          $('#import_csv_btn').html('Import Done');
          location.reload(true);
        }
      })
    });
  });

  function showCsvDiv() {
    $('.minus').show();
    $('.csvDiv').show();
    $('.manualDiv').hide();
    $('.plus').hide();
  }

  function showManualDiv() {
    $('.minus').hide();
    $('.csvDiv').hide();
    $('.manualDiv').show();
    $('.plus').show();
  }
</script>