<?php
	error_reporting(0);
	$aid = $this->session->userdata('aid');
	$agent = $this->mm->getAllData3('id',$aid,'tbl_agent');
?>
<!DOCTYPE html>
<html lang="en">
	<head>
	  <meta charset="utf-8">
	  <meta http-equiv="X-UA-Compatible" content="IE=edge">
	  <meta name="viewport" content="width=device-width,initial-scale=1">
	  <title>Tutelage Study</title>
	  <!-- Favicon icon -->
	  <link rel="icon" type="image/png" sizes="16x16" href="images/favicon.png">
	  <link href="<?php echo cdn('crm/assets/agent/') ?>vendor/jqvmap/css/jqvmap.min.css" rel="stylesheet">
		<link rel="stylesheet" href="<?php echo cdn('crm/assets/agent/') ?>vendor/chartist/css/chartist.min.css">
	  <link href="<?php echo cdn('crm/assets/agent/') ?>vendor/bootstrap-select/dist/css/bootstrap-select.min.css" rel="stylesheet">
	  <link href="<?php echo cdn('crm/assets/agent/') ?>css/style.css" rel="stylesheet">
	  <link href="<?php echo cdn('crm/assets/agent/') ?>vendor/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
	  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	  <!-- Datatable -->
    <link href="<?php echo cdn('crm/assets/agent/') ?>vendor/datatables/css/jquery.dataTables.min.css" rel="stylesheet">
	  <style>
			div.card {
			  border: 1px solid #fc4a03;
			}
		</style>
	</head>
	<body>
    <div id="main-wrapper">

      <div class="nav-header">
        <a href="index.php" class="brand-logo">
          <img class="logo-abbr" src="<?php echo base_url('assets/agent/') ?>images/logo.png" alt="">
          <img class="logo-compact" src="<?php echo base_url('assets/agent/') ?>images/logo-text.png" alt="">
          <img class="brand-title" src="<?php echo base_url('assets/agent/') ?>images/logo-text.png" alt="">
        </a>
        <div class="nav-control">
          <div class="hamburger">
            <span class="line"></span><span class="line"></span><span class="line"></span>
          </div>
        </div>
      </div>
        
			<div class="header">
        <div class="header-content">
          <nav class="navbar navbar-expand">
            <div class="collapse navbar-collapse justify-content-between">
              <div class="header-left">
                <div class="dashboard_bar">Dashboard</div>
              </div>

              <ul class="navbar-nav header-right">
								<li class="nav-item dropdown notification_dropdown">
                  <a class="nav-link dz-fullscreen" href="#">
                    <svg id="icon-full" viewBox="0 0 24 24" width="26" height="26" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"></path></svg>
                    <svg id="icon-minimize" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-minimize"><path d="M8 3v3a2 2 0 0 1-2 2H3m18 0h-3a2 2 0 0 1-2-2V3m0 18v-3a2 2 0 0 1 2-2h3M3 16h3a2 2 0 0 1 2 2v3"></path></svg>
                  </a>
								</li>
								<!-- <li class="nav-item dropdown notification_dropdown">
                  <a class="nav-link bell bell-link" href="#">
                    <i class="flaticon-381-pad"></i>
                  </a>
								</li> -->
                <li class="nav-item dropdown notification_dropdown">
                  <a class="nav-link  ai-icon" href="#" role="button" data-toggle="dropdownx">
                    <i class="flaticon-381-ring"></i>
                    <div class="pulse-css"></div>
                  </a>
                  <div class="dropdown-menu dropdown-menu-right">
                    <div id="DZ_W_Notification1" class="widget-media dz-scroll p-3" style="height:380px;">
											<ul class="timeline">
												<li>
													<div class="timeline-panel">
														<div class="media mr-2">
															<img alt="image" width="50" src="<?php echo base_url('assets/agent/') ?>images/avatar/1.png">
														</div>
														<div class="media-body">
															<h6 class="mb-1">Dr sultads Send you Photo</h6>
															<small class="d-block">29 July 2020 - 02:26 PM</small>
														</div>
													</div>
												</li>
												<li>
													<div class="timeline-panel">
														<div class="media mr-2 media-info">
															KG
														</div>
														<div class="media-body">
															<h6 class="mb-1">Resport created successfully</h6>
															<small class="d-block">29 July 2020 - 02:26 PM</small>
														</div>
													</div>
												</li>
												<li>
													<div class="timeline-panel">
														<div class="media mr-2 media-success">
															<i class="fa fa-home"></i>
														</div>
														<div class="media-body">
															<h6 class="mb-1">Reminder : Treatment Time!</h6>
															<small class="d-block">29 July 2020 - 02:26 PM</small>
														</div>
													</div>
												</li>
												<li>
													<div class="timeline-panel">
														<div class="media mr-2">
															<img alt="image" width="50" src="images/avatar/1.jpg">
														</div>
														<div class="media-body">
															<h6 class="mb-1">Dr sultads Send you Photo</h6>
															<small class="d-block">29 July 2020 - 02:26 PM</small>
														</div>
													</div>
												</li>
												<li>
													<div class="timeline-panel">
														<div class="media mr-2 media-danger">
															KG
														</div>
														<div class="media-body">
															<h6 class="mb-1">Resport created successfully</h6>
															<small class="d-block">29 July 2020 - 02:26 PM</small>
														</div>
													</div>
												</li>
												<li>
													<div class="timeline-panel">
														<div class="media mr-2 media-primary">
															<i class="fa fa-home"></i>
														</div>
														<div class="media-body">
															<h6 class="mb-1">Reminder : Treatment Time!</h6>
															<small class="d-block">29 July 2020 - 02:26 PM</small>
														</div>
													</div>
												</li>
											</ul>
										</div>
                    <a class="all-notification" href="#">See all notifications <i class="ti-arrow-right"></i></a>
                  </div>
                </li>
                <li class="nav-item dropdown header-profile">
                    <a class="nav-link" href="#" role="button" data-toggle="dropdown">
                        <img src="<?php echo $agent->imgpath; ?>" width="20" alt=""/>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a href="<?php echo base_url('contact-details'); ?>" class="dropdown-item ai-icon">
                            <svg id="icon-user1" xmlns="http://www.w3.org/2000/svg" class="text-primary" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                            <span class="ml-2">Profile </span>
                        </a>
                        <a href="<?php echo base_url('logout'); ?>" class="dropdown-item ai-icon">
                            <svg id="icon-logout" xmlns="http://www.w3.org/2000/svg" class="text-danger" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                            <span class="ml-2">Logout </span>
                        </a>
                    </div>
                </li>
              </ul>
            </div>
          </nav>
        </div>
      </div>
      <div class="deznav">
        <div class="deznav-scroll">
					<ul class="metismenu" id="menu">
            <li>
            	<a href="index.php" aria-expanded="false">
							<i class="flaticon-381-networking"></i>
							<span class="nav-text">HOME</span>
							</a>
            </li>
						<li>
							<a class="has-arrow ai-icon" href="javascript:void()" aria-expanded="false">
							<i class="flaticon-381-user-1"></i>
							<span class="nav-text">PROFILE</span>
							</a>
							<ul aria-expanded="false">
								<li><a href="<?php echo base_url('contact-details'); ?>">CONTACT DETAILS</a></li>
								<li><a href="<?php echo base_url('agent-documents'); ?>">AGENT DOCUMENTS</a></li>
								
								<li><a href="<?php echo base_url('your-students'); ?>">YOUR STUDENTS</a></li>
								<li><a href="<?php echo base_url('brochure-request'); ?>">BROCHURE REQUEST</a></li>
							</ul>
						</li>
						<li>
							<a class="has-arrow ai-icon" href="javascript:void()" aria-expanded="false">
							<i class="flaticon-381-controls-4"></i>
							<span class="nav-text">INFORMATION ABOUT</span>
							</a>
							<ul aria-expanded="false">
								<li><a href="<?php echo base_url('apply-now'); ?>">APPLY NOW</a></li>
								<li><a href="<?php echo base_url('arrival-and-enrolment'); ?>">ARRIVAL & ENROLMENT</a></li>
								<li><a href="<?php echo base_url('application-step-by-step'); ?>">APPLICATION & ADMISSION STEP-BY-STEP</a></li>
								<li><a href="<?php echo base_url('transfer-step-by-step'); ?>">TRANSFER STEP-BY-STEP</a></li>
								<li><a href="<?php echo base_url('visa-information'); ?>">VISA INFORMATION</a></li>
								<li><a href="<?php echo base_url('accommodation'); ?>">ABOUT ACCOMMODATION</a></li>
								<li><a href="<?php echo base_url('#'); ?>">SAMPLE LETTERS FOR YOUR APPLICANTS</a></li>
								<li><a href="<?php echo base_url('rules-and-regulations'); ?>">RULES & REGULATIONS</a></li>
								<li><a href="<?php echo base_url('account-numbers'); ?>">ACCOUNT NUMBERS</a></li>
								<li><a href="<?php echo base_url('billing'); ?>">BILLING</a></li>
								<li><a href="<?php echo base_url('application-step-by-step'); ?>how-to-get-to-em.php">HOW TO GET TO EM</a></li>
								<li><a href="<?php echo base_url('contact-us'); ?>">CONTACT US!</a></li>
							</ul>
						</li>
						<li>
							<a class="" href="<?php echo base_url('downloads'); ?>" aria-expanded="false">
							<i class="flaticon-381-download"></i>
							<span class="nav-text">DOWNLOADS</span>
							</a>
						</li>
          </ul>
					<div class="copyright">
						<p><strong> <i class="fa fa-heart"></i> Copyright © Designed & Developed by Tutelage Study 2020</strong></p>
					</div>
				</div>
      </div>