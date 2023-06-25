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
            <h1 class="h2">Welcome <?php echo $this->session->userdata('name'); ?></h1>
            <p class="lead">Unlock Chat</p>
          </div>

          <div class="card">
            <div class="card-body">
              <div class="m-sm-4">
                <form method="post" action="<?= base_url('c/l/unlock-chat'); ?>">
                  <div class="form-group">
                    <label>Password</label>
                    <input class="form-control form-control-lg" type="password" name="password" placeholder="Enter your password" />
                  </div>
                  <div class="text-center mt-3">
                    <button type="submit" class="btn btn-lg btn-primary">Sign in</button>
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