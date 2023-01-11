<?php
$col1 = 'loginid';
$val1 = $this->uri->segment(3);
$tbl1 = 'users';
$counsellor = $this->mm->getAllData3($col1, $val1, $tbl1);

if (isset($_SESSION['limit_per_page'])) {
	$limit_per_page = $_SESSION['limit_per_page'];
} else {
	$limit_per_page = '10';
}

if (isset($_SESSION['cl_leadtype'])) {
	$cl_leadtype = $_SESSION['cl_leadtype'];
} else {
	$cl_leadtype = 'new';
}
?>
<div class="tab-pane fade show active" id="asignlead" role="tabpanel">
  <div class="card">
    <div class="card-header">
      <div style="float:left;" class="mb-3">
        <?php if (isset($_SESSION['cl_program'])) { ?>
        <a href="javascript:void()" onclick="myfunction3('cl_program')" data-toggle="tooltip"
          class="btn btn-outline-faraz"> <?php echo $_SESSION['cl_program']; ?> <i class="align-middle"
            data-feather="x"></i></a>
        <?php } ?>
        <?php if (isset($_SESSION['cl_country'])) { ?>
        <a href="javascript:void()" onclick="myfunction3('cl_country')" data-toggle="tooltip"
          class="btn btn-outline-faraz"> <?php echo $_SESSION['cl_country']; ?> <i class="align-middle"
            data-feather="x"></i></a>
        <?php } ?>
        <?php if (isset($_SESSION['cl_state'])) { ?>
        <a href="javascript:void()" onclick="myfunction3('cl_state')" data-toggle="tooltip"
          class="btn btn-outline-faraz"> <?php echo $_SESSION['cl_state']; ?> <i class="align-middle"
            data-feather="x"></i></a>
        <?php } ?>
        <?php if (isset($_SESSION['cl_start_date'])) { ?>
        <a href="javascript:void()" onclick="myfunction3('cl_start_date')" data-toggle="tooltip"
          class="btn btn-outline-faraz">From : <?php echo $_SESSION['cl_start_date']; ?> <i class="align-middle"
            data-feather="x"></i></a>
        <?php } ?>
        <?php if (isset($_SESSION['cl_end_date'])) { ?>
        <a href="javascript:void()" onclick="myfunction3('cl_end_date')" data-toggle="tooltip"
          class="btn btn-outline-faraz">To : <?php echo $_SESSION['cl_end_date']; ?> <i class="align-middle"
            data-feather="x"></i></a>
        <?php } ?>
      </div>
      <div style="float:right;" class="mb-3">
        <?php if (isset($_SESSION['cl_program']) || isset($_SESSION['cl_country']) || isset($_SESSION['cl_state']) || isset($_SESSION['cl_start_date']) || isset($_SESSION['cl_end_date'])) { ?>
        <a href="javascript:void()" onclick="myfunction4()" data-toggle="tooltip" class="btn btn-outline-success"> Clear
          All <i class="align-middle" data-feather="x"></i></a>
        <?php } ?>

      </div>
    </div>
    <div class="card-body">
      <div class="row">
        <div class="col-md-12">
          <div class="card-body">
            <form action="<?php echo base_url('Admin/filterByCl/' . $this->uri->segment(3)) ?>" id="filterForm"
              method="post">
              <input type="hidden" name="retpath" value="<?php echo $this->uri->uri_string(); ?>">
              <div class="row">
                <div class="form-group col-md-3 col-sm-12">
                  <label class="form-label" for="program">
                    Program</label>
                  <select name="program" class="form-control mb-2 mr-sm-2 select2" data-toggle="select2" id="program">
                    <option value="">Select Program</option>
                    <?php
										$order = array('intrested_course' => 'ASC',);
										$where = array('intrested_course !=' => '',);
										$tbl = 'tbl_users';
										$groupby = 'intrested_course';
										$program = $this->mm->getDataByGroup2($where, $order, $tbl, $groupby);
										foreach ($program as $row) {
										?>
                    <option value="<?php echo $row->intrested_course; ?>"><?php echo ucwords($row->intrested_course); ?>
                    </option>
                    <?php } ?>
                  </select>
                </div>
                <div class="form-group col-md-3 col-sm-12">
                  <label class="form-label" for="country">
                    Country</label>
                  <select name="country" class="form-control mb-2 mr-sm-2 select2" id="country">
                    <option value="">Select Country</option>
                    <?php
										$order = array('country' => 'ASC',);
										$where = array('country !=' => '',);
										$tbl = 'tbl_users';
										$groupby = 'country';
										$program = $this->mm->getDataByGroup2($where, $order, $tbl, $groupby);
										foreach ($program as $row) {
										?>
                    <option value="<?php echo $row->country; ?>"><?php echo ucwords($row->country); ?></option>
                    <?php } ?>
                  </select>
                </div>
                <div class="form-group col-md-3 col-sm-12">
                  <label class="form-label" for="state">
                    State</label>
                  <select name="state" class="form-control mb-2 mr-sm-2 select2" id="state">
                    <option value="">Select State</option>
                    <?php
										$order = array('state' => 'ASC',);
										$where = array('state !=' => '',);
										$tbl = 'tbl_users';
										$groupby = 'state';
										$program = $this->mm->getDataByGroup2($where, $order, $tbl, $groupby);
										foreach ($program as $row) {
										?>
                    <option value="<?php echo $row->state; ?>"><?php echo ucwords($row->state); ?></option>
                    <?php } ?>
                  </select>
                </div>
                <div class="form-group col-md-3 col-sm-12">
                  <label class="form-label" for="start_date">
                    Start Date</label>
                  <input type="date" name="start_date" id="start_date" class="form-control">
                </div>
                <div class="form-group col-md-3 col-sm-12">
                  <label class="form-label" for="end_date">
                    End Date</label>
                  <input type="date" name="end_date" id="end_date" class="form-control">
                </div>
              </div>
              <div class="row">
                <div class="form-group col-md-4">

                  <button type="submit" id="filterBtn" onclick="showLoad()" class="btn btn-primary mb-2">Fetch</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="card">
    <div class="card-header">
      <div style="float:left;" class="mb-3">
        <?php
				$fixlt = array('new', 'ongoing', 'finished');
				//print_r($fixlt);die();
				?>
        <?php
				foreach ($fixlt as $fixlt) {
					//die();
					$whr = array(
						'clr_id' => $counsellor->id,
						'lead_type' => $fixlt
					);
					if (isset($_SESSION['cl_start_date'])) {
						$whr['created_on >='] = $_SESSION['cl_start_date'];
					}
					if (isset($_SESSION['cl_end_date'])) {
						$whr['created_on <='] = $_SESSION['cl_end_date'];
					}
					$tbllead = 'asigned_leads';
					$al = $this->mm->getAllData7($whr, $tbllead);
					//print_r($al);die();
					$room_id = array();
					foreach ($al as $row1) {
						$room_id[] = $row1->std_id;
					}
					$room = implode(",", $room_id);
					$ids = explode(",", $room);
					//print_r($ids);//die();
					$tbl2d = 'tbl_users';
					if (isset($_SESSION['cl_program'])) {
						$wc['intrested_course'] = $_SESSION['cl_program'];
					}
					if (isset($_SESSION['cl_state'])) {
						$wc['state'] = $_SESSION['cl_state'];
					}
					if (isset($_SESSION['cl_country'])) {
						$wc['country'] = $_SESSION['cl_country'];
					}
					if ($wc['intrested_course'] == '' && $wc['state'] == '' && $wc['country'] == '') {
						$numofnewlead = $this->mm->getCount4($ids, $tbl2d);
					} else {
						$numofnewlead = $this->mm->getCount3($ids, $wc, $tbl2d);
					}
				?>
        <a href="javascript:void()" onclick="myfunction2('<?php echo $fixlt; ?>')" data-toggle="tooltip"
          class="btn btn-sm <?php echo $cl_leadtype == $fixlt ? 'btn-success' : 'btn-outline-warning'; ?>"><?php echo $fixlt; ?>
          (<?php echo $numofnewlead; ?>)</a>
        <?php } ?>

        <?php
				$tbl = 'tbl_leadtype';
				$wlo = array('userid' => $counsellor->id);
				$leadtype = $this->mm->getAllData7($wlo, $tbl);
				//print_r($leadtype);die();
				foreach ($leadtype as $row) {
					$whr = array(
						'clr_id' => $counsellor->id,
						'lead_type' => $row->slug
					);
					if (isset($_SESSION['cl_start_date'])) {
						$whr['created_on >='] = $_SESSION['cl_start_date'];
					}
					if (isset($_SESSION['cl_end_date'])) {
						$whr['created_on <='] = $_SESSION['cl_end_date'];
					}
					$tbllead = 'asigned_leads';
					//$al = $this->mm->getAllData7($whr,$tbllead);
					$al = $this->mm->getAllData7($whr, $tbllead);
					//print_r($al);die();
					$room_id = array();
					foreach ($al as $row1) {
						$room_id[] = $row1->std_id;
					}
					$room = implode(",", $room_id);
					$ids = explode(",", $room);
					//print_r($ids);//die();
					$tbl2d = 'tbl_users';
					if (isset($_SESSION['cl_program'])) {
						$wc['intrested_course'] = $_SESSION['cl_program'];
					}
					if (isset($_SESSION['cl_state'])) {
						$wc['state'] = $_SESSION['cl_state'];
					}
					if (isset($_SESSION['cl_country'])) {
						$wc['country'] = $_SESSION['cl_country'];
					}
					if ($wc['intrested_course'] == '' && $wc['state'] == '' && $wc['country'] == '') {
						$numofnewlead = $this->mm->getCount4($ids, $tbl2d);
					} else {
						$numofnewlead = $this->mm->getCount3($ids, $wc, $tbl2d);
					}
				?>
        <a href="javascript:void()" onclick="myfunction2('<?php echo $row->slug; ?>')" data-toggle="tooltip"
          class="btn btn-sm <?php echo $cl_leadtype == $row->slug ? 'btn-success' : 'btn-outline-warning'; ?>">
          <?php echo ucwords($row->title); ?> (<?php echo $numofnewlead; ?>)</a>
        <?php } ?>
      </div>
    </div>
    <div class="card-header">
      <label>
        Show
        <select name="limit_per_page" id="limit_per_page">
          <option value="10" <?php if ($limit_per_page == '10') {
																echo "selected";
															} ?>>10</option>
          <option value="25" <?php if ($limit_per_page == '25') {
																echo "selected";
															} ?>>25</option>
          <option value="50" <?php if ($limit_per_page == '50') {
																echo "selected";
															} ?>>50</option>
          <option value="100" <?php if ($limit_per_page == '100') {
																echo "selected";
															} ?>>100</option>
          <option value="150" <?php if ($limit_per_page == '150') {
																echo "selected";
															} ?>>150</option>
          <option value="200" <?php if ($limit_per_page == '200') {
																echo "selected";
															} ?>>200</option>
        </select>
        entries
      </label>
      <div style="float:right;display:none;" class="mb-3">
        <div class="btn-group btn-group-sm">
          <a class="btn btn-outline-warning btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            Export <i class="align-middle" data-feather="chevron-down"></i>
          </a>
          <div class="dropdown-menu dropdown-menu-right">
            <!-- <a class="dropdown-item" href="<?php echo base_url('Admin/export_csv/') ?>"><i class="align-middle" data-feather="download"></i>&nbsp;Download All</a> -->
            <a class="dropdown-item" href="<?php echo base_url('Admin/asign_export_csv2/' . $counsellor->id) ?>"><i
                class="align-middle" data-feather="download"></i>&nbsp;download all from
              <?php echo $this->uri->segment(3);  ?></a>
          </div>
        </div>
      </div>
    </div>
    <form name="actionForm" action="<?php echo base_url('Admin/Test/' . $this->uri->segment(3)); ?>" method="post"
      enctype="multipart/form-data" id="bigForm" />
    <div class="card-body">
      <table id="" class="table table-striped" style="font-size:12px;">
        <thead>
          <tr>
            <th><input type="checkbox" name="check_all" id="check_all" value="" /></th>
            <th>S.No.</th>
            <th>Action</th>
            <th>Date</th>
            <th>Contact</th>
            <th>Comment</th>
            <th>Follow up</th>
          </tr>
        </thead>
        <tbody>
          <?php
					$whr = array(
						'clr_id' => $counsellor->id,
						'lead_type' => $cl_leadtype
					);
					if (isset($_SESSION['cl_start_date'])) {
						$whr['created_on >='] = $_SESSION['cl_start_date'];
					}
					if (isset($_SESSION['cl_end_date'])) {
						$whr['created_on <='] = $_SESSION['cl_end_date'];
					}
					$tbllead = 'asigned_leads';
					$al = $this->mm->getAllData7($whr, $tbllead);
					$room_id = array();
					foreach ($al as $row1) {
						$room_id[] = $row1->std_id;
					}
					$room = implode(",", $room_id);
					$ids = explode(",", $room);
					//print_r($ids);
					if (isset($_SESSION['cl_program'])) {
						$wd['intrested_course'] = $_SESSION['cl_program'];
					}
					if (isset($_SESSION['cl_state'])) {
						$wd['state'] = $_SESSION['cl_state'];
					}
					if (isset($_SESSION['cl_country'])) {
						$wd['country'] = $_SESSION['cl_country'];
					}
					$tbl = 'tbl_users';


					if (isset($_SESSION['page_number'])) {
						$page_number = $_SESSION['page_number'];
					} else {
						$page_number = 1;
					}
					$page = is_numeric($page_number) ? ($page_number - 1) : 0;

					if ($wc['intrested_course'] == '' && $wc['state'] == '' && $wc['country'] == '') {
						$count = $this->mm->getCount4($ids, $tbl);
						$sl = $this->mm->getAllAsignLead2PerPage($limit_per_page, $page * $limit_per_page, $ids, $tbl);
					} else {
						$count = $this->mm->getCount3($ids, $wd, $tbl);
						$sl = $this->mm->getAllAsignLeadPerPage($limit_per_page, $page * $limit_per_page, $ids, $wd, $tbl);
					}
					if ($page_number == '') {
						$pn = 1;
					} else {
						$pn = $page_number;
					}
					$start = ((($pn - 1) * $limit_per_page) + 1);
					$tp = intval(($count / $limit_per_page));
					if ($count > $limit_per_page * $tp) {
						$tp = $tp + 1;
					}
					if ($pn == $tp) {
						$end = $count;
					} else {
						$end = $start + ($limit_per_page - 1);
					}
					$i = $start;
					foreach ($sl as $row) {
						$t = 'tbl_reminder';
						$wr = array('std_id' => $row->id, 'status' => '0');
						$setrem = $this->mm->getCount($wr, $t);
						$t2 = 'tbl_mails';
						$wr2 = array('std_id' => $row->id);
						$mailsent = $this->mm->getCount($wr2, $t2);
						$t3 = 'asigned_leads';
						$wr3 = array(
							'std_id' => $row->id,
							'clr_id' => $counsellor->id
						);
						$leadDet = $this->mm->getAllData10($wr3, $t3);
					?>
          <tr id="row<?php echo $row->id; ?>">
            <td><input type="checkbox" name="selected_id[]" class="checkbox" value="<?php echo $row->id; ?>" /></td>
            <td>
              <?php echo $i;
								$i++; ?>
              <?php if ($leadDet->called == 1) { ?>
              <span title="Called" data-toggle="tooltip"><i style="color:green;" class="align-middle"
                  data-feather="phone-outgoing"></i></span>
              <?php } ?>
              <?php if ($leadDet->wapp == 1) { ?>
              <span title="Whatsapp" data-toggle="tooltip"><i style="color:green;"
                  class="align-middle fab fa-fw fa-whatsapp"></i></span>
              <?php } ?>
              <?php if ($setrem > 0) { ?>
              <span title="On Reminder" data-toggle="tooltip"><i style="color:green;" class="align-middle"
                  data-feather="bell"></i></span>
              <?php } ?>
              <?php if ($mailsent > 0) { ?>
              <span title="Mail Sent" data-toggle="tooltip"><i style="color:green;" class="align-middle"
                  data-feather="mail"></i></span>
              <?php } ?>
              <?php
								$t3 = 'asigned_leads';
								$wr3 = array('std_id' => $row->id);
								$ord = array('id' => 'ASC');
								$groupby = 'clr_id';
								$asnl = $this->mm->getDataByGroup2($wr3, $ord, $t3, $groupby);
								foreach ($asnl as $asnl) {
									$clr_id = $asnl->clr_id;
									$clr = $this->mm->getAllData3('id', $clr_id, 'users');
								?>
              <span title="Asigned to <?= $clr->name; ?> (<?= $clr->loginid; ?>)" data-toggle="tooltip"><i
                  style="color:green;" class="align-middle" data-feather="user-plus"></i></span>
              <?php } ?>
            </td>
            <td>
              <a href="<?php echo base_url('Admin/User/' . $row->id); ?>" data-toggle="tooltip"
                class="btn btn-outline-warning btn-sm" title="Go to profile"><i class="align-middle"
                  data-feather="user"></i></a>
              <a onclick="DeleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip"
                class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle"
                  data-feather="trash"></i></a>
            </td>
            <td>
              <?php echo date('d M, Y', strtotime($leadDet->created_on)); ?>
            </td>
            <td>
              <?php echo ucwords($row->name); ?><br>
              <?php echo $row->email; ?><br>
              <?php echo $row->mobile; ?><br>
              <?php echo $row->intrested_course; ?>
            </td>
            <td>
              <?php
								$wcmnt = array('std_id' => $row->id);
								$oc = 'id';
								$ov = 'DESC';
								$lc = $this->mm->getAllData10($wcmnt, 'tbl_comment');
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
              <a href="javascript:void()" data-toggle="modal" data-target="#commentListModel<?php echo $row->id; ?>"
                class="" title="Comments">View All</a>
              <?php } ?>
            </td>
            <td>
              <?php
								$wcmnt = array('std_id' => $row->id);
								$oc = 'id';
								$ov = 'DESC';
								//$lc = $this->mm->getDataByGroupOrder($wcmnt,$oc,$ov,'tbl_comment',$gbycmnt);
								$lr = $this->mm->getAllData10($wcmnt, 'tbl_followup');
								if ($lr != false) {
									$usrid = $lr->userid;
									$cnsl = $this->mm->getDataById($usrid, 'users');
								?>
              <small>
                <b class="text-danger"><?php echo $cnsl->name; ?></b>
              </small>
              <br>
              <small style="color:#000" data-toggle="tooltip"
                title="created on : <?php echo date('d M , Y - h:i A', strtotime($lr->created_on)); ?>"><?php echo date('d M , Y - h:i A', strtotime($lr->created_on)); ?></small>
              <br>
              <small style="color:#000" data-toggle="tooltip"
                title="Next Follow UP Date : <?php echo date('d M , Y', strtotime($lr->followup_date)); ?>"><?php echo date('d M , Y', strtotime($lr->followup_date)); ?></small>
              <br>
              <small style="color:#5e09e6" data-toggle="tooltip"
                title="Type : <?php echo $lr->type; ?>"><?php echo $lr->type; ?></small>&nbsp;|&nbsp;<small
                style="color:#04b361" data-toggle="tooltip"
                title="Status : <?php echo $lr->f_status; ?>"><?php echo $lr->f_status; ?></small><br>
              <p style="width:200px"><?php echo $lr->description; ?></p>
              <a href="javascript:void()" data-toggle="modal" data-target="#followupListModel<?php echo $row->id; ?>"
                class="" title="Comments">View All</a>
              <?php } ?>
            </td>
            <div class="modal fade" id="commentListModel<?php echo $row->id; ?>" tabindex="-1" role="dialog"
              aria-hidden="true">
              <div class="modal-dialog modal-md" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">Comments</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body m-3">
                    <div class="row">
                      <div class="col-md-12">
                        <div id="cmntDiv">
                          <?php
														$wcmnt = array('std_id' => $row->id);
														$oc = 'userid';
														$ov = 'admin';
														$gbycmnt = 'userid';
														$allCommenor = $this->mm->getDataByGroupOrder($wcmnt, $oc, $ov, 'tbl_comment', $gbycmnt);
														foreach ($allCommenor as $allCommenor) {
															$usrid = $allCommenor->userid;
															if ($usrid != 'admin') {
																$cnsl = $this->mm->getDataById($usrid, 'users');
															}
														?>
                          <div class="card flex-fill w-100">
                            <div class="card-header">
                              <h5 class="card-title mb-0">Comments by <?php if ($usrid != 'admin') {
																																						echo $cnsl->name;
																																					} else {
																																						echo "Admin";
																																					} ?></h5>
                            </div>
                            <div class="card-body">
                              <ul class="timeline">
                                <?php
																		$wl = array(
																			'std_id' => $row->id,
																			'userid' => $allCommenor->userid
																		);
																		$tbl = 'tbl_comment';
																		$sl = $this->mm->getAllData7($wl, $tbl);
																		foreach ($sl as $sl) {
																		?>
                                <li class="timeline-item">
                                  <strong><?php echo date('d M , Y - h:i A', strtotime($sl->created_on)); ?></strong>
                                  <p><?php echo $sl->comment; ?></p>
                                </li>
                                <?php } ?>
                              </ul>
                            </div>
                          </div>
                          <?php } ?>
                        </div>
                      </div>
                    </div>
                  </div>

                </div>
              </div>
            </div>
            <div class="modal fade" id="followupListModel<?php echo $row->id; ?>" tabindex="-1" role="dialog"
              aria-hidden="true">
              <div class="modal-dialog modal-md" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">Follow-up</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body m-3">
                    <div class="row">
                      <div class="col-md-12">
                        <div id="cmntDiv">
                          <?php
														$wcmnt = array('std_id' => $row->id);
														$oc = 'userid';
														$ov = 'ASC';
														$gbycmnt = 'userid';
														$allCommenor = $this->mm->getDataByGroupOrder($wcmnt, $oc, $ov, 'tbl_followup', $gbycmnt);
														foreach ($allCommenor as $allCommenor) {
															$usrid = $allCommenor->userid;
															$cnsl = $this->mm->getDataById($usrid, 'users');
														?>
                          <div class="card flex-fill w-100">
                            <div class="card-header">
                              <h5 class="card-title mb-0"><?php echo $cnsl->name; ?></h5>
                            </div>
                            <div class="card-body">
                              <ul class="timeline">
                                <?php
																		$wl = array(
																			'std_id' => $row->id,
																			'userid' => $allCommenor->userid
																		);
																		$tbl = 'tbl_followup';
																		$sl = $this->mm->getDataByOW('id', 'desc', $wl, $tbl);
																		foreach ($sl as $sl) {
																		?>
                                <li class="timeline-item">
                                  <strong><?php echo date('d M , Y', strtotime($sl->followup_date)); ?></strong><br>
                                  <small style="color:#5e09e6" data-toggle="tooltip"
                                    title="Type : <?php echo $sl->type; ?>"><?php echo $sl->type; ?></small>&nbsp;|&nbsp;<small
                                    style="color:#04b361" data-toggle="tooltip"
                                    title="Status : <?php echo $sl->f_status; ?>"><?php echo $sl->f_status; ?></small><br>
                                  <p><?php echo $sl->description; ?></p>
                                </li>
                                <?php } ?>
                              </ul>
                            </div>
                          </div>
                          <?php } ?>
                        </div>
                      </div>
                    </div>
                  </div>

                </div>
              </div>
            </div>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
    <div class="card-body">
      <div style="float:left;" class="mb-3">
        <?php echo 'Showing ' . $start . ' to ' . $end . ' of ' . $count . ' entries'; ?>
      </div>
      <div style="float:right;" class="mb-3">
        <?php
				if ($page_number == '') {
					$segment4 = 1;
				} else {
					$segment4 = $page_number;
				}
				$count;
				$tp = intval(($count / $limit_per_page) + 1);
				$ppage = $segment4 - 1;
				$npage = $segment4 + 1;

				$b1 = $segment4 - 2;
				$b2 = $segment4 - 1;
				$b3 = $segment4;
				$b4 = $segment4 + 1;
				$b5 = $segment4 + 2;
				?>
        <ul class="pagination pagination-md">
          <?php if ($ppage > 0) { ?>
          <li class="page-item"><a class="page-link" href="javascript:void()"
              onclick="myfunction(<?php echo $ppage; ?>)"><i class="fas fa-angle-left"></i></a></li>
          <?php } ?>

          <?php if ($b1 > 0) { ?>
          <li class="page-item"><a class="page-link" href="javascript:void()"
              onclick="myfunction(<?php echo $b1; ?>)"><?php echo $b1; ?></a></li>
          <?php } ?>
          <?php if ($b2 > 0) { ?>
          <li class="page-item"><a class="page-link" href="javascript:void()"
              onclick="myfunction(<?php echo $b2; ?>)"><?php echo $b2; ?></a></li>
          <?php } ?>
          <?php if ($b3 > 0) { ?>
          <li class="page-item active"><a class="page-link" href="javascript:void()"
              onclick="myfunction(<?php echo $b3; ?>)"><?php echo $b3; ?></a></li>
          <?php } ?>
          <?php if ($b4 < $tp) { ?>
          <li class="page-item"><a class="page-link" href="javascript:void()"
              onclick="myfunction(<?php echo $b4; ?>)"><?php echo $b4; ?></a></li>
          <?php } ?>
          <?php if ($b5 < $tp) { ?>
          <li class="page-item"><a class="page-link" href="javascript:void()"
              onclick="myfunction(<?php echo $b5; ?>)"><?php echo $b5; ?></a></li>
          <?php } ?>
          <?php if ($npage <= $tp) { ?>
          <li class="page-item"><a class="page-link" href="javascript:void()"
              onclick="myfunction(<?php echo $npage; ?>)"><i class="fas fa-angle-right"></i></a></li>
          <?php } ?>
        </ul>
      </div>
    </div>
    <div class="card-body">
      <div style="display:none;float:left;" class="mb-3" id="submitBtn">
        <a onclick="ajaxBulkDelete()" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-faraz"
          value="delete" title="Click to delete" id="deleteBulkBtn"><i class="align-middle" data-feather="trash-2"></i>
          Un Asign</a>
        <a onclick="showCnslrBtnDiv()" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-faraz"
          title="Asign to counsellor" value="moveto">Asign to <i class="align-middle" data-feather="move"></i></a>
        <!-- <button onclick="return confirm('Are you sure?')" type="submit" data-toggle="tooltip" class="btn btn-outline-faraz" name="btn_delete1" value="delete" title="Click to delete"><i class="align-middle" data-feather="trash-2"></i> Delete</button> -->

        <!-- <button type="submit" data-toggle="tooltip" class="btn btn-outline-faraz" name="btn_delete1" value="view" title="Send Email">Send Email</button> -->

        <!-- <button type="submit" data-toggle="tooltip" class="btn btn-outline-faraz" name="btn_delete1" title="Mark as called" value="markcall"><i class="align-middle" data-feather="phone"></i></button>

        	<button type="submit" data-toggle="tooltip" class="btn btn-outline-faraz" name="btn_delete1" title="Mark as not called" value="marknotcall"><i class="align-middle" data-feather="phone-off"></i></button> -->

      </div>
      <div class="hidden-btn w100 float-left sbmtBtndiv" id="CnslrBtnDiv">
        <hr>
        <?php
				$cnslr = $this->mm->getAllData7(array('role' => 'counsellor'), 'users');
				foreach ($cnslr as $cnslr) {
				?>
        <a onclick="ajaxAsignLeads('<?php echo $cnslr->id; ?>','counsellor','<?php echo $cnslr->email; ?>')"
          href="javascript:void()" id="<?php echo $cnslr->id; ?>" data-toggle="tooltip" class="btn btn-outline-warning">
          <?php echo ucwords($cnslr->name); ?></a>
        <?php } ?>
      </div>
      <div class="hidden-btn w100 float-left sbmtBtndiv" id="frnchsBtnDiv">
        <hr>
        <?php
				$frnchs = $this->mm->getAllData7(array('role' => 'franchise'), 'users');
				foreach ($frnchs as $frnchs) {
				?>
        <a onclick="ajaxAsignLeads('<?php echo $frnchs->id; ?>','franchise','<?php echo $frnchs->email; ?>')"
          href="javascript:void()" id="<?php echo $frnchs->id; ?>" data-toggle="tooltip"
          class="btn btn-outline-warning"> <?php echo ucwords($frnchs->name); ?></a>
        <?php } ?>
      </div>
    </div>
    </form>
  </div>
