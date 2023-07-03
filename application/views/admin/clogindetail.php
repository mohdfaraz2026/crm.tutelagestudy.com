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
<div class="tab-pane fade show active" id="logindetail" role="tabpanel">
  <div class="card">
    <div class="card-header">
      <h5 class="card-title mb-0">Login Detail
        <span id="llbtn" class="btn btn-outline-faraz btn-sm" style="float:right;display:none;" onclick="showLoginHis()">View Last Login</span>&nbsp;
        <span id="hisbtn" class="btn btn-outline-faraz btn-sm" style="float:right;" onclick="showLoginHis()">View Login
          history</span>
      </h5>
    </div>
    <div class="card-body">
      <table class="table table-striped table-hover" id="llTbl">
        <tbody>
          <tr>
            <td><b>Last Login</b></td>
            <td><?php echo ucwords($counsellor->last_login); ?></td>
          </tr>
          <tr>
            <td><b>Browser</b></td>
            <td><?php echo ucwords($counsellor->browser); ?></td>
          </tr>
          <tr>
            <td><b>Browser Version</b></td>
            <td><?php echo ucwords($counsellor->browser_version); ?></td>
          </tr>
          <tr>
            <td><b>OS</b></td>
            <td><?php echo ucwords($counsellor->os); ?></td>
          </tr>
          <tr>
            <td><b>IP Address</b></td>
            <td><?php echo ucwords($counsellor->ip_address); ?></td>
          </tr>

        </tbody>
      </table>
      <table class="table table-striped table-hover" id="datatable-basic" style="display:none;">
        <thead>
          <tr>
            <th>Date</th>
            <th>Browser</th>
            <th>Browser Version</th>
            <th>OS</th>
            <th>IP Address</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $where = array('loggerid' => $counsellor->loginid);
          $order = "'created_at','desc'";
          $lhis = $this->mm->getAllData11($where, $order, 'login_details');
          foreach ($lhis as $lhis) {
          ?>
            <tr>
              <td><?php echo ucwords($lhis->last_login); ?></td>
              <td><?php echo ucwords($lhis->browser); ?></td>
              <td><?php echo ucwords($lhis->browser_version); ?></td>
              <td><?php echo ucwords($lhis->os); ?></td>
              <td><?php echo ucwords($lhis->ip_address); ?></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>