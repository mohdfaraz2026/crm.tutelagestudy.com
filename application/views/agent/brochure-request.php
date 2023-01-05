<div class="content-body">
  <!-- row -->
  <div class="col-xl-12 col-lg-12">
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
      <div class="card-header">
        <h4 class="card-title">Brochure Request</h4>
      </div>
      <div class="card-body">
        <div class="basic-form">
          <form action="<?php echo base_url('Agent/SendBrochureRequest'); ?>" method="post">
            <div class="form-row">
              <div class="form-group col-md-12">
                <label>How many brochures would you like to receive?</label>
                <input type="number" name="qty" max="1000" min="10" class="form-control" value="none">
              </div>
              <div class="form-group col-md-12">
                <label>Please indicate which address would you like us to send them to: </label>
                <select id="addrstype" name="addrstype" class="form-control">
                  <option value="4">Custom address</option>
                  <option value="1">Office address</option>
                  <option value="2">Local address</option>
                  <option value="3">Courier address</option>
                </select>
              </div>
            </div>
            <div class="form-row" id="addrsDiv">
              <div class="form-group col-md-12">
                <label>Provide a different address:</label>
                <input type="text" id="name" name="name" class="form-control" placeholder="Name">
              </div>
              <div class="form-group col-md-6">
                <label>Country</label>
                <select id="country" name="country" class="form-control">
                  <option value="">Select</option>
                  <?php
                    $oc = 'name';
                    $ov = 'ASC';
                    $tbl = 'tbl_country';
                    $groupby = 'name';
                    $country = $this->mm->getDataByGroup3($oc,$ov,$tbl,$groupby);
                    foreach ($country as $country) {
                  ?>
                  <option value="<?php echo $country->iso; ?>"><?php echo $country->name; ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="form-group col-md-6">
                <label>City</label>
                <input type="text" id="city" name="city" class="form-control" placeholder="City">
              </div>
              <div class="form-group col-md-6">
                <label>Adress</label>
                <input type="text" id="street" name="street" class="form-control" placeholder="Street and Number">
              </div>
              <div class="form-group col-md-6">
                <label>Zip</label>
                <input type="text" id="pincode" name="pincode" class="form-control" placeholder="Pin Code">
              </div>
            </div>
            <button type="submit" class="btn btn-primary">SEND REQUEST</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
  $(document).ready(function(){
   $('#addrstype').change(function(){
    var addrstype = $('#addrstype').val();
    //alert(addrstype);
    if(addrstype == 1){
      $('#name').val('<?php echo $agentd->company_addrs_name; ?>');
      $("#country").val("<?php echo $agentd->company_addrs_country; ?>").change();
      $('#city').val('<?php echo $agentd->company_addrs_city; ?>');
      $('#street').val('<?php echo $agentd->company_addrs_street; ?>');
      $('#pincode').val('<?php echo $agentd->company_addrs_pincode; ?>');
    }
    if(addrstype == 2){
      $('#name').val('<?php echo $agentd->local_addrs_name; ?>');
      $("#country").val("<?php echo $agentd->local_addrs_country; ?>").change();
      $('#city').val('<?php echo $agentd->local_addrs_city; ?>');
      $('#street').val('<?php echo $agentd->local_addrs_street; ?>');
      $('#pincode').val('<?php echo $agentd->local_addrs_pincode; ?>');
    }
    if(addrstype == 3){
      $('#name').val('<?php echo $agentd->mail_addrs_name; ?>');
      $("#country").val("<?php echo $agentd->mail_addrs_country; ?>").change();
      $('#city').val('<?php echo $agentd->mail_addrs_city; ?>');
      $('#street').val('<?php echo $agentd->mail_addrs_street; ?>');
      $('#pincode').val('<?php echo $agentd->mail_addrs_pincode; ?>');
    }
    if(addrstype == 4){
      $('#name').val('');
      $("#country").val('').change();
      $('#city').val('');
      $('#street').val('');
      $('#pincode').val('');
    }
    if(addrstype != 4){
      $('#addrsDiv').hide();
    }else{
      $('#addrsDiv').show();
    }
    
   });
  });
</script>