<?php
$col1 = 'id';
$val1 = $this->uri->segment(3);
$tbl1 = 'tbl_users';
$student = $this->mm->getAllData3($col1, $val1, $tbl1);
?>
<?php error_reporting(0); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="content-type" content="text/html;charset=UTF-8" />
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Britannica Overseas - Student Profile</title>
  <style>
    .card-header {
      text-align: center;
      color: red;
      font-size: 24px;
    }

    table {
      border-collapse: collapse;
      border-spacing: 0;
      width: 100%;
      border: 1px solid #ddd;
    }

    th {
      background-color: #f2f2f2;
    }

    th,
    td {
      text-align: left;
      padding: 16px;
    }

    tr:nth-child(even) {
      background-color: #f2f2f2;
    }
  </style>
</head>

<body>
  <div class="wrapper">
    <div class="main">
      <main class="content">
        <div class="container-fluid p-0">
          <div class="row">
            <div class="col-lg-12 col-xl-12 col-sm-12">
              <div class="card">
                <div class="card-header">
                  <h4>
                    Personal Detail
                  </h4>
                </div>
                <div class="card-body h-100">
                  <table class="table table-striped" id="dtlF">
                    <tbody>
                      <tr>
                        <th>Name</th>
                        <td><?php echo ucwords($student->name); ?></td>
                        <th>Email</th>
                        <td><?php echo ucwords($student->email); ?></td>
                      </tr>
                      <tr>
                        <th>Country Code</th>
                        <td><?php echo ucwords($student->c_code); ?></td>
                        <th>Mobile</th>
                        <td><?php echo ucwords($student->mobile); ?></td>
                      </tr>
                      <tr>
                        <th>Father</th>
                        <td><?php echo ucwords($student->father); ?></td>
                        <th>Father Mobile</th>
                        <td><?php echo ucwords($student->father_mobile); ?></td>
                      </tr>
                      <tr>
                        <th>Mother</th>
                        <td><?php echo ucwords($student->mother); ?></td>
                        <th>Mother Mobile</th>
                        <td><?php echo ucwords($student->mother_mobile); ?></td>
                      </tr>
                      <tr>
                        <th>State</th>
                        <td><?php echo ucwords($student->state); ?></td>
                        <th>City</th>
                        <td><?php echo ucwords($student->city); ?></td>
                      </tr>
                      <tr>
                        <th>Intrested Subject/Course</th>
                        <td><?php echo ucwords($student->intrested_course); ?></td>
                        <th>Intrested University</th>
                        <td><?php echo ucwords($student->intrested_university); ?></td>
                      </tr>
                      <tr>
                        <th>Home Address</th>
                        <td><?php echo ucwords($student->home_address); ?></td>
                        <th>Home Contact</th>
                        <td><?php echo ucwords($student->home_contact_number); ?></td>
                      </tr>
                      <tr>
                        <th>Gender</th>
                        <td><?php echo ucwords($student->gender); ?></td>
                        <th>D.O.B</th>
                        <td><?php echo ucwords($student->dob); ?></td>
                      </tr>
                      <tr>
                        <th>Nationality</th>
                        <td><?php echo ucwords($student->nationality); ?></td>
                        <th>Religion</th>
                        <td><?php echo ucwords($student->religion); ?></td>
                      </tr>
                      <tr>
                        <th>Passport</th>
                        <td><?php echo ucwords($student->passport_number); ?></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <div class="card-header">
                  <h4>
                    Education and Qualifications
                  </h4>
                </div>
                <div class="card-body h-100">
                  <table class="table table-striped" style="font-size:12px">
                    <thead>
                      <tr>
                        <th>Name</th>
                        <th>School/College</th>
                        <th>Passing Year</th>
                        <th>Result</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td><?php echo $student->hs == '' ? '10th' : $student->hs; ?></td>
                        <td><?php echo $student->hs_school_name; ?></td>
                        <td><?php echo $student->hs_passing_year; ?></td>
                        <td><?php echo $student->hs_result; ?></td>
                      </tr>
                      <tr>
                        <td><?php echo $student->intr == '' ? '12th' : $student->intr; ?></td>
                        <td><?php echo $student->intr_school_name; ?></td>
                        <td><?php echo $student->intr_passing_year; ?></td>
                        <td><?php echo $student->intr_result; ?></td>
                      </tr>
                      <tr>
                        <td><?php echo $student->ug; ?></td>
                        <td><?php echo $student->ug_school_name; ?></td>
                        <td><?php echo $student->ug_passing_year; ?></td>
                        <td><?php echo $student->ug_result; ?></td>
                      </tr>
                      <tr>
                        <td><?php echo $student->pg; ?></td>
                        <td><?php echo $student->pg_school_name; ?></td>
                        <td><?php echo $student->pg_passing_year; ?></td>
                        <td><?php echo $student->pg_result; ?></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="card">
                <div class="card-header">
                  <h4>Shortlist</h4>
                </div>
                <div class="card-body h-100">
                  <table class="table table-striped">
                    <thead>
                      <tr>
                        <th>S.N.</th>
                        <th>Course Name</th>
                        <th>University</th>
                        <th>More</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $i = 1;
                      $slw = array(
                        'stdid' => $student->id,
                        'status' => 0
                      );
                      $sl = $this->mm->getAllData7($slw, 'tbl_shortlist');
                      if ($sl !== False) {
                        foreach ($sl as $slr) {
                          $crsdet = $this->mm->getAllData3('id', $slr->prog_id, 'tbl_ucourses');
                          $unidet = $this->mm->getAllData3('id', $crsdet->u_id, 'tbl_universities');
                      ?>
                          <tr>
                            <td><?php echo $i;
                                $i++; ?></td>
                            <td><?php echo $crsdet->course_name; ?></td>
                            <td><?php echo $unidet->name; ?></td>
                            <td>
                              <b>Level : </b><?php echo $crsdet->level; ?><br>
                              <b>Duration : </b><?php echo $crsdet->duration; ?><br>
                              <b>Spcl : </b><?php echo $crsdet->subject; ?><br>
                            </td>
                          </tr>
                        <?php } ?>
                      <?php } else { ?>
                        <tr>
                          <td colspan="4" style="text-align:center!important">No data found.</td>
                        </tr>
                      <?php } ?>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="card">
                <div class="card-header">
                  <h4>
                    Applied Course
                  </h4>
                </div>
                <div class="card-body" id="CourseTbl">
                  <table class="table table-striped">
                    <thead>
                      <tr>
                        <th>S.N.</th>
                        <th>Course Name</th>
                        <th>University</th>
                        <th>More</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $i = 1;
                      $slw = array(
                        'stdid' => $student->id,
                        'status' => 1
                      );
                      $sl = $this->mm->getAllData7($slw, 'tbl_shortlist');
                      if ($sl !== False) {
                        foreach ($sl as $slr) {
                          $crsdet = $this->mm->getAllData3('id', $slr->prog_id, 'tbl_ucourses');
                          $unidet = $this->mm->getAllData3('id', $crsdet->u_id, 'tbl_universities');
                      ?>
                          <tr>
                            <td><?php echo $i;
                                $i++; ?></td>
                            <td><?php echo $crsdet->course_name; ?></td>
                            <td><?php echo $unidet->name; ?></td>
                            <td>
                              <b>Level : </b><?php echo $crsdet->level; ?><br>
                              <b>Duration : </b><?php echo $crsdet->duration; ?><br>
                              <b>Spcl : </b><?php echo $crsdet->subject; ?><br>
                            </td>
                          </tr>
                        <?php } ?>
                      <?php } else { ?>
                        <tr>
                          <td colspan="4" style="text-align:center!important">No data found.</td>
                        </tr>
                      <?php } ?>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="card">
                <div class="card-header">
                  <h4>
                    Comments
                  </h4>
                </div>
                <div class="card-body" id="CourseTbl">
                  <table class="table table-striped">
                    <thead>
                      <tr>
                        <th>S.N.</th>
                        <th>Date</th>
                        <th>Created By</th>
                        <th>Comment</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $i = 1;
                      $whr = array('std_id' => $student->id);
                      $cmnt = $this->mm->getAllDataBywhereOrder($whr, 'id', 'DESC', 'lead_followups');
                      if ($cmnt !== False) {
                        foreach ($cmnt as $row) {
                          $usr = $this->mm->getAllData3('id', $row->userid, 'users');
                      ?>
                          <tr>
                            <td><?php echo $i;
                                $i++; ?></td>
                            <td><?php echo date("d M, Y - h:i A", strtotime($row->created_on)); ?></td>
                            <td><?php echo $usr->name; ?></td>
                            <td><?php echo $row->comment; ?></td>
                          </tr>
                        <?php } ?>
                      <?php } else { ?>
                        <tr>
                          <td colspan="4" style="text-align:center!important">No data found.</td>
                        </tr>
                      <?php } ?>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="card">
                <div class="card-header">
                  <h4>
                    Reminders
                  </h4>
                </div>
                <div class="card-body" id="CourseTbl">
                  <table class="table table-striped">
                    <thead>
                      <tr>
                        <th>S.N.</th>
                        <th>Creatd On</th>
                        <th>Created By</th>
                        <th>Follow up</th>
                        <th>Comment</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $i = 1;
                      $whr = array('std_id' => $student->id);
                      $cmnt = $this->mm->getAllDataBywhereOrder($whr, 'id', 'DESC', 'tbl_reminder');
                      if ($cmnt !== False) {
                        foreach ($cmnt as $row) {
                          $usr = $this->mm->getAllData3('id', $row->userid, 'users');
                      ?>
                          <tr>
                            <td><?php echo $i;
                                $i++; ?></td>
                            <td><?php echo date("d M, Y - h:i A", strtotime($row->created_on)); ?></td>
                            <td><?php echo $usr->name; ?></td>
                            <td><?php echo date("d M, Y", strtotime($row->followup)); ?></td>
                            <td><?php echo $row->comment; ?></td>
                          </tr>
                        <?php } ?>
                      <?php } else { ?>
                        <tr>
                          <td colspan="5" style="text-align:center!important">No data found.</td>
                        </tr>
                      <?php } ?>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="card">
                <div class="card-header">
                  <h4>
                    Follow Up
                  </h4>
                </div>
                <div class="card-body" id="CourseTbl">
                  <table class="table table-striped">
                    <thead>
                      <tr>
                        <th>S.N.</th>
                        <th>Creatd On</th>
                        <th>Created By</th>
                        <th>Follow up Date</th>
                        <th>Type/Status</th>
                        <th>Comment</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $i = 1;
                      $whr = array('std_id' => $student->id);
                      $cmnt = $this->mm->getAllDataBywhereOrder($whr, 'id', 'DESC', 'tbl_followup');
                      if ($cmnt !== False) {
                        foreach ($cmnt as $row) {
                          $usr = $this->mm->getAllData3('id', $row->userid, 'users');
                      ?>
                          <tr>
                            <td><?php echo $i;
                                $i++; ?></td>
                            <td><?php echo date("d M, Y - h:i A", strtotime($row->created_on)); ?></td>
                            <td><?php echo $usr->name; ?></td>
                            <td><?php echo date("d M, Y", strtotime($row->followup_date)); ?></td>
                            <td>
                              Type : <?php echo $row->type; ?><br>
                              Status : <?php echo $row->f_status; ?>
                            </td>
                            <td><?php echo $row->description; ?></td>
                          </tr>
                        <?php } ?>
                      <?php } else { ?>
                        <tr>
                          <td colspan="6" style="text-align:center!important">No data found.</td>
                        </tr>
                      <?php } ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
            <?php
            $i = 1;
            $whr = array('std_id' => $student->id);
            $cmnt = $this->mm->getAllDataBywhereOrder($whr, 'id', 'DESC', 'tbl_studentdocument');
            if ($cmnt !== False) {
              foreach ($cmnt as $row) {
                $usr = $this->mm->getAllData3('id', $row->userid, 'users');
                $ext = explode('.', $row->imgpath);
                $ext = array_pop($ext);
                if ($ext !== 'pdf') {
            ?>
                  <center><img src="<?php echo $row->imgpath; ?>" width="90%" height="100%"></center>
                <?php } ?>
              <?php } ?>
            <?php } ?>
          </div>
        </div>
      </main>
    </div>
  </div>
</body>

</html>