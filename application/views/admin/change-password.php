<main class="content">
  <div class="container-fluid p-0">
    <div class="row">
      <div class="col-lg-12 col-xl-12 col-sm-12">
        <div class="card">
          <!-- GENRAL INFORMATION START -->
          <div>
            <div class="card-header">
              <h4>Change Password</h4>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="form-group col-md-4 col-sm-12"></div>
                <div class="form-group col-md-4 col-sm-12">
                  <?php if ($this->session->flashdata('smsg')) { ?>
                    <div class="alert alert-success alert-outline-coloured alert-dismissible" role="alert">
                      <div class="alert-icon"><i class="far fa-fw fa-bell"></i></div>
                      <div class="alert-message">
                        <strong><?php echo $this->session->flashdata('smsg'); ?></strong>
                      </div>
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    </div>
                  <?php } ?>
                  <?php if ($this->session->flashdata('emsg')) { ?>
                    <div class="alert alert-danger alert-outline-coloured alert-dismissible" role="alert">
                      <div class="alert-icon"><i class="far fa-fw fa-bell"></i></div>
                      <div class="alert-message">
                        <strong><?php echo $this->session->flashdata('emsg'); ?></strong>
                      </div>
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    </div>
                  <?php } ?>
                </div>
              </div>
              <form action="<?php echo base_url('Admin/updatePassword'); ?>" id="piform" method="post">
                <input type="hidden" name="id" value="<?php echo $profile->id; ?>">
                <div class="row">
                  <div class="form-group col-md-4 col-sm-12"></div>
                  <div class="form-group col-md-4 col-sm-12">
                    <label class="form-label sr-onl" for="password">Enter Current Password</label>
                    <input type="passwor" class="form-control pif" name="password" id="password" placeholder="Enter Current Password">
                    <?php if ($this->session->flashdata('password')) { ?>
                      <span class="text-danger"><?php echo $this->session->flashdata('password'); ?></span>
                    <?php  } ?>
                  </div>
                </div>
                <div class="row">
                  <div class="form-group col-md-4 col-sm-12"></div>
                  <div class="form-group col-md-4 col-sm-12">
                    <label class="form-label sr-onl" for="new_password">New Password</label>
                    <input type="passwor" class="form-control pif" name="new_password" id="new_password" placeholder="Enter New Password">
                    <?php if ($error['new_password']) { ?>
                      <span class="text-danger"><?php echo $error['new_password']; ?></span>
                    <?php  } ?>
                  </div>
                </div>
                <div class="row">
                  <div class="form-group col-md-4 col-sm-12"></div>
                  <div class="form-group col-md-4 col-sm-12">
                    <label class="form-label sr-onl" for="confirm_new_password">Confirm New Password</label>
                    <input type="passwor" class="form-control pif" name="confirm_new_password" id="confirm_new_password" placeholder="Confirm New Password">
                    <?php if ($error['confirm_new_password']) { ?>
                      <span class="text-danger"><?php echo $error['confirm_new_password']; ?></span>
                    <?php  } ?>
                  </div>
                </div>

                <div class="row">
                  <div class="form-group col-md-4 col-sm-12"></div>
                  <div class="form-group col-md-4 col-sm-12">
                    <center>
                      <button type="submit" class="btn btn-sm btn-primary piubtn hidden-bt">Submit</button>
                    </center>
                  </div>
                </div>
              </form>
            </div>
          </div>
          <!-- GENRAL INFORMATION END -->

        </div>
      </div>
    </div>
  </div>
</main>
<script>
  function changePassword(id) {
    $('#familyBakgroundEditForm').show();
    $('#familyBakgroundFrom').hide();
    $('#updFBForm')[0].reset();
    //$('#editInfoForm').reset();
    $('#fbg_id').val(id);
    //alert(id);
    $.ajax({
      url: "<?php echo base_url('Common/getFBUpdInfo'); ?>",
      method: "POST",
      data: {
        id: id
      },
      success: function(result) {
        //alert(result);
        $('#fbupdinfofield').html(result);
      }
    })
  }

  function showToast(msg, ty) {
    var message = msg;
    var title = '';
    var type = ty;
    toastr[type](message, title, {
      positionClass: 'toast-top-center',
      closeButton: 'checked',
      progressBar: 'checked',
      newestOnTop: 'checked',
      rtl: $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl',
      timeOut: '5000'
    });
  }
</script>