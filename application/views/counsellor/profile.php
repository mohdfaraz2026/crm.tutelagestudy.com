<main class="content">
  <div class="container-fluid p-0">
    <?php
    if ($this->session->flashdata('smsg')) {
    ?>
      <div class="alert alert-success alert-outline-coloured alert-dismissible" role="alert">
        <div class="alert-icon">
          <i class="far fa-fw fa-bell"></i>
        </div>
        <div class="alert-message">
          <strong>
            <?php echo $this->session->flashdata('smsg'); ?>
          </strong>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    <?php } ?>
    <h1 class="h3 mb-3">Profile</h1>
    <div class="row">
      <div class="col-md-4 col-xl-3">
        <div class="card mb-3">
          <div class="card-header">
            <h5 class="card-title mb-0">Profile Details</h5>
          </div>
          <div class="card-body text-center">
            <img src="<?php echo base_url('assets/admin/') ?>img/icon/avatar.jpg" alt="Marie Salter" class="img-fluid rounded-circle mb-2" width="128" height="128" />
          </div>
          <hr class="my-0" />
          <div class="card-body">
            <ul class="list-unstyled mb-0">
              <li class="mb-1"><span data-feather="home" class="feather-sm mr-1"></span> <b>Name</b> : <?php echo $profile->name; ?></li>

              <li class="mb-1"><span data-feather="briefcase" class="feather-sm mr-1"></span> <b>login id</b> : <?php echo $profile->loginid; ?></li>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-md-8 col-xl-9">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title mb-0">Update Details
              <div style="float:right;" class="mb-3">
                <a style="color:red" onclick="viewUpdate();" role="button" title="Edit" data-toggle="tooltip" class="editbtn"><i class="align-middle" data-feather="edit-2"></i></a>
              </div>
            </h5>
          </div>
          <div class="card-body h-100">
            <form action="<?php echo base_url('Common/changePassword'); ?>" id="piform" method="post">
              <input type="hidden" name="id" value="<?php echo $profile->id; ?>">
              <div class="row">
                <div class="form-group col-md-4 col-sm-12"></div>
                <div class="form-group col-md-4 col-sm-12">
                  <label class="form-label sr-onl" for="password">Password</label>
                  <input type="password" class="form-control pif" name="password" id="password" placeholder="Enter password">
                  <?php if ($this->session->flashdata('password')) { ?>
                    <span class="text-danger"><?php echo $this->session->flashdata('password'); ?></span>
                  <?php  } ?>
                </div>
              </div>
              <div class="row">
                <div class="form-group col-md-4 col-sm-12"></div>
                <div class="form-group col-md-4 col-sm-12">
                  <label class="form-label sr-onl" for="new_password">New Password</label>
                  <input type="password" class="form-control pif" name="new_password" id="new_password" placeholder="Enter New Password">
                  <?php if ($error['new_password']) { ?>
                    <span class="text-danger"><?php echo $error['new_password']; ?></span>
                  <?php  } ?>
                </div>
              </div>
              <div class="row">
                <div class="form-group col-md-4 col-sm-12"></div>
                <div class="form-group col-md-4 col-sm-12">
                  <label class="form-label sr-onl" for="confirm_new_password">Confirm New Password</label>
                  <input type="password" class="form-control pif" name="confirm_new_password" id="confirm_new_password" placeholder="Confirm New Password">
                  <?php if ($error['confirm_new_password']) { ?>
                    <span class="text-danger"><?php echo $error['confirm_new_password']; ?></span>
                  <?php  } ?>
                </div>
              </div>

              <div class="row">
                <div class="form-group col-md-12 col-sm-12">
                  <button style="float:right;" type="submit" class="btn btn-sm btn-primary piubtn hidden-bt">Submit</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
<script>
  function viewUpdate() {
    $('.updbtn').show();
    $('.editbtn').hide();
    $("#name,#email,#username,#password").removeAttr('readonly');
  }
</script>