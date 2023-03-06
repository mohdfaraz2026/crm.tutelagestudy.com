<?php error_reporting(0);?>
<?php
$consdet = $this->mm->getAllData3('id', $this->session->userdata('userid'), 'users');
//echo $consdet->id;
//die;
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
  <title>CRM - Franchise Dashboard</title>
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
        <a style="font-family:Comic Sans MS;" class="sidebar-brand pt"
          href="<?php echo base_url('Franchise/Profile'); ?>">
          <span class="align-middle" style="color:#ff9705">Tutelage Study</span>
        </a>
        <ul class="sidebar-nav">
          <li class="sidebar-item active">
            <a href="<?php echo base_url('Franchise'); ?>" class="font-weight-bold sidebar-link">
              <i style="color:#055e0b" class="align-middle" data-feather="home"></i> <span
                class="align-middle">Dashboard</span>
            </a>
          </li>
          <li class="sidebar-item active hide-this">
            <a href="#student" data-toggle="collapse" class="font-weight-bold sidebar-link collapsed">
              <i style="color:orange" class="align-middle" data-feather="user"></i> <span
                class="align-middle">Leads</span>
            </a>
            <ul id="student" class="sidebar-dropdown list-unstyled collapse">
              <li class="sidebar-item <?php echo $this->uri->segment(2) == 'StudentLeads' ? 'active' : ''; ?>"><a
                  class="sidebar-link" href="<?php echo base_url('Franchise/StudentLeads/new'); ?>"
                  style="color:<?php echo $this->uri->segment(2) == 'StudentLeads' ? '#e62e00' : ''; ?>">All leads</a>
              </li>
              <!-- <li class="sidebar-item <?php echo $this->uri->segment(2) == 'leadtype' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Franchise/leadtype'); ?>" style="color:<?php echo $this->uri->segment(2) == 'leadtype' ? '#e62e00' : ''; ?>">Leadtype</a></li> -->
            </ul>
          </li>
          <li class="sidebar-item active">
            <a href="#newleads" data-toggle="collapse" class="font-weight-bold sidebar-link collapsed">
              <i style="color:orange" class="align-middle" data-feather="user"></i> <span class="align-middle">Leads</span>
            </a>
            <ul id="newleads" class="sidebar-dropdown list-unstyled collapse ">
              <li class="sidebar-item <?php echo $this->uri->segment(2) == 'add_leads' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Franchise/add_leads/new'); ?>" style="color:<?php echo $this->uri->segment(2) == 'add_leads' ? '#e62e00' : ''; ?>">Add leads</a>
              </li>
              <?php
              $rows = $this->fm->getUserDepartment($consdet->id);
              foreach ($rows as $row) {
              ?>
                <li class="sidebar-item <?php echo $this->uri->segment(3) == $row->department_id ? 'active' : ''; ?>">
                  <a class="sidebar-link" href="<?php echo base_url('franchise/leads/' . $row->department_id); ?>" style="color:<?php echo $this->uri->segment(3) == $row->department_id ? '#e62e00' : ''; ?>"><?php echo $row->name; ?></a>
                </li>
              <?php } ?>
            </ul>
          </li>
          <li class="sidebar-item active">
            <a href="#trackFollowUp" data-toggle="collapse" class="font-weight-bold sidebar-link collapsed">
              <i style="color:orange" class="align-middle" data-feather="user"></i> <span class="align-middle">Track
                Follow Up</span>
            </a>
            <ul id="trackFollowUp" class="sidebar-dropdown list-unstyled collapse">

              <li class="sidebar-item <?php echo $this->uri->segment(3) == 'comments' ? 'active' : ''; ?>">
                <a class="sidebar-link" href="<?php echo base_url('franchise/track/comments'); ?>"
                  style="color:<?php echo $this->uri->segment(3) == 'comments' ? '#e62e00' : ''; ?>">Comment</a>
              </li>

            </ul>
          </li>
          <li class="sidebar-item active">
            <a href="#mails" data-toggle="collapse" class="font-weight-bold sidebar-link collapsed">
              <i style="color:#32a852" class="align-middle" data-feather="mail"></i> <span
                class="align-middle">Mails</span>
            </a>
            <ul id="mails" class="sidebar-dropdown list-unstyled collapse ">
              <li class="sidebar-item <?php echo $this->uri->segment(2) == 'SendEmail' ? 'active' : ''; ?>"><a
                  class="sidebar-link" href="<?php echo base_url('Franchise/SendEmail/'); ?>"
                  style="color:<?php echo $this->uri->segment(2) == 'SendEmail' ? '#e62e00' : ''; ?>">Send Email</a>
              </li>
              <li class="sidebar-item <?php echo $this->uri->segment(2) == 'viewSentEmail' ? 'active' : ''; ?>"><a
                  class="sidebar-link" href="<?php echo base_url('Franchise/viewSentEmail/'); ?>"
                  style="color:<?php echo $this->uri->segment(2) == 'viewSentEmail' ? '#e62e00' : ''; ?>">View Sent</a>
              </li>
            </ul>
          </li>
          <li class="sidebar-item active" style="display:<?php echo $consdet->ub == '1' ? 'block' : 'none'; ?>;">
            <a href="#University" data-toggle="collapse" class="font-weight-bold sidebar-link collapsed">
              <i style="color:#ff05a8" class="align-middle mr-2 fas fa-fw fa-school"></i> <span
                class="align-middle">&nbsp;Brochure</span>
            </a>
            <ul id="University" class="sidebar-dropdown list-unstyled collapse ">

              <li
                class="sidebar-item <?php echo $this->uri->segment(2) == 'Universities' ? 'active' : ''; ?><?php echo $this->uri->segment(2) == 'Brochure' ? 'active' : ''; ?>">
                <a class="sidebar-link" href="<?php echo base_url('Franchise/Universities'); ?>"
                  style="color:<?php echo $this->uri->segment(2) == 'Universities' ? '#e62e00' : ''; ?><?php echo $this->uri->segment(2) == 'Brochure' ? '#e62e00' : ''; ?>">Universities</a>
              </li>

            </ul>
          </li>
          <li class="sidebar-item active">
            <a href="#Emailtemplate" data-toggle="collapse" class="font-weight-bold sidebar-link collapsed">
              <i style="color:#32a852" class="align-middle" data-feather="mail"></i> <span class="align-middle">Email
                Template</span>
            </a>
            <ul id="Emailtemplate" class="sidebar-dropdown list-unstyled collapse ">
              <!-- <li class="sidebar-item <?php echo $this->uri->segment(2) == 'EmailHeader' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Franchise/EmailHeader/'); ?>" style="color:<?php echo $this->uri->segment(2) == 'EmailHeader' ? '#e62e00' : ''; ?>">Headers</a></li> -->
              <!-- <li class="sidebar-item <?php echo $this->uri->segment(2) == 'EmailTemplate' ? 'active' : ''; ?>"><a class="sidebar-link" href="<?php echo base_url('Franchise/EmailTemplate/'); ?>" style="color:<?php echo $this->uri->segment(2) == 'EmailTemplate' ? '#e62e00' : ''; ?>">Templates</a></li> -->
              <li class="sidebar-item <?php echo $this->uri->segment(2) == 'EmailTemplate2' ? 'active' : ''; ?>"><a
                  class="sidebar-link" href="<?php echo base_url('Franchise/EmailTemplate2/'); ?>"
                  style="color:<?php echo $this->uri->segment(2) == 'EmailTemplate2' ? '#e62e00' : ''; ?>">Templates</a>
              </li>
              <li class="sidebar-item <?php echo $this->uri->segment(2) == 'EmailSignature' ? 'active' : ''; ?>"><a
                  class="sidebar-link" href="<?php echo base_url('Franchise/EmailSignature/'); ?>"
                  style="color:<?php echo $this->uri->segment(2) == 'EmailSignature' ? '#e62e00' : ''; ?>">Signature</a>
              </li>
              <li class="sidebar-item <?php echo $this->uri->segment(2) == 'SenderEmail' ? 'active' : ''; ?>">
                <a class="sidebar-link" href="<?php echo base_url('Franchise/SenderEmail/'); ?>"
                  style="color:<?php echo $this->uri->segment(2) == 'SenderEmail' ? '#e62e00' : ''; ?>">Sender Email</a>
              </li>
            </ul>
          </li>
          <li class="sidebar-item active">
            <a href="<?php echo base_url('Franchise/Employees'); ?>" class="font-weight-bold sidebar-link"
              style="color:<?php echo $this->uri->segment(2) == 'Employees' ? '#e62e00' : ''; ?>">
              <i style="color:#055e0b" class="align-middle" data-feather="home"></i> <span
                class="align-middle">Counsellor</span>
            </a>
          </li>
          <li class="sidebar-item active">
            <a href="#taskToDo" data-toggle="collapse" class="font-weight-bold sidebar-link collapsed">
              <i style="color:#ff05a8" class="align-middle mr-2 fas fa-fw fa-school"></i> <span class="align-middle">
                Task</span>
            </a>
            <ul id="taskToDo" class="sidebar-dropdown list-unstyled collapse">

              <li class="sidebar-item <?php echo $this->uri->segment(2) == 'AsignTask' ? 'active' : ''; ?>">
                <a class="sidebar-link" href="<?php echo base_url('Franchise/AsignTask'); ?>"
                  style="color:<?php echo $this->uri->segment(2) == 'AsignTask' ? '#e62e00' : ''; ?>">
                  Asign Task
                </a>
              </li>
              <li class="sidebar-item <?php echo $this->uri->segment(1) == 'franchise-task' ? 'active' : ''; ?>">
                <a class="sidebar-link" href="<?php echo base_url('franchise-task'); ?>"
                  style="color:<?php echo $this->uri->segment(1) == 'franchise-task' ? '#e62e00' : ''; ?>">
                  My Task
                </a>
              </li>

            </ul>
          </li>
          <!-- <li class="sidebar-item active">
            <a href="<?php echo base_url('Franchise/AsignTask'); ?>" class="font-weight-bold sidebar-link"
              style="color:<?php echo $this->uri->segment(2) == 'Task' ? '#e62e00' : ''; ?>">
              <i style="color:#ff05a8" class="align-middle" data-feather="file"></i> <span class="align-middle">Asign
                Task</span>
            </a>
          </li>
          <li class="sidebar-item active">
            <a href="<?php echo base_url('franchise-task'); ?>"
              style="color:<?php echo $this->uri->segment(1) == 'franchise-task' ? '#e62e00' : ''; ?>"
              class="font-weight-bold sidebar-link"><i style="color:#dead0d" class="align-middle"
                data-feather="edit-3"></i> <span class="align-middle">My Task</span>
            </a>
          </li> -->
          <li class="sidebar-item active">
            <a href="<?php echo base_url('franchise-report'); ?>"
              style="color:<?php echo $this->uri->segment(1) == 'franchise-report' ? '#e62e00' : ''; ?>"
              class="font-weight-bold sidebar-link"><i style="color:#c7271c" class="align-middle"
                data-feather="edit-3"></i> <span class="align-middle">Daily Report</span>
            </a>
          </li>
          <li class="sidebar-item active">
            <a href="<?php echo base_url('Franchise/Chats'); ?>"
              style="color:<?php echo $this->uri->segment(2) == 'Chats' ? '#e62e00' : ''; ?>"
              class="font-weight-bold sidebar-link"><i style="color:#48a80c" class="align-middle"
                data-feather="message-circle"></i> <span class="align-middle">Lets Talk</span>
            </a>
          </li>
          <li class="sidebar-item active">
            <a href="<?php echo base_url('Franchise/Leave'); ?>" class="font-weight-bold sidebar-link"
              style="color:<?php echo $this->uri->segment(2) == 'Leave' ? '#e62e00' : ''; ?>"><i style="color:#48a80c"
                class="align-middle" data-feather="message-circle"></i> <span class="align-middle">Leave</span>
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
              $flagCount = $this->mm->getCount(array('flag_send' => 1), 'tbl_users');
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
              <a class="nav-link nav-link-user dropdown-toggle d-none d-sm-inline-block" href="#"
                data-toggle="dropdown">
                <img src="<?php echo base_url('assets/admin/') ?>img/icon/avatar.jpg"
                  class="avatar img-fluid rounded mr-1" alt="Kathy Davis" /> <span
                  class="text-dark"><?php echo $consdet->name; ?></span>
              </a>
              <div class="dropdown-menu dropdown-menu-right">
                <a class="dropdown-item" href="<?php echo base_url('Franchise/Profile'); ?>"><i class="align-middle"
                    data-feather="user"></i> Profile</a>

                <a class="dropdown-item" href="<?php echo base_url('FranchiseLogin/logout'); ?>"><i class="align-middle"
                    data-feather="log-out"></i> Logout</a>
              </div>
            </li>
          </ul>
        </div>
      </nav>
      <div id="myModal" class="modal fade">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Subscribe our Newsletter</h5>
              <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
              <p>Subscribe to our mailing list to get the latest updates straight in your inbox.</p>
              <form>
                <div class="form-group">
                  <input type="text" class="form-control" placeholder="Name">
                </div>
                <div class="form-group">
                  <input type="email" class="form-control" placeholder="Email Address">
                </div>
                <button type="submit" class="btn btn-primary">Subscribe</button>
              </form>
            </div>
          </div>
        </div>
      </div>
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

      $(document).ready(function() {
        var emp_id = '<?php echo $this->session->userdata('userid'); ?>';
        //alert(emp_id);
        //$("#myModal").modal('show');
      });
      </script>