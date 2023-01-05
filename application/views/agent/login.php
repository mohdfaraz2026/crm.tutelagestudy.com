<!DOCTYPE html>
<html lang="en" class="h-100">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Overseas Counsellor Login Dashboard </title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo base_url('assets/agent/') ?>images/favicon.png">
    <link href="<?php echo base_url('assets/agent/') ?>css/style.css" rel="stylesheet">
  </head>
  <body class="h-100" style="background-image: url('https://images.pexels.com/photos/733174/pexels-photo-733174.jpeg');">
    <div class="authincation h-100">
      <div class="container h-100">
        <div class="row justify-content-center h-100 align-items-center">
          <div class="col-md-6">
            <h1 class="h-100" style="color: black;">Welcome to Our Agent portal!</h1>
            <div class="authincation-content">
              <div class="row no-gutters">
                <div class="col-xl-12">
                  <?php
                    if($this->session->flashdata('error_msg')){
                  ?>
                  <div class="alert alert-warning solid alert-dismissible fade show">
                    <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="mr-2"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
                    <strong>Failed!</strong> <?php echo $this->session->flashdata('error_msg'); ?>
                    <button type="button" class="close h-100" data-dismiss="alert" aria-label="Close"><span><i class="mdi mdi-close"></i></span></button>
                  </div>
                  <?php } ?>
                  <div class="auth-form">
                    <h4 class="text-center mb-4">Login to see our latest updates!</h4>
                    <form action="<?php echo base_url('signin'); ?>" method="post">
                      <div class="form-group">
                        <label class="mb-1"><strong>Email</strong></label>
                        <input type="text" name="username" class="form-control" placeholder="Username" required="">
                      </div>
                      <div class="form-group">
                        <label class="mb-1"><strong>Password</strong></label>
                        <input type="password" name="password" class="form-control" placeholder="Password" required="">
                      </div>
                      <div class="form-row d-flex justify-content-between mt-4 mb-2">
                        <div class="form-group">
                          <div class="custom-control custom-checkbox ml-1">
                            <input type="checkbox" class="custom-control-input" id="basic_checkbox_1">
                            <label class="custom-control-label" for="basic_checkbox_1">Remember my preference</label>
                          </div>
                        </div>
                        <div class="form-group">
                          <a href="forgot-password.php">I Forgot Password?</a>
                        </div>
                      </div>
                      <div class="text-center">
                        <button type="submit" class="btn btn-square btn-outline-secondary btn-block">LOGIN</button>
                      </div>
                    </form>
                    <div class="new-account mt-3">
                      <h4>Would you like to become our agent?</h4>
                      <a class=" btn-block btn btn-square btn-outline-success" href="<?php echo base_url('agent-signup'); ?>">SIGN UP!</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Required vendors -->
    <script src="<?php echo base_url('assets/agent/') ?>vendor/global/global.min.js"></script>
  	<script src="<?php echo base_url('assets/agent/') ?>vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
    <script src="<?php echo base_url('assets/agent/') ?>js/custom.min.js"></script>
    <script src="<?php echo base_url('assets/agent/') ?>js/deznav-init.js"></script>
  </body>
</html>