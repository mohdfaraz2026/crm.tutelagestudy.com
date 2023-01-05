<style>
.icon-container {
  position: absolute;
  right: 10px;
  top: calc(60% - 1px);
}
.loader {
  position: relative;
  height: 20px;
  width: 20px;
  display: inline-block;
  animation: around 5.4s infinite;
}

@keyframes around {
  0% {
    transform: rotate(0deg)
  }
  100% {
    transform: rotate(360deg)
  }
}

.loader::after, .loader::before {
  content: "";
  background: white;
  position: absolute;
  display: inline-block;
  width: 100%;
  height: 100%;
  border-width: 2px;
  border-color: #333 #333 transparent transparent;
  border-style: solid;
  border-radius: 20px;
  box-sizing: border-box;
  top: 0;
  left: 0;
  animation: around 0.7s ease-in-out infinite;
}

.loader::after {
  animation: around 0.7s ease-in-out 0.1s infinite;
  background: transparent;
}
</style>
<div class="content-body">
  <div class="container">
    <div class="row">
      <div class="col-xl-12">
        <?php
          if($this->session->flashdata('smsg')){
        ?>
        <div class="alert alert-success solid alert-dismissible fade show">
          <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="mr-2"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
          <strong>Success!</strong> <?php echo $this->session->flashdata('smsg'); ?>
          <button type="button" class="close h-100" data-dismiss="alert" aria-label="Close"><span><i class="mdi mdi-close"></i></span></button>
        </div>
        <?php } ?>
        <div class="card">
          <div class="card-body">
            <div class="profile-tab">
              <div class="custom-tab-1">
                <ul class="nav nav-tabs">
                  <li class="nav-item"><a href="#about-me" data-toggle="tab" class="nav-link active show">About Me</a>
                  </li>
                  <li class="nav-item"><a href="#profile-settings" data-toggle="tab" class="nav-link">New Password</a>
                  </li>
                </ul>
                <div class="tab-content">
                  <div id="about-me" class="tab-pane fade active show">
                    <div class="profile-personal-info pt-3">
                      <h4 class="text-primary mb-4">Representative details</h4>
                      <div class="row mb-2">
                        <div class="col-3">
                          <h5 class="f-w-500">Name <span class="pull-right">:</span>
                          </h5>
                        </div>
                        <div class="col-9"><span><?php echo ucwords($agentd->name); ?></span>
                        </div>
                      </div>
                      <div class="row mb-2">
                        <div class="col-3">
                          <h5 class="f-w-500">Email <span class="pull-right">:</span>
                          </h5>
                        </div>
                        <div class="col-9"><span><?php echo $agentd->email; ?></span>
                        </div>
                      </div>
                      <div class="row mb-2">
                        <div class="col-3">
                          <h5 class="f-w-500">Phone No. <span class="pull-right">:</span></h5>
                        </div>
                        <div class="col-9"><span>+ <?php echo $agentd->mobile; ?></span>
                        </div>
                      </div>
                    </div>
                    <div class="profile-personal-info pt-3">
                      <h4 class="text-primary mb-4">Company information</h4>
                      <div class="row mb-2">
                        <div class="col-3">
                          <h5 class="f-w-500">Name <span class="pull-right">:</span>
                          </h5>
                        </div>
                        <div class="col-9"><span><?php echo $agentd->company_name; ?></span>
                        </div>
                      </div>
                      <div class="row mb-2">
                        <div class="col-3">
                          <h5 class="f-w-500">Email <span class="pull-right">:</span>
                          </h5>
                        </div>
                        <div class="col-9"><span><?php echo $agentd->company_email; ?></span>
                        </div>
                      </div>
                      <div class="row mb-2">
                        <div class="col-3">
                          <h5 class="f-w-500">Phone No. <span class="pull-right">:</span></h5>
                        </div>
                        <div class="col-9"><span>+ <?php echo $agentd->company_mobile; ?></span>
                        </div>
                      </div>
                      <div class="row mb-2">
                        <div class="col-3">
                          <h5 class="f-w-500">Company website URL <span class="pull-right">:</span>
                          </h5>
                        </div>
                        <div class="col-9"><span><?php echo $agentd->company_url; ?></span>
                        </div>
                      </div>
                      <div class="row mb-2">
                        <div class="col-3">
                          <h5 class="f-w-500">Territories of recruitment <span class="pull-right">:</span></h5>
                        </div>
                        <div class="col-9"><span><?php echo $agentd->territory; ?> <?php echo $agentd->territory2; ?> <?php echo $agentd->territory3; ?> <?php echo $agentd->territory4; ?> <?php echo $agentd->territory5; ?></span>
                        </div>
                      </div>
                    </div>
                    <div class="profile-personal-info pt-3">
                      <h4 class="text-primary mb-4">Company address to appear in Agent agreement</h4>
                      <div class="row mb-2">
                        <div class="col-3">
                          <h5 class="f-w-500">Name <span class="pull-right">:</span>
                          </h5>
                        </div>
                        <div class="col-9"><span><?php echo $agentd->company_addrs_name; ?></span>
                        </div>
                      </div>
                      <div class="row mb-2">
                        <div class="col-3">
                          <h5 class="f-w-500">Country <span class="pull-right">:</span>
                          </h5>
                        </div>
                        <div class="col-9"><span><?php echo $agentd->company_addrs_country; ?></span>
                        </div>
                      </div>
                      <div class="row mb-2">
                        <div class="col-3">
                          <h5 class="f-w-500">City <span class="pull-right">:</span></h5>
                        </div>
                        <div class="col-9"><span><?php echo $agentd->company_addrs_city; ?></span>
                        </div>
                      </div>
                      <div class="row mb-2">
                        <div class="col-3">
                          <h5 class="f-w-500">Street <span class="pull-right">:</span>
                          </h5>
                        </div>
                        <div class="col-9"><span><?php echo $agentd->company_addrs_street; ?></span>
                        </div>
                      </div>
                      <div class="row mb-2">
                        <div class="col-3">
                          <h5 class="f-w-500">Postal Code <span class="pull-right">:</span></h5>
                        </div>
                        <div class="col-9"><span><?php echo $agentd->company_addrs_pincode; ?></span>
                        </div>
                      </div>
                    </div>
                    <div class="profile-personal-info pt-3">
                      <h4 class="text-primary mb-4">Local office address</h4>
                      <div class="row mb-2">
                        <div class="col-3">
                          <h5 class="f-w-500">Name <span class="pull-right">:</span>
                          </h5>
                        </div>
                        <div class="col-9"><span><?php echo $agentd->local_addrs_name; ?></span>
                        </div>
                      </div>
                      <div class="row mb-2">
                        <div class="col-3">
                          <h5 class="f-w-500">Country <span class="pull-right">:</span>
                          </h5>
                        </div>
                        <div class="col-9"><span><?php echo $agentd->local_addrs_country; ?></span>
                        </div>
                      </div>
                      <div class="row mb-2">
                        <div class="col-3">
                          <h5 class="f-w-500">City <span class="pull-right">:</span></h5>
                        </div>
                        <div class="col-9"><span><?php echo $agentd->local_addrs_city; ?></span>
                        </div>
                      </div>
                      <div class="row mb-2">
                        <div class="col-3">
                          <h5 class="f-w-500">Street <span class="pull-right">:</span>
                          </h5>
                        </div>
                        <div class="col-9"><span><?php echo $agentd->local_addrs_street; ?></span>
                        </div>
                      </div>
                      <div class="row mb-2">
                        <div class="col-3">
                          <h5 class="f-w-500">Postal Code <span class="pull-right">:</span></h5>
                        </div>
                        <div class="col-9"><span><?php echo $agentd->local_addrs_pincode; ?></span>
                        </div>
                      </div>
                    </div>
                    <div class="profile-personal-info pt-3">
                      <h4 class="text-primary mb-4">Mailing address for express courier</h4>
                      <div class="row mb-2">
                        <div class="col-3">
                          <h5 class="f-w-500">Name <span class="pull-right">:</span>
                          </h5>
                        </div>
                        <div class="col-9"><span><?php echo $agentd->mail_addrs_name; ?></span>
                        </div>
                      </div>
                      <div class="row mb-2">
                        <div class="col-3">
                          <h5 class="f-w-500">Country <span class="pull-right">:</span>
                          </h5>
                        </div>
                        <div class="col-9"><span><?php echo $agentd->mail_addrs_country; ?></span>
                        </div>
                      </div>
                      <div class="row mb-2">
                        <div class="col-3">
                          <h5 class="f-w-500">City <span class="pull-right">:</span></h5>
                        </div>
                        <div class="col-9"><span><?php echo $agentd->mail_addrs_city; ?></span>
                        </div>
                      </div>
                      <div class="row mb-2">
                        <div class="col-3">
                          <h5 class="f-w-500">Street <span class="pull-right">:</span>
                          </h5>
                        </div>
                        <div class="col-9"><span><?php echo $agentd->mail_addrs_street; ?></span>
                        </div>
                      </div>
                      <div class="row mb-2">
                        <div class="col-3">
                          <h5 class="f-w-500">Postal Code <span class="pull-right">:</span></h5>
                        </div>
                        <div class="col-9"><span><?php echo $agentd->mail_addrs_pincode; ?></span>
                        </div>
                      </div>
                    </div>
                    
                    
                    <div class="profile-personal-info pt-3">
                      <h4 class="text-primary mb-4">Bank details</h4>
                      <div class="row mb-2">
                        <div class="col-3">
                          <h5 class="f-w-500">Bank account holder's name: <span class="pull-right">:</span>
                          </h5>
                        </div>
                        <div class="col-9"><span><?php echo $agentd->bank_ach_name; ?></span>
                        </div>
                      </div>
                      <div class="row mb-2">
                        <div class="col-3">
                          <h5 class="f-w-500">Bank Account number <span class="pull-right">:</span>
                          </h5>
                        </div>
                        <div class="col-9"><span><?php echo $agentd->bank_ac_number; ?></span>
                        </div>
                      </div>
                      <div class="row mb-2">
                        <div class="col-3">
                          <h5 class="f-w-500">Name of bank <span class="pull-right">:</span></h5>
                        </div>
                        <div class="col-9"><span><?php echo $agentd->bank_name; ?></span>
                        </div>
                      </div>
                      <div class="row mb-2">
                        <div class="col-3">
                          <h5 class="f-w-500">Bank Address <span class="pull-right">:</span>
                          </h5>
                        </div>
                        <div class="col-9"><span><?php echo $agentd->bank_address; ?></span>
                        </div>
                      </div>
                      <div class="row mb-2">
                        <div class="col-3">
                          <h5 class="f-w-500">Bank swift code<span class="pull-right">:</span></h5>
                        </div>
                        <div class="col-9"><span><?php echo $agentd->bank_code; ?></span>
                        </div>
                      </div>
                    </div>
                    
                  </div>
                  <div id="profile-settings" class="tab-pane fade">
                    <div class="pt-3" id="newpassword">
                      <div class="settings-form">
                        <div id="showSmsg"></div>
                        <h4 class="text-primary">New Password</h4>
                        <p>Use minimum 8 characters, preferably capital letters and numbers as well.</p>
                        <!-- <form> -->
                          <div class="form-row">
                            <div class="form-group col-md-6">
                              <label>Password:</label>
                              <input type="password" id="oldpass" name="oldpass" placeholder=" Enter Current Password" onBlur="checkPasswordOld()" class="form-control">
                              <div class="icon-container">
                                <i style="display:none;" id="loader" class="loader"></i>
                                <i style="display:none;color:green" id="check" class="fa fa-check" aria-hidden="true"></i>
                                <i style="display:none;color:red" id="cross" class="fa fa-times" aria-hidden="true"></i>
                              </div>
                              <label style="display:none;color:red" id="wrongPassErr">You entered wrong password.</label>
                            </div>
                          </div>
                          <div class="row">
                            <div class="form-group col-md-6">
                              <label>New Password</label>
                              <input type="password" id="newpass" name="newpass"  placeholder="Enter New Password" class="form-control">
                            </div>
                          </div>
                          <div class="row">
                            <div class="form-group col-md-6">
                              <label>Confirm New Password</label>
                              <input onBlur="matchPass()" type="password" id="cnewpass" name="cnewpass"  placeholder="Enter Confirm New Password" class="form-control">
                              <label style="color:red;display:none;" id="matchPassErr">Password not matched.</label>
                            </div>
                          </div>
                          <button onclick="updAgentPass()" class="btn btn-primary sweet-message" id="passBtn" type="submit" disabled>UPDATE PASSWORD</button>
                        <!-- </form> -->
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
  function checkPasswordOld() {
    $("#loader").show();
    var oldpass = $("#oldpass").val();
    //alert(oldpass);
    jQuery.ajax({
      url: "<?=base_url();?>/Agent/checkPasswordOld",
      data:{oldpass:oldpass},
      type: "POST",
      success:function(data){
        if(data==1){
          $("#loader").hide();
          $("#check").show();
          $("#cross").hide();
          $("#wrongPassErr").hide();
        }else{
          $("#loader").hide();
          $("#cross").show();
          $("#check").hide();
          $("#oldpass").val('');
          $("#wrongPassErr").show();
        }
      }
    });
  }
  function matchPass() {
    var oldpass = $("#oldpass").val();
    var newpass = $("#newpass").val();
    var cnewpass = $("#cnewpass").val();
    if(newpass!=cnewpass){
      $("#matchPassErr").show();
    }else{
      $("#matchPassErr").hide();
      if(oldpass!=''){
        $("#passBtn").prop('disabled',false);
      }
    }
  }
  function updAgentPass() {
    var cnewpass = $("#cnewpass").val();
    //alert(oldpass);
    jQuery.ajax({
      url: "<?=base_url();?>/Agent/updAgentPass",
      data:{cnewpass:cnewpass},
      type: "POST",
      success:function(data){
        //$("#showSmsg").html('<div class="alert alert-success solid alert-dismissible fade show"><svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="mr-2"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg><strong>Success!</strong> <?php echo $this->session->flashdata('smsg'); ?>
          <button type="button" class="close h-100" data-dismiss="alert" aria-label="Close"><span><i class="mdi mdi-close"></i></span></button></div>');
        location.reload(true);
        //setInterval(location.reload(), 10000);
      }
    });
  }
</script>