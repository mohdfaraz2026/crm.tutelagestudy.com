<?php error_reporting(0); ?>
<?php
$id = $this->session->userdata('userid');
$project = $this->mm->getUserDetails($id);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="content-type" content="text/html;charset=UTF-8" />
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <title>Tutelage CRM - Admin Dashboard</title>
  <link rel="icon" href="img/icon/xm.png" type="image/x-icon">
  <link href="<?php echo base_url("assets/admin/") ?>css/app.css" rel="stylesheet">
  <link href="<?php echo base_url("assets/admin/") ?>css/faraz.css" rel="stylesheet">
  <script src="<?php echo base_url("assets/admin/js/"); ?>jquery.min.js"></script>
  <script src="<?php echo base_url('assets/') ?>ckeditor/ckeditor.js"></script>
  <script src="<?php echo base_url("assets/admin/"); ?>jquery-3.0.0.js"></script>
  <style>
    @media(min-width:768px) {
      .hidden-lg {
        display: none;
      }
    }

    div.card {
      border: 1px solid #f0f000;
    }

    a.pt {
      font-weight: bold;
      text-shadow: 1px 1px 2px #333;
    }

    a.pt:hover {
      font-size: 20px;
      text-shadow: 0px 1px 1px 1px #333;
    }

    a.sidebar-link:hover {
      font-size: 16px;
      text-shadow: 1px 1px;
    }

    .fleft {
      float: left;
    }

    .fright {
      float: right;
    }

    hr.row-sep {
      border: 1px solid #3d5afe;
    }

    .app-note-space {
      margin-top: -10px;
    }

    .vertical-sep {
      border-left: 1px solid black;
      /* height: 200px; */
      /* position:absolute;
			left: 50%; */
    }

    .tb-row {
      padding-top: 7px;
    }

    .button-row {
      border: 1px solid #decfcf;
      padding: 6px;
      background-color: #eaf9e3;
    }

    .row-box {
      border: 1px solid #777;
    }

    .check-all-chkbox {
      width: 18px;
      height: 18px;
      vertical-align: middle;
    }

    .check-chkbox {
      width: 18px;
      height: 18px;
      vertical-align: middle;
    }

    .hide-this {
      display: none;
    }

    .set-btn {
      margin-top: 32px;
    }
  </style>
</head>

