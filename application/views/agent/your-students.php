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
      <div class="card-body">
        <div class="profile-tab">
          <div class="custom-tab-1">
            <ul class="nav nav-tabs">
              <li class="nav-item"><a href="#about-me" data-toggle="tab" class="nav-link active show">Add Student</a>
              </li>
              <li class="nav-item"><a href="#profile-settings" data-toggle="tab" class="nav-link">Upload CSV</a>
              </li>
              <li class="nav-item"><a href="#list" data-toggle="tab" class="nav-link">List</a>
              </li>
            </ul>
            <div class="tab-content">
              <div id="about-me" class="tab-pane fade active show">
                <br>
                <div class="basic-form">
                  <form action="<?php echo base_url('Agent/addStudentLeads'); ?>" method="post">
                    <div class="form-row" id="addrsDiv">
                      <div class="form-group col-md-4">
                        <label>Name</label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="Name" required>
                      </div>
                      <div class="form-group col-md-4">
                        <label>father</label>
                        <input type="text" id="father" name="father" class="form-control" placeholder="father">
                      </div>
                      <div class="form-group col-md-4">
                        <label>mother</label>
                        <input type="text" id="mother" name="mother" class="form-control" placeholder="mother">
                      </div>
                      <div class="form-group col-md-4">
                        <label>email</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="email" required>
                        <label style="color:red;display:none;" id="emailError">This email already exist.</label>
                      </div>
                      <div class="form-group col-md-4">
                        <label>mobile</label>
                        <input type="text" id="mobile" name="mobile" class="form-control" placeholder="mobile" required>
                        <label style="color:red;display:none;" id="mobileError">This mobile already exist.</label>
                      </div>
                      <div class="form-group col-md-4">
                        <label>city</label>
                        <input type="text" id="city" name="city" class="form-control" placeholder="city">
                      </div>
                      <div class="form-group col-md-4">
                        <label>state</label>
                        <input type="text" id="state" name="state" class="form-control" placeholder="state">
                      </div>
                      <div class="form-group col-md-4">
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
                      <div class="form-group col-md-4">
                        <label>intrested course</label>
                        <input type="text" id="intrested_course" name="intrested_course" class="form-control" placeholder="intrested course">
                      </div>
                    </div>
                    <button type="submit" class="btn btn-primary">SEND REQUEST</button>
                  </form>
                </div>
              </div>
              <div id="profile-settings" class="tab-pane fade">
                <br>
                <div class="table-responsive">
                  <h4 class="card-title">CSV Format</h4>
                  <table class="table table-responsive-md">
                    <thead>
                      <tr>
                        <td><b>name</b></td>
                        <td><b>father</b></td>
                        <td><b>mother</b></td>
                        <td><b>email</b></td>
                        <td><b>mobile</b></td>
                        <td><b>city</b></td>
                        <td><b>state</b></td>
                        <td><b>country</b></td>
                        <td><b>course</b></td>
                      </tr>
                    </thead>
                  </table>
                  <br>
                  <h4 class="card-title">Note :</h4>
                  <h5>1. Field name should be in small letter.</h5>
                  <h5>2. For country use iso code (Ex. IN FOR INDIA).</h5>
                  <h5>3. Mobile number with country code.</h5>
                </div><br><br>
                <div class="basic-form custom_file_input">
                  <form method="post" id="import_csv" enctype="multipart/form-data">
                    <div class="input-group">
                      <div class="custom-file">
                        <input type="file" name="csv_file" id="csv_file" class="custom-file-input" required accept=".csv">
                        <label class="custom-file-label">Choose file</label>
                      </div>
                    </div>
                    <br>
                    <div class="form-group row">
                      <div class="col-sm-12">
                        <button type="submit" id="import_csv_btn" class="btn btn-primary">UPLOAD</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
              <div id="list" class="tab-pane fade">
                <br>
                <div class="table-responsive">
                  <table id="example2" class="display" style="width:100%">
                    <thead>
                      <tr>
                        <th>name</th>
                        <th>father</th>
                        <th>mother</th>
                        <th>email</th>
                        <th>mobile</th>
                        <th>city</th>
                        <th>state</th>
                        <th>country</th>
                        <th>course</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                        $where = array('userid' => $this->session->userdata('agentid') );
                        $agentlead = $this->mm->getAllData7($where,'tbl_users');
                        foreach($agentlead as $row){
                      ?>
                      <tr>
                        <td><?php echo $row->name ?></td>
                        <td><?php echo $row->father ?></td>
                        <td><?php echo $row->mother ?></td>
                        <td><?php echo $row->email ?></td>
                        <td><?php echo $row->mobile ?></td>
                        <td><?php echo $row->city ?></td>
                        <td><?php echo $row->state ?></td>
                        <td><?php echo $row->country ?></td>
                        <td><?php echo $row->intrested_course ?></td>
                      </tr>
                      <?php } ?>
                    </tbody>
                  </table>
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
  $(document).ready(function(){
    $('#import_csv').on('submit', function(event){
      event.preventDefault();
      $.ajax({
        url:"<?php echo base_url(); ?>Agent/import",
        method:"POST",
        data:new FormData(this),
        contentType:false,
        cache:false,
        processData:false,
        beforeSend:function(){
          $('#import_csv_btn').html('Importing...');
        },
        success:function(data)
        {
          $('#import_csv')[0].reset();
          $('#import_csv_btn').attr('disabled', false);
          $('#import_csv_btn').html('Import Done');
        }
      })
    });
    
  });
</script>
<script>
  $(document).ready(function(){
   $('#email').change(function(){
    var email = $('#email').val();
    //alert(email);
    if(email!=''){
      $.ajax({
        url: '<?= base_url() ?>/Agent/emailCheck',
        type: 'post',
        data: {email:email},
        success: function(response){
          if(response>=1){
            $('#email').val('');
            $('#emailError').show();
          }else if(response==0){
            $('#emailError').hide();
          }
        }
      });
    }
   });
  });
  $(document).ready(function(){
   $('#mobile').change(function(){
    var mobile = $('#mobile').val();
    //alert(email);
    if(mobile!=''){
      $.ajax({
        url: '<?= base_url() ?>/Agent/mobileCheck',
        type: 'post',
        data: {mobile:mobile},
        success: function(response){
          if(response>=1){
            $('#mobile').val('');
            $('#mobileError').show();
          }else if(response==0){
            $('#mobileError').hide();
          }
        }
      });
    }
   });
  });
  
</script>