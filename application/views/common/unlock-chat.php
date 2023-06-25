<main class="content">
  <div class="container-fluid p-0">
    <div class="row">
      <div class="col-md-4"></div>
      <div class="col-md-5">
        <div class=" align-middle">

          <div class="card">
            <div class="card-body">
              <div class="col-sm-12 col-lg-12 col-md-12">
                <?php if ($this->session->flashdata('error_msg')) { ?>
                  <div class="alert alert-danger alert-outline-coloured alert-dismissible" role="alert">
                    <div class="alert-icon"><i class="far fa-fw fa-bell"></i></div>
                    <div class="alert-message">
                      <strong><?php echo $this->session->flashdata('error_msg'); ?></strong>
                    </div>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                <?php } ?>
              </div>
              <p class="lead text-center">Unlock Chat</p>
              <div class="m-sm-4">
                <form method="post" action="<?= base_url('c/l/unlock-chat'); ?>">
                  <div class="form-group">
                    <label>Password</label>
                    <input class="form-control form-control-lg" type="password" name="password" placeholder="Enter your password" />
                  </div>
                  <div class="text-center mt-3">
                    <button type="submit" class="btn btn-sm btn-primary">Submit</button>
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