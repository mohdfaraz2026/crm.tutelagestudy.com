	<?php
  if (isset($_SESSION['limit_per_page'])) {
    $limit_per_page = $_SESSION['limit_per_page'];
  } else {
    $limit_per_page = '10';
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
	      <div class="col-md-12">
	        <div class="card">
	          <div class="card-header" style="background-color:#fff">
	            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">
	              <?php
                echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add';
                ?> Students </h5>
	            <div style="display:block;float:right;" class="mb-3">
	              <button id="show" data-toggle="tooltip" class="btn btn-outline-danger btn-sm plus" title="Maximize"><i class="align-middle" data-feather="maximize"></i></button>
	              <button style="display:none;" id="hide" data-toggle="tooltip" class="btn btn-outline-danger btn-sm minus" title="Minimize"><i class="align-middle" data-feather="minimize"></i></button>
	            </div>
	          </div>
	          <div class="card-body csvDiv mydiv" style="display:none;">
	            <form method="post" id="import_csv" enctype="multipart/form-data">
	              <div class="row">
	                <div class="form-group col-md-4">
	                  <label class="form-label" for="csv_file">Select CSV File</label>
	                  <input type="file" name="csv_file" id="csv_file" required accept=".csv" class="form-control mb-2 mr-sm-2" />
	                </div>
	                <div class="form-group col-md-4">
	                  <label class="form-label sr-only" for="csv_file">&nbsp;&nbsp;</label>
	                  <button style="margin-top:28px" type="submit" name="import_csv" class="btn btn-info" id="import_csv_btn">Import CSV</button>
	                </div>
	              </div>
	            </form>
	            <hr>
	          </div>
	          <div class="card-body mydiv" style="display:none;">
	            <form id="validation-form" action="<?php echo base_url() ?><?php echo $this->uri->segment(3) == 'update' ? 'Counsellor/updateStudentLeads/' : 'Counsellor/addStudentLeads/'; ?><?php echo $this->uri->segment(2) . '/' . $this->uri->segment(3); ?>" method="post">
	              <?php if ($this->uri->segment(3) == 'update') { ?>
	                <input type="hidden" name="id" value="<?php echo $this->uri->segment(4); ?>">
	              <?php } ?>
	              <div class="row">
	                <div class="form-group col-md-4">
	                  <label class="form-label sr-only" for="name">name</label>
	                  <input type="text" class="form-control mb-2 mr-sm-2" id="name" name="name" placeholder="Enter Student name" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->name : ''; ?>" pattern="([A-z\s]){2,}" onchange="showFormBtnDiv()">
	                </div>
	                <div class="form-group col-md-4">
	                  <label class="form-label sr-only" for="father">father</label>
	                  <input type="text" class="form-control mb-2 mr-sm-2" id="father" name="father" placeholder="Enter Father Name" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->father : ''; ?>" pattern="([A-z\s]){2,}" onchange="showFormBtnDiv()">
	                </div>
	                <div class="form-group col-md-4">
	                  <label class="form-label sr-only" for="mother">mother</label>
	                  <input type="text" class="form-control mb-2 mr-sm-2" id="mother" name="mother" placeholder="Enter Mother Name" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->mother : ''; ?>" pattern="([A-z\s]){2,}">
	                </div>
	                <div class="form-group col-md-4">
	                  <label class="form-label" for="email">Emails</label>
	                  <input type="text" class="form-control mb-2 mr-sm-2" id="email" name="email" placeholder="Enter Student email" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->email : ''; ?>" onchange="showFormBtnDiv()">
	                </div>
	                <div class="form-group col-md-4">
	                  <label class="form-label" for="email2">&nbsp;</label>
	                  <input type="text" class="form-control mb-2 mr-sm-2" id="email2" name="email2" placeholder="Enter Father Email" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->email2 : ''; ?>">
	                </div>
	                <div class="form-group col-md-4">
	                  <label class="form-label" for="email3">&nbsp;</label>
	                  <input type="text" class="form-control mb-2 mr-sm-2" id="email3" name="email3" placeholder="Enter other email (optional)" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->email3 : ''; ?>">
	                </div>
	                <div class="form-group col-md-4">
	                  <label class="form-label" for="mobile">Mobile (with country code)</label>
	                  <input type="text" class="form-control mb-2 mr-sm-2" id="mobile" name="mobile" placeholder="Enter Student Mobile" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->mobile : ''; ?>" onchange="showFormBtnDiv()">
	                </div>
	                <div class="form-group col-md-4">
	                  <label class="form-label" for="mobile2">&nbsp;</label>
	                  <input type="text" class="form-control mb-2 mr-sm-2" id="mobile2" name="mobile2" placeholder="Enter Father Mobile" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->mobile2 : ''; ?>">
	                </div>
	                <div class="form-group col-md-4">
	                  <label class="form-label" for="mobile3">&nbsp;</label>
	                  <input type="text" class="form-control mb-2 mr-sm-2" id="mobile3" name="mobile3" placeholder="Enter other Mobile (optional)" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->mobile3 : ''; ?>">
	                </div>
	                <div class="form-group col-md-4">
	                  <label class="form-label" for="city">Location</label>
	                  <input type="text" class="form-control mb-2 mr-sm-2" id="city" name="city" placeholder="Enter City" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->city : ''; ?>">
	                </div>
	                <div class="form-group col-md-4">
	                  <label class="form-label" for="state">&nbsp;</label>
	                  <input type="text" class="form-control mb-2 mr-sm-2" id="state" name="state" placeholder="Enter State" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->state : ''; ?>">
	                </div>
	                <div class="form-group col-md-4">
	                  <label class="form-label" for="country">&nbsp;</label>
	                  <select class="form-control select2" id="country" name="country">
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
                      foreach ($country as $row) {
                      ?>
	                      <option value="<?php echo $row->name; ?>"><?php echo $row->name; ?></option>
	                    <?php } ?>
	                  </select>
	                </div>
	                <div class="form-group col-md-4">
	                  <label class="form-label" for="pincode">&nbsp;</label>
	                  <input type="text" class="form-control mb-2 mr-sm-2" id="pincode" name="pincode" placeholder="Enter PinCode (optional)" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->pincode : ''; ?>" pattern="[0-9]{2,30}">
	                </div>
	                <div class="form-group col-md-4">
	                  <label class="form-label" for="intrested_course">&nbsp;</label>
	                  <input type="text" class="form-control mb-2 mr-sm-2" id="intrested_course" name="intrested_course" placeholder="Enter Intrested Course" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->intrested_course : ''; ?>">
	                </div>
	                <div class="form-group col-md-4">
	                  <label class="form-label" for="event">&nbsp;</label>
	                  <input type="text" class="form-control mb-2 mr-sm-2" id="event" name="event" placeholder="Enter Source" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->event : ''; ?>">
	                </div>
	                <div class="form-group col-md-4">
	                  <label class="form-label sr-only" for="lead_type">
	                    LEAD TYPE</label>
	                  <select name="lead_type" class="form-control mb-2 mr-sm-2 select2" id="lead_type">
	                    <?php if ($this->uri->segment(3) == 'update') { ?>
	                      <option value="<?php echo $rec->lead_type; ?>"><?php echo $rec->lead_type; ?></option>
	                    <?php } else { ?>
	                      <option value="">Select...</option>
	                      <option value="new" <?php if ('new' == $this->uri->segment(3)) {
                                              echo 'Selected';
                                            } ?>>NEW</option>
	                      <option value="ongoing" <?php if ('ongoing' == $this->uri->segment(3)) {
                                                  echo 'Selected';
                                                } ?>>ONGOING</option>
	                      <option value="finished" <?php if ('finished' == $this->uri->segment(3)) {
                                                    echo 'Selected';
                                                  } ?>>FINISHED</option>
	                    <?php } ?>
	                    <?php
                      $tbl = 'tbl_leadtype';
                      $whrlt = array('userid' => 'admin');
                      $leadtype = $this->mm->getAllData7($whrlt, $tbl);
                      foreach ($leadtype as $row) {
                      ?>
	                      <option value="<?php echo $row->slug; ?>" <?php if ($row->slug == $this->uri->segment(3)) {
                                                                    echo 'Selected';
                                                                  } ?>><?php echo ucwords($row->title); ?></option>
	                    <?php } ?>
	                  </select>
	                </div>
	                <div class="form-group col-md-12" id="formBtnDiv" style="display: none;">
	                  <button type="submit" class="btn btn-primary mb-2">
	                    <?php
                      echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add';
                      ?>
	                  </button>
	                </div>
	              </div>
	            </form>
	          </div>
	        </div>
	      </div>
	    </div>
	    <div class="row">
	      <div class="col-12">
	        <div class="card" style="display:none;">
	          <div class="card-header">
	            <div style="float:left;" class="mb-3">
	              <?php if (isset($_SESSION['program'])) { ?>
	                <a href="<?php echo base_url("Counsellor/Clear/program/" . $this->uri->segment(3)) ?>" data-toggle="tooltip" class="btn btn-outline-faraz"> <?php echo $_SESSION['program']; ?> <i class="align-middle" data-feather="x"></i></a>
	              <?php } ?>
	              <?php if (isset($_SESSION['country'])) { ?>
	                <a href="<?php echo base_url("Counsellor/Clear/country/" . $this->uri->segment(3)) ?>" data-toggle="tooltip" class="btn btn-outline-faraz loaderClass"> <?php echo $_SESSION['country']; ?> <i class="align-middle" data-feather="x"></i></a>
	              <?php } ?>
	              <?php if (isset($_SESSION['state'])) { ?>
	                <a href="<?php echo base_url("Counsellor/Clear/state/" . $this->uri->segment(3)) ?>" data-toggle="tooltip" class="btn btn-outline-faraz loaderClass"> <?php echo $_SESSION['state']; ?> <i class="align-middle" data-feather="x"></i></a>
	              <?php } ?>
	              <?php if (isset($_SESSION['start_date'])) { ?>
	                <a href="<?php echo base_url("Counsellor/Clear/start_date/" . $this->uri->segment(3)) ?>" data-toggle="tooltip" class="btn btn-outline-faraz loaderClass"> <?php echo $_SESSION['start_date']; ?> <i class="align-middle" data-feather="x"></i></a>
	              <?php } ?>
	              <?php if (isset($_SESSION['end_date'])) { ?>
	                <a href="<?php echo base_url("Counsellor/Clear/end_date/" . $this->uri->segment(3)) ?>" data-toggle="tooltip" class="btn btn-outline-faraz loaderClass"> <?php echo $_SESSION['end_date']; ?> <i class="align-middle" data-feather="x"></i></a>
	              <?php } ?>
	              <?php if (isset($_SESSION['lead_date'])) { ?>
	                <a href="<?php echo base_url("Counsellor/Clear/lead_date/" . $this->uri->segment(3)) ?>" data-toggle="tooltip" class="btn btn-outline-faraz loaderClass"> <?php echo $_SESSION['lead_date']; ?> <i class="align-middle" data-feather="x"></i></a>
	              <?php } ?>
	            </div>
	            <div style="float:right;" class="mb-3">
	              <?php if (isset($_SESSION['program']) || isset($_SESSION['country']) || isset($_SESSION['state']) || isset($_SESSION['start_date']) || isset($_SESSION['end_date']) || isset($_SESSION['lead_date'])) { ?>
	                <a href="<?php echo base_url("Counsellor/ClearAll/" . $this->uri->segment(3)) ?>" data-toggle="tooltip" class="btn btn-outline-success loaderClass"> Clear All <i class="align-middle" data-feather="x"></i></a>
	              <?php } ?>
	            </div>
	          </div>
	          <div class="card-body">
	            <div class="row">
	              <div class="col-md-12">
	                <div class="card-body">
	                  <form action="<?php echo base_url('Counsellor/StudentLeads2/' . $this->uri->segment(3)) ?>" id="filterForm" method="post">
	                    <div class="row">
	                      <div class="form-group col-md-4 col-sm-12">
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
	                      <div class="form-group col-md-4 col-sm-12">
	                        <label class="form-label" for="country">
	                          Country</label>
	                        <select name="country" class="form-control mb-2 mr-sm-2 select2" id="f_country" onchange="showFilterBtnDiv()">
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
	                      <div class="form-group col-md-4 col-sm-12">
	                        <label class="form-label" for="state">
	                          State</label>
	                        <select name="state" class="form-control mb-2 mr-sm-2 select2" id="f_state" onchange="showFilterBtnDiv()">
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
	                      <!-- <div class="form-group col-md-4 col-sm-12">
												  <label class="form-label" for="lead_date">
												  Date</label>
												  <input type="date" name="lead_date" id="f_lead_date" class="form-control" onchange="showFilterBtnDiv()">
												</div> -->
	                      <div class="form-group col-md-4 col-sm-12"></div>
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
	            <div style="float:left;" class="mb-3">
	              <?php
                $tbl2d = 'tbl_users';
                if (isset($_SESSION['program'])) {
                  $wc['intrested_course'] = $_SESSION['program'];
                }
                if (isset($_SESSION['state'])) {
                  $wc['state'] = $_SESSION['state'];
                }
                if (isset($_SESSION['country'])) {
                  $wc['country'] = $_SESSION['country'];
                }
                if (isset($_SESSION['start_date'])) {
                  //$wc = array('created_on >=' => $_SESSION['start_date'] );
                  $wc['created_on >='] = $_SESSION['start_date'];
                }
                if (isset($_SESSION['end_date'])) {
                  //$wc = array('created_on <=' => $_SESSION['end_date'] );
                  $wc['created_on <='] = $_SESSION['end_date'];
                }
                if (isset($_SESSION['lead_date'])) {
                  $wc = array('created_on' => $_SESSION['lead_date']);
                }
                $wc['userid'] = $this->session->userdata('userid');
                $wc['lead_type'] = 'new';
                $numofnewlead = $this->mm->getCount($wc, $tbl2d);
                $wc['lead_type'] = 'ongoing';
                $numofonglead = $this->mm->getCount($wc, $tbl2d);
                $wc['lead_type'] = 'finished';
                $numoffnhlead = $this->mm->getCount($wc, $tbl2d);
                ?>
	              <a href="javascript:void()" onclick="myfunction2('new')" data-toggle="tooltip" class="btn <?php echo $this->uri->segment(3) == 'new' ? 'btn-success' : 'btn-outline-warning'; ?> loaderClass">NEW (<?php echo $numofnewlead; ?>)</a>
	              <a href="javascript:void()" onclick="myfunction2('ongoing')" data-toggle="tooltip" class="btn <?php echo $this->uri->segment(3) == 'ongoing' ? 'btn-success' : 'btn-outline-warning'; ?> loaderClass">ONGOING (<?php echo $numofonglead; ?>)</a>
	              <a href="javascript:void()" onclick="myfunction2('finished')" data-toggle="tooltip" class="btn <?php echo $this->uri->segment(3) == 'finished' ? 'btn-success' : 'btn-outline-warning'; ?> loaderClass">FINISHED (<?php echo $numoffnhlead; ?>)</a>
	              <?php
                $tbl = 'tbl_leadtype';
                $order = array('created_on' => 'ASC',);
                $whl = array('userid' => 'admin',);
                $leadtype = $this->mm->getAllData6($whl, $order, $tbl);
                foreach ($leadtype as $row) {
                  $tbl2d = 'tbl_users';
                  if (isset($_SESSION['program'])) {
                    $wc['intrested_course'] = $_SESSION['program'];
                  }
                  if (isset($_SESSION['state'])) {
                    $wc['state'] = $_SESSION['state'];
                  }
                  if (isset($_SESSION['country'])) {
                    $wc['country'] = $_SESSION['country'];
                  }
                  if (isset($_SESSION['start_date'])) {
                    //$wc = array('created_on >=' => $_SESSION['start_date'] );
                    $wc['created_on >='] = $_SESSION['start_date'];
                  }
                  if (isset($_SESSION['end_date'])) {
                    //$wc = array('created_on <=' => $_SESSION['end_date'] );
                    $wc['created_on <='] = $_SESSION['end_date'];
                  }
                  if (isset($_SESSION['lead_date'])) {
                    $wc = array('created_on' => $_SESSION['lead_date']);
                  }
                  $wc['userid'] = $this->session->userdata('userid');
                  $wc['lead_type'] = $row->slug;
                  $numoflead = $this->mm->getCount($wc, $tbl2d);
                  if ($numoflead > 0) {
                ?>
	                  <a href="javascript:void()" onclick="myfunction2('<?php echo $row->slug; ?>')" data-toggle="tooltip" class="btn <?php echo $this->uri->segment(3) == $row->slug ? 'btn-success' : 'btn-outline-warning'; ?> loaderClass"> <?php echo ucwords($row->title); ?> (<?php echo $numoflead; ?>)</a>
	              <?php }
                } ?>
	            </div>
	          </div>
	          <div class="card-header">
	            <label>
	              Show
	              <select name="limit_per_page" id="limit_per_page" class=" ">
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
	            <div style="display:none;float:right;" class="mb-0">
	              <div class="btn-group btn-group-sm">
	                <button class="btn btn-outline-warning btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
	                  Export <i class="align-middle" data-feather="chevron-down"></i>
	                </button>
	                <div class="dropdown-menu dropdown-menu-right">
	                  <a class="dropdown-item" href="<?php echo base_url('Counsellor/export_csv/') ?>"><i class="align-middle" data-feather="download"></i>&nbsp;Download All</a>
	                  <a class="dropdown-item" href="<?php echo base_url('Counsellor/export_csv2/' . $this->uri->segment(3)) ?>"><i class="align-middle" data-feather="download"></i>&nbsp;download all from <?php echo $this->uri->segment(3);  ?></a>
	                  <?php if (isset($_SESSION['program']) || isset($_SESSION['state']) || isset($_SESSION['country'])) { ?>
	                    <a class="dropdown-item" href="<?php echo base_url('Counsellor/export_csv3/') ?>"><i class="align-middle" data-feather="download"></i>&nbsp;download all from Filtered</a>
	                  <?php } ?>
	                </div>
	              </div>
	            </div>
	            <div style="float:right;" class="mb-0">
	              <input onkeyup="myNewF()" type="text" id="myInput" placeholder="Enter Mobile">
	            </div>
	          </div>
	          <form name="actionForm" action="<?php echo base_url('Counsellor/Test/' . $this->uri->segment(3)); ?>" method="post" enctype="multipart/form-data" id="bigForm" />
	          <div class="card-body">
	            <table id="myTable" class="table table-striped">
	              <thead>
	                <tr>
	                  <th><input type="checkbox" name="check_all" id="check_all" value="" /></th>
	                  <th>S.No.</th>
	                  <th>Action</th>
	                  <th>Date</th>
	                  <th>Name</th>
	                  <th>Comment</th>
	                  <th>Contact</th>
	                  <th>Course</th>
	                </tr>
	              </thead>
	              <tbody>
	                <?php
                  if (isset($_SESSION['program'])) {
                    $wd['intrested_course'] = $_SESSION['program'];
                  }
                  if (isset($_SESSION['state'])) {
                    $wd['state'] = $_SESSION['state'];
                  }
                  if (isset($_SESSION['country'])) {
                    $wd['country'] = $_SESSION['country'];
                  }
                  if (isset($_SESSION['start_date'])) {
                    //$wc = array('created_on >=' => $_SESSION['start_date'] );
                    $wd['created_on >='] = $_SESSION['start_date'];
                  }
                  if (isset($_SESSION['end_date'])) {
                    //$wc = array('created_on <=' => $_SESSION['end_date'] );
                    $wd['created_on <='] = $_SESSION['end_date'];
                  }
                  if (isset($_SESSION['lead_date'])) {
                    $wd = array('created_on' => $_SESSION['lead_date']);
                  }
                  $wd['userid'] = $this->session->userdata('userid');
                  $wd['lead_type'] = $this->uri->segment(3);
                  $tbl = 'tbl_users';
                  $oc = 'id';
                  $ov = 'ASC';

                  if (isset($_SESSION['page_number'])) {
                    $page_number = $_SESSION['page_number'];
                  } else {
                    $page_number = 1;
                  }

                  $page = is_numeric($page_number) ? ($page_number - 1) : 0;
                  $count = $this->mm->getCount($wd, $tbl);
                  $sl = $this->mm->getAllData9PerPage($limit_per_page, $page * $limit_per_page, $wd, $tbl);

                  if ($page_number == '') {
                    $pn = 1;
                  } else {
                    $pn =  $page_number;
                  }
                  $start = ((($pn - 1) * $limit_per_page) + 1);
                  $tp = intval(($count / $limit_per_page));
                  if ($pn > $tp) {
                    $end = $count;
                  } else {
                    $end = $start + ($limit_per_page - 1);
                  }
                  $i = $start;
                  foreach ($sl as $row) {
                    $t = 'tbl_reminder';
                    $wr = array('std_id' => $row->id, 'status' => '0');
                    $setrem = $this->mm->getCount($wr, $t);
                    $t2 = 'sent_mails';
                    $wr2 = array('enq_id' => $row->id);
                    $mailsent = $this->mm->getCount($wr2, $t2);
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
	                      <!-- <a href="<?php echo base_url('Counsellor/Communication/' . $row->id); ?>" data-toggle="tooltip" class="btn btn-outline-warning btn-sm loaderClass" title="Go to profile"><i class="align-middle" data-feather="user"></i></a> -->
	                      <a href="<?php echo base_url('Counsellor/StudentLeadsForm/update/' . $row->id . '/' . $this->uri->segment(3)); ?>" data-toggle="tooltip" class="btn btn-outline-info btn-sm loaderClass" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
	                      <!-- <div class="btn-group btn-group-sm">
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

														<a style="display:<?php if ($this->uri->segment(3) == 'not_relevant') {
                                                echo 'none';
                                              } ?>" class="dropdown-item loaderClass"  onclick="ajaxMarkAsCall('<?php echo $row->id; ?>','lead_type','not_relevant')" href="javascript:void()"><i class="align-middle" data-feather="slash"></i>&nbsp;Mark as Not Relevant</a>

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
														<a onclick="return confirm('Are you sure?')" href="<?php echo base_url('Counsellor/DeleteStudentLeads/' . $row->id . '/' . $this->uri->segment(3)); ?>" data-toggle="tooltip"  class="dropdown-item" title="Delete"><i class="align-middle" data-feather="trash"></i> Delete</a>
														<a onclick="reminderModelFunc('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-target="#sizedModalMd" class="dropdown-item"><i class="align-middle" data-feather="calendar"></i> Add Reminder</a>
														<a onclick="commentModelFunc('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-target="#commentModel" class="dropdown-item"><i class="align-middle" data-feather="message-circle"></i> Add Comment</a>
													</div>
												</div> -->
	                      <!-- <a href="javascript:void()" data-toggle="modal" data-target="#commentListModel<?php echo $row->id; ?>" class="btn btn-outline-danger btn-sm" title="Comments"><i class="align-middle" data-feather="message-circle"></i></a> -->
	                    </td>
	                    <td><?php echo date('d M Y', strtotime($row->created_on)); ?></td>
	                    <td>
	                      <span data-toggle="tooltip" title="Click to edit" id="nametd<?php echo $row->id; ?>" onclick="shownameformtd('<?php echo $row->id; ?>')" style="display:block;">
	                        <?php echo $row->name; ?>
	                      </span>
	                      <span id="nameformtd<?php echo $row->id; ?>" style="display:none;">
	                        <div class="input-field s12">
	                          <input type="text" class="validate" placeholder="Enter name" id="namef<?php echo $row->id; ?>" value="<?php echo $row->name; ?>">&nbsp;
	                          <a href="javascript:void()" onclick="updateName('<?php echo $row->id; ?>')" data-toggle="tooltip" class="" title="Submit"><i style="color:green;" class="align-middle" data-feather="check"></i></a>&nbsp;
	                          <a href="javascript:void()" onclick="shownametd('<?php echo $row->id; ?>')" data-toggle="tooltip" class="" title="Cancel"><i style="color:red;" class="align-middle" data-feather="x"></i></a>
	                        </div>
	                      </span>
	                    </td>
	                    <td>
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
	                        <small><b class="text-danger"><?php if ($usrid != 'admin') {
                                                          echo $cnsl->name . ' ( ' . $cnsl->loginid . ' ) ';
                                                        } else {
                                                          echo "Admin";
                                                        } ?></b></small>
	                        <ul>
	                          <?php
                            $wl = array(
                              'std_id' => $row->id,
                              'userid' => $allCommenor->userid
                            );
                            $tbl = 'lead_followups';
                            $sl = $this->mm->getAllData7($wl, $tbl);
                            foreach ($sl as $sl) {
                            ?>
	                            <li>
	                              <small><?php echo date('d M , Y', strtotime($sl->followup)); ?></small>
	                              <p style="width:200px"><?php echo $sl->comment; ?></p>
	                            </li>
	                          <?php } ?>
	                        </ul>
	                      <?php } ?>
	                    </td>
	                    <td>
	                      <span data-toggle="tooltip" title="Click to edit" id="mbltd<?php echo $row->id; ?>" onclick="showmblformtd('<?php echo $row->id; ?>')" style="display:block;">
	                        <?php echo $row->mobile; ?>
	                      </span>
	                      <span id="mblformtd<?php echo $row->id; ?>" style="display:none;">
	                        <div class="input-field s12">
	                          <input type="text" class="validate" placeholder="enter mobile" id="mblf<?php echo $row->id; ?>" value="<?php echo $row->mobile; ?>">&nbsp;
	                          <a href="javascript:void()" onclick="updateMobile('<?php echo $row->id; ?>')" data-toggle="tooltip" class="" title="Submit"><i style="color:green;" class="align-middle" data-feather="check"></i></a>&nbsp;
	                          <a href="javascript:void()" onclick="showmbltd('<?php echo $row->id; ?>')" data-toggle="tooltip" class="" title="Cancel"><i style="color:red;" class="align-middle" data-feather="x"></i></a>
	                        </div>
	                      </span>
	                      <span data-toggle="tooltip" title="Click to edit" id="emltd<?php echo $row->id; ?>" onclick="showemlformtd('<?php echo $row->id; ?>')" style="display:block;">
	                        <?php echo $row->email; ?>
	                      </span>
	                      <span id="emlformtd<?php echo $row->id; ?>" style="display:none;">
	                        <div class="input-field s12">
	                          <input type="text" class="validate" placeholder="Email ID" id="emlf<?php echo $row->id; ?>" value="<?php echo $row->email; ?>">&nbsp;
	                          <a href="javascript:void()" onclick="updateEmail('<?php echo $row->id; ?>')" data-toggle="tooltip" class="" title="Submit"><i style="color:green;" class="align-middle" data-feather="check"></i></a>&nbsp;
	                          <a href="javascript:void()" onclick="showemltd('<?php echo $row->id; ?>')" data-toggle="tooltip" class="" title="Cancel"><i style="color:red;" class="align-middle" data-feather="x"></i></a>
	                        </div>
	                      </span>
	                    </td>
	                    <td>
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
                                              'std_id' => $row->id,
                                              'userid' => $allCommenor->userid
                                            );
                                            $tbl = 'lead_followups';
                                            $sl = $this->mm->getAllData7($wl, $tbl);
                                            foreach ($sl as $sl) {
                                            ?>
	                                            <li class="timeline-item">
	                                              <strong><?php echo date('d M , Y', strtotime($sl->followup)); ?></strong>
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
	              <ul class="pagination pagination-lg">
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
	          <div class="card-body" style="display:none">
	            <div style="display:none;float:left;" class="mb-3" id="submitBtn">
	              <a onclick="showLtypeBtnDiv()" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-faraz" title="Move To" value="moveto">Move To <i class="align-middle" data-feather="move"></i></a>

	              <a onclick="showCnslrBtnDiv()" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-faraz" title="Asign to counsellor" value="moveto">Asign to Counsellor <i class="align-middle" data-feather="move"></i></a>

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
                $whrl = array('userid' => 'admin');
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
	                <a onclick="ajaxAsignLeads('<?php echo $cnslr->id; ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-warning loaderClass"> <?php echo ucwords($cnslr->name); ?></a>
	              <?php } ?>
	            </div>
	          </div>
	          </form>
	        </div>
	      </div>
	    </div>
	  </div>
	</main>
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
	                    <form action="<?php echo base_url('Counsellor/AddComment/' . $this->uri->segment(2) . '/' . $this->uri->segment(3)) ?>" method="post">
	                      <input type="hidden" id="commentId" name="id" value="<?php echo $row->id; ?>">
	                      <div class="row">

	                        <div class="form-group col-md-12">
	                          <label class="form-label sr-only" for="followup"></label>
	                          <input name="followup" placeholder="Enter Date" class="form-control" type="date" id="followup" required>
	                        </div>

	                        <div class="form-group col-md-12 col-sm-12">
	                          <label class="form-label sr-only" for="comment">comment </label>
	                          <textarea rows="6" class="form-control mb-2 mr-sm-2" id="comment" name="comment" placeholder="Add Comment" required></textarea>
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
	                    <form action="<?php echo base_url('Counsellor/AddReminder/' . $this->uri->segment(2) . '/' . $this->uri->segment(3)); ?>" method="post">
	                      <input type="hidden" id="reminderId" name="id" value="<?php echo $row->id; ?>">
	                      <div class="row">

	                        <div class="form-group col-md-12">
	                          <label class="form-label sr-only" for="followup"></label>
	                          <input name="followup" placeholder="Enter Date" class="form-control" type="date" id="followup" required>
	                        </div>

	                        <div class="form-group col-md-12 col-sm-12">
	                          <label class="form-label sr-only" for="comment">comment </label>
	                          <textarea rows="6" class="form-control mb-2 mr-sm-2" id="comment" name="comment" placeholder="Add Comment" required></textarea>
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
	<div class="modal fade" id="moveToModel" tabindex="-1" role="dialog" aria-hidden="true">
	  <div class="modal-dialog modal-md" role="document">
	    <div class="modal-content">
	      <div class="modal-header">
	        <h5 class="modal-title">Move To</h5>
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
	                    <?php
                      $tbl = 'tbl_leadtype';
                      $whrl = array('userid' => 'admin');
                      $leadtype = $this->mm->getAllData7($whrl, $tbl);
                      foreach ($leadtype as $lt) {
                      ?>
	                      <a id="moveModelId" href="javascript:void()" onclick="ajaxMoveLead('lead_type','<?php echo $lt->slug; ?>')" data-toggle="tooltip" class="btn btn-outline-warning loaderClass"> <?php echo ucwords($lt->title); ?></a>
	                    <?php } ?>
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
	<script>
	  function showFilterBtnDiv() {
	    var f_program = $('#f_program').val();
	    var f_country = $('#f_country').val();
	    var f_state = $('#f_state').val();
	    var f_lead_date = $('#f_lead_date').val();
	    var start_date = $('#start_date').val();
	    var end_date = $('#end_date').val();
	    if (f_program != '' || f_country != '' || f_state != '' || start_date != '' || end_date != '') {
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

	  function showmblformtd(id) {
	    $('#mbltd' + id).hide();
	    $('#mblformtd' + id).show();
	  }

	  function showmbltd(id) {
	    $('#mbltd' + id).show();
	    $('#mblformtd' + id).hide();
	  }

	  function updateMobile(id) {
	    //$("#loaderIcon").show();
	    var id = id;
	    var mobile = $('#mblf' + id).val();
	    if (mobile != '') {
	      $.ajax({
	        url: "<?php echo base_url(); ?>Counsellor/updateMobile",
	        method: "POST",
	        data: {
	          id: id,
	          mobile: mobile
	        },
	        success: function(data) {
	          $('#mbltd' + id).text(mobile);
	          $('#mbltd' + id).show();
	          $('#mblformtd' + id).hide();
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
	        url: "<?php echo base_url(); ?>Counsellor/updateCourse",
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

	  function showemlformtd(id) {
	    $('#emltd' + id).hide();
	    $('#emlformtd' + id).show();
	  }

	  function showemltd(id) {
	    $('#emltd' + id).show();
	    $('#emlformtd' + id).hide();
	  }

	  function updateEmail(id) {
	    //$("#loaderIcon").show();
	    var id = id;
	    var email = $('#emlf' + id).val();
	    if (email != '') {
	      $.ajax({
	        url: "<?php echo base_url(); ?>Counsellor/updateEmail",
	        method: "POST",
	        data: {
	          id: id,
	          email: email
	        },
	        success: function(data) {
	          $('#emltd' + id).text(email);
	          $('#emltd' + id).show();
	          $('#emlformtd' + id).hide();
	          //location.reload(true);
	        }
	      });
	    }
	  }

	  function shownameformtd(id) {
	    $('#nametd' + id).hide();
	    $('#nameformtd' + id).show();
	  }

	  function shownametd(id) {
	    $('#nametd' + id).show();
	    $('#nameformtd' + id).hide();
	  }

	  function updateName(id) {
	    //$("#loaderIcon").show();
	    var id = id;
	    var name = $('#namef' + id).val();
	    if (name != '') {
	      $.ajax({
	        url: "<?php echo base_url(); ?>Counsellor/updateName",
	        method: "POST",
	        data: {
	          id: id,
	          name: name
	        },
	        success: function(data) {
	          $('#nametd' + id).text(name);
	          $('#nametd' + id).show();
	          $('#nameformtd' + id).hide();
	          //location.reload(true);
	        }
	      });
	    }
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

	  function myNewF() {
	    var input, filter, table, tr, td, i, txtValue;
	    input = document.getElementById("myInput");
	    filter = input.value.toUpperCase();
	    table = document.getElementById("myTable");
	    tr = table.getElementsByTagName("tr");
	    for (i = 0; i < tr.length; i++) {
	      td = tr[i].getElementsByTagName("td")[6];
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
	          //location.reload(true);
	          //$('.selectedRow').fadeOut(1500);
	        }
	      });
	    }
	  }

	  function ajaxAsignLeads(clr_id) {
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
	        clr_id: clr_id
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

	  function myfunction(id1) {
	    //var limit_per_page = $('#limit_per_page').val();
	    if (id1 != '') {
	      $.ajax({
	        url: "<?php echo base_url(); ?>Counsellor/setPageNumber",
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
	    //alert(uri3);
	    //var limit_per_page = $('#limit_per_page').val();
	    if (uri3 != '') {
	      $.ajax({
	        url: "<?php echo base_url(); ?>Counsellor/setPageNumber2",
	        method: "POST",
	        data: {
	          uri3: uri3
	        },
	        success: function(data) {
	          //location.reload(true);
	          window.open('<?php echo base_url('Counsellor/myleads/'); ?>' + uri3, '_SELF');
	        }
	      });
	    }
	  }
	  $(document).ready(function() {
	    $('#limit_per_page').change(function() {
	      var limit_per_page = $('#limit_per_page').val();
	      $('#loader').show();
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
	  // $(document).ready(function () {   
	  // 	$('#moveToBtnBF').on('click', function () {   
	  // 		var myForm = $("#bigForm");   
	  // 		if (myForm) {   
	  // 			$(this).prop('disabled', true);   
	  // 			$(myForm).submit();   
	  // 		}   
	  // 	});   
	  // });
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
	        url: "<?php echo base_url(); ?>Counsellor/import",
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