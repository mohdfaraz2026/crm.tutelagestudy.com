<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <title>Reset Password - Admin Dashboard</title>
  <link href="<?php echo base_url("assets/admin/"); ?>css/app.css" rel="stylesheet">
</head>

<body>
  <main class="main h-100 w-100">
    <div class="container h-100">
      <div class="row h-100">

        <div class="col-sm-10 col-md-8 col-lg-6 mx-auto d-table h-100">
          <div class="d-table-cell align-middle">

            <div class="text-center mt-4">
              <div class="col-sm-12 col-lg-12 col-md-12">
                <?php if ($this->session->flashdata('error_msg')) { ?>
                  <div class="alert alert-danger alert-outline-coloured alert-dismissible" role="alert">
                    <div class="alert-icon">
                      <i class="far fa-fw fa-bell"></i>
                    </div>
                    <div class="alert-message">
                      <strong>
                        <?php echo $this->session->flashdata('error_msg'); ?>
                      </strong>
                    </div>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                <?php } ?>
              </div>
              <h1 class="h2">Reset Password</h1>
              <p class="lead">
                Enter your new password below
              </p>
            </div>

            <div class="card">
              <div class="card-body">
                <div class="m-sm-4">
                  <form method="post" action="<?= base_url('AdminLogin/updatePassword'); ?>">
                    <input type="hidden" name="token" value="<?= isset($token) ? $token : ''; ?>">
                    <div class="form-group">
                      <label>New Password</label>
                      <input class="form-control form-control-lg" type="password" name="password" placeholder="Enter new password" required minlength="6" />
                    </div>
                    <div class="form-group">
                      <label>Confirm Password</label>
                      <input class="form-control form-control-lg" type="password" name="confirm_password" placeholder="Confirm new password" required minlength="6" />
                    </div>
                    <div class="text-center mt-3">
                      <button type="submit" class="btn btn-lg btn-primary">Reset Password</button>
                    </div>
                    <div class="text-center mt-3">
                      <a href="<?php echo base_url('AdminLogin/login'); ?>">Back to Login</a>
                    </div>
                  </form>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </main>

  <script src="<?php echo base_url("assets/admin/"); ?>js/app.js"></script>
</body>

</html>
