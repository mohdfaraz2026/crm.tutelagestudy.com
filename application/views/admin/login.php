<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <title>Tutelage CRM - Admin Dashboard</title>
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
              <h1 class="h2">Welcome to Admin Dashboard</h1>
              <p class="lead">
                Sign in to your account to continue
              </p>
            </div>

            <div class="card">
              <div class="card-body">
                <div class="m-sm-4">
                  <form method="post" action="<?= base_url('AdminLogin/signin'); ?>">
                    <div class="form-group">
                      <label>Username</label>
                      <input class="form-control form-control-lg" type="text" name="username" placeholder="Enter your username" />
                    </div>
                    <div class="form-group">
                      <label>Password</label>
                      <input class="form-control form-control-lg" type="password" name="password" placeholder="Enter your password" />
                    </div>
                    <center id="viewPassword">View Password</center>
                    <div class="text-center mt-3">
                      <button type="submit" class="btn btn-lg btn-primary">Sign in</button>
                    </div>
                    <div class="text-center mt-3">
                      <a href="<?php echo base_url('AdminLogin/forgotPassword'); ?>">Forgot Password?</a>
                    </div>
                    <div class="text-center mt-3">
                      <h5><a href="<?php echo base_url(); ?>">Home</a></h5>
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
  <script>
    document.getElementById('viewPassword').addEventListener('click', function() {
      var passwordField = document.querySelector('input[name="password"]');
      if (passwordField.type === 'password') {
        passwordField.type = 'text';
        this.textContent = 'Hide Password';
      } else {
        passwordField.type = 'password';
        this.textContent = 'View Password';
      }
    });
  </script>
</body>

</html>