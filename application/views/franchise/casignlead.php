<?php
$col1 = 'loginid';
$val1 = $this->uri->segment(3);
$tbl1 = 'users';
$counsellor = $this->mm->getAllData3($col1, $val1, $tbl1);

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
          <a href="javascript:void()" onclick="myfunction3('cl_program')" data-toggle="tooltip" class="btn btn-outline-faraz"> <?php echo $_SESSION['cl_program']; ?> <i class="align-middle" data-feather="x"></i></a>
        <?php } ?>
        <?php if (isset($_SESSION['cl_country'])) { ?>
          <a href="javascript:void()" onclick="myfunction3('cl_country')" data-toggle="tooltip" class="btn btn-outline-faraz"> <?php echo $_SESSION['cl_country']; ?> <i class="align-middle" data-feather="x"></i></a>
        <?php } ?>
        <?php if (isset($_SESSION['cl_state'])) { ?>
          <a href="javascript:void()" onclick="myfunction3('cl_state')" data-toggle="tooltip" class="btn btn-outline-faraz"> <?php echo $_SESSION['cl_state']; ?> <i class="align-middle" data-feather="x"></i></a>
        <?php } ?>
      </div>
      <div style="float:right;" class="mb-3">
        <?php if (isset($_SESSION['cl_program']) || isset($_SESSION['cl_country']) || isset($_SESSION['cl_state'])) { ?>
          <a href="javascript:void()" onclick="myfunction4()" data-toggle="tooltip" class="btn btn-outline-success"> Clear All <i class="align-middle" data-feather="x"></i></a>
        <?php } ?>

      </div>
    </div>
    <div class="card-body">
      <div class="row">
        <div class="col-md-12">
          <div class="card-body">
            <form action="<?php echo base_url('Admin/filterByCl/' . $this->uri->segment(3)) ?>" id="filterForm" method="post">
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
          <a href="javascript:void()" onclick="myfunction2('<?php echo $fixlt; ?>')" data-toggle="tooltip" class="btn <?php echo $cl_leadtype == $fixlt ? 'btn-success' : 'btn-outline-warning'; ?>"><?php echo $fixlt; ?> (<?php echo $numofnewlead; ?>)</a>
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
          <a href="javascript:void()" onclick="myfunction2('<?php echo $row->slug; ?>')" data-toggle="tooltip" class="btn <?php echo $cl_leadtype == $row->slug ? 'btn-success' : 'btn-outline-warning'; ?>"> <?php echo ucwords($row->title); ?> (<?php echo $numofnewlead; ?>)</a>
        <?php } ?>
      </div>
    </div>
    <div class="card-header">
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
      <div style="float:right;display:none;" class="mb-3">
        <div class="btn-group btn-group-sm">
          <a class="btn btn-outline-warning btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            Export <i class="align-middle" data-feather="chevron-down"></i>
          </a>
          <div class="dropdown-menu dropdown-menu-right">
            <!-- <a class="dropdown-item" href="<?php echo base_url('Admin/export_csv/') ?>"><i class="align-middle" data-feather="download"></i>&nbsp;Download All</a> -->
            <a class="dropdown-item" href="<?php echo base_url('Admin/asign_export_csv2/' . $counsellor->id) ?>"><i class="align-middle" data-feather="download"></i>&nbsp;download all from <?php echo $this->uri->segment(3);  ?></a>

          </div>
        </div>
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
            <th>Contact</th>
            <th>Course</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $i = 1;
          $whr = array(
            'clr_id' => $counsellor->id,
            'lead_type' => $cl_leadtype
          );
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

          if (isset($_SESSION['limit_per_page'])) {
            $limit_per_page = $_SESSION['limit_per_page'];
          } else {
            $limit_per_page = '100';
          }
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

          foreach ($sl as $row) {
            $t = 'tbl_reminder';
            $wr = array('std_id' => $row->id, 'status' => '0');
            $setrem = $this->mm->getCount($wr, $t);
            $t2 = 'student_mail_histories';
            $wr2 = array('std_id' => $row->id);
            $mailsent = $this->mm->getCount($wr2, $t2);
            $t3 = 'asigned_leads';
            $wr3 = array(
              'std_id' => $row->id,
              'clr_id' => $this->uri->segment(3)
            );
            $leadDet = $this->mm->getAllData10($wr3, $t3);
          ?>
            <tr id="row<?php echo $row->id; ?>">
              <td><input type="checkbox" name="selected_id[]" class="checkbox" value="<?php echo $row->id; ?>" /></td>
              <td>
                <?php echo $i;
                $i++; ?>
                <?php if ($leadDet->called == 1) { ?>
                  <span title="Called" data-toggle="tooltip"><i style="color:green;" class="align-middle" data-feather="phone-outgoing"></i></span>
                <?php } ?>
                <?php if ($leadDet->wapp == 1) { ?>
                  <span title="Whatsapp" data-toggle="tooltip"><i style="color:green;" class="align-middle fab fa-fw fa-whatsapp"></i></span>
                <?php } ?>
                <?php if ($setrem > 0) { ?>
                  <span title="On Reminder" data-toggle="tooltip"><i style="color:green;" class="align-middle" data-feather="bell"></i></span>
                <?php } ?>
                <?php if ($mailsent > 0) { ?>
                  <span title="Mail Sent" data-toggle="tooltip"><i style="color:green;" class="align-middle" data-feather="mail"></i></span>
                <?php } ?>

              </td>
              <td>
                <a href="<?php echo base_url('Admin/Communication/' . $row->id); ?>" data-toggle="tooltip" class="btn btn-outline-warning btn-sm" title="Go to profile"><i class="align-middle" data-feather="user"></i></a>
                <a href="<?php echo base_url('Admin/StudentLeadsForm/update/' . $row->id); ?>" data-toggle="tooltip" class="btn btn-outline-info btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
                <a onclick="DeleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
              </td>
              <td><?php echo ucwords($row->name); ?></td>
              <td>
                <?php echo $row->email; ?>
                <br>
                <?php echo $row->mobile; ?>
              </td>
              <td><?php echo $row->intrested_course; ?></td>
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
        <ul class="pagination pagination-lg">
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
        </ul>
      </div>
    </div>
    <div class="card-body">
      <div style="display:none;float:left;" class="mb-3" id="submitBtn">
        <a onclick="ajaxBulkDelete()" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-faraz" value="delete" title="Click to delete" id="deleteBulkBtn"><i class="align-middle" data-feather="trash-2"></i> Un Asign</a>
        <!-- <button onclick="return confirm('Are you sure?')" type="submit" data-toggle="tooltip" class="btn btn-outline-faraz" name="btn_delete1" value="delete" title="Click to delete"><i class="align-middle" data-feather="trash-2"></i> Delete</button> -->

        <!-- <button type="submit" data-toggle="tooltip" class="btn btn-outline-faraz" name="btn_delete1" value="view" title="Send Email">Send Email</button> -->

        <!-- <button type="submit" data-toggle="tooltip" class="btn btn-outline-faraz" name="btn_delete1" title="Asign To Counsellor" value="asign">Asign to Counsellor</button> -->

        <!-- <button type="submit" data-toggle="tooltip" class="btn btn-outline-faraz" name="btn_delete1" title="Mark as called" value="markcall"><i class="align-middle" data-feather="phone"></i></button>

        	<button type="submit" data-toggle="tooltip" class="btn btn-outline-faraz" name="btn_delete1" title="Mark as not called" value="marknotcall"><i class="align-middle" data-feather="phone-off"></i></button> -->

      </div>
    </div>
    </form>
  </div>
</div>
<script>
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