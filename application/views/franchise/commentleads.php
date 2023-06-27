<?php
if (isset($_SESSION['limit_per_page'])) {
  $limit_per_page = $_SESSION['limit_per_page'];
} else {
  $limit_per_page = '50';
}
if (isset($_SESSION['lead_oc'])) {
  $lead_oc = $_SESSION['lead_oc'];
} else {
  $lead_oc = 'id';
}
if (isset($_SESSION['lead_ov'])) {
  $lead_ov = $_SESSION['lead_ov'];
} else {
  $lead_ov = 'DESC';
}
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
      <div class="col-12">
        <div class="card hidden-btn">
          <div class="card-header">
            <div style="float:left;" class="mb-3">
              <?php if (isset($_SESSION['program'])) { ?>
                <a href="<?php echo base_url("Admin/Clear/program/" . $this->uri->segment(3)) ?>" data-toggle="tooltip" class="btn btn-outline-faraz"> <?php echo $_SESSION['program']; ?> <i class="align-middle" data-feather="x"></i></a>
              <?php } ?>
              <?php if (isset($_SESSION['country'])) { ?>
                <a href="<?php echo base_url("Admin/Clear/country/" . $this->uri->segment(3)) ?>" data-toggle="tooltip" class="btn btn-outline-faraz loaderClass"> <?php echo $_SESSION['country']; ?> <i class="align-middle" data-feather="x"></i></a>
              <?php } ?>
              <?php if (isset($_SESSION['start_date'])) { ?>
                <a href="<?php echo base_url("Admin/Clear/start_date/" . $this->uri->segment(3)) ?>" data-toggle="tooltip" class="btn btn-outline-faraz loaderClass"> <?php echo $_SESSION['start_date']; ?> <i class="align-middle" data-feather="x"></i></a>
              <?php } ?>
              <?php if (isset($_SESSION['end_date'])) { ?>
                <a href="<?php echo base_url("Admin/Clear/end_date/" . $this->uri->segment(3)) ?>" data-toggle="tooltip" class="btn btn-outline-faraz loaderClass"> <?php echo $_SESSION['end_date']; ?> <i class="align-middle" data-feather="x"></i></a>
              <?php } ?>
              <?php if (isset($_SESSION['website'])) { ?>
                <a href="<?php echo base_url("Admin/Clear/website/" . $this->uri->segment(3)) ?>" data-toggle="tooltip" class="btn btn-outline-faraz loaderClass"> <?php echo $_SESSION['website']; ?> <i class="align-middle" data-feather="x"></i></a>
              <?php } ?>
              <?php if (isset($_SESSION['source'])) { ?>
                <a href="<?php echo base_url("Admin/Clear/source/" . $this->uri->segment(3)) ?>" data-toggle="tooltip" class="btn btn-outline-faraz loaderClass"> <?php echo $_SESSION['source']; ?> <i class="align-middle" data-feather="x"></i></a>
              <?php } ?>
            </div>
            <div style="float:right;" class="mb-3">
              <?php if (isset($_SESSION['program']) || isset($_SESSION['country']) || isset($_SESSION['website']) || isset($_SESSION['start_date']) || isset($_SESSION['end_date']) || isset($_SESSION['source'])) { ?>
                <a href="<?php echo base_url("Admin/ClearAll/" . $this->uri->segment(3)) ?>" data-toggle="tooltip" class="btn btn-outline-success loaderClass"> Clear All <i class="align-middle" data-feather="x"></i></a>
              <?php } ?>
            </div>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-12">
                <div class="card-body">
                  <form action="<?php echo base_url('Admin/setFilterForCmntLeads/'); ?>" id="filterForm" method="post">
                    <div class="row">
                      <div class="form-group col-md-4 col-sm-12 hidden-btn">
                        <label class="form-label" for="program">
                          Program</label>
                        <select name="program" class="form-control mb-2 mr-sm-2 select2" id="f_program" onchange="showFilterBtnDiv()">
                          <option value="">Select Program</option>
                          <?php
                          $order = array('intrested_course' => 'ASC',);
                          $where = array('intrested_course !=' => '',);
                          $tbl = 'tbl_users';
                          $groupby = 'intrested_course';
                          $program = $this->mm->getDataByGroup2($where, $order, $tbl, $groupby);
                          foreach ($program as $row) {
                          ?>
                            <option value="<?php echo $row->intrested_course; ?>"><?php echo ucwords($row->intrested_course); ?></option>
                          <?php } ?>
                        </select>
                      </div>
                      <div class="form-group col-md-4 col-sm-12 hidden-btn">
                        <label class="form-label" for="country">
                          Country</label>
                        <select name="country" class="form-control mb-2 mr-sm-2 select2" id="f_country" onchange="showFilterBtnDiv()">
                          <option value="">Select Country</option>
                          <?php
                          $order = array('nationality' => 'ASC',);
                          $where = array('nationality !=' => '',);
                          $tbl = 'tbl_users';
                          $groupby = 'nationality';
                          $program = $this->mm->getDataByGroup2($where, $order, $tbl, $groupby);
                          foreach ($program as $row) {
                          ?>
                            <option value="<?php echo $row->nationality; ?>"><?php echo ucwords($row->nationality); ?></option>
                          <?php } ?>
                        </select>
                      </div>
                      <div class="form-group col-md-4 col-sm-12 hidden-btn">
                        <label class="form-label" for="website">
                          Website</label>
                        <select name="website" class="form-control mb-2 mr-sm-2 select2" id="f_website" onchange="showFilterBtnDiv()">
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
                      <div class="form-group col-md-4 col-sm-12 hidden-btn">
                        <label class="form-label" for="source">
                          Source</label>
                        <select name="source" class="form-control mb-2 mr-sm-2 select2" id="f_source" onchange="showFilterBtnDiv()">
                          <option value="">Select Source</option>
                          <?php
                          $order = array('source' => 'ASC',);
                          $where = array('source !=' => '',);
                          $tbl = 'tbl_users';
                          $groupby = 'source';
                          $program = $this->mm->getDataByGroup2($where, $order, $tbl, $groupby);
                          foreach ($program as $row) {
                          ?>
                            <option value="<?php echo $row->source; ?>"><?php echo ucwords($row->source); ?></option>
                          <?php } ?>
                        </select>
                      </div>
                      <div class="form-group col-md-4 col-sm-12">
                        <label class="form-label" for="start_date">
                          Start Date</label>
                        <input type="date" name="start_date" id="start_date" class="form-control" onchange="showFilterBtnDiv()">
                      </div>
                      <div class="form-group col-md-4 col-sm-12">
                        <label class="form-label" for="end_date">
                          End Date</label>
                        <input type="date" name="end_date" id="end_date" class="form-control" onchange="showFilterBtnDiv()">
                      </div>
                      <div class="form-group col-md-4 mb-2 mr-sm-2" style="display:none;" id="filterBtnDiv">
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
            <div style="float:left;" class="">
              <a href="javascript:void()" onclick="myfunction2('today')" data-toggle="tooltip" class="btn <?php echo $this->uri->segment(3) == 'today' ? 'btn-success' : 'btn-outline-warning'; ?> loaderClass">Today</a>
            </div>
          </div>
          <div class="card-header">
            <label>
              Show
              <select name="limit_per_page" id="limit_per_page" class="">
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
                <option value="500" <?php if ($limit_per_page == '500') {
                                      echo "selected";
                                    } ?>>500</option>
              </select>
              entries
            </label>
            <div style="float:right;" class="mb-0">
              <input class="form-control" onkeyup="myNewF()" type="text" id="myInput" placeholder="Search">
            </div>
          </div>
          <form name="actionForm" action="<?php echo base_url('Admin/Test/' . $this->uri->segment(3)); ?>" method="post" enctype="multipart/form-data" id="bigForm" />
          <div class="card-body">
            <table id="myTable" class="table table-striped" style="width:100%;font-size:13px">
              <thead>
                <tr>
                  <th><input type="checkbox" name="check_all" id="check_all" value="" /></th>
                  <th>S.No.</th>
                  <th>Action</th>
                  <th>Date</th>
                  <th>Contact</th>
                  <th>Comment</th>
                  <th>Reminder</th>
                  <th>Follow up</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;

                $whr['created_on >='] = date("Y-m-d");
                $whr['id !='] = 0;
                $tbllead = 'lead_followups';
                $al = $this->mm->getAllData7($whr, $tbllead);
                $room_id = array();
                foreach ($al as $row1) {
                  $room_id[] = $row1->std_id;
                }
                $room = implode(",", $room_id);
                $ids = explode(",", $room);
                //print_r($ids);
                if (isset($_SESSION['program'])) {
                  $wd['intrested_course'] = $_SESSION['program'];
                }
                if (isset($_SESSION['country'])) {
                  $wd['nationality'] = $_SESSION['country'];
                }
                if (isset($_SESSION['website'])) {
                  $wd['website'] = $_SESSION['website'];
                }
                if (isset($_SESSION['source'])) {
                  $wd['source'] = $_SESSION['source'];
                }
                // if(isset($_SESSION['start_date'])){
                // 	$wd['created_on >='] = $_SESSION['start_date'];
                // }
                // if(isset($_SESSION['end_date'])){
                // 	$wd['created_on <='] = $_SESSION['end_date'];
                // }
                $wd['id !='] = 0;
                $tbl = 'tbl_users';
                $oc = $lead_oc;
                $ov = $lead_ov;
                if (isset($_SESSION['page_number'])) {
                  $page_number = $_SESSION['page_number'];
                } else {
                  $page_number = 1;
                }
                $page = is_numeric($page_number) ? ($page_number - 1) : 0;

                $count = $this->mm->getCount3($ids, $wd, $tbl);
                $sl = $this->mm->getAllAsignLeadBylo($limit_per_page, $page * $limit_per_page, $ids, $wd, $tbl, $oc, $ov);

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

                foreach ($sl as $row) {
                  $t = 'tbl_reminder';
                  $wr = array('std_id' => $row->id, 'userid' => $this->session->userdata('userid'), 'status' => '0');
                  $setrem = $this->mm->getCount($wr, $t);
                  $t2 = 'sent_mails';
                  $wr2 = array('enq_id' => $row->id);
                  $mailsent = $this->mm->getCount($wr2, $t2);
                  $t3 = 'asigned_leads';
                  $wr3 = array(
                    'std_id' => $row->id,
                    'clr_id' => $this->session->userdata('userid')
                  );
                  $leadDet = $this->mm->getAllData10($wr3, $t3);
                  $cntry = $this->mm->getAllData9(array('iso3' => $row->website), 'tbl_country');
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
                        <span title="Asigned to <?= $clr->name; ?> (<?= $clr->loginid; ?>)" data-toggle="tooltip"><i style="color:green;" class="align-middle" data-feather="user-plus"></i></span>
                      <?php } ?>
                    </td>
                    <td>
                      <a href="javascript:void()" class="btn btn-sm">
                        <img src="<?php echo base_url('assets/country/fm/' . strtolower($cntry->iso) . '.png'); ?>" height="22" width="26" title="<?php echo $cntry->name; ?>" data-toggle="tooltip">
                      </a>

                      <a href="<?php echo base_url('Admin/user/' . $row->id); ?>" data-toggle="tooltip" class="btn btn-outline-warning btn-sm loaderClass" title="Go to profile"><i class="align-middle" data-feather="user"></i></a>
                      <a class="btn btn-outline-warning btn-sm loaderClass" href="https://api.whatsapp.com/send?phone=<?php if ($row->c_code != '') {
                                                                                                                        echo $row->c_code;
                                                                                                                      } ?><?php echo $row->mobile; ?>&text=Hello" target="_blank"><span title="Whatsapp" data-toggle="tooltip"><i style="color:green;" class="align-middle fab fa-fw fa-whatsapp"></i></span></a>
                      <br>
                      <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-faraz btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                          <i class="align-middle" data-feather="arrow-down"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-left">
                          <a onclick="moveModelFunc('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-target="#moveToModel" class="dropdown-item"><i class="align-middle" data-feather="move"></i> Move to</a>

                          <a style="display:<?php if ($this->uri->segment(3) == 'new') {
                                              echo 'none';
                                            } ?>" class="dropdown-item loaderClass" onclick="ajaxMarkAsCall('<?php echo $row->id; ?>','lead_type','new')" href="javascript:void()"><i class="align-middle" data-feather="plus-square"></i>&nbsp;Move to New</a>

                          <a style="display:<?php if ($this->uri->segment(3) == 'ongoing') {
                                              echo 'none';
                                            } ?>" class="dropdown-item loaderClass" onclick="ajaxMarkAsCall('<?php echo $row->id; ?>','lead_type','ongoing')" href="javascript:void()"><i class="align-middle" data-feather="refresh-cw"></i>&nbsp;Move to Ongoing</a>

                          <a style="display:<?php if ($this->uri->segment(3) == 'finished') {
                                              echo 'none';
                                            } ?>" class="dropdown-item loaderClass" onclick="ajaxMarkAsCall('<?php echo $row->id; ?>','lead_type','finished')" href="javascript:void()"><i class="align-middle" data-feather="check-square"></i>&nbsp;Move to Finished</a>

                          <!-- <a style="display:<?php if ($this->uri->segment(3) == 'not_relevant') {
                                                    echo 'none';
                                                  } ?>" class="dropdown-item loaderClass"  onclick="ajaxMarkAsCall('<?php echo $row->id; ?>','lead_type','not_relevant')" href="javascript:void()"><i class="align-middle" data-feather="slash"></i>&nbsp;Mark as Not Relevant</a> -->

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
                          <a onclick="return confirm('Are you sure?')" href="<?php echo base_url('Admin/DeleteStudentLeads/' . $row->id . '/' . $this->uri->segment(3)); ?>" data-toggle="tooltip" class="dropdown-item" title="Delete"><i class="align-middle" data-feather="trash"></i> Delete</a>
                          <a onclick="reminderModelFunc('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-target="#sizedModalMd" class="dropdown-item"><i class="align-middle" data-feather="bell"></i> Add Reminder</a>
                          <a onclick="commentModelFunc('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-target="#commentModel" class="dropdown-item"><i class="align-middle" data-feather="message-circle"></i> Add Comment</a>
                          <a onclick="followupModelFunc('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-target="#followUpModel" class="dropdown-item"><i class="align-middle" data-feather="message-circle"></i> Follow up</a>
                        </div>
                      </div>
                      <a href="javascript:void()" data-toggle="modal" data-target="#commentListModel<?php echo $row->id; ?>" class="btn btn-outline-danger btn-sm" title="Comments"><i class="align-middle" data-feather="message-circle"></i></a>
                      <a href="javascript:void()" data-toggle="modal" data-target="#followupListModel<?php echo $row->id; ?>" class="btn btn-outline-umair btn-sm" title="Comments"><i class="align-middle" data-feather="trending-up"></i></a>
                    </td>
                    <td><?php echo date('d M Y', strtotime($row->created_on)); ?></td>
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

                      <span data-toggle="tooltip" title="Click to edit" id="c_codetd<?php echo $row->id; ?>" onclick="showformtd('<?php echo $row->id; ?>','c_code')" style="display:block;">
                        <?php echo $row->c_code; ?>
                      </span>
                      <span id="c_codeformtd<?php echo $row->id; ?>" style="display:none;">
                        <div class="input-field s12">
                          <input type="text" class="validate" placeholder="Enter Country Code" id="c_codef<?php echo $row->id; ?>" value="<?php echo $row->c_code; ?>">&nbsp;
                          <a href="javascript:void()" onclick="updateField('<?php echo $row->id; ?>','c_code')" data-toggle="tooltip" class="" title="Submit"><i style="color:green;" class="align-middle" data-feather="check"></i></a>&nbsp;
                          <a href="javascript:void()" onclick="showtd('<?php echo $row->id; ?>','c_code')" data-toggle="tooltip" class="" title="Cancel"><i style="color:red;" class="align-middle" data-feather="x"></i></a>
                        </div>
                      </span>

                      <span data-toggle="tooltip" title="Click to edit" id="mobiletd<?php echo $row->id; ?>" onclick="showformtd('<?php echo $row->id; ?>','mobile')" style="display:block;">
                        <?php echo $row->mobile; ?>
                      </span>
                      <span id="mobileformtd<?php echo $row->id; ?>" style="display:none;">
                        <div class="input-field s12">
                          <input type="text" class="validate" placeholder="enter mobile" id="mobilef<?php echo $row->id; ?>" value="<?php echo $row->mobile; ?>">&nbsp;
                          <a href="javascript:void()" onclick="updateField('<?php echo $row->id; ?>','mobile')" data-toggle="tooltip" class="" title="Submit"><i style="color:green;" class="align-middle" data-feather="check"></i></a>&nbsp;
                          <a href="javascript:void()" onclick="showtd('<?php echo $row->id; ?>','mobile')" data-toggle="tooltip" class="" title="Cancel"><i style="color:red;" class="align-middle" data-feather="x"></i></a>
                        </div>
                      </span>
                      <span data-toggle="tooltip" title="Click to edit" id="emailtd<?php echo $row->id; ?>" onclick="showformtd('<?php echo $row->id; ?>','email')" style="display:block;">
                        <?php echo $row->email; ?>
                      </span>
                      <span id="emailformtd<?php echo $row->id; ?>" style="display:none;">
                        <div class="input-field s12">
                          <input type="text" class="validate" placeholder="Email ID" id="emailf<?php echo $row->id; ?>" value="<?php echo $row->email; ?>">&nbsp;
                          <a href="javascript:void()" onclick="updateField('<?php echo $row->id; ?>','email')" data-toggle="tooltip" class="" title="Submit"><i style="color:green;" class="align-middle" data-feather="check"></i></a>&nbsp;
                          <a href="javascript:void()" onclick="showtd('<?php echo $row->id; ?>','email')" data-toggle="tooltip" class="" title="Cancel"><i style="color:red;" class="align-middle" data-feather="x"></i></a>
                        </div>
                      </span>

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
                      <b><?php echo $row->intrested_university; ?></b>
                    </td>
                    <td>
                      <?php
                      $wcmnt = array('std_id' => $row->id);
                      $oc = 'id';
                      $ov = 'DESC';
                      //$lc = $this->mm->getDataByGroupOrder($wcmnt,$oc,$ov,'lead_followups',$gbycmnt);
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
                      <?php } ?>
                    </td>
                    <td>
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
                        <small><?php echo date('d M , Y', strtotime($lr->followup)); ?></small>
                        <br>
                        <p style="width:200px"><?php echo $lr->comment; ?></p>
                      <?php } ?>
                    </td>
                    <td>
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
                        <small style="color:#000" data-toggle="tooltip" title="Created on : <?php echo date('d M , Y - h:i A', strtotime($lr->created_on)); ?>"><?php echo date('d M , Y - h:i A', strtotime($lr->created_on)); ?></small>
                        <br>
                        <small style="color:#000" data-toggle="tooltip" title="Next Follow UP Date : <?php echo date('d M , Y', strtotime($lr->followup_date)); ?>"><?php echo date('d M , Y', strtotime($lr->followup_date)); ?></small>
                        <br>
                        <small style="color:#5e09e6" data-toggle="tooltip" title="Type : <?php echo $lr->type; ?>"><?php echo $lr->type; ?></small>&nbsp;|&nbsp;<small style="color:#04b361" data-toggle="tooltip" title="Status : <?php echo $lr->f_status; ?>"><?php echo $lr->f_status; ?></small><br>
                        <p style="width:200px"><?php echo $lr->description; ?></p>
                      <?php } ?>
                    </td>
                    <div class="modal fade" id="commentListModel<?php echo $row->id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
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
                                  $ov = 'ASC';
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
                                        <h5 class="card-title mb-0">Comments by <?php echo $cnsl->name; ?></h5>
                                      </div>
                                      <div class="card-body">
                                        <ul class="timeline">
                                          <?php
                                          $wl = array(
                                            'std_id' => $row->id,
                                            'userid' => $allCommenor->userid
                                          );
                                          $tbl = 'lead_followups';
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
                    <div class="modal fade" id="followupListModel<?php echo $row->id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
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
                                              <small style="color:#5e09e6" data-toggle="tooltip" title="Type : <?php echo $sl->type; ?>"><?php echo $sl->type; ?></small>&nbsp;|&nbsp;<small style="color:#04b361" data-toggle="tooltip" title="Status : <?php echo $sl->f_status; ?>"><?php echo $sl->f_status; ?></small><br>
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

              $b1 = $segment4 - 2;
              $ppage = $b1 - 1;
              $b2 = $segment4 - 1;
              $b3 = $segment4;
              $b4 = $segment4 + 1;
              $b5 = $segment4 + 2;
              $npage = $b5 + 1;
              ?>
              <ul class="pagination pagination-md">
                <?php if ($ppage > 0) { ?>
                  <li class="page-item"><a class="page-link loaderClass" href="javascript:void()" onclick="myfunction(<?php echo $ppage; ?>)"><i class="fas fa-angle-left"></i></a></li>
                <?php } ?>

                <?php if ($b1 > 0) { ?>
                  <li class="page-item"><a class="page-link loaderClass" href="javascript:void()" onclick="myfunction(<?php echo $b1; ?>)"><?php echo $b1; ?></a></li>
                <?php } ?>
                <?php if ($b2 > 0) { ?>
                  <li class="page-item"><a class="page-link loaderClass" href="javascript:void()" onclick="myfunction(<?php echo $b2; ?>)"><?php echo $b2; ?></a></li>
                <?php } ?>
                <?php if ($b3 > 0) { ?>
                  <li class="page-item active"><a class="page-link loaderClass" href="javascript:void()" onclick="myfunction(<?php echo $b3; ?>)"><?php echo $b3; ?></a></li>
                <?php } ?>
                <?php if ($b4 <= $tp) { ?>
                  <li class="page-item"><a class="page-link loaderClass" href="javascript:void()" onclick="myfunction(<?php echo $b4; ?>)"><?php echo $b4; ?></a></li>
                <?php } ?>
                <?php if ($b5 <= $tp) { ?>
                  <li class="page-item"><a class="page-link loaderClass" href="javascript:void()" onclick="myfunction(<?php echo $b5; ?>)"><?php echo $b5; ?></a></li>
                <?php } ?>
                <?php if ($npage <= $tp) { ?>
                  <li class="page-item"><a class="page-link loaderClass" href="javascript:void()" onclick="myfunction(<?php echo $npage; ?>)"><i class="fas fa-angle-right"></i></a></li>
                <?php } ?>
              </ul>
            </div>
          </div>
          <div class="card-body">
            <div style="display:none;float:left;" class="mb-3" id="submitBtn">
              <a onclick="showLtypeBtnDiv()" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-faraz" title="Move To" value="moveto">Move To <i class="align-middle" data-feather="move"></i></a>

              <a onclick="showCnslrBtnDiv()" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-faraz" title="Asign to counsellor" value="moveto">Asign to Counsellor <i class="align-middle" data-feather="move"></i></a>

              <a onclick="showUniBtnDiv()" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-faraz" title="Asign to counsellor" value="moveto">Asign to University <i class="align-middle" data-feather="move"></i></a>

              <a onclick="ajaxBulkUpdate('lead_type','trash')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-faraz" value="delete" title="Click to delete"><i class="align-middle" data-feather="trash-2"></i> Delete</a>

              <button type="submit" data-toggle="tooltip" class="btn btn-outline-faraz" name="btn_delete1" value="view" title="Send Email">Send Email</button>


              <a onclick="ajaxBulkUpdate('called','1')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-faraz" title="Mark as called" value="markcall"><i class="align-middle" data-feather="phone"></i></a>

              <a onclick="ajaxBulkUpdate('called','0')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-faraz" title="Mark as not called" value="marknotcall"><i class="align-middle" data-feather="phone-off"></i></a>

              <a onclick="ajaxBulkUpdate('wapp','1')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-faraz" title="Mark as whatsapp" value="wapp"><i class="align-middle fab fa-fw fa-whatsapp"></i></a>

              <a onclick="ajaxBulkUpdate('wapp','0')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-faraz" title="Remove from Whatsapp" value="uwapp"><i class="align-middle fab fa-fw fa-whatsapp-square"></i></a>
            </div>
            <div style="display:none;float:left;" class="mb-3" id="ltypeBtnDiv">
              <a onclick="ajaxBulkUpdate('lead_type','new')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-warning loaderClass"> New</a>
              <a onclick="ajaxBulkUpdate('lead_type','ongoing')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-warning loaderClass"> Ongoing</a>
              <a onclick="ajaxBulkUpdate('lead_type','finished')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-warning loaderClass"> Finished</a>
              <?php
              $tbl = 'tbl_leadtype';
              $whrl = array('userid' => $_SESSION['userid']);
              $leadtype = $this->mm->getAllData7($whrl, $tbl);
              foreach ($leadtype as $lt) {
              ?>
                <a onclick="ajaxBulkUpdate('lead_type','<?php echo $lt->slug; ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-warning loaderClass"> <?php echo ucwords($lt->title); ?></a>
              <?php } ?>
            </div>
            <div style="display:none;float:left;" class="mb-3" id="CnslrBtnDiv">
              <?php
              $cnslr = $this->mm->getAllData7(array('role' => 'counsellor'), 'users');
              foreach ($cnslr as $cnslr) {
              ?>
                <a onclick="ajaxAsignLeads('<?php echo $cnslr->id; ?>','counsellor','<?php echo $cnslr->email; ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-warning loaderClass"> <?php echo ucwords($cnslr->name); ?></a>
              <?php } ?>
            </div>
            <div style="display:none;float:left;" class="mb-3" id="UniBtnDiv">
              <?php
              $cnslr = $this->mm->getAllData7(array('role' => 'uni-admin'), 'users');
              foreach ($cnslr as $cnslr) {
              ?>
                <a onclick="ajaxAsignLeads('<?php echo $cnslr->id; ?>','uni-admin','<?php echo $cnslr->email; ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-warning loaderClass"> <?php echo ucwords($cnslr->name); ?></a>
              <?php } ?>
            </div>
          </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>