<body>
  <div class="wrapper">
    <nav class="sidebar sidebar-sticky">
      <div class="sidebar-content js-simplebar">
        <a style="font-family:Comic Sans MS;" class="sidebar-brand pt" href="<?php echo base_url('Admin/Profile'); ?>">
          <!-- <img src="img/icon/avatar.jpg" style="height:60px;width:50px"> -->
          <span class="align-middle" style="color:#ff9705">Tutelage CRM</span>
        </a>
        <ul class="sidebar-nav">
          <li class="sidebar-item active">
            <a href="<?php echo base_url('Admin'); ?>" class="font-weight-bold sidebar-link"><i style="color:#055e0b" class="align-middle" data-feather="home"></i> <span class="align-middle">Dashboard</span>
            </a>
          </li>
          <li class="sidebar-item active">
            <a href="<?php echo base_url('admin/leads-details'); ?>" style="color:<?php echo $this->uri->segment(1) == 'admin/leads-details' ? '#e62e00' : ''; ?>" class="font-weight-bold sidebar-link"><i style="color:#480dde" class="align-middle" data-feather="user"></i> <span class="align-middle">Lead Dashboard</span>
            </a>
          </li>
          <li class="sidebar-item active">
            <a href="#student" data-toggle="collapse" class="font-weight-bold sidebar-link collapsed">
              <i style="color:orange" class="align-middle" data-feather="user"></i> <span class="align-middle">Leads</span>
            </a>
            <ul id="student" class="sidebar-dropdown list-unstyled collapse ">
              <li class="sidebar-item <?php echo $this->uri->segment(3) == 'departments' ? 'active' : ''; ?>">
                <a class="sidebar-link" href="<?php echo base_url('admin/lead/departments'); ?>" style="color:<?php echo $this->uri->segment(3) == 'departments' ? '#e62e00' : ''; ?>">Leads</a>
              </li>

              <li class="sidebar-item <?php echo $this->uri->segment(2) == 'bulk-lead-management' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('admin/bulk-lead-management'); ?>" style="color:<?php echo $this->uri->segment(2) == 'bulk-lead-management' ? '#e62e00' : ''; ?>">Bulk Lead Management</a></li>

              <li class="sidebar-item <?php echo $this->uri->segment(2) == 'update-leads' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('admin/update-leads'); ?>" style="color:<?php echo $this->uri->segment(2) == 'update-leads' ? '#e62e00' : ''; ?>">Update Leads</a></li>

              <li class="sidebar-item <?php echo $this->uri->segment(2) == 'add_leads' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Admin/add_leads'); ?>" style="color:<?php echo $this->uri->segment(2) == 'add_leads' ? '#e62e00' : ''; ?>">Add Leads</a></li>

              <li class="sidebar-item <?php echo $this->uri->segment(2) == 'Trash' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Admin/Trash'); ?>" style="color:<?php echo $this->uri->segment(2) == 'Trash' ? '#e62e00' : ''; ?>">Trash</a></li>

              <?php if ($this->session->userdata('role') == 'admin') { ?>
                <li class="sidebar-item <?php echo $this->uri->segment(2) == 'StudentLeads' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Admin/StudentLeads/new'); ?>" style="color:<?php echo $this->uri->segment(2) == 'StudentLeads' ? '#e62e00' : ''; ?>">leads (Old Version)</a></li>
              <?php } ?>
            </ul>
          </li>

          <li class="sidebar-item active">
            <a target="_blank" href="<?php echo base_url('Admin/TrackComment'); ?>" style="color:<?php echo $this->uri->segment(2) == 'TrackComment' ? '#e62e00' : ''; ?>" class="font-weight-bold sidebar-link"><i style="color:#dead0d" class="align-middle" data-feather="file"></i>
              <span class="align-middle">Track Follow Up</span>
            </a>
          </li>
          <?php if ($this->session->userdata('role') == 'admin') { ?>

            <li class="sidebar-item active hide-this">
              <a href="#leads" data-toggle="collapse" class="font-weight-bold sidebar-link collapsed">
                <i style="color:orange" class="align-middle" data-feather="user"></i> <span class="align-middle">Leads</span>
              </a>
              <ul id="leads" class="sidebar-dropdown list-unstyled collapse ">
                <!-- <li class="sidebar-item <?php echo $this->uri->segment(3) == 'departments' ? 'active' : ''; ?>">
                  <a class="sidebar-link" href="<?php echo base_url('admin/lead/departments'); ?>" style="color:<?php echo $this->uri->segment(3) == 'departments' ? '#e62e00' : ''; ?>">Leads</a>
                </li> -->
                <?php
                $rows = $this->mm->getByWO(['status' => 1], 'position', 'ASC', 'lead_departments');
                foreach ($rows as $row) {
                ?>
                  <li class="sidebar-item <?php echo $this->uri->segment(3) == $row->id ? 'active' : ''; ?>">
                    <a class="sidebar-link" href="<?php echo base_url('ad/leads/' . $row->id); ?>" style="color:<?php echo $this->uri->segment(3) == $row->id ? '#e62e00' : ''; ?>"><?php echo $row->name; ?></a>
                  </li>
                <?php } ?>
              </ul>
            </li>
          <?php } ?>
          <?php if ($this->session->userdata('role') == 'admin') { ?>
            <li class="sidebar-item active">
              <a href="#leadstatus" data-toggle="collapse" class="font-weight-bold sidebar-link collapsed">
                <i style="color:#320052" class="align-middle" data-feather="menu"></i> <span class="align-middle">Lead Status</span>
              </a>
              <ul id="leadstatus" class="sidebar-dropdown list-unstyled collapse ">
                <li class="sidebar-item <?php echo $this->uri->segment(2) == 'Departments' ? 'active' : ''; ?>">
                  <a class="sidebar-link" href="<?php echo base_url('Admin/Departments'); ?>" style="color:<?php echo $this->uri->segment(2) == 'Departments' ? '#e62e00' : ''; ?>">Departments</a>
                </li>

                <li class="sidebar-item <?php echo $this->uri->segment(3) == 'lead-types' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('admin/status/lead-types'); ?>" style="color:<?php echo $this->uri->segment(3) == 'lead-types' ? '#e62e00' : ''; ?>">Lead Types</a></li>

                <!-- <li class="sidebar-item <?php echo $this->uri->segment(2) == 'leadtype' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Admin/leadtype'); ?>" style="color:<?php echo $this->uri->segment(2) == 'leadtype' ? '#e62e00' : ''; ?>">Leadtype</a></li> -->

                <li class="sidebar-item <?php echo $this->uri->segment(2) == 'leadstatus' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Admin/leadstatus'); ?>" style="color:<?php echo $this->uri->segment(2) == 'leadstatus' ? '#e62e00' : ''; ?>">Status</a></li>

                <li class="sidebar-item <?php echo $this->uri->segment(2) == 'leadsubstatus' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Admin/leadsubstatus'); ?>" style="color:<?php echo $this->uri->segment(2) == 'leadsubstatus' ? '#e62e00' : ''; ?>">Sub Status</a></li>

                <li class="sidebar-item <?php echo $this->uri->segment(2) == 'lead_followup_status' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Admin/lead_followup_status'); ?>" style="color:<?php echo $this->uri->segment(2) == 'lead_followup_status' ? '#e62e00' : ''; ?>">Lead Followup Status</a></li>
              </ul>
            </li>
            <li class="sidebar-item active">
              <a href="<?php echo base_url('Admin/applications'); ?>" class="font-weight-bold sidebar-link"><i style="color:#055e0b" class="align-middle" data-feather="home"></i> <span class="align-middle">Applications</span>
              </a>
            </li>
            <li class="sidebar-item active">
              <a href="<?php echo base_url('Admin/LandingPage'); ?>" class="font-weight-bold sidebar-link" style="color:<?php echo $this->uri->segment(2) == 'LandingPage' ? '#e62e00' : ''; ?>"><i style="color:#4287f5" class="align-middle" data-feather="info"></i> <span class="align-middle">Landing Page</span>
              </a>
            </li>
          <?php } ?>
          <li class="sidebar-item active">
            <a href="#Emailtemplate" data-toggle="collapse" class="font-weight-bold sidebar-link collapsed">
              <i style="color:#e33a0b" class="align-middle" data-feather="mail"></i> <span class="align-middle">Template</span>
            </a>
            <ul id="Emailtemplate" class="sidebar-dropdown list-unstyled collapse ">
              <li class="sidebar-item <?php echo $this->uri->segment(2) == 'EmailHeader' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Admin/EmailHeader/'); ?>" style="color:<?php echo $this->uri->segment(2) == 'EmailHeader' ? '#e62e00' : ''; ?>">Headers</a></li>
              <li class="sidebar-item <?php echo $this->uri->segment(2) == 'EmailTemplate' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Admin/EmailTemplate/'); ?>" style="color:<?php echo $this->uri->segment(2) == 'EmailTemplate' ? '#e62e00' : ''; ?>">Templates</a></li>
              <li class="sidebar-item <?php echo $this->uri->segment(2) == 'EmailSignature' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Admin/EmailSignature/'); ?>" style="color:<?php echo $this->uri->segment(2) == 'EmailSignature' ? '#e62e00' : ''; ?>">Signature</a></li>
              <li class="sidebar-item <?php echo $this->uri->segment(2) == 'SenderEmail' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Admin/SenderEmail/'); ?>" style="color:<?php echo $this->uri->segment(2) == 'SenderEmail' ? '#e62e00' : ''; ?>">Sender Email</a></li>
            </ul>
          </li>
          <?php if ($this->session->userdata('role') == 'admin') { ?>
            <li class="sidebar-item active">
              <a href="<?php echo base_url('Admin/Branches'); ?>" class="font-weight-bold sidebar-link" style="color:<?php echo $this->uri->segment(2) == 'Branches' ? '#e62e00' : ''; ?>"><i style="color:#f07fa6" class="align-middle mr-2 fas fa-fw fa-tasks"></i> <span class="align-middle">Branches</span>
              </a>
            </li>
            <li class="sidebar-item active">
              <a href="#counsellor" data-toggle="collapse" class="font-weight-bold sidebar-link collapsed">
                <i style="color:#1500ff" class="align-middle" data-feather="users"></i> <span class="align-middle">Team</span>
              </a>
              <ul id="counsellor" class="sidebar-dropdown list-unstyled collapse ">
                <li class="sidebar-item <?php echo $this->uri->segment(2) == 'Counsellor' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Admin/Counsellor/'); ?>" style="color:<?php echo $this->uri->segment(2) == 'Counsellor' ? '#e62e00' : ''; ?>">Employee</a></li>
                <li class="sidebar-item <?php echo $this->uri->segment(2) == 'franchise' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Admin/franchise/'); ?>" style="color:<?php echo $this->uri->segment(2) == 'franchise' ? '#e62e00' : ''; ?>">Franchise</a></li>
                <li class="sidebar-item <?php echo $this->uri->segment(2) == 'counsellorProfile' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Admin/counsellorProfile/'); ?>" style="color:<?php echo $this->uri->segment(2) == 'counsellorProfile' ? '#e62e00' : ''; ?>">Profile</a></li>

              </ul>
            </li>
            <li class="sidebar-item active">
              <a href="<?php echo base_url('Admin/AsignTask'); ?>" class="font-weight-bold sidebar-link" style="color:<?php echo $this->uri->segment(2) == 'AsignTask' ? '#e62e00' : ''; ?>"><i style="color:#ff05a8" class="align-middle" data-feather="file"></i> <span class="align-middle">Asign Task</span>
              </a>
            </li>
            <li class="sidebar-item active">
              <a href="<?php echo base_url('Admin/Task'); ?>" class="font-weight-bold sidebar-link" style="color:<?php echo $this->uri->segment(2) == 'Task' ? '#e62e00' : ''; ?>"><i style="color:#ff05a8" class="align-middle" data-feather="file"></i> <span class="align-middle">Task</span>
              </a>
            </li>
            <li class="sidebar-item active">
              <a href="<?php echo base_url('Admin/Brochure'); ?>" class="font-weight-bold sidebar-link" style="color:<?php echo $this->uri->segment(2) == 'Brochure' ? '#e62e00' : ''; ?>"><i style="color:#ff05a8" class="align-middle" data-feather="file"></i> <span class="align-middle">Brochure</span>
              </a>
            </li>
            <li class="sidebar-item active">
              <a href="<?php echo base_url('Admin/program_fees'); ?>" class="font-weight-bold sidebar-link" style="color:<?php echo $this->uri->segment(2) == 'program_fees' ? '#e62e00' : ''; ?>"><i style="color:#ff05a8" class="align-middle" data-feather="file"></i> <span class="align-middle">Program Fees</span>
              </a>
            </li>
            <li class="sidebar-item active">
              <a href="#Universitiestab" data-toggle="collapse" class="font-weight-bold sidebar-link collapsed">
                <i style="color:orange" class="align-middle" data-feather="home"></i> <span class="align-middle">Universities</span>
              </a>
              <ul id="Universitiestab" class="sidebar-dropdown list-unstyled collapse ">
                <li class="sidebar-item <?php echo $this->uri->segment(2) == 'Universities' ? 'active' : ''; ?>">
                  <a class="sidebar-link" href="<?php echo base_url('Admin/Universities'); ?>" style="color:<?php echo $this->uri->segment(2) == 'Universities' ? '#e62e00' : ''; ?>">Universities</a>
                </li>
                <li class="sidebar-item <?php echo $this->uri->segment(3) == 'cost' ? 'active' : ''; ?>">
                  <a class="sidebar-link" href="<?php echo base_url('Admin/University/cost'); ?>" style="color:<?php echo $this->uri->segment(3) == 'cost' ? '#e62e00' : ''; ?>">Cost</a>
                </li>
                <li class="sidebar-item <?php echo $this->uri->segment(3) == 'academics' ? 'active' : ''; ?>">
                  <a class="sidebar-link" href="<?php echo base_url('Admin/University/academics'); ?>" style="color:<?php echo $this->uri->segment(3) == 'academics' ? '#e62e00' : ''; ?>">Academics</a>
                </li>
                <li class="sidebar-item <?php echo $this->uri->segment(3) == 'global_ranking' ? 'active' : ''; ?>">
                  <a class="sidebar-link" href="<?php echo base_url('Admin/University/global_ranking'); ?>" style="color:<?php echo $this->uri->segment(3) == 'global_ranking' ? '#e62e00' : ''; ?>">Global Ranking</a>
                </li>
                <li class="sidebar-item <?php echo $this->uri->segment(3) == 'regional_ranking' ? 'active' : ''; ?>">
                  <a class="sidebar-link" href="<?php echo base_url('Admin/University/regional_ranking'); ?>" style="color:<?php echo $this->uri->segment(3) == 'regional_ranking' ? '#e62e00' : ''; ?>">Regional Ranking</a>
                </li>
                <li class="sidebar-item <?php echo $this->uri->segment(3) == 'subject_ranking' ? 'active' : ''; ?>">
                  <a class="sidebar-link" href="<?php echo base_url('Admin/University/subject_ranking'); ?>" style="color:<?php echo $this->uri->segment(3) == 'subject_ranking' ? '#e62e00' : ''; ?>">Subject Ranking</a>
                </li>
                <li class="sidebar-item <?php echo $this->uri->segment(3) == 'test_scores' ? 'active' : ''; ?>">
                  <a class="sidebar-link" href="<?php echo base_url('Admin/University/test_scores'); ?>" style="color:<?php echo $this->uri->segment(3) == 'test_scores' ? '#e62e00' : ''; ?>">Test Scores</a>
                </li>
                <li class="sidebar-item <?php echo $this->uri->segment(3) == 'numbers' ? 'active' : ''; ?>">
                  <a class="sidebar-link" href="<?php echo base_url('Admin/University/numbers'); ?>" style="color:<?php echo $this->uri->segment(3) == 'numbers' ? '#e62e00' : ''; ?>">Numbers</a>
                </li>
              </ul>
            </li>
            <li class="sidebar-item active">
              <a href="<?php echo base_url('to-do-list'); ?>" class="font-weight-bold sidebar-link" style="color:<?php echo $this->uri->segment(1) == 'to-do-list' ? '#e62e00' : ''; ?>"><i style="color:#f07fa6" class="align-middle mr-2 fas fa-fw fa-tasks"></i> <span class="align-middle">To do list</span>
              </a>
            </li>

            <li class="sidebar-item active">
              <a target="_blank" href="<?php echo base_url('Fullcalendar'); ?>" class="font-weight-bold sidebar-link" style="color:<?php echo $this->uri->segment(1) == 'to-do-list' ? '#e62e00' : ''; ?>"><i style="color:#48a80c" class="align-middle" data-feather="calendar"></i> <span class="align-middle">Events</span>
              </a>
            </li>
            <li class="sidebar-item active">
              <a href="<?php echo base_url('Admin/Announcements'); ?>" class="font-weight-bold sidebar-link" style="color:<?php echo $this->uri->segment(2) == 'Announcements' ? '#e62e00' : ''; ?>"><i style="color:#754373" class="align-middle" data-feather="volume-2"></i> <span class="align-middle">Announc..</span>
              </a>
            </li>
            <!-- <li class="sidebar-item active">
              <a target="_blank" href="<?php echo base_url('Admin/chats'); ?>" class="font-weight-bold sidebar-link" style="color:<?php echo $this->uri->segment(2) == 'chats' ? '#e62e00' : ''; ?>"><i style="color:#48a80c" class="align-middle" data-feather="message-circle"></i> <span class="align-middle">Chats</span>
              </a>
            </li> -->
            <li class="sidebar-item active">
              <a href="<?php echo base_url('Admin/LeaveRequest'); ?>" class="font-weight-bold sidebar-link" style="color:<?php echo $this->uri->segment(2) == 'LeaveRequest' ? '#e62e00' : ''; ?>"><i style="color:#48a80c" class="align-middle" data-feather="message-circle"></i> <span class="align-middle">Leave Request</span>
              </a>
            </li>
          <?php } ?>
        </ul>
      </div>
    </nav>
    <div class="main">
      <nav class="navbar navbar-expand navbar-light bg-white sticky-top">
        <a class="sidebar-toggle d-flex mr-3">
          <i class="align-self-center" data-feather="menu"></i>
        </a>
        <div class="navbar-collapse collapse">
          <ul class="navbar-nav ml-auto">
            <?php
            $flagCount = $this->mm->getCount(array('flag_rcv' => 1, 'lead_type !=' => 'trash'), 'leads');
            ?>
            <li class="nav-item dropdown">
              <a class="nav-icon dropdown-toggle ml-2" href="javascript:void()" onclick="viewFlag()">
                <div class="position-relative" data-toggle="tooltip" title="Flags">
                  <i style="color:orange" class="align-middle" data-feather="flag"></i>
                  <span class="indicator" style="background-color:green"><?php echo $flagCount; ?></span>
                </div>
              </a>
            </li>
            <?php
            $today = date("Y-m-d");
            $al = $this->mm->getCount(['followup_date' => $today], 'leads');
            ?>
            <li class="nav-item dropdown">
              <a class="nav-icon dropdown-toggle ml-2" href="javascript:void()" onclick="viewTodayFup()">
                <div class="position-relative" data-toggle="tooltip" title="Today's follow up">
                  <i style="color:orange" class="align-middle" data-feather="activity"></i>
                  <span class="indicator" style="background-color:red"><?php echo $al; ?></span>
                </div>
              </a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-icon dropdown-toggle ml-2 d-inline-block d-sm-none" href="#" data-toggle="dropdown">
                <div class="position-relative">
                  <i class="align-middle mt-n1" data-feather="settings"></i>
                </div>
              </a>
              <a class="nav-link nav-link-user dropdown-toggle d-none d-sm-inline-block" href="#" data-toggle="dropdown">
                <img src="<?php echo base_url('assets/admin/') ?>img/icon/avatar.jpg" class="avatar img-fluid rounded mr-1" alt="Kathy Davis" /> <span class="text-dark"><?php echo $project->name; ?></span>
              </a>
              <div class="dropdown-menu dropdown-menu-right">
                <a class="dropdown-item" href="<?php echo base_url('Admin/Profile'); ?>"><i class="align-middle" data-feather="user"></i> Profile</a>
                <a class="dropdown-item" href="<?php echo base_url('Admin/ChangePassword'); ?>"><i class="align-middle" data-feather="lock"></i> Security</a>
                <a class="dropdown-item" href="<?php echo base_url('AdminLogin/logout'); ?>"><i class="align-middle" data-feather="log-out"></i> Logout</a>
              </div>
            </li>
          </ul>
        </div>
      </nav>
      <script>
        function viewTodayFup() {
          var cntrlr = '<?php echo $this->uri->segment(1); ?>';
          $.ajax({
            url: "<?php echo base_url(); ?>Common/viewTodayFup",
            method: "POST",
            data: {
              cntrlr: cntrlr
            },
            success: function(data) {
              window.open('<?php echo base_url(); ?>' + '/ad/leads/2', '_SELF');
            }
          });
        }

        function viewFlag() {
          var cntrlr = '<?php echo $this->uri->segment(1); ?>';
          var flag_field = 'flag_rcv';
          $.ajax({
            url: "<?php echo base_url(); ?>Common/viewFlag",
            method: "POST",
            data: {
              cntrlr: cntrlr,
              flag_field: flag_field
            },
            success: function(data) {
              window.open("<?php echo base_url(); ?>" + "/ad/leads/2", "_SELF");
            }
          });
        }
      </script>