</div>
<script>
function showCnslrBtnDiv() {
  $('#CnslrBtnDiv').toggle();
  $('#frnchsBtnDiv').toggle();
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

function DeleteAjax(id) {
  //alert(id);
  var tbl = 'asigned_leads';
  var clr_id = '<?php echo $counsellor->id; ?>';
  //var deleteConfirm = confirm("Are you sure?");
  //if (deleteConfirm == true) {
  if (id != '') {
    $.ajax({
      url: "<?php echo base_url(); ?>Admin/DeleteAjaxAsignLead",
      method: "POST",
      data: {
        id: id,
        tbl: tbl,
        clr_id: clr_id
      },
      success: function(data) {
        $('#row' + id).remove();
      }
    });
  }
  //}
}

function ajaxBulkDelete() {
  var deleteConfirm = confirm("Are you sure?");
  var clr_id = '<?php echo $counsellor->id; ?>';
  if (deleteConfirm == true) {
    $('#deleteBulkBtn').html('Deleting...');
    var tbl = 'asigned_leads';
    var users_arr = [];
    $(".checkbox:checked").each(function() {
      var userid = $(this).val();
      //$('#showImgPath').text(userid);
      users_arr.push(userid);
    });
    //alert(clr_id+' '+tbl+' '+users_arr);
    $.ajax({
      url: '<?= base_url() ?>/Admin/ajaxAsignLeadDelete',
      type: 'post',
      data: {
        ids: users_arr,
        tbl: tbl,
        clr_id: clr_id
      },
      success: function(response) {
        location.reload(true);
      }
    });
  }
}
</script>
