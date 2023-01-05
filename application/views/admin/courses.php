    <main class="content">
      <div class="container-fluid p-0">
        
        <script>
          // window.setTimeout(function() {
          // window.location = 'main.php?Campus';
          // }, 2500);
        </script>
        <?php
          if($this->session->flashdata('smsg')){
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
        <?php 
          if($this->uri->segment(3)=='update'){
            $formv->form = 1;
          }else{
            $col = 'uri';
            $val = $this->uri->segment(2);
            $tbl = 'tbl_uri';
            $formv = $this->mm->getAllData3($col,$val,$tbl);
          }
        ?>
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <div class="card-header" style="background-color:#fff">
                <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"><?php 
                    echo $this->uri->segment(3)=='update'? 'Update' :'Add';
                  ?> Course</h5>
                <div style="display:<?php echo $this->uri->segment(3)=='update'?'none':'inline-block' ?>;float:right;" class="mb-3">
                  <?php if($formv->form==0){ ?>
                  <a href="<?php echo base_url("Admin/updateForm1/"); ?><?php echo $formv->form==0?1:0 ?>/<?php echo $this->uri->segment(2); ?>" data-toggle="tooltip" class="btn btn-outline-danger plus" title="Maximize"><i class="align-middle" data-feather="plus"></i></a>
                  <?php }elseif($formv->form==1){ ?>
                  <a href="<?php echo base_url("Admin/updateForm1/"); ?><?php echo $formv->form==0?1:0 ?>/<?php echo $this->uri->segment(2); ?>" data-toggle="tooltip" class="btn btn-outline-danger minus" title="Minimize"><i class="align-middle" data-feather="minus"></i></a>
                  <?php } ?>
                </div>
              </div>
              <div class="card-body mydiv" style="display:<?php if($formv->form==0){echo 'none';} ?>;">
                <?php 
                  if($this->uri->segment(3)=='update'){
                    echo form_open_multipart ('Admin/updateCourses/'.$this->uri->segment(5)); 
                ?>
                <input type="hidden" name="id" value="<?php echo $this->uri->segment(4);?>">
                <?php 
                  }else{
                    echo form_open_multipart ('Admin/addCourses'.$this->uri->segment(3));
                  }
                ?>
                  <div class="row">

                    <div class="form-group col-md-4">
                      <label class="form-label sr-only" for="sg">Subject</label>
                      <select class="form-control mb-2 mr-sm-2 select2" id="sg" name="sg" placeholder="Enter Campus Type" required>
                        <option value="">Select Subject..</option>
                        <?php
                          foreach($majorsub as $row){
                        ?>
                        <option value="<?php echo $row->id;?>" <?php $cls = $this->uri->segment(3)=='update'? $rec->sgid :''; if($cls==$row->id){echo 'Selected';}?><?php if($this->uri->segment(3)!='' || $this->uri->segment(3)!='update'){$sgu = str_replace("-", " ", $this->uri->segment(3));if($sgu==$row->id){echo 'Selected';}} ?>><?php echo $row->name;?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-4">
                      <label class="form-label sr-only" for="subject">Specialization</label>
                      <select class="form-control mb-2 mr-sm-2 select2" id="subject" name="subject" required>
                        <option value="">Select Specialization..</option>
                        <?php if($this->uri->segment(3)=='update'){ ?>
                        <option value="<?php echo $rec->subjectid;?>" Selected><?php echo $rec->subject;?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-4">
                      <label class="form-label sr-only" for="coursename">Course Name</label>
                      <input type="text" class="form-control mb-2 mr-sm-2" id="coursename" name="coursename" placeholder="Enter Course Name" value="<?php echo $this->uri->segment(3)=='update'? $rec->coursename :'';?>" >
                    </div>

                    <div class="form-group col-md-4">
                      <label class="form-label sr-only" for="level">Education Level</label>
                      <select class="form-control mb-2 mr-sm-2 select2" id="level" name="level" placeholder="Select Education level" required>
                        <option value="">Select Education level</option>
                        <option <?php $cls = $this->uri->segment(3)=='update'? $rec->level :''; if($cls=='CERTIFICATE'){echo 'Selected';}?>>CERTIFICATE</option>
                        <option <?php $cls = $this->uri->segment(3)=='update'? $rec->level :''; if($cls=='PRE-UNIVERSITY'){echo 'Selected';}?>>PRE-UNIVERSITY</option>
                        <option <?php $cls = $this->uri->segment(3)=='update'? $rec->level :''; if($cls=='DIPLOMA'){echo 'Selected';}?>>DIPLOMA</option>
                        <option <?php $cls = $this->uri->segment(3)=='update'? $rec->level :''; if($cls=='UNDER-GRADUATE'){echo 'Selected';}?>>UNDER-GRADUATE</option>
                        <option <?php $cls = $this->uri->segment(3)=='update'? $rec->level :''; if($cls=='POST-GRADUATE'){echo 'Selected';}?>>POST-GRADUATE</option>
                        <option <?php $cls = $this->uri->segment(3)=='update'? $rec->level :''; if($cls=='PHD-DOCTORATE'){echo 'Selected';}?>>PHD-DOCTORATE</option>
                      </select>
                    </div>

                    <!-- <div class="form-group col-md-4">
                      <label class="form-label sr-only" for="files">Upload Image</label>
                      <input type="file" onChange="validate(this.value)" class="form-control mb-2 mr-sm-2 files" id="files" name="files" value="" multiple <?php echo $this->uri->segment(3)=='update'? 'required' :'required';?>>
                      <span id="imageFileError" style="color:#000;font-weight:700"></span><span id="imageFileError2" style="color:#000;font-weight:700"></span>
                    </div> -->

                    <!-- <div class="form-group col-md-12">
                      <label class="form-label sr-only" for="shortnote">Short Note </label>
                      <textarea rows="6" class="form-control mb-2 mr-sm-2" id="shortnote" name="shortnote" placeholder="Enter description"><?php echo $this->uri->segment(3)=='update'? $rec->shortnote :'';?></textarea>
                    </div> -->

                    <div class="form-group col-md-4">
                      
                      <button type="submit" class="btn btn-primary mb-2">
                        <?php
                          echo $this->uri->segment(3)=='update'? 'Update' :'Add';
                        ?>
                      </button>
                      
                    </div>
                  </div>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Course</h5>
                <div style="display:inline-block;float:right;" class="mb-3">
                  <a onclick="return confirm('Are you sure?')" href="<?php echo base_url("Admin/Delete/tbl_courses/".$this->uri->segment(2)) ?>" data-toggle="tooltip" class="btn btn-outline-danger" title="Delete"><i class="fas fa-trash"></i> Empty Table</a>
                </div>
              </div>
              <div class="card-body">
                <table id="datatables-basic" class="table table-striped" style="width:100%">
                  <thead>
                    <tr>
                      <th>S.No.</th>
                      <th>Course</th>
                      <th>Specialization</th>
                      <th>Subject</th>
                      <th>Level</th>
                      <!-- <th>Image</th>
                      <th>Short Note</th> -->
                      <!-- <th>Status</th> -->
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                      $i=1;
                      foreach($courses as $row){
                    ?>
                    <tr>
                      <td><?php echo $i; $i++; ?></td>
                      <td><?php echo $row->coursename; ?></td>
                      <td><?php echo $row->subject; ?></td>
                      <td><?php echo $row->sg; ?></td>
                      <td><?php echo $row->level; ?></td>
                      <!-- <td><img src="<?php echo base_url('assets/uploadFiles/study') ?>/<?php echo $row->imgpath; ?>" height="100" width="100"></td>
                      <td>
                        <textarea><?php echo $row->shortnote; ?></textarea>
                      </td> -->
                      <td>
                        <a onclick="return confirm('Are you sure?')" href="<?php echo base_url("Admin/DeleteCourses/") ?><?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
                        <a href="<?php echo base_url("Admin/Courses") ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
                      </td>
                    </tr>
                    <?php } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
    <script>
      $(document).ready(function(){

       $('#sg').change(function(){
        var sgid = $('#sg').val();
        if(sgid != '')
        {
         $.ajax({
          url:"<?php echo base_url(); ?>Admin/fetch_subject",
          method:"POST",
          data:{sgid:sgid},
          success:function(data)
          {
           $('#subject').html(data);
          }
         });
        }
        else
        {
         $('#subject').html('<option value="">Select Subject</option>');
        }
       });
       
      });
    </script>

    <script>
      function validate(file) {
        var ext = file.split(".");
        ext = ext[ext.length-1].toLowerCase();      
        var arrayExtensions = ["jpg" , "jpeg" , "png"];

        if (arrayExtensions.lastIndexOf(ext) == -1) {
            //alert("Wrong extension type.");
            $("#imageFileError2").html("<p style='color:#FF0000'>Wrong extension type. Only jpg , jpeg and png allowed.</p>");
            $(".files").val("");
        }else{
          $("#imageFileError2").html("");
        }
      }
    </script>
    <script>
      $(document).ready(function(){
        $("#files").change(function(){
          $("#imageFileError").html("");
          $(".files").css("border-color","#F0F0F0");
          var file_size = $('#files')[0].files[0].size;
          if(file_size>204800) {
            $("#imageFileError").html("<p style='color:#FF0000'>File should be maximum of 200kb.</p>");
            $(".files").css("border-color","#FF0000");
            $(".files").val("");
            return false;
          }
          return true;
        });
      });
    </script>