<script>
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

  function showFilterBtnDiv() {
    var f_program = $('#f_program').val();
    var f_country = $('#f_country').val();
    var f_website = $('#f_website').val();
    var f_source = $('#f_source').val();
    var start_date = $('#start_date').val();
    var end_date = $('#end_date').val();
    if (f_program != '' || f_country != '' || f_website != '' || f_source != '' || start_date != '' || end_date != '') {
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

  function showCnslrBtnDiv() {
    $('#CnslrBtnDiv').toggle();
  }

  function showUniBtnDiv() {
    $('#UniBtnDiv').toggle();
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
        location.reload(true);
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
      $.ajax({
        url: "<?php echo base_url(); ?>Admin/setPageNumber",
        method: "POST",
        data: {
          id1: id1
        },
        success: function(data) {
          location.reload(true);
        }
      });
    }
  }

  function myfunction2(uri3) {
    if (uri3 != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Admin/setPageNumber2",
        method: "POST",
        data: {
          uri3: uri3
        },
        success: function(data) {
          //location.reload(true);
          window.open('<?php echo base_url('Admin/commentLeads/'); ?>' + uri3, '_SELF');
        }
      });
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
  document.addEventListener("DOMContentLoaded", function(event) {
    // Trigger validation on tagsinput change
    $('input[name="validation-bs-tagsinput"]').on('itemAdded itemRemoved', function() {
      $(this).valid();
    });
    // Initialize validation
    $('#validation-form').validate({
      ignore: '.ignore, .select2-input',
      focusInvalid: false,
      rules: {
        'name': {
          //required: true
        },
        'father': {
          //required: true
        },
        'mother': {
          //required: true
        },
        'email': {
          //required: true,
          email: true
        },
        'email2': {
          //required: true,
          email: true
        },
        'mobile': {
          //required: true
        },
        'mobile2': {
          //required: true
        },

      },
      // Errors
      errorPlacement: function errorPlacement(error, element) {
        var $parent = $(element).parents('.form-group');
        // Do not duplicate errors
        if ($parent.find('.jquery-validation-error').length) {
          return;
        }
        $parent.append(
          error.addClass('jquery-validation-error small form-text invalid-feedback')
        );
      },
      highlight: function(element) {
        var $el = $(element);
        var $parent = $el.parents('.form-group');
        $el.addClass('is-invalid');
        // Select2 and Tagsinput
        if ($el.hasClass('select2-hidden-accessible') || $el.attr('data-role') === 'tagsinput') {
          $el.parent().addClass('is-invalid');
        }
      },
      unhighlight: function(element) {
        $(element).parents('.form-group').find('.is-invalid').removeClass('is-invalid');
      }
    });
  });
</script>