<?php
$logger = $this->mm->getDataById($this->session->userdata('userid'), 'users');
if ($logger->role == 'franchise') {
  $aaa = array(
    'clr_id' => $this->session->userdata('userid'),
    'std_id' => $this->uri->segment(3)
  );
  $alc = $this->mm->getCount($aaa, 'asigned_leads');
  if ($alc == 0) {
    redirect(base_url($this->uri->segment(1) . '/StudentLeads/new/'));
  }
}

$col1 = 'id';
$val1 = $this->uri->segment(3);
$tbl1 = 'tbl_users';
$student = $this->mm->getAllData3($col1, $val1, $tbl1);

if (isset($_SESSION['emp_page_tab'])) {
  $emp_page_tab = $_SESSION['emp_page_tab'];
} else {
  $emp_page_tab = 'info';
}
?>
<style>
  div.ex3 {
    background-color: lightblue;
    height: 555px;
    overflow: auto;
  }

  div.card {
    background-color: #fff;
    border: 1px solid orange;
  }

  div.signBox {
    border: 1px solid #cc3300 !important;
  }
</style>
<main class="content">
  <div class="container-fluid p-0">
    <?php if ($this->session->flashdata('smsg')) { ?>
      <div class="alert alert-success alert-outline-coloured alert-dismissible" role="alert">
        <div class="alert-icon"><i class="far fa-fw fa-bell"></i></div>
        <div class="alert-message">
          <strong><?php echo $this->session->flashdata('smsg'); ?></strong>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
    <?php } ?>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?php echo base_url($this->uri->segment(1)); ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo base_url($this->uri->segment(1) . '/StudentLeads/new'); ?>">User List</a></li>
        <li class="breadcrumb-item active" aria-current="page">Profile</li>
      </ol>
    </nav>
    <div class="row" id="btnsDiv">
      <div class="col-lg-12 col-xl-12 col-sm-12 order-2 order-lg-1">
        <div class="card">
          <div class="card-header">
            <div style="float:left;color:#a10f05">
              <?php echo $student->name; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-3 col-xl-3 col-sm-12 order-3 order-lg-1">
        <div class="card ex3">
          <?php
          $whr = array('clr_id' => $this->session->userdata('userid'));
          $alexl = $this->mm->getAllData7($whr, 'asigned_leads');
          foreach ($alexl as $alexl) {
            $ud = $this->mm->getDataById($alexl->std_id, 'tbl_users')
          ?>
            <div class="list-group" style="font-weight:bold;color:#fff!important">
              <a href="<?php echo base_url($this->uri->segment(1) . '/user/' . $alexl->std_id); ?>" class="list-group-item" style="background-color:<?php echo $this->uri->segment(3) == $alexl->std_id ? '#ffff66' : ''; ?>;">
                <div class="row no-gutters align-items-center">
                  <div class="col-12">
                    <div class="text-dark"><?php echo ucwords($ud->name); ?></div>
                    <?php
                    if ($this->uri->segment(3) == '') {
                      redirect(base_url($this->uri->segment(1) . '/user/' . $alexl->std_id));
                    }
                    ?>
                  </div>
                </div>
              </a>
            </div>
          <?php } ?>
        </div>
      </div>
      <div class="col-lg-9 col-xl-9 col-sm-12 order-3 order-lg-1">
        <div class="card">
          <div class="card-header">
            <div>
              <a data-toggle="tooltip" onclick="updEmpTab('info')" href="javascript:void()" class="btn <?php echo $emp_page_tab == 'info' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm" title="View Details" id="info"><i class="align-middle" data-feather="user"></i> Info</a>
              <a data-toggle="tooltip" onclick="updEmpTab('docs')" href="javascript:void()" class="btn <?php echo $emp_page_tab == 'docs' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm" title="View Details" id="docs"><i class="align-middle" data-feather="file"></i> Docs</a>
              <a data-toggle="tooltip" onclick="updEmpTab('shortlist')" href="javascript:void()" class="btn <?php echo $emp_page_tab == 'shortlist' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm" title="View Details" id="shortlist"><i class="align-middle" data-feather="list"></i> Shortlist</a>
              <a data-toggle="tooltip" onclick="updEmpTab('courselist')" href="javascript:void()" class="btn <?php echo $emp_page_tab == 'courselist' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm" title="View Details" id="courselist"><i class="align-middle" data-feather="book"></i> Applied Course</a>
              <a data-toggle="tooltip" onclick="updEmpTab('commenttab')" href="javascript:void()" class="hidden-bt btn <?php echo $emp_page_tab == 'commenttab' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm" title="View Details" id="commenttab"><i class="align-middle" data-feather="edit"></i> Comments</a>
              <a data-toggle="tooltip" onclick="updEmpTab('Compose')" href="javascript:void()" class="btn <?php echo $emp_page_tab == 'Compose' ? 'btn-success' : 'btn-outline-nazia'; ?> btn-sm" title="Send email to student" id="Compose"><i class="align-middle" data-feather="mail"></i> Compose</a>
              <a data-toggle="tooltip" onclick="updEmpTab('Sent')" href="javascript:void()" class="btn <?php echo $emp_page_tab == 'Sent' ? 'btn-success' : 'btn-outline-ahmed'; ?> btn-sm" title="View Sent emails" id="Sent"><i class="align-middle" data-feather="mail"></i> Sent</a>
            </div>
          </div>
        </div>
        <div class="card mb-3" style="display:<?php echo $emp_page_tab == 'docs' ? 'block' : 'none'; ?>">
          <div class="card-header">
            <h3 class="card-title mb-1">Document
              <div style="float:right">
                <button onclick="showForm();" data-toggle="tooltip" class="btn btn-outline-success btn-sm updbtn" title="Upload Document"><i class="align-middle" data-feather="upload"></i> Upload Dcument</button>
                <!-- <button onclick="showForm4();" data-toggle="tooltip" class="btn btn-outline-warning btn-sm updphotobtn" title="Update Photo"><i class="align-middle" data-feather="upload"></i> Update Photo</button> -->
                <button style="display: none;" onclick="showTbl();" data-toggle="tooltip" class="btn btn-outline-info btn-sm xBtn" title="Cancel"><i class="align-middle" data-feather="x"></i></button>
              </div>
            </h3>
          </div>
          <div class="card-body text-center">
            <div class="row tblDiv" style="display:block;">
              <div class="col-12 col-lg-12 col-xl-12 col-sm-12 order-2 order-lg-1 mb-0">
                <div class="row">
                  <div class="col-12 col-lg-12 col-xl-12 order-2 order-lg-1">
                    <table class="table">
                      <tbody>
                        <?php if ($student->imgpath != '') { ?>
                          <tr>
                            <td>
                              Photo
                            </td>
                            <td>
                              <a href="<?php echo $student->imgpath; ?>" target="_blank">view</a> | <a href="<?php echo $student->imgpath; ?>" download>download</a>
                            </td>
                            <td></td>
                          </tr>
                        <?php } ?>
                        <?php
                        $whered = array(
                          'std_id' => $student->id
                        );
                        $tbld = 'tbl_studentdocument';
                        $stdDoc = $this->mm->getAllData7($whered, $tbld);
                        foreach ($stdDoc as $row) {
                        ?>
                          <tr>
                            <td>
                              <?php echo $row->doc_name; ?>
                            </td>
                            <td>
                              <input type="text" id="url<?php echo $row->id; ?>" value="<?php echo $row->imgpath; ?>">&nbsp;&nbsp;
                              <a onclick="copyFunc('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-success btn-sm" title="Copy to clipboard">Copy</a>
                            </td>
                            <td>
                              <a href="<?php echo $row->imgpath; ?>" target="_blank">view</a> | <a href="<?php echo $row->imgpath; ?>" download>download</a>
                            </td>
                            <td>
                              <a href="<?php echo base_url('Common/DeleteDocument/' . $row->id . '/' . $this->uri->segment(3) . '/' . $row->imgname . '/' . $this->uri->segment(1)); ?>" data-toggle="tooltip" class="btn btn-outline-success btn-sm plus" title="Upload Document"><i class="align-middle" data-feather="trash-2"></i></a>
                            </td>
                          </tr>
                        <?php } ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
            <div class="row formDiv" style="display:none;">
              <div class="col-12 col-lg-12 col-xl-12 col-sm-12 order-2 order-lg-1 mb-0">
                <div class="card-body csvDiv">
                  <form id="validation-form" action="<?php echo base_url('Common/uploadDocument/' . $student->id . '/' . $this->uri->segment(1)) ?>" method="post" enctype="multipart/form-data">

                    <div class="row">
                      <div class="form-group col-md-6">
                        <label class="form-label sr-only" for="doc_name">doc_name</label>
                        <input type="text" class="form-control mb-2 mr-sm-2" id="doc_name" name="doc_name" placeholder="ENTER Document title">
                      </div>
                      <div class="form-group col-md-6">
                        <label class="form-label sr-only" for="files">Upload Image</label>
                        <input type="file" onChange="validate(this.value)" class="form-control mb-2 mr-sm-2 files" id="files" name="files" required>
                        <span id="imageFileError" style="color:#000;font-weight:700"></span><span id="imageFileError2" style="color:#000;font-weight:700"></span>
                      </div>

                      <div class="form-group col-md-4">
                        <button onclick="wait()" id="sbtBtnDu" name="uploadDoc" type="submit" class="btn btn-primary mb-2"><i class="align-middle" data-feather="upload"></i> Upload</button>
                        <button style="display:none;" id="wtnBtnDu" type="button" class="btn btn-warning mb-2" disabled><i class="align-middle" data-feather="upload"></i> Uploading...</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
            <div class="row formDiv2" style="display:none;">
              <div class="col-12 col-lg-12 col-xl-12 col-sm-12 order-2 order-lg-1 mb-0">
                <div class="card-body csvDiv">
                  <form id="validation-form" action="<?php echo base_url('Common/updatephoto/' . $student->id . '/' . $this->uri->segment(1)) ?>" method="post" enctype="multipart/form-data">

                    <div class="row">

                      <div class="form-group col-md-4">
                        <label class="form-label sr-only" for="files">Upload Image</label>
                        <input type="file" onChange="validate(this.value)" class="form-control mb-2 mr-sm-2 files" id="files" name="files" required>
                        <span id="imageFileError" style="color:#000;font-weight:700"></span><span id="imageFileError2" style="color:#000;font-weight:700"></span>
                      </div>

                      <div class="form-group col-md-4">

                        <button type="submit" class="btn btn-primary mb-2"><i class="align-middle" data-feather="upload"></i> Upload</button>

                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="card" style="display:<?php echo $emp_page_tab == 'info' ? 'block' : 'none'; ?>">
          <div class="card-header">
            <h4>
              Personal Detail
              <button style="float:right;" onclick="editInfo()" type="button" id="infobtn" class="btn btn-sm btn-outline-faraz">Edit</button>
            </h4>
          </div>
          <div class="card-body h-100">
            <table class="table table-striped" id="dtlF">
              <tbody>
                <tr>
                  <th>Name</th>
                  <td><input type="text" id="name" value="<?php echo ucwords($student->name); ?>" class="form-control std-bsk-info" readonly></td>
                  <th>Email</th>
                  <td><input type="email" id="email" value="<?php echo ucwords($student->email); ?>" class="form-control std-bsk-info" readonly></td>
                </tr>
                <tr>
                  <th>Country Code</th>
                  <td><input type="number" id="c_code" value="<?php echo ucwords($student->c_code); ?>" class="form-control std-bsk-info" readonly></td>
                  <th>Mobile</th>
                  <td><input type="text" id="mobile" value="<?php echo ucwords($student->mobile); ?>" class="form-control std-bsk-info" readonly></td>
                </tr>
                <tr>
                  <th>Father</th>
                  <td><input type="text" id="father" value="<?php echo ucwords($student->father); ?>" class="form-control std-bsk-info" readonly></td>
                  <th>Father Mobile</th>
                  <td><input type="number" id="father_mobile" value="<?php echo ucwords($student->father_mobile); ?>" class="form-control std-bsk-info" readonly></td>
                </tr>
                <tr>
                  <th>Mother</th>
                  <td><input type="text" id="mother" value="<?php echo ucwords($student->mother); ?>" class="form-control std-bsk-info" readonly></td>
                  <th>Mother Mobile</th>
                  <td><input type="number" id="mother_mobile" value="<?php echo ucwords($student->mother_mobile); ?>" class="form-control std-bsk-info" readonly></td>
                </tr>
                <tr>
                  <th>State</th>
                  <td>
                    <select id="state" class="form-control select2 std-bsk-info" readonly disabled="">
                      <option value="">Select</option>
                      <?php
                      $state = $this->mm->getAllData('tbl_state');
                      foreach ($state as $row) {
                      ?>
                        <option value="<?php echo $row->statename; ?>" <?php if ($student->state == $row->statename) {
                                                                          echo "Selected";
                                                                        } ?>><?php echo $row->statename; ?></option>
                      <?php } ?>
                    </select>
                  </td>
                  <th>City</th>
                  <td><input type="text" id="city" value="<?php echo ucwords($student->city); ?>" class="form-control std-bsk-info" readonly></td>
                </tr>
                <tr>
                  <th>Intrested Subject/Course</th>
                  <td><input type="text" id="intrested_course" value="<?php echo ucwords($student->intrested_course); ?>" class="form-control std-bsk-info" readonly></td>
                  <th>Intrested University</th>
                  <td><input type="text" id="intrested_university" value="<?php echo ucwords($student->intrested_university); ?>" class="form-control std-bsk-info" readonly></td>
                </tr>
                <tr>
                  <th>Home Address</th>
                  <td><input type="text" id="home_address" value="<?php echo ucwords($student->home_address); ?>" class="form-control std-bsk-info" readonly></td>
                  <th>Home Contact</th>
                  <td><input type="text" id="home_contact_number" value="<?php echo ucwords($student->home_contact_number); ?>" class="form-control std-bsk-info" readonly></td>
                </tr>
                <tr>
                  <th>Gender</th>
                  <td>
                    <select id="gender" class="form-control select2 std-bsk-info" readonly disabled="">
                      <option value="male" <?php if ($student->gender == '') {
                                              echo "Selected";
                                            } ?>>Select</option>
                      <option value="male" <?php if ($student->gender == 'male') {
                                              echo "Selected";
                                            } ?>>Male</option>
                      <option value="female" <?php if ($student->gender == 'female') {
                                                echo "Selected";
                                              } ?>>Female</option>
                      <option value="other" <?php if ($student->gender == 'other') {
                                              echo "Selected";
                                            } ?>>Other</option>
                    </select>
                  </td>
                  <th>D.O.B</th>
                  <td><input type="date" id="dob" value="<?php echo ucwords($student->dob); ?>" class="form-control std-bsk-info" readonly></td>
                </tr>
                <tr>
                  <th>Nationality</th>
                  <td><input type="text" id="nationality" value="<?php echo ucwords($student->nationality); ?>" class="form-control std-bsk-info" readonly></td>
                  <th>Religion</th>
                  <td><input type="text" id="religion" value="<?php echo ucwords($student->religion); ?>" class="form-control std-bsk-info" readonly></td>
                </tr>
                <tr>
                  <th>Passport</th>
                  <td><input type="text" id="passport_number" value="<?php echo ucwords($student->passport_number); ?>" class="form-control std-bsk-info" readonly></td>
                </tr>
                <tr style="display:none;" id="sbmtBtntr">
                  <td colspan="4">
                    <button style="float:right;" onclick="updateStdInfo()" type="button" id="sbmtBtn" class="btn btn-md btn-success">Submit</button>
                    <button style="float:right;display:none;" type="button" id="wbtn" class="btn btn-md btn-warning" disabled="">Wait...</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="card-header">
            <h4>
              Education and Qualifications
              <button style="float:right;" onclick="editEdD()" type="button" id="infobtn" class="btn btn-sm btn-outline-faraz">Edit</button>
            </h4>
          </div>
          <div class="card-body h-100">
            <table class="table table-striped">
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
                  <td><input type="text" id="hs" value="<?php echo $student->hs == '' ? '10th' : $student->hs; ?>" class="form-control std-ed-info" placeholder="10th" readonly></td>
                  <td><input type="text" id="hs_school_name" value="<?php echo $student->hs_school_name; ?>" class="form-control std-ed-info" readonly></td>
                  <td><input type="text" id="hs_passing_year" value="<?php echo $student->hs_passing_year; ?>" class="form-control std-ed-info" readonly></td>
                  <td><input type="text" id="hs_result" value="<?php echo $student->hs_result; ?>" class="form-control std-ed-info" readonly></td>
                </tr>
                <tr>
                  <td><input type="text" id="intr" value="<?php echo $student->intr == '' ? '12th' : $student->intr; ?>" class="form-control std-ed-info" placeholder="12th" readonly></td>
                  <td><input type="text" id="intr_school_name" value="<?php echo $student->intr_school_name; ?>" class="form-control std-ed-info" readonly></td>
                  <td><input type="text" id="intr_passing_year" value="<?php echo $student->intr_passing_year; ?>" class="form-control std-ed-info" readonly></td>
                  <td><input type="text" id="intr_result" value="<?php echo $student->intr_result; ?>" class="form-control std-ed-info" readonly></td>
                </tr>
                <tr>
                  <td><input type="text" id="ug" value="<?php echo $student->ug; ?>" class="form-control std-ed-info" placeholder="UG" readonly></td>
                  <td><input type="text" id="ug_school_name" value="<?php echo $student->ug_school_name; ?>" class="form-control std-ed-info" readonly></td>
                  <td><input type="text" id="ug_passing_year" value="<?php echo $student->ug_passing_year; ?>" class="form-control std-ed-info" readonly></td>
                  <td><input type="text" id="ug_result" value="<?php echo $student->ug_result; ?>" class="form-control std-ed-info" readonly></td>
                </tr>
                <tr>
                  <td><input type="text" id="pg" value="<?php echo $student->pg; ?>" class="form-control std-ed-info" placeholder="PG" readonly></td>
                  <td><input type="text" id="pg_school_name" value="<?php echo $student->pg_school_name; ?>" class="form-control std-ed-info" readonly></td>
                  <td><input type="text" id="pg_passing_year" value="<?php echo $student->pg_passing_year; ?>" class="form-control std-ed-info" readonly></td>
                  <td><input type="text" id="pg_result" value="<?php echo $student->pg_result; ?>" class="form-control std-ed-info" readonly></td>
                </tr>
                <tr style="display:none;" id="sbmtBtntr2">
                  <td colspan="4">
                    <button style="float:right;" onclick="updateStdEdInfo()" type="button" id="infobtn2" class="btn btn-md btn-success">Submit</button>
                    <button style="float:right;display:none;" type="button" id="wbtn2" class="btn btn-md btn-warning" disabled="">Wait...</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="card" style="display:<?php echo $emp_page_tab == 'shortlist' ? 'block' : 'none'; ?>">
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
              </tbody>
            </table>
          </div>
        </div>
        <?php if ($emp_page_tab == 'courselist') { ?>
          <div class="card" style="display:<?php echo $emp_page_tab == 'courselist' ? 'block' : 'none'; ?>">
            <div class="card-header">
              <h4>
                Applied Course
                <div style="float:right">
                  <button onclick="showCourseAddForm();" data-toggle="tooltip" class="btn btn-outline-faraz btn-sm" title=" Add Course" id="add-course-btn"><i class="align-middle" data-feather="plus"></i> Add Course</button>
                  <button onclick="showCourseTbl();" data-toggle="tooltip" class="btn btn-outline-faraz btn-sm hidden-btn" title="View Course" id="view-course-btn"><i class="align-middle" data-feather="eye"></i> View Course</button>
                </div>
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
                </tbody>
              </table>
            </div>
            <div class="card-body hidden-btn" id="CourseForm">
              <form action="<?php echo base_url('Common/addCourseToUser/') ?>" method="post">
                <input type="hidden" name="stdid" value="<?php echo $student->id; ?>">
                <input type="hidden" name="retpath" value="<?php echo $this->uri->uri_string(); ?>">
                <div class="row">
                  <div class="form-group col-md-4 col-sm-12">
                    <label class="form-label" for="website">Website</label>
                    <select class="form-control mb-2 mr-sm-2 select2" name="website" id="website" required="">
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
                  <div class="form-group col-md-4">
                    <label class="form-label" for="university">Select University</label>
                    <select class="form-control select2" data-toggle="select2" id="university" required="">
                      <option value="">Select...</option>
                      <?php
                      $univ = $this->mm->getAllData('tbl_universities');
                      foreach ($univ as $row) {
                      ?>
                        <option value="<?php echo $row->uname; ?>"><?php echo $row->name; ?></option>
                      <?php } ?>
                    </select>
                  </div>
                  <div class="form-group col-md-4">
                    <label class="form-label" for="prog_id">Program</label>
                    <select class="form-control select2" data-toggle="select2" id="prog_id" name="prog_id" required="">
                      <option value="">Select..</option>

                    </select>
                  </div>
                  <div class="form-group col-md-4 mb-2 mr-sm-2">
                    <button type="submit" class="btn btn-primary mb-2">Add</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        <?php } ?>
        <?php if ($emp_page_tab == 'commenttab') { ?>
          <div class="card" style="display:<?php echo $emp_page_tab == 'commenttab' ? 'block' : 'none'; ?>">
            <?php
            $wcmnt = array('std_id' => $this->uri->segment(3));
            $oc = 'userid';
            $ov = 'ASC';
            $gbycmnt = 'userid';
            $allCommenor = $this->mm->getDataByGroupOrder($wcmnt, $oc, $ov, 'lead_followups', $gbycmnt);
            foreach ($allCommenor as $allCommenor) {
              $usrid = $allCommenor->userid;
              $cnsl = $this->mm->getDataById($usrid, 'users');
            ?>
              <div class="card-header">
                <h5 class="card-title mb-0">Comments by <?php echo $cnsl->name; ?></h5>
              </div>
              <div class="card-body">
                <ul class="timeline">
                  <?php
                  $wl = array(
                    'std_id' => $this->uri->segment(3),
                    'userid' => $allCommenor->userid
                  );
                  $tbl = 'lead_followups';
                  $sl = $this->mm->getAllData7($wl, $tbl);
                  foreach ($sl as $row) {
                  ?>
                    <li class="timeline-item">
                      <strong><?php echo date('d M , Y', strtotime($row->followup)); ?></strong>
                      <p><?php echo $row->comment; ?></p>
                    </li>
                  <?php } ?>
                </ul>
              </div>
            <?php } ?>
          </div>
        <?php } ?>
        <?php if ($emp_page_tab == 'Compose') { ?>
          <div class="card" style="display:<?php echo $emp_page_tab == 'Compose' ? 'block' : 'none'; ?>">
            <div class="card-body">
              <form action="<?php echo base_url('Common/sendMail/' . $this->uri->segment(3)); ?>" method="post">
                <input name="retpath" type="hidden" class="form-control" value="<?php echo $this->uri->uri_string(); ?>">
                <input id="greetname" name="greetname" type="hidden" class="form-control" value="<?php echo ucwords($student->name); ?>">
                <input id="pmobile" name="pmobile" type="hidden" class="form-control" value="<?php echo $student->mobile; ?>">
                <input id="pleadtype" name="pleadtype" type="hidden" class="form-control" value="<?php echo $student->lead_type; ?>">
                <div class="row">
                  <div class="form-group col-md-12 col-sm-12">
                    <div class="input-group mb-1">
                      <div class="input-group-append">
                        <span class="input-group-text">To</span>
                      </div>
                      <input id="email" name="email" type="text" class="form-control" value="<?php echo $student->email; ?>" required>
                    </div>
                  </div>
                  <div class="form-group col-md-12 col-sm-12">
                    <div class="input-group mb-1">
                      <input id="cc" name="cc" type="text" class="form-control" placeholder="Enter cc email (comma seprated)">
                    </div>
                  </div>
                  <div class="form-group col-md-12 col-sm-12">
                    <div class="input-group mb-1">
                      <input id="mailsubject" name="mailsubject" type="text" class="form-control" placeholder="Enter Subject" required>
                    </div>
                  </div>
                  <div class="form-group col-md-12 col-sm-12 grtDiv2" id="grtDiv2">
                    <div class="input-group mb-1">
                      <input id="egreeting" name="egreeting" type="text" class="form-control" placeholder="Greeting" value="Dear">
                      <div class="input-group-append">
                        <span class="input-group-text egreetingName1" id="egreetingName1">
                          <?php echo ucwords($student->name); ?>
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="form-group col-md-6 col-sm-12">
                    <label class="form-label" for="website">Website</label>
                    <select class="form-control mb-2 mr-sm-2 select2" name="website" id="website">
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
                  <div class="form-group col-md-6 col-sm-12">
                    <label class="form-label" for="university">Select University</label>
                    <select class="form-control select2" data-toggle="select2" id="university">
                      <option value="">Select...</option>
                      <?php
                      $univ = $this->mm->getAllData('tbl_universities');
                      foreach ($univ as $row) {
                      ?>
                        <option value="<?php echo $row->uname; ?>"><?php echo $row->name; ?></option>
                      <?php } ?>
                    </select>
                  </div>
                  <div class="form-group col-md-12 col-sm-12">
                    <label class="form-label" for="prog_id">Program</label>
                    <select class="form-control select2" data-toggle="select2" id="prog_id" name="prog_id">
                      <option value="">Select..</option>
                      <?php
                      $tmp = $this->mm->getAllData7(array('type' => 'type2', 'status' => '1'), 'tbl_template');
                      foreach ($tmp as $row) {
                      ?>
                        <option value="<?php echo $row->prog_id; ?>"><?php echo $row->name; ?></option>
                      <?php } ?>
                    </select>
                  </div>
                  <div class="form-group col-md-12 col-sm-12">
                    <label class="form-label sr-only" for="p">Paragraph</label>
                    <div id="edttxrp1">
                      <textarea rows="8" class="form-control mb-2 mr-sm-2 p" id="p" name="p" placeholder="Enter Paragraph" required></textarea>
                    </div>
                  </div>

                  <div class="form-group col-md-12 col-sm-12">
                    <label class="form-label sr-only" for="signid">Select Sign</label>
                    <select class="form-control mb-2 mr-sm-2 select2" data-toggle="select2" id="signid" name="signid">
                      <option value="">Select..</option>
                      <?php
                      $sihnid = $this->mm->getAllData('tbl_signature');
                      foreach ($sihnid as $row) {
                      ?>
                        <option value="<?php echo $row->id; ?>" <?php if ($row->is_default == '1') {
                                                                  echo 'Selected';
                                                                } ?>><?php echo $row->title; ?></option>
                      <?php } ?>
                    </select>
                  </div>

                  <div class="form-group col-md-12 col-sm-12" id="signVDiv">
                    <!-- dont remove this div -->
                    <div class="border p-2 mt-1 signBox" id="signdatadiv">
                      <?php
                      $col = 'is_default';
                      $val = '1';
                      $ttbl = 'tbl_signature';
                      $signData = $this->mm->getAllData3($col, $val, $ttbl);
                      ?>
                      <?php echo $signData->signature; ?>
                    </div>
                  </div>
                  <div class="form-group col-md-12 col-sm-12 hidden-btn">
                    <textarea rows="6" class="form-control" name="postsignature" id="postsignature"><?php echo $signData->signature; ?></textarea>
                  </div>

                  <div class="form-group col-md-12 col-sm-12">
                    <label class="form-label sr-only" for="senderemail">Select Sender Email</label>
                    <select class="form-control mb-2 mr-sm-2 select2" data-toggle="select2" id="senderemail" name="senderemail">
                      <option value="">Select Email..</option>
                      <?php
                      $mailTemplate = $this->mm->getAllData('tbl_senderemail');
                      foreach ($mailTemplate as $row) {
                      ?>
                        <option value="<?php echo $row->sender_name; ?>|<?php echo $row->email; ?>|<?php echo $row->smtp_host; ?>|<?php echo $row->smtp_pass; ?>|<?php echo $row->protocol; ?>" <?php if ($row->is_default == '1') {
                                                                                                                                                                                                  echo 'Selected';
                                                                                                                                                                                                } ?>><?php echo $row->email; ?></option>
                      <?php } ?>
                    </select>
                  </div>

                  <div class="form-group col-md-4 col-sm-12">
                    <a href="javascript:void()" data-toggle="modal" data-target="#tblModel">Manage Attachment
                    </a>
                  </div>
                  <div class="form-group col-md-8 col-sm-12" id="pdiv">
                    <span id="showImgPath"></span>
                  </div>
                  <input type="hidden" name="pattachfile" id="pattachfile" value="">

                  <div class="form-group col-md-12" id="PreviewBtn" style="display:block">
                    <button style="float:left;" type="button" class="btn btn-outline-warning" data-toggle="modal" data-target="#sizedModalLg" onclick="CopyData()">
                      <i class="align-middle" data-feather="eye" data-toggle="tooltip" title="Preview"></i>&nbsp;Preview
                    </button>
                  </div>

                  <div class="form-group col-md-12">
                    <button type="submit" class="btn btn-primary mb-2" style="float:right;">
                      <i class="align-middle" data-feather="send"></i> Send
                    </button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        <?php } ?>
        <?php if ($emp_page_tab == 'Sent') { ?>
          <div class="card" style="display:<?php echo $emp_page_tab == 'Sent' ? 'block' : 'none'; ?>">
            <div class="card-body" id="CourseTbl">
              <table class="table table-striped">
                <thead>
                  <th>Date</th>
                  <th>Subject</th>
                  <th>Message</th>
                  <th>Status</th>
                </thead>
                <tbody>
                  <?php
                  $slw = array(
                    'std_id' => $student->id
                  );
                  $sl = $this->mm->getAllData7($slw, 'tbl_mails');
                  foreach ($sl as $slr) {
                  ?>
                    <tr>
                      <td><?php echo date('d/m/Y - H:i A', strtotime($slr->senddate)) ?></td>
                      <td><?php echo $slr->subject; ?></td>
                      <td>
                        <button type="button" class="btn btn-outline-warning btn-sm" data-toggle="modal" title="Click to view" data-target="#courseOverview<?php echo $slr->id; ?>">
                          view
                        </button>
                        <div class="modal fade" id="courseOverview<?php echo $slr->id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                          <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title">Description</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                  <span aria-hidden="true">&times;</span>
                                </button>
                              </div>
                              <div class="modal-body m-3">
                                <p class="mb-0"><?php echo $slr->message; ?></p>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

                              </div>
                            </div>
                          </div>
                        </div>
                      </td>
                      <td><?php if ($slr->seen == 1) { ?><span class="badge badge-success">delivered/seen</span><?php } ?></td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          </div>
        <?php } ?>
      </div>
    </div>
  </div>
</main>
<div class="modal fade" id="tblModel" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Uploaded File</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <!-- <form name="actionForm" action="#" method="post" enctype="multipart/form-data" id="bigForm"/> -->
      <div class="modal-body m-3">
        <table id="datatables-basic" class="table table-striped" style="width:100%">
          <thead>
            <tr>
              <th><input type="checkbox" name="check_all" id="check_all" value="" /></th>
              <th>S.No.</th>
              <th>university</th>
              <th>Title</th>
              <th>File type</th>
              <th>File</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $i = 1;
            $tbl = 'brochures';
            $Brochure = $this->mm->getAllData($tbl);
            foreach ($Brochure as $row) {
              $tbl = 'tbl_universities';
              $uni = $this->mm->getDataById($row->uid, $tbl);
            ?>
              <tr>
                <td><input type="checkbox" name="selected_id[]" id="selected_id" class="checkbox" value="<?php echo $row->imgpath; ?>" /></td>
                <td><?php echo $i;
                    $i++; ?></td>
                <td><?php echo $uni->name; ?></td>
                <td><?php echo $row->title; ?></td>
                <td><?php echo $row->file_type; ?></td>
                <td>
                  <a href="<?php echo $row->imgpath; ?>" target="_blank">view</a> | <a href="<?php echo $row->imgpath; ?>" download>download</a>
                </td>
                <td>
                  <a onclick="return confirm('Are you sure?')" href="<?php echo base_url("Admin/DeleteBrochure/") ?><?php echo $row->id; ?>/<?php echo $row->imgname; ?>/<?php echo $this->uri->segment(3); ?>" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
                  <a href="<?php echo base_url("Admin/Brochure") ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-faraz btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-faraz" data-dismiss="modal" aria-label="Close" id="btn_delete1" value="delete" title="Click to delete"><i class="align-middle" data-feather="check"></i> Confirm</button>
      </div>
      <!-- </form> -->
    </div>
  </div>
</div>
<script>
  function CopyData() {
    var signature = CKEDITOR.instances['p'].getData();
    $(".preview").html(signature);
    var gt = $("#egreeting").val();
    $("#peg").text(gt);
    var pen = $("#egreetingName1").text();
    $("#pen").text(pen);
    var psigndata = $("#signdatadiv").html();
    $("#psignDiv").html(psigndata);
    //$("#greetname").val(psigndata);
  }
</script>
<div class="modal fade" id="sizedModalLg" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Large modal</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body m-3">
        <div style="width:100%;height:100%;background:#efefef;-webkit-font-smoothing:antialiased;-webkit-text-size-adjust:none;color:#3E3E3E;font-family:Helvetica, Arial, sans-serif;line-height:1.65;margin:0;padding:0;">
          <table border="0" cellpadding="0" cellspacing="0" style="width:100%;background:#efefef;-webkit-font-smoothing:antialiased;-webkit-text-size-adjust:none;color:#3E3E3E;font-family:Helvetica, Arial, sans-serif;line-height:1.65;margin:0;padding:0;">
            <tr>
              <td valign="top" style="display:block;clear:both;margin:0 auto;max-width:580px;">
                <table border="0" cellpadding="0" cellspacing="0" style="width:100%;border-collapse:collapse;">
                  <tr>
                    <td valign="top" align="center" class="masthead" style="padding:0px 0px;background:#03618c;color:white;">
                      <!-- <h1 style="font-size:32px;margin:0 auto;max-width:90%;line-height:1.25;">
                            <a href="https://www.educationmalaysia.in/" target="_blank" style="text-decoration:none;color:#ffffff;">Education Malaysia</a>
                            <p style="margin-bottom:0;line-height:12px;font-weight:normal;margin-top:15px;font-size:18px;">faraz</p>

                        </h1> -->
                      <?php
                      $col = 'status';
                      $val = '1';
                      $tbl = 'tbl_emailheader';
                      $headimg = $this->mm->getAllData3($col, $val, $tbl);
                      ?>
                      <img src="<?php echo $headimg->imgpath; ?>" height="100" width="100%">
                    </td>
                  </tr>
                  <tr>
                    <td valign="top" class="content" style="background:white;padding:20px 35px 10px 35px;">
                      <h4 style="font-size:20px;margin-bottom:10px;line-height:1.25;" class="greetingField">
                        <span id="peg"></span> <span id="pen"></span> ,
                      </h4>
                      <div id="preview" class="preview">

                      </div>
                    </td>
                  </tr>
                  <tr>
                    <td valign="top" style="display:block;clear:both;margin:0 auto;max-width:580px;">
                      <table border="0" cellpadding="0" cellspacing="0" style="width:100%;border-collapse:collapse;">
                        <tr>
                          <td valign="top" class="content thanksMsg" style="background:white;padding:10px 35px 20px 35px;">
                            <div style="font-size:14px;font-weight:normal;margin-top:0;margin-bottom:5px;">
                              <div id="psignDiv" class="psignDiv">

                              </div>
                            </div>
                          </td>
                        </tr>
                      </table>
                    </td>
                  </tr>
                </table>
              </td>
            </tr>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<script>
  function copyFunc(id) {
    var copyText = document.getElementById("url" + id);
    copyText.select();
    copyText.setSelectionRange(0, 99999);
    document.execCommand("copy");

    var tooltip = document.getElementById("myTooltip");
    tooltip.innerHTML = "Copied: " + copyText.value;
  }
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

    // Delete button clicked
    $('#btn_delete1').click(function() {
      $("#showImgPath").remove();
      $("#pdiv").html('<span id="showImgPath"></span>');
      // Get userid from checked checkboxes
      var users_arr = [];
      $(".checkbox:checked").each(function() {
        var userid = $(this).val();
        //$('#showImgPath').text(userid);
        $("#showImgPath").append('<a href="' + userid + '" target="_blank"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file align-middle" style="color:orange;" data-toggle="tooltip" title="" data-original-title="file"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><polyline points="13 2 13 9 20 9"></polyline></svg></a>&nbsp;');
        users_arr.push(userid);
      });
      $('#pattachfile').val(users_arr);
    });
  });

  CKEDITOR.replace('p');

  $(document).ready(function() {
    $('#website').change(function() {
      var website = $('#website').val();
      //alert(website);
      if (website != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/fetchUByWeb",
          method: "POST",
          data: {
            website: website
          },
          success: function(data) {
            //alert(data);
            $('#university').html(data);
          }
        });
      }
    });
    $('#university').change(function() {
      var u_id = $('#university').val();
      if (u_id != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/fetchCrsByU",
          method: "POST",
          data: {
            u_id: u_id
          },
          success: function(data) {
            $('#prog_id').html(data);
          }
        });
      }
    });
    $('#prog_id').change(function() {
      var prog_id = $('#prog_id').val();
      if (prog_id != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/fetchTemplate",
          method: "POST",
          data: {
            prog_id: prog_id
          },
          success: function(data) {
            $('#edttxrp1').html(data)
          }
        });
      }
    });

    $('#signid').change(function() {
      var signid = $('#signid').val();
      if (signid != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/fetchSign",
          method: "POST",
          data: {
            signid: signid
          },
          success: function(data) {
            $('#signdatadiv').html(data);
            $('#postsignature').val(data);
          }
        });
      }
    });

  });

  function showCourseAddForm() {
    $('#add-course-btn').hide();
    $('#view-course-btn').show();
    $('#CourseTbl').hide();
    $('#CourseForm').show();
  }

  function showCourseTbl() {
    $('#add-course-btn').show();
    $('#view-course-btn').hide();
    $('#CourseTbl').show();
    $('#CourseForm').hide();
  }

  function wait() {
    $('#sbtBtnDu').hide();
    $('#wtnBtnDu').show();
  }

  function editInfo() {
    $('.std-bsk-info').attr('readonly', false);
    $('.std-bsk-info').attr('disabled', false);
    $('#sbmtBtntr').show();
  }

  function editEdD() {
    $('.std-ed-info').attr('readonly', false);
    $('#sbmtBtntr2').show();
  }

  function updateStdInfo() {
    $('#sbmtBtn').hide();
    $('#wbtn').show();
    var id = '<?php echo $student->id; ?>';
    var name = $('#name').val();
    var email = $('#email').val();
    var c_code = $('#c_code').val();
    var mobile = $('#mobile').val();
    var intrested_course = $('#intrested_course').val();
    var intrested_university = $('#intrested_university').val();
    var nationality = $('#nationality').val();
    var passport_number = $('#passport_number').val();
    var home_address = $('#home_address').val();
    var home_contact_number = $('#home_contact_number').val();
    var gender = $('#gender').val();
    var dob = $('#dob').val();
    var religion = $('#religion').val();

    var father = $('#father').val();
    var father_mobile = $('#father_mobile').val();
    var mother = $('#mother').val();
    var mother_mobile = $('#mother_mobile').val();
    var state = $('#state').val();
    var city = $('#city').val();
    $.ajax({
      url: "<?php echo base_url(); ?>Common/updateStdInfo",
      method: "POST",
      data: {
        id: id,
        name: name,
        email: email,
        c_code: c_code,
        mobile: mobile,
        intrested_course: intrested_course,
        intrested_university: intrested_university,
        nationality: nationality,
        passport_number: passport_number,
        home_address: home_address,
        home_contact_number: home_contact_number,
        gender: gender,
        dob: dob,
        religion: religion,
        father: father,
        father_mobile: father_mobile,
        mother: mother,
        mother_mobile: mother_mobile,
        state: state,
        city: city
      },
      success: function(data) {
        location.reload(true);
      }
    });
  }

  function updateStdEdInfo() {
    $('#infobtn2').hide();
    $('#wbtn2').show();
    var id = '<?php echo $student->id; ?>';
    var hs = $('#hs').val();
    var hs_school_name = $('#hs_school_name').val();
    var hs_passing_year = $('#hs_passing_year').val();
    var hs_result = $('#hs_result').val();
    var intr = $('#intr').val();
    var intr_school_name = $('#intr_school_name').val();
    var intr_passing_year = $('#intr_passing_year').val();
    var intr_result = $('#intr_result').val();
    var ug = $('#ug').val();
    var ug_school_name = $('#ug_school_name').val();
    var ug_passing_year = $('#ug_passing_year').val();
    var ug_result = $('#ug_result').val();
    var pg = $('#pg').val();
    var pg_school_name = $('#pg_school_name').val();
    var pg_passing_year = $('#pg_passing_year').val();
    var pg_result = $('#pg_result').val();

    $.ajax({
      url: "<?php echo base_url(); ?>Common/updateStdEdInfo",
      method: "POST",
      data: {
        id: id,
        hs: hs,
        hs_school_name: hs_school_name,
        hs_passing_year: hs_passing_year,
        hs_result: hs_result,
        intr: intr,
        intr_school_name: intr_school_name,
        intr_passing_year: intr_passing_year,
        intr_result: intr_result,
        ug: ug,
        ug_school_name: ug_school_name,
        ug_passing_year: ug_passing_year,
        ug_result: ug_result,
        pg: pg,
        pg_school_name: pg_school_name,
        pg_passing_year: pg_passing_year,
        pg_result: pg_result,
      },
      success: function(data) {
        location.reload(true);
      }
    });
  }

  function deleteAjax(id, tbl) {
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/deleteAjax",
        method: "POST",
        data: {
          id: id,
          tbl: tbl
        },
        success: function(data) {
          $('#row' + id).fadeOut(500);
        }
      });
    }
  }

  function updEmpTab(val) {
    //alert(val);
    if (val != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/updUserTab",
        method: "POST",
        data: {
          val: val
        },
        success: function(data) {
          location.reload(true);
        }
      });
    }
  }

  function updateField(id, col) {
    //alert(id+','+col);
    var tbl = 'tbl_emptodolist';
    var val = $('#' + col + 'f' + id).val();
    //alert(id+','+col+','+val);
    if (val != '') {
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

  function showtitleformtd(id) {
    $('#titletd' + id).hide();
    $('#titleformtd' + id).show();
  }

  function showtitletd(id) {
    $('#titletd' + id).show();
    $('#titleformtd' + id).hide();
  }

  function showtaskformtd(id) {
    $('#tasktd' + id).hide();
    $('#taskformtd' + id).show();
  }

  function showtasktd(id) {
    $('#tasktd' + id).show();
    $('#taskformtd' + id).hide();
  }

  function showtaskdateformtd(id) {
    $('#task_datetd' + id).hide();
    $('#task_dateformtd' + id).show();
  }

  function showtaskdatetd(id) {
    $('#task_datetd' + id).show();
    $('#task_dateformtd' + id).hide();
  }

  function addTask() {
    var empid = '<?php echo $student->loginid; ?>';
    var title = $('#title').val();
    var task = $('#task').val();
    var task_date = $('#task_date').val();
    //alert(task_date);
    if (task != '' && task_date != '') {
      if (task != '') {
        $('#taskerr').hide();
      }
      if (task_date != '') {
        $('#taskdateerr').hide();
      }
      if (title != '') {
        $('#titleerr').hide();
      }
      $.ajax({
        url: "<?php echo base_url(); ?>Common/addEmpTask",
        method: "POST",
        data: {
          task: task,
          empid: empid,
          task_date: task_date,
          title: title
        },
        success: function(data) {
          location.reload(true);
        }
      });
    } else {
      if (task == '') {
        $('#taskerr').show();
      } else {
        $('#taskerr').hide();
      }
      if (task_date == '') {
        $('#taskdateerr').show();
      } else {
        $('#taskdateerr').hide();
      }
      if (title == '') {
        $('#titleerr').show();
      } else {
        $('#titleerr').hide();
      }

    }
  }

  function taskComplete(id) {
    //alert(id);
    var tbl = 'tbl_todolist';
    //var deleteConfirm = confirm("Are you sure?");
    //if (deleteConfirm == true) {
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/taskComplete",
        method: "POST",
        data: {
          id: id,
          tbl: tbl
        },
        success: function(data) {
          location.reload(true);
        }
      });
    }
    //}
  }

  function showEditForm() {
    $('#dtlF').toggle();
    $('#edtF').toggle();
  }

  function showForm() {
    $('.tblDiv').hide();
    $('.updbtn').hide();
    $('.formDiv').show();
    $('.formDiv2').hide();
    $('.xBtn').show();
    $('.updphotobtn').show();
  }

  function showForm4() {
    $('.tblDiv').show();
    $('.formDiv').hide();
    $('.updbtn').show();
    $('.updphotobtn').hide();
  }

  function showTbl() {
    $('.tblDiv').show();
    $('.formDiv').hide();
    $('.formDiv2').hide();
    $('.xBtn').hide();
    $('.updbtn').show();
    $('.updphotobtn').show();
  }

  function showMoveToDiv() {
    $('#moveBtnDiv').toggle();
  }
</script>