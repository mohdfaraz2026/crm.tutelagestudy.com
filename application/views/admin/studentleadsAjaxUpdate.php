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
          <div class="card-body csvDiv" style="display:block;">
            <form method="post" id="import_csv" enctype="multipart/form-data">
              <div class="row">
                <div class="form-group col-md-4">
                  <label class="form-label" for="csv_file">Select CSV File</label>
                  <input type="file" name="csv_file" id="csv_file" required accept=".csv" class="form-control mb-2 mr-sm-2" />
                </div>
              </div>
              <button type="submit" name="import_csv" class="btn btn-info" id="import_csv_btn">Import CSV</button>
            </form>
          </div>
        </div>
        <div class="card">
          <div class="card-header" style="background-color:#fff">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"><?php
                                                                                              echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add';
                                                                                              ?> Students </h5>
            <div style="display:block;float:right;" class="mb-3">

              <button id="show" data-toggle="tooltip" class="btn btn-outline-danger btn-sm plus" title="Maximize"><i class="align-middle" data-feather="maximize"></i></button>
              <button style="display:none;" id="hide" data-toggle="tooltip" class="btn btn-outline-danger btn-sm minus" title="Minimize"><i class="align-middle" data-feather="minimize"></i></button>
            </div>
          </div>
          <div class="card-body mydiv" style="display:none;">
            <form id="validation-form" action="<?php echo base_url() ?><?php echo $this->uri->segment(3) == 'update' ? 'Admin/updateStudentLeads/' : 'Admin/addStudentLeads/'; ?><?php echo $this->uri->segment(2) . '/' . $this->uri->segment(3); ?>" method="post">
              <?php if ($this->uri->segment(3) == 'update') { ?>
                <input type="hidden" name="id" value="<?php echo $this->uri->segment(4); ?>">
              <?php } ?>
              <div class="row">
                <div class="form-group col-md-4">
                  <label class="form-label sr-only" for="name">name</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="name" name="name" placeholder="Enter Student name" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->name : ''; ?>" pattern="([A-z\s]){2,}">
                </div>

                <div class="form-group col-md-4">
                  <label class="form-label sr-only" for="father">father</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="father" name="father" placeholder="Enter Father Name" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->father : ''; ?>" pattern="([A-z\s]){2,}">
                </div>

                <div class="form-group col-md-4">
                  <label class="form-label sr-only" for="mother">mother</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="mother" name="mother" placeholder="Enter Mother Name" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->mother : ''; ?>" pattern="([A-z\s]){2,}">
                </div>

                <div class="form-group col-md-4">
                  <label class="form-label" for="email">Emails</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="email" name="email" placeholder="Enter Student email" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->email : ''; ?>">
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
                  <input type="text" class="form-control mb-2 mr-sm-2" id="mobile" name="mobile" placeholder="Enter Student Mobile" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->mobile : ''; ?>">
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
                  <select class="form-control mb-2 mr-sm-2 select2" data-toggle="select2" id="country" name="country" required>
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
                    $leadtype = $this->mm->getAllData($tbl);
                    foreach ($leadtype as $row) {
                    ?>
                      <option value="<?php echo $row->slug; ?>" <?php if ($row->slug == $this->uri->segment(3)) {
                                                                  echo 'Selected';
                                                                } ?>><?php echo ucwords($row->title); ?></option>
                    <?php } ?>
                  </select>
                </div>

                <div class="form-group col-md-12">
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
        <div class="card">
          <div class="card-header">
            <div style="float:left;" class="mb-3">
              <?php if (isset($_SESSION['program'])) { ?>
                <a href="<?php echo base_url("Admin/Clear/program/" . $this->uri->segment(3)) ?>" data-toggle="tooltip" class="btn btn-outline-faraz"> <?php echo $_SESSION['program']; ?> <i class="align-middle" data-feather="x"></i></a>
              <?php } ?>
              <?php if (isset($_SESSION['country'])) { ?>
                <a href="<?php echo base_url("Admin/Clear/country/" . $this->uri->segment(3)) ?>" data-toggle="tooltip" class="btn btn-outline-faraz"> <?php echo $_SESSION['country']; ?> <i class="align-middle" data-feather="x"></i></a>
              <?php } ?>
              <?php if (isset($_SESSION['state'])) { ?>
                <a href="<?php echo base_url("Admin/Clear/state/" . $this->uri->segment(3)) ?>" data-toggle="tooltip" class="btn btn-outline-faraz"> <?php echo $_SESSION['state']; ?> <i class="align-middle" data-feather="x"></i></a>
              <?php } ?>
            </div>
            <div style="float:right;" class="mb-3">
              <?php if (isset($_SESSION['program']) || isset($_SESSION['country']) || isset($_SESSION['state'])) { ?>
                <a href="<?php echo base_url("Admin/ClearAll/" . $this->uri->segment(3)) ?>" data-toggle="tooltip" class="btn btn-outline-success"> Clear All <i class="align-middle" data-feather="x"></i></a>
              <?php } ?>

            </div>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-12">
                <div class="card-body">
                  <form action="<?php echo base_url('Admin/StudentLeads2/' . $this->uri->segment(3)) ?>" id="filterForm" method="post">
                    <div class="row">
                      <div class="form-group col-md-4 col-sm-12">
                        <label class="form-label" for="program">
                          Program</label>
                        <select name="program" class="form-control mb-2 mr-sm-2 select2" id="program">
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
                      <div class="form-group col-md-4 col-sm-12">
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
            <div style="display:inline-block;float:left;" class="mb-3">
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
              $wc['lead_type'] = 'new';
              $numofnewlead = $this->mm->getCount($wc, $tbl2d);
              $wc['lead_type'] = 'ongoing';
              $numofonglead = $this->mm->getCount($wc, $tbl2d);
              $wc['lead_type'] = 'finished';
              $numoffnhlead = $this->mm->getCount($wc, $tbl2d);
              ?>
              <a href="<?php echo base_url("Admin/StudentLeads/new") ?>" data-toggle="tooltip" class="btn <?php echo $this->uri->segment(3) == 'new' ? 'btn-success' : 'btn-outline-warning'; ?>">NEW (<?php echo $numofnewlead; ?>)</a>
              <a href="<?php echo base_url("Admin/StudentLeads/ongoing") ?>" data-toggle="tooltip" class="btn <?php echo $this->uri->segment(3) == 'ongoing' ? 'btn-success' : 'btn-outline-warning'; ?>">ONGOING (<?php echo $numofonglead; ?>)</a>
              <a href="<?php echo base_url("Admin/StudentLeads/finished") ?>" data-toggle="tooltip" class="btn <?php echo $this->uri->segment(3) == 'finished' ? 'btn-success' : 'btn-outline-warning'; ?>">FINISHED (<?php echo $numoffnhlead; ?>)</a>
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
                $wc['lead_type'] = $row->slug;
                $numoflead = $this->mm->getCount($wc, $tbl2d);
              ?>
                <a href="<?php echo base_url("Admin/StudentLeads/" . $row->slug) ?>" data-toggle="tooltip" class="btn <?php echo $this->uri->segment(3) == $row->slug ? 'btn-success' : 'btn-outline-warning'; ?>"> <?php echo ucwords($row->title); ?> (<?php echo $numoflead; ?>)</a>
              <?php } ?>
              <a href="<?php echo base_url("Admin/leadtype") ?>" data-toggle="tooltip" class="btn btn-outline-faraz" title="Add New leadtype"><i class="align-middle" data-feather="plus"></i></a>
            </div>
          </div>
          <div class="col-sm-12 col-md-6">
            <div class="dataTables_length" id="datatables-basic_length">
              <label>
                Show
                <select name="limit_per_page" id="limit_per_page" aria-controls="datatables-basic" class="custom-select custom-select-sm form-control form-control-sm">
                  <option value="10" <?php if ($_SESSION['limit_per_page'] == '10') {
                                        echo "selected";
                                      } ?>>10</option>
                  <option value="25" <?php if ($_SESSION['limit_per_page'] == '25') {
                                        echo "selected";
                                      } ?>>25</option>
                  <option value="50" <?php if ($_SESSION['limit_per_page'] == '50') {
                                        echo "selected";
                                      } ?>>50</option>
                  <option value="100" <?php if ($_SESSION['limit_per_page'] == '100') {
                                        echo "selected";
                                      } ?>>100</option>
                  <option value="150" <?php if ($_SESSION['limit_per_page'] == '150') {
                                        echo "selected";
                                      } ?>>150</option>
                  <option value="200" <?php if ($_SESSION['limit_per_page'] == '200') {
                                        echo "selected";
                                      } ?>>200</option>
                </select>
                entries
              </label>
            </div>
          </div>
          <form name="actionForm" action="<?php echo base_url('Admin/Test/' . $this->uri->segment(3)); ?>" method="post" enctype="multipart/form-data" id="bigForm" />
          <div class="card-body">
            <table id="" class="table table-striped">
              <thead>
                <tr>
                  <th><input type="checkbox" name="check_all" id="check_all" value="" /></th>
                  <th>S.No.</th>
                  <th>Action</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>mobile</th>
                  <th>Course</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                if (isset($_SESSION['program'])) {
                  $wd['intrested_course'] = $_SESSION['program'];
                }
                if (isset($_SESSION['state'])) {
                  $wd['state'] = $_SESSION['state'];
                }
                if (isset($_SESSION['country'])) {
                  $wd['country'] = $_SESSION['country'];
                }
                $wd['lead_type'] = $this->uri->segment(3);
                $tbl = 'tbl_users';
                $oc = 'id';
                $ov = 'ASC';
                if (isset($_SESSION['limit_per_page'])) {
                  $limit_per_page = $_SESSION['limit_per_page'];
                } else {
                  $limit_per_page = '100';
                }
                $page = is_numeric($this->uri->segment(4)) ? ($this->uri->segment(4) - 1) : 0;
                $count = $this->mm->getCount($wd, $tbl);
                $sl = $this->mm->getAllData9PerPage($limit_per_page, $page * $limit_per_page, $wd, $tbl);

                if ($this->uri->segment(4) == '') {
                  $pn = 1;
                } else {
                  $pn =  $this->uri->segment(4);
                }
                $start = ((($pn - 1) * $limit_per_page) + 1);
                $tp = intval(($count / $limit_per_page));
                if ($pn > $tp) {
                  $end = $count;
                } else {
                  $end = $start + ($limit_per_page - 1);
                }
                foreach ($sl as $row) {
                  $t = 'tbl_reminder';
                  $wr = array('std_id' => $row->id, 'status' => '0');
                  $setrem = $this->mm->getCount($wr, $t);
                  $t2 = 'sent_mails';
                  $wr2 = array('enq_id' => $row->id);
                  $mailsent = $this->mm->getCount($wr2, $t2);
                  $t3 = 'asigned_leads';
                  $wr3 = array('std_id' => $row->id);
                  $asnl = $this->mm->getCount($wr3, $t3);
                  $asnl2 = $this->mm->getAllData3('std_id', $row->id, $t3);
                  $clr_id = $asnl2->clr_id;
                  $clr = $this->mm->getAllData3('id', $clr_id, 'tbl_counsellor');
                ?>
                  <tr>
                    <td><input type="checkbox" name="selected_id[]" class="checkbox" value="<?php echo $row->id; ?>" /></td>
                    <td>
                      <?php echo $i;
                      $i++; ?>
                      <?php if ($row->called == 1) { ?>
                        <span title="Called" data-toggle="tooltip"><i style="color:green;" class="align-middle" data-feather="phone-outgoing"></i></span>
                      <?php } ?>
                      <?php if ($row->wapp == 1) { ?>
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
                    </td>
                    <td>
                      <a href="<?php echo base_url('Admin/Communication/' . $row->id); ?>" data-toggle="tooltip" class="btn btn-outline-warning btn-sm" title="Go to profile"><i class="align-middle" data-feather="user"></i></a>
                      <a href="<?php echo base_url('Admin/StudentLeadsForm/update/' . $row->id . '/' . $this->uri->segment(3)); ?>" data-toggle="tooltip" class="btn btn-outline-info btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
                      <div class="btn-group btn-group-sm">
                        <a class="btn btn-outline-warning btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                          <i class="align-middle" data-feather="arrow-down"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-left">

                          <a href="javascript:void()" data-toggle="modal" data-target="#moveToModel<?php echo $row->id; ?>" class="dropdown-item"><i class="align-middle" data-feather="move"></i> Move to</a>

                          <a style="display:<?php if ($this->uri->segment(3) == 'new') {
                                              echo 'none';
                                            } ?>" class="dropdown-item" href="<?php echo base_url('Admin/MoveTo/' . $this->uri->segment(3) . '/' . $row->id . '/new') ?>"><i class="align-middle" data-feather="plus-square"></i>&nbsp;Move to New</a>

                          <a style="display:<?php if ($this->uri->segment(3) == 'ongoing') {
                                              echo 'none';
                                            } ?>" class="dropdown-item" href="<?php echo base_url('Admin/MoveTo/' . $this->uri->segment(3) . '/' . $row->id . '/ongoing') ?>"><i class="align-middle" data-feather="refresh-cw"></i>&nbsp;Move to Ongoing</a>

                          <a style="display:<?php if ($this->uri->segment(3) == 'finished') {
                                              echo 'none';
                                            } ?>" class="dropdown-item" href="<?php echo base_url('Admin/MoveTo/' . $this->uri->segment(3) . '/' . $row->id . '/finished') ?>"><i class="align-middle" data-feather="check-square"></i>&nbsp;Move to Finished</a>

                          <a style="display:<?php if ($this->uri->segment(3) == 'not_relevant') {
                                              echo 'finished';
                                            } ?>" class="dropdown-item" href="<?php echo base_url('Admin/MoveTo/' . $this->uri->segment(3) . '/' . $row->id . '/not_relevant') ?>"><i class="align-middle" data-feather="slash"></i>&nbsp;Mark as Not Relevant</a>
                          <?php if ($row->called == 0) { ?>
                            <a class="dropdown-item" href="<?php echo base_url('Admin/MarkAs/' . $row->id . '/1/' . $this->uri->segment(2) . '/' . $this->uri->segment(3)) ?>"><i class="align-middle" data-feather="phone-off"></i>&nbsp;Mark as called</a>
                          <?php } else if ($row->called == 1) { ?>
                            <a class="dropdown-item" href="<?php echo base_url('Admin/MarkAs/' . $row->id . '/0/' . $this->uri->segment(2) . '/' . $this->uri->segment(3)) ?>"><i class="align-middle" data-feather="phone-outgoing"></i>&nbsp;Mark as Not called</a>
                          <?php } ?>
                          <?php if ($row->wapp == 0) { ?>
                            <a class="dropdown-item" href="<?php echo base_url('Admin/MarkAs2/' . $row->id . '/1/' . $this->uri->segment(2) . '/' . $this->uri->segment(3)) ?>"><i class="align-middle mr-2 fab fa-fw fa-whatsapp"></i>&nbsp;Mark as Whatsapp</a>
                          <?php } else if ($row->wapp == 1) { ?>
                            <a class="dropdown-item" href="<?php echo base_url('Admin/MarkAs2/' . $row->id . '/0/' . $this->uri->segment(2) . '/' . $this->uri->segment(3)) ?>"><i class="align-middle mr-2 fab fa-fw fa-whatsapp-square"></i>&nbsp;Mark as Not Whatsapp</a>
                          <?php } ?>
                          <div class="dropdown-divider"></div>
                          <a onclick="return confirm('Are you sure?')" href="<?php echo base_url('Admin/DeleteStudentLeads/' . $row->id . '/' . $this->uri->segment(3)); ?>" data-toggle="tooltip" class="dropdown-item" title="Delete"><i class="align-middle" data-feather="trash"></i> Delete</a>
                          <a href="javascript:void()" data-toggle="modal" data-target="#sizedModalMd<?php echo $row->id; ?>" class="dropdown-item"><i class="align-middle" data-feather="calendar"></i> Add Reminder</a>
                          <a href="javascript:void()" data-toggle="modal" data-target="#commentModel<?php echo $row->id; ?>" class="dropdown-item"><i class="align-middle" data-feather="file"></i> Add Comment</a>

                        </div>
                      </div>
                      <a id="qe<?php echo $row->id; ?>" onclick="showQEForm<?php echo $row->id; ?>()" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-faraz btn-sm" title="Click to Quick Edit"><i class="align-middle" data-feather="edit-3"></i></a>
                    </td>
                    <td>
                      <span data-toggle="tooltip" title="Click to edit" id="nametd<?php echo $row->id; ?>" onclick="shownameformtd<?php echo $row->id; ?>()" style="display:block;">
                        <?php echo $row->name; ?>&nbsp;
                        <!-- <a href="javascript:void()" onclick="shownameformtd<?php echo $row->id; ?>()" data-toggle="tooltip" class="" title="Click to update"><i style="color:green;" class="align-middle" data-feather="edit-2"></i></a> -->
                      </span>

                      <span id="nameformtd<?php echo $row->id; ?>" style="display:none;">
                        <div class="input-field s12">
                          <input type="text" class="validate" placeholder="Enter name" id="namef<?php echo $row->id; ?>" value="<?php echo $row->name; ?>">&nbsp;
                          <a href="javascript:void()" onclick="updateName<?php echo $row->id; ?>()" data-toggle="tooltip" class="" title="Submit"><i style="color:green;" class="align-middle" data-feather="check"></i></a>&nbsp;
                          <a href="javascript:void()" onclick="shownametd<?php echo $row->id; ?>()" data-toggle="tooltip" class="" title="Cancel"><i style="color:red;" class="align-middle" data-feather="x"></i></a>
                        </div>
                      </span>
                    </td>
                    <td>
                      <span data-toggle="tooltip" title="Click to edit" id="emltd<?php echo $row->id; ?>" onclick="showemlformtd<?php echo $row->id; ?>()" style="display:block;">
                        <?php echo $row->email; ?>&nbsp;
                        <!-- <a href="javascript:void()" onclick="showemlformtd<?php echo $row->id; ?>()" data-toggle="tooltip" class="" title="Click to update"><i style="color:green;" class="align-middle" data-feather="edit-2"></i></a> -->
                      </span>

                      <span id="emlformtd<?php echo $row->id; ?>" style="display:none;">
                        <div class="input-field s12">
                          <input type="text" class="validate" placeholder="Email ID" id="emlf<?php echo $row->id; ?>" value="<?php echo $row->email; ?>">&nbsp;
                          <a href="javascript:void()" onclick="updateEmail<?php echo $row->id; ?>()" data-toggle="tooltip" class="" title="Submit"><i style="color:green;" class="align-middle" data-feather="check"></i></a>&nbsp;
                          <a href="javascript:void()" onclick="showemltd<?php echo $row->id; ?>()" data-toggle="tooltip" class="" title="Cancel"><i style="color:red;" class="align-middle" data-feather="x"></i></a>
                        </div>
                      </span>
                    </td>
                    <td>
                      <span data-toggle="tooltip" title="Click to edit" id="mbltd<?php echo $row->id; ?>" onclick="showmblformtd<?php echo $row->id; ?>()" style="display:block;">
                        <?php echo $row->mobile; ?>&nbsp;
                        <!-- <a href="javascript:void()" onclick="showmblformtd<?php echo $row->id; ?>()" data-toggle="tooltip" class="" title="Click to update"><i style="color:green;" class="align-middle" data-feather="edit-2"></i></a> -->
                      </span>

                      <span id="mblformtd<?php echo $row->id; ?>" style="display:none;">
                        <div class="input-field s12">
                          <input type="text" class="validate" placeholder="enter mobile" id="mblf<?php echo $row->id; ?>" value="<?php echo $row->mobile; ?>">&nbsp;
                          <a href="javascript:void()" onclick="updateMobile<?php echo $row->id; ?>()" data-toggle="tooltip" class="" title="Submit"><i style="color:green;" class="align-middle" data-feather="check"></i></a>&nbsp;
                          <a href="javascript:void()" onclick="showmbltd<?php echo $row->id; ?>()" data-toggle="tooltip" class="" title="Cancel"><i style="color:red;" class="align-middle" data-feather="x"></i></a>
                        </div>
                      </span>
                    </td>
                    <script>
                      function showmblformtd<?php echo $row->id; ?>() {
                        $('#mbltd<?php echo $row->id; ?>').hide();
                        $('#mblformtd<?php echo $row->id; ?>').show();
                      }

                      function showmbltd<?php echo $row->id; ?>() {
                        $('#mbltd<?php echo $row->id; ?>').show();
                        $('#mblformtd<?php echo $row->id; ?>').hide();
                      }

                      function updateMobile<?php echo $row->id; ?>() {
                        //$("#loaderIcon").show();
                        var id = <?php echo $row->id; ?>;
                        var mobile = $('#mblf<?php echo $row->id; ?>').val();
                        if (mobile != '') {
                          $.ajax({
                            url: "<?php echo base_url(); ?>Admin/updateMobile",
                            method: "POST",
                            data: {
                              id: id,
                              mobile: mobile
                            },
                            success: function(data) {
                              location.reload(true);
                            }
                          });
                        }
                      }

                      function showemlformtd<?php echo $row->id; ?>() {
                        $('#emltd<?php echo $row->id; ?>').hide();
                        $('#emlformtd<?php echo $row->id; ?>').show();
                      }

                      function showemltd<?php echo $row->id; ?>() {
                        $('#emltd<?php echo $row->id; ?>').show();
                        $('#emlformtd<?php echo $row->id; ?>').hide();
                      }

                      function updateEmail<?php echo $row->id; ?>() {
                        //$("#loaderIcon").show();
                        var id = <?php echo $row->id; ?>;
                        var email = $('#emlf<?php echo $row->id; ?>').val();
                        if (email != '') {
                          $.ajax({
                            url: "<?php echo base_url(); ?>Admin/updateEmail",
                            method: "POST",
                            data: {
                              id: id,
                              email: email
                            },
                            success: function(data) {
                              location.reload(true);
                            }
                          });
                        }
                      }

                      function shownameformtd<?php echo $row->id; ?>() {
                        $('#nametd<?php echo $row->id; ?>').hide();
                        $('#nameformtd<?php echo $row->id; ?>').show();
                      }

                      function shownametd<?php echo $row->id; ?>() {
                        $('#nametd<?php echo $row->id; ?>').show();
                        $('#nameformtd<?php echo $row->id; ?>').hide();
                      }

                      function updateName<?php echo $row->id; ?>() {
                        //$("#loaderIcon").show();
                        var id = <?php echo $row->id; ?>;
                        var name = $('#namef<?php echo $row->id; ?>').val();
                        if (name != '') {
                          $.ajax({
                            url: "<?php echo base_url(); ?>Admin/updateName",
                            method: "POST",
                            data: {
                              id: id,
                              name: name
                            },
                            success: function(data) {
                              location.reload(true);
                            }
                          });
                        }
                      }
                    </script>
                    <td><?php echo $row->intrested_course; ?></td>
                    <!-- BEGIN  modal -->
                    <div class="modal fade" id="fake<?php echo $row->id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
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
                                          <input type="hidden" name="id" value="<?php echo $row->id; ?>">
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
                    <div class="modal fade" id="commentModel<?php echo $row->id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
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
                                          <input type="hidden" name="id" value="<?php echo $row->id; ?>">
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
                    <div class="modal fade" id="sizedModalMd<?php echo $row->id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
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
                                        <form action="<?php echo base_url('Admin/AddReminder/' . $this->uri->segment(2) . '/' . $this->uri->segment(3)); ?>" method="post">
                                          <input type="hidden" name="id" value="<?php echo $row->id; ?>">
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
                    <div class="modal fade" id="moveToModel<?php echo $row->id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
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
                                        <form action="<?php echo base_url('Admin/MoveTo/' . $this->uri->segment(3)) ?>" method="post">
                                          <input type="hidden" name="id" value="<?php echo $row->id; ?>">
                                          <div class="row">
                                            <div class="form-group col-md-12">
                                              <label class="form-label sr-only" for="lead_type">
                                                LEAD TYPE</label>
                                              <select name="lead_type" class="form-control mb-2 mr-sm-2" id="lead_type">
                                                <?php
                                                $tbl = 'tbl_leadtype';
                                                $leadtype = $this->mm->getAllData($tbl);
                                                foreach ($leadtype as $lt) {
                                                ?>
                                                  <option value="<?php echo $lt->slug; ?>" <?php if ($lt->slug == $this->uri->segment(3)) {
                                                                                              echo 'Selected';
                                                                                            } ?>><?php echo ucwords($lt->title); ?></option>
                                                <?php } ?>
                                              </select>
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
                  </tr>
                  <tr>
                    <td colspan="7" id="qeForm<?php echo $row->id; ?>" style="display:none;">
                      <div class="row">
                        <div class="form-group col-md-3">
                          <label class="form-label sr-only" for="name">name</label>
                          <input type="text" class="form-control mb-2 mr-sm-2" id="uname<?php echo $row->id; ?>" placeholder="Enter Student name" value="<?php echo $row->name; ?>" pattern="([A-z\s]){2,}">
                        </div>

                        <div class="form-group col-md-3">
                          <label class="form-label sr-only" for="father">father</label>
                          <input type="text" class="form-control mb-2 mr-sm-2" id="ufather<?php echo $row->id; ?>" placeholder="Enter Father Name" value="<?php echo $row->father; ?>" pattern="([A-z\s]){2,}">
                        </div>

                        <div class="form-group col-md-3">
                          <label class="form-label sr-only" for="email">Emails</label>
                          <input type="text" class="form-control mb-2 mr-sm-2" id="uemail<?php echo $row->id; ?>" placeholder="Enter Student email" value="<?php echo $row->email; ?>">
                        </div>

                        <div class="form-group col-md-3">
                          <label class="form-label sr-only" for="mobile">Mobile (with country code)</label>
                          <input type="text" class="form-control mb-2 mr-sm-2" id="umobile<?php echo $row->id; ?>" placeholder="Enter Student Mobile" value="<?php echo $row->mobile; ?>">
                        </div>

                        <div class="form-group col-md-3">
                          <label class="form-label sr-only" for="city">Location</label>
                          <input type="text" class="form-control mb-2 mr-sm-2" id="ucity<?php echo $row->id; ?>" placeholder="Enter City" value="<?php echo $row->city; ?>">
                        </div>

                        <div class="form-group col-md-3">
                          <label class="form-label sr-only" for="state">&nbsp;</label>
                          <input type="text" class="form-control mb-2 mr-sm-2" id="ustate<?php echo $row->id; ?>" placeholder="Enter State" value="<?php echo $row->state; ?>">
                        </div>

                        <div class="form-group col-md-3">
                          <label class="form-label sr-only" for="country">&nbsp;</label>
                          <select class="form-control mb-2 mr-sm-2 select2" data-toggle="select2" id="ucountry<?php echo $row->id; ?>" required>
                            <option value="">Select Country..</option>
                            <?php
                            $oc = 'name';
                            $ov = 'ASC';
                            $tbl = 'tbl_country';
                            $groupby = 'name';
                            $country = $this->mm->getDataByGroup3($oc, $ov, $tbl, $groupby);
                            foreach ($country as $row2) {
                            ?>
                              <option value="<?php echo $row2->iso; ?>" <?php if ($row->country == $row2->name || $row->country == $row2->iso || $row->country == $row2->iso3) {
                                                                          echo "Selected";
                                                                        } ?>><?php echo $row2->name; ?></option>
                            <?php } ?>
                          </select>
                        </div>

                        <div class="form-group col-md-3">
                          <button onclick="updateAll<?php echo $row->id; ?>()" type="button" id="ub<?php echo $row->id; ?>" class="btn btn-primary mb-2">Update
                          </button>
                        </div>
                      </div>
                    </td>

                    <script>
                      function showQEForm<?php echo $row->id; ?>() {
                        $('#qeForm<?php echo $row->id; ?>').toggle();
                      }

                      function updateAll<?php echo $row->id; ?>() {
                        $("#ub<?php echo $row->id; ?>").html('Updating...');
                        var id = <?php echo $row->id; ?>;
                        var uname = $('#uname<?php echo $row->id; ?>').val();
                        var ufather = $('#ufather<?php echo $row->id; ?>').val();
                        var uemail = $('#uemail<?php echo $row->id; ?>').val();
                        var umobile = $('#umobile<?php echo $row->id; ?>').val();
                        var ucity = $('#ucity<?php echo $row->id; ?>').val();
                        var ustate = $('#ustate<?php echo $row->id; ?>').val();
                        var ucountry = $('#ucountry<?php echo $row->id; ?>').val();
                        if (id != '') {
                          $.ajax({
                            url: "<?php echo base_url(); ?>Admin/updateAll",
                            method: "POST",
                            data: {
                              id: id,
                              uname: uname,
                              ufather: ufather,
                              uemail: uemail,
                              umobile: umobile,
                              ucity: ucity,
                              ucountry: ucountry,
                              ustate: ustate,
                            },
                            success: function(data) {
                              location.reload(true);
                            }
                          });
                        }
                      }
                    </script>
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
              if ($this->uri->segment(4) == '') {
                $segment4 = 1;
              } else {
                $segment4 = $this->uri->segment(4);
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
              <ul class="pagination pagination-lg">
                <?php if ($ppage > 0) { ?>
                  <li class="page-item"><a class="page-link" href="<?php echo base_url('Admin/StudentLeads/' . $this->uri->segment(3) . '/' . $ppage); ?>"><i class="fas fa-angle-left"></i></a></li>
                <?php } ?>

                <?php if ($b1 > 0) { ?>
                  <li class="page-item"><a class="page-link" href="<?php echo base_url('Admin/StudentLeads/' . $this->uri->segment(3) . '/' . $b1); ?>"><?php echo $b1; ?></a></li>
                <?php } ?>
                <?php if ($b2 > 0) { ?>
                  <li class="page-item"><a class="page-link" href="<?php echo base_url('Admin/StudentLeads/' . $this->uri->segment(3) . '/' . $b2); ?>"><?php echo $b2; ?></a></li>
                <?php } ?>
                <?php if ($b3 > 0) { ?>
                  <li class="page-item active"><a class="page-link" href="<?php echo base_url('Admin/StudentLeads/' . $this->uri->segment(3) . '/' . $b3); ?>"><?php echo $b3; ?></a></li>
                <?php } ?>
                <?php if ($b4 < $tp) { ?>
                  <li class="page-item"><a class="page-link" href="<?php echo base_url('Admin/StudentLeads/' . $this->uri->segment(3) . '/' . $b4); ?>"><?php echo $b4; ?></a></li>
                <?php } ?>
                <?php if ($b5 < $tp) { ?>
                  <li class="page-item"><a class="page-link" href="<?php echo base_url('Admin/StudentLeads/' . $this->uri->segment(3) . '/' . $b5); ?>"><?php echo $b5; ?></a></li>
                <?php } ?>
                <?php if ($npage <= $tp) { ?>
                  <li class="page-item"><a class="page-link" href="<?php echo base_url('Admin/StudentLeads/' . $this->uri->segment(3) . '/' . $npage); ?>"><i class="fas fa-angle-right"></i></a></li>
                <?php } ?>
              </ul>
            </div>
          </div>
          <div class="card-header">
            <div style="display:none;float:left;" class="mb-3" id="submitBtn">

              <button onclick="return confirm('Are you sure?')" type="submit" data-toggle="tooltip" class="btn btn-outline-faraz" name="btn_delete1" value="delete" title="Click to delete"><i class="align-middle" data-feather="trash-2"></i> Delete</button>

              <button type="submit" data-toggle="tooltip" class="btn btn-outline-faraz" name="btn_delete1" value="view" title="Send Email">Send Email</button>

              <button type="submit" data-toggle="tooltip" class="btn btn-outline-faraz" name="btn_delete1" title="Asign To Counsellor" value="asign">Asign to Counsellor</button>

              <button type="submit" data-toggle="tooltip" class="btn btn-outline-faraz" name="btn_delete1" title="Move To" value="moveto">Move To</button>

              <button type="submit" data-toggle="tooltip" class="btn btn-outline-faraz" name="btn_delete1" title="Mark as called" value="markcall"><i class="align-middle" data-feather="phone"></i></button>

              <button type="submit" data-toggle="tooltip" class="btn btn-outline-faraz" name="btn_delete1" title="Mark as not called" value="marknotcall"><i class="align-middle" data-feather="phone-off"></i></button>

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
  });
</script>
<script>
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

  });

  $(document).ready(function() {

    // load_data();

    // function load_data()
    // {
    // 	$.ajax({
    // 		url:"<?php echo base_url(); ?>csv_import/load_data",
    // 		method:"POST",
    // 		success:function(data)
    // 		{
    // 			$('#imported_csv_data').html(data);
    // 		}
    // 	})
    // }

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
          load_data();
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