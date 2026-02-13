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
            <?php foreach ($departments as $row) { ?>
              <a href="<?php echo base_url('ad/leads/' . $row->id); ?>" data-toggle="tooltip" class="btn btn-sm <?php echo $c_department_id == $row->id ? 'btn-primary' : 'btn-outline-info'; ?> ">
                <?php echo ucwords($row->name); ?>
              </a>
            <?php } ?>
          </div>
        </div>
        <?php $this->load->view('admin/student-leads-filters'); ?>
        <div class="card">
          <div class="card-header">
            <div style="float:left;" class="mb-3 testingLTList">
              <a href="<?php echo base_url('ad/leads/' . $c_department_id); ?>" data-toggle="tooltip" class="btn btn-sm <?php echo $c_status_lead_type_id == null ? 'btn-primary' : 'btn-outline-info'; ?> ">
                Default
              </a>
              <?php foreach ($lead_types as $row) { ?>
                <a href="<?php echo base_url('ad/leads/' . $c_department_id . '/' . $row->id); ?>" data-toggle="tooltip" class="btn btn-sm <?php echo $c_status_lead_type_id == $row->id ? 'btn-primary' : 'btn-outline-info'; ?> ">
                  <?php echo ucwords($row->name); ?>
                </a>
              <?php } ?>
            </div>
          </div>
          <?php if ($count > 0) { ?>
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
                <option value="followup_date" <?php echo $lead_oc == 'followup_date' ? 'selected' : ''; ?>>Followup Date</option>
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
                    <a class="dropdown-item" href="<?php echo base_url('Admin/export_csv/') ?>">All</a>

                    <a class="dropdown-item" href="<?php echo base_url('AdminLeadExport/exportFilteredLeads/?department_id=' . $department->id); ?>">All from <?php echo $department->name; ?></a>

                    <?php if ($this->uri->segment(4) == null) { ?>
                      <a class="dropdown-item" href="<?php echo base_url('AdminLeadExport/exportFilteredLeads/?department_id=' . $department->id . '&status_lead_type_id=null'); ?>">All from Default</a>
                    <?php } else { ?>
                      <a class="dropdown-item" href="<?php echo base_url('AdminLeadExport/exportFilteredLeads/?department_id=' . $department->id . '&status_lead_type_id=' . $c_lead_type->id); ?>">All from <?php echo $c_lead_type->name; ?></a>
                    <?php } ?>
                  </div>
                </div>
              </div>
            </div>
            <div>
              <div class="card-body">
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

                  $docd = $this->mm->getCount(['std_id' => $row->id], 'student_documents');
                  $callCount = $this->mm->getCount(['std_id' => $row->id], 'lead_followups');
                  $mailsent = $this->mm->getCount(['std_id' => $row->id], 'student_mail_histories');

                  $ln = $this->mm->getAllData10(['student_id' => $row->id], 'lead_notes');
                  $lastFollowUp = $this->mm->getAdminLastFollowUp($row->id);
                ?>
                  <div class="row row-box" id="row<?php echo $row->id; ?>">
                    <div class="col-md-12 col-sm-12">
                      <div class="row button-row">
                        <div class="col-md-12 col-sm-12">
                          <?php echo $i;
                          $i++; ?>. <input type="checkbox" name="selected_id[]" class="checkbox check-chkbox" value="<?php echo $row->id; ?>" />
                          &nbsp;
                          <span class="badge badge-info">Id - <?php echo $row->id; ?></span>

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

                          <?php if ($callCount > 0) { ?>
                            <span class="badge badge-success" data-toggle="tooltip" title="Number of Call">
                              <i class="fa fa-phone" aria-hidden="true"></i> <?php echo $callCount; ?></span>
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

                          <a target="_blank" href="<?php echo base_url('Admin/student/' . $row->id); ?>" data-toggle="tooltip" class="btn btn-outline-nazia btn-sm " title="Go to profile"><i class="align-middle" data-feather="user"></i></a>

                          <a href="javascript:void()" onclick="editInfoModelFunc('<?php echo $row->id; ?>')" data-toggle="modal" data-target="#updateInfoModel" class="btn btn-outline-umair btn-sm " title="Edit"><i class="align-middle" data-feather="edit"></i></a>

                          <a class="btn btn-outline-warning btn-sm" href="https://api.whatsapp.com/send?phone=<?php echo $row->mobile; ?>&text=Hello" target="_blank">
                            <span title="Whatsapp" data-toggle="tooltip"><i style="color:green;" class="align-middle fab fa-fw fa-whatsapp"></i></span>
                          </a>

                          <a class="btn btn-outline-warning btn-sm" href="tel:<?php echo $row->mobile; ?>" target="_blank">
                            <span title="make a call`" data-toggle="tooltip"><i class="fa fa-phone" aria-hidden="true"></i></span>
                          </a>

                          &nbsp;
                          <span id="cas<?php echo $row->id; ?>" class="btn btn-outline-danger btn-sm <?php echo $row->call_answered_status == '0' ? '' : 'hide-this'; ?>" title="Call Not Answered" data-toggle="tooltip">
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
                            <span class="badge badge-info" title="Source : <?php echo $row->source_url; ?>" data-toggle="tooltip"><?php echo $row->event; ?></span>
                          <?php } ?>
                          <?php if ($row->website != '' || $row->website != null) { ?>
                            <span class="badge badge-primary" title="Website" data-toggle="tooltip"><?php echo $row->website; ?></span>
                          <?php } ?>
                          <?php if ($row->neet_qualified != '' || $row->neet_qualified != null) { ?>
                            <span class="badge badge-primary" title="NEET Status" data-toggle="tooltip"><?php echo $row->neet_qualified; ?></span>
                          <?php } ?>
                          <?php if ($row->country != '' || $row->country != null) { ?>
                            <span class="badge badge-warning" title="Country" data-toggle="tooltip"><?php echo $row->country; ?></span>
                          <?php } ?>
                          &nbsp;
                          <span class="fright badge badge-success"><?php echo date('d M, Y - h:i A', strtotime($row->created_at)); ?></span>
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
                                  $wcmed = ['mobile' => $row->mobile, 'trash' => 0];
                                  $cmed = $this->mm->getCount($wcmed, 'leads');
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
                                  $wceed = ['email' => $row->email, 'trash' => 0];
                                  $ceed = $this->mm->getCount($wceed, 'leads');
                                  if ($ceed > 1) {
                                ?>
                                    <span class="badge badge-danger">Dup</span>
                                <?php }
                                } ?>
                              </td>

                              <th>Course</td>
                              <td><?php echo $row->intrested_course ?? $row->preferred_destination; ?></td>
                            </tr>
                            <tr>
                              <th>City</th>
                              <td><?php echo $row->city; ?></td>

                              <th>State</th>
                              <td><?php echo $row->state; ?></td>

                              <th>Neet</th>
                              <td>
                                <span title="Neet Status"><?php echo $row->neet_qualified; ?></span> <span title="Neet Passing Year"><?php echo $row->neet_passing_year; ?></span> <span title="Neet Result"><?php echo $row->neet_result; ?></span>
                              </td>
                              <th>12th Result (%)</th>
                              <td><?php echo $row->intr_result ? $row->intr_result . ' %' : ''; ?> </td>
                            </tr>
                          </table>
                        </div>
                      </div>
                      <div class="row button-row">
                        <div class="col-md-5 col-sm-12">
                          <span class="fleft">
                            <medium id="lfsb<?php echo $row->id; ?>">
                              <?php if ($row->lf_status != null) { ?>
                                <b class="badge badge-warning">
                                  <?php echo $row->lf_status ?? ''; ?>
                                </b>
                              <?php } ?>
                            </medium>
                          </span>
                          &nbsp;
                          <span id="commenttd<?php echo $row->id; ?>">
                            <?php if ($lastFollowUp->lf_comment != '') { ?>
                              <medium class="fleft">
                                <b class="text-danger"><?php echo $lastFollowUp->counsellor_name; ?></b>
                              </medium>
                              <small class="fright"><?php echo date('d M , Y - h:i A', strtotime($lastFollowUp->lf_created_at)); ?></small>
                              <br>
                              <p>
                                <?php echo $lastFollowUp->lf_comment; ?>
                                &nbsp; <small><a onclick="viewAllCommentsList('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-target="#commentListModel" class="badge badge-danger" title="Comments">View All</a></small>
                              </p>
                            <?php } ?>
                          </span>
                        </div>
                        <div class="col-md-4 col-sm-12 vertical-sep">
                          <span id="followuptd<?php echo $row->id; ?>" class="">
                            <?php if ($lastFollowUp->lf_next_follow_up_date != null) { ?>
                              <small style="color:#000" data-toggle="tooltip" title="Next Follow UP Date : <?php echo date('d M , Y', strtotime($lastFollowUp->lf_next_follow_up_date)); ?>">Next Follow-up - <?php echo date('d M , Y', strtotime($lastFollowUp->lf_next_follow_up_date)); ?></small>
                              <?php if ($lastFollowUp->lf_type != '' || $lastFollowUp->lf_status != '') { ?>
                                <br>
                                <small style="color:#5e09e6" data-toggle="tooltip" title="Type : <?php echo $lastFollowUp->lf_type; ?>"><?php echo $lastFollowUp->lf_type; ?></small>&nbsp;|&nbsp;<small style="color:#04b361" data-toggle="tooltip" title="Status : <?php echo $lastFollowUp->lf_status; ?>"><?php echo $lastFollowUp->lf_status; ?></small><br>
                              <?php } ?>
                              <p><?php echo $lastFollowUp->lf_description; ?></p>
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
                                <a href="javascript:void()" onclick="addNotesToApp('<?php echo $row->id; ?>')" data-toggle="modal" data-target="#addNotesToAppModel" class="badge badge-success">Add</a> | <a id="viewNotesBtn<?php echo $row->id; ?>" href="javascript:void()" onclick="viewAppNotes('<?php echo $row->id; ?>')" data-toggle="modal" data-target="#viewNotesToAppModel" class="badge badge-info <?php echo $ln != false ? '' : 'hidden-btn'; ?>">View</a>
                              </medium>
                            </span>
                          </span>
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
                  <!-- <a onclick="showLtypeBtnDiv()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-faraz" title="Move To" value="moveto">Move To <i class="align-middle" data-feather="move"></i></a>
                  <a onclick="moveToBritannica()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-umair" title="Move To Tutelage">Move To Britannica<i class="align-middle" data-feather="move"></i></a>
                  <a onclick="moveToCoaching()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-umair" title="Move To Coaching">Move To Coaching<i class="align-middle" data-feather="move"></i></a> -->
                  <a onclick="showTeam()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-faraz" title="Asign" value="moveto"> Asign <i class="align-middle" data-feather="move"></i></a>
                  <a onclick="showCnslrBtnDiv2()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-faraz" title="Un Asign" value="moveto">Un Asign <i class="align-middle" data-feather="move"></i></a>
                  <a onclick="ajaxBulkUpdate('trash','1')" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-faraz" value="delete" title="Click to delete"><i class="align-middle" data-feather="trash-2"></i> Delete</a>

                  <button type="submit" data-toggle="tooltip" class="btn btn-sm btn-outline-faraz" name="btn_delete1" value="view" title="Send Email">Send Email</button>


                  <a onclick="ajaxBulkUpdate('called','1')" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-faraz" title="Mark as called" value="markcall"><i class="align-middle" data-feather="phone"></i></a>

                  <a onclick="ajaxBulkUpdate('called','0')" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-faraz" title="Mark as not called" value="marknotcall"><i class="align-middle" data-feather="phone-off"></i></a>

                  <a onclick="ajaxBulkUpdate('wapp','1')" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-faraz" title="Mark as whatsapp" value="wapp"><i class="align-middle fab fa-fw fa-whatsapp"></i></a>

                  <a onclick="ajaxBulkUpdate('wapp','0')" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-faraz" title="Remove from Whatsapp" value="uwapp"><i class="align-middle fab fa-fw fa-whatsapp-square"></i></a>

                  <span title="Change Status" data-toggle="tooltip">
                    <a href="javascript:void()" data-toggle="modal" data-target="#bulkFollowUp" class="btn btn-sm btn-outline-info" title="Update Status">Follow-up</a>
                  </span>

                  <a onclick="exportSelectedLeads()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-umair" title="Export" id="exportBtn">Export</a>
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
                  $cnslr = $this->mm->getAllData7(['role' => 'counsellor', 'status' => 1], 'users');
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
                    <a onclick="ajaxAsignLeads('<?php echo $frnchs->id; ?>','franchise','<?php echo $frnchs->email; ?>')" href="javascript:void()" id="<?php echo $frnchs->id; ?>" data-toggle="tooltip" class="btn btn-sm btn-outline-nazia"> <?php echo ucwords($frnchs->name); ?></a>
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
                  $cnslr = $this->mm->getAllData7(array('role' => 'counsellor', 'status' => 1), 'users');
                  foreach ($cnslr as $cnslr) {
                  ?>
                    <a onclick="ajaxUnAsignLeads('<?php echo $cnslr->id; ?>','counsellor','<?php echo $cnslr->email; ?>')" href="javascript:void()" id="uns<?php echo $cnslr->id; ?>" data-toggle="tooltip" class="btn btn-sm btn-outline-warning"> <?php echo ucwords($cnslr->name); ?></a>
                  <?php } ?>
                </div>
                <div class="hidden-btn w100 float-left sbmtBtndiv" id="frnchsBtnDiv2">
                  <hr>
                  <h3 class="text-info">Franchisor</h3>
                  <?php
                  $frnchs = $this->mm->getAllData7(array('role' => 'franchise', 'status' => 1), 'users');
                  foreach ($frnchs as $frnchs) {
                  ?>
                    <a onclick="ajaxUnAsignLeads('<?php echo $frnchs->id; ?>','franchise','<?php echo $frnchs->email; ?>')" href="javascript:void()" id="uns<?php echo $frnchs->id; ?>" data-toggle="tooltip" class="btn btn-sm btn-outline-nazia"> <?php echo ucwords($frnchs->name); ?></a>

                  <?php } ?>
                </div>
                <br><br>
              </div>
            </div>
          <?php } else { ?>
            <div class="card-body">
              <center>
                <h4>No data found</h4>
              </center>
            </div>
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
<form id="exportForm" method="post" action="<?= base_url() ?>/AdminLeads/exportSelectedData">
  <input type="hidden" name="ids" id="ids">
</form>

<?php
$this->load->view('common/changestatusmodel');
$this->load->view('common/viewcommentsmodel');
$this->load->view('common/add-app-notes');
$this->load->view('common/view-app-notes');
$this->load->view('common/bulk-follow-up');
$this->load->view('common/update-info-model');
?>
<!-- END  modal -->
<script>
  getLeadTypeCount();

  function getLeadTypeCount() {
    var c_department_id = '<?php echo $c_department_id; ?>';
    var clt = '<?php echo $clt; ?>';
    //alert(c_department_id);
    $.ajax({
      url: "<?= base_url('AdminLeads/getLeadTypeCount'); ?>",
      type: "post",
      data: {
        c_department_id: c_department_id,
        clt: clt,
      },
      success: function(response) {
        $('.testingLTList').html(response);
        //alert(response);
      }
    });
  }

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

  function viewAllCommentsList(id) {
    //alert(id);
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/viewAllCommentsListAdmin",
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

  // function showLtypeBtnDiv() {
  //   $('#ltypeBtnDiv').toggle();
  // }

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
      var tbl = 'leads';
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
      var tbl = 'leads';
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
      var tbl = 'leads';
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
  var moveToModelId;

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
    if (col == 'trash') {
      var deleteConfirm = confirm("Are you sure?");
    } else {
      var deleteConfirm = true;
    }
    if (deleteConfirm == true) {
      var tbl = 'leads';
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
    var tbl = 'leads';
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



  function exportSelectedLeads() {
    var users_arr = [];
    $(".checkbox:checked").each(function() {
      var userid = $(this).val();
      users_arr.push(userid);
    });

    // Set the value of hidden input
    $('#ids').val(users_arr);

    // Submit the form
    $('#exportForm').submit();
  }

  function exportSelectedLeadsss() {
    var users_arr = [];
    $(".checkbox:checked").each(function() {
      var userid = $(this).val();
      //$('#showImgPath').text(userid);
      users_arr.push(userid);
    });
    $.ajax({
      url: '<?= base_url() ?>/AdminLeads/exportSelectedData',
      type: 'post',
      data: {
        ids: users_arr,
      },
      success: function(response) {
        $("#exportBtn").attr("class", "btn btn-success");
        //location.reload(true);
      }
    });
  }
</script>