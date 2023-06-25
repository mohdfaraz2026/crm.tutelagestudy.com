<?php
error_reporting(0);
$consdet = $this->mm->getAllData3('id', $this->session->userdata('userid'), 'users');
$leadcount = $this->mm->getCount(['clr_id' => $consdet->id], 'asigned_leads');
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
  <title>Tutelage CRM - Counsellor Dashboard</title>
  <link rel="icon" href="img/icon/xm.png" type="image/x-icon">
  <link href="<?php echo base_url("assets/admin/") ?>css/app.css" rel="stylesheet">
  <link href="<?php echo base_url("assets/admin/") ?>css/faraz.css" rel="stylesheet">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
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
    }

    a.pt:hover {
      font-size: 20px;
      text-shadow: 1px 1px;
    }

    a.sidebar-link:hover {
      font-size: 16px;
      text-shadow: 1px 1px;
    }

    .hide-this {
      display: none;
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
  </style>
</head>

<body onload="showButton()">
  <div class="wrapper">
    <nav class="sidebar sidebar-sticky">
      <div class="sidebar-content js-simplebar">
        <a style="font-family:Comic Sans MS;" class="sidebar-brand pt" href="<?php echo base_url('Counsellor/Profile'); ?>">
          <!-- <img src="img/icon/avatar.jpg" style="height:60px;width:50px"> -->
          <span class="align-middle" style="color:#ff9705">Tutelage CRM</span>
        </a>
        <ul class="sidebar-nav">
          <li class="sidebar-item active">
            <a href="<?php echo base_url('Counsellor'); ?>" class="font-weight-bold sidebar-link">
              <i style="color:#055e0b" class="align-middle" data-feather="home"></i> <span class="align-middle">Dashboard</span>
            </a>
          </li>
          <li class="sidebar-item active">
            <a href="<?php echo base_url('Counsellor/profile'); ?>" style="color:<?php echo $this->uri->segment(1) == 'Counsellor/profile' ? '#e62e00' : ''; ?>" class="font-weight-bold sidebar-link"><i style="color:#480dde" class="align-middle" data-feather="home"></i> <span class="align-middle">Profile</span>
            </a>
          </li>
          <?php if ($leadcount > 0) { ?>
            <li class="sidebar-item active hide-this">
              <a href="#student" data-toggle="collapse" class="font-weight-bold sidebar-link collapsed">
                <i style="color:orange" class="align-middle" data-feather="user"></i> <span class="align-middle">Leads</span>
              </a>
              <ul id="student" class="sidebar-dropdown list-unstyled collapse ">
                <li class="sidebar-item <?php echo $this->uri->segment(2) == 'add-leads' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('counsellor/add-leads'); ?>" style="color:<?php echo $this->uri->segment(2) == 'add-leads' ? '#e62e00' : ''; ?>">Add Leads</a></li>

                <li class="sidebar-item <?php echo $this->uri->segment(2) == 'StudentLeads' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Counsellor/StudentLeads/new'); ?>" style="color:<?php echo $this->uri->segment(2) == 'StudentLeads' ? '#e62e00' : ''; ?>">Leads</a></li>
              </ul>
            </li>
            <li class="sidebar-item active">
              <a href="#newleads" data-toggle="collapse" class="font-weight-bold sidebar-link collapsed">
                <i style="color:orange" class="align-middle" data-feather="user"></i> <span class="align-middle">Leads</span>
              </a>
              <ul id="newleads" class="sidebar-dropdown list-unstyled collapse ">

                <li class="sidebar-item <?php echo $this->uri->segment(2) == 'add-leads' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('counsellor/add-leads'); ?>" style="color:<?php echo $this->uri->segment(2) == 'add-leads' ? '#e62e00' : ''; ?>">Add Leads</a></li>

                <li class="sidebar-item <?php echo $this->uri->segment(2) == 'departments' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('leads/departments'); ?>" style="color:<?php echo $this->uri->segment(2) == 'departments' ? '#e62e00' : ''; ?>">Leads</a></li>

                <?php
                $rows = $this->mm->getUserDepartment($consdet->id);
                foreach ($rows as $row) {
                ?>
                  <li class="sidebar-item <?php echo $this->uri->segment(3) == $row->department_id ? 'active' : ''; ?>">
                    <a class="sidebar-link" href="<?php echo base_url('staff/leads/' . $row->department_id); ?>" style="color:<?php echo $this->uri->segment(3) == $row->department_id ? '#e62e00' : ''; ?>"><?php echo $row->name; ?></a>
                  </li>
                <?php } ?>
              </ul>
            </li>
          <?php } ?>
          <li class="sidebar-item active" style="display:<?php echo $consdet->ub == '1' ? 'block' : 'none'; ?>;">
            <a href="#University" data-toggle="collapse" class="font-weight-bold sidebar-link collapsed">
              <i style="color:#ff05a8" class="align-middle mr-2 fas fa-fw fa-school"></i> <span class="align-middle">Brochure</span>
            </a>
            <ul id="University" class="sidebar-dropdown list-unstyled collapse ">

              <li class="sidebar-item <?php echo $this->uri->segment(2) == 'Universities' ? 'active' : ''; ?><?php echo $this->uri->segment(2) == 'Brochure' ? 'active' : ''; ?>">
                <a class="sidebar-link" href="<?php echo base_url('Counsellor/Universities'); ?>" style="color:<?php echo $this->uri->segment(2) == 'Universities' ? '#e62e00' : ''; ?><?php echo $this->uri->segment(2) == 'Brochure' ? '#e62e00' : ''; ?>">Universities</a>
              </li>

            </ul>
          </li>
          <li class="sidebar-item active">
            <a href="<?php echo base_url('Counsellor/AsignTask'); ?>" class="font-weight-bold sidebar-link" style="color:<?php echo $this->uri->segment(2) == 'Task' ? '#e62e00' : ''; ?>"><i style="color:#ff05a8" class="align-middle" data-feather="file"></i> <span class="align-middle">Asign Task</span>
            </a>
          </li>
          <li class="sidebar-item active">
            <a href="<?php echo base_url('counsellor-task'); ?>" style="color:<?php echo $this->uri->segment(1) == 'counsellor-task' ? '#e62e00' : ''; ?>" class="font-weight-bold sidebar-link"><i style="color:#dead0d" class="align-middle" data-feather="edit-3"></i> <span class="align-middle">Task</span>
            </a>
          </li>
          <li class="sidebar-item active">
            <a href="<?php echo base_url('counsellor-report'); ?>" style="color:<?php echo $this->uri->segment(1) == 'counsellor-report' ? '#e62e00' : ''; ?>" class="font-weight-bold sidebar-link"><i style="color:#c7271c" class="align-middle" data-feather="edit-3"></i> <span class="align-middle">Daily Report</span>
            </a>
          </li>
          <li class="sidebar-item active">
            <a href="<?php echo base_url('Counsellor/upload_document'); ?>" style="color:<?php echo $this->uri->segment(2) == 'upload_document' ? '#e62e00' : ''; ?>" class="font-weight-bold sidebar-link"><i style="color:#c7271c" class="align-middle" data-feather="edit-3"></i> <span class="align-middle">Upload Docs</span>
            </a>
          </li>
          <li class="sidebar-item active">
            <a href="<?php echo base_url('Counsellor/chats'); ?>" class="font-weight-bold sidebar-link" style="color:<?php echo $this->uri->segment(2) == 'chats' ? '#e62e00' : ''; ?>"><i style="color:#48a80c" class="align-middle" data-feather="message-circle"></i> <span class="align-middle">Chats</span>
            </a>
          </li>
          <li class="sidebar-item active">
            <a href="<?php echo base_url('Counsellor/Leave'); ?>" class="font-weight-bold sidebar-link" style="color:<?php echo $this->uri->segment(2) == 'Leave' ? '#e62e00' : ''; ?>"><i style="color:#48a80c" class="align-middle" data-feather="message-circle"></i> <span class="align-middle">Leave</span>
            </a>
          </li>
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
            //$flagCount = $this->mm->getCount(array('flag_send' => 1), 'tbl_users');
            ?>
            <!-- <li class="nav-item dropdown">
              <a class="nav-icon dropdown-toggle ml-2" href="javascript:void()" onclick="viewFlag()">
                <div class="position-relative" data-toggle="tooltip" title="Flag">
                  <i style="color:orange" class="align-middle" data-feather="flag"></i>
                  <span class="indicator" style="background-color:green"><?php echo $flagCount; ?></span>
                </div>
              </a>
            </li> -->
            <?php
            $today = date("Y-m-d");
            $al = $this->mm->getCountWithJoin($this->session->userdata('userid'), $today);
            ?>
            <li class="nav-item dropdown">
              <a class="nav-icon dropdown-toggle ml-2" href="javascript:void()" onclick="viewTodayFup()">
                <small><b>Today's Follow Up</b> <span class="badge badge-danger"><?php echo $al; ?></span></small>
              </a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-icon dropdown-toggle ml-2 d-inline-block d-sm-none" href="#" data-toggle="dropdown">
                <div class="position-relative">
                  <i class="align-middle mt-n1" data-feather="settings"></i>
                </div>
              </a>
              <a class="nav-link nav-link-user dropdown-toggle d-none d-sm-inline-block" href="#" data-toggle="dropdown">
                <img src="<?php echo base_url('assets/admin/') ?>img/icon/avatar.jpg" class="avatar img-fluid rounded mr-1" alt="Kathy Davis" /> <span class="text-dark"><?php echo $consdet->name; ?></span>
              </a>
              <div class="dropdown-menu dropdown-menu-right">
                <a class="dropdown-item" href="<?php echo base_url('Counsellor/Profile'); ?>"><i class="align-middle" data-feather="user"></i> Profile</a>

                <a class="dropdown-item" href="<?php echo base_url('CounsellorLogin/logout'); ?>"><i class="align-middle" data-feather="log-out"></i> Logout</a>
              </div>
            </li>
          </ul>
        </div>
      </nav>
      <script>
        function viewTodayFup() {
          var crl = '<?php echo $this->uri->segment(1); ?>';
          $.ajax({
            url: "<?php echo base_url(); ?>Common/viewTodayFup",
            method: "POST",
            data: {
              crl: crl
            },
            success: function(data) {
              window.open('<?php echo base_url(); ?>' + crl + '/StudentLeads/new', '_SELF');
            }
          });
        }

        function viewFlag() {
          var cntrlr = '<?php echo $this->uri->segment(1); ?>';
          var flag_field = 'flag_send';
          $.ajax({
            url: "<?php echo base_url(); ?>Common/viewFlag",
            method: "POST",
            data: {
              cntrlr: cntrlr,
              flag_field: flag_field
            },
            success: function(data) {
              window.open('<?php echo base_url(); ?>' + cntrlr + '/StudentLeads/new', '_SELF');
            }
          });
        }
      </script>