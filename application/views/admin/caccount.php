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
<div class="tab-pane fade show active" id="account" role="tabpanel">
  <div class="card">
    <div class="card-header">
      <h5 class="card-title mb-0">Account info</h5>
    </div>
    <div class="card-body">
      <table class="table" id="dtlF">
        <tbody>
          <tr>
            <td><b>Name</b></td>
            <td><?php echo ucwords($counsellor->name); ?></td>
            <td><b>Email</b></td>
            <td><?php echo ucwords($counsellor->email); ?></td>
          </tr>
          <tr>
            <td><b>Mobile</b></td>
            <td><?php echo ucwords($counsellor->mobile); ?></td>
          </tr>
          <tr>
            <td><b>Login Id</b></td>
            <td><?php echo ucwords($counsellor->loginid); ?></td>
            <td><b>Password</b></td>
            <td><?php echo ucwords($counsellor->password); ?></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>