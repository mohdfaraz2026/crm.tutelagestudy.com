
	<main class="content">
		<div class="container-fluid p-0">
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
			<?php $this->load->view('admin/uheader'); ?>
			<?php 
				if($this->uri->segment(5)=='update'){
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
									echo $this->uri->segment(5)=='update'? 'Update' :'Add';
								?> Courses </h5>
							<div style="display:<?php echo $this->uri->segment(5)=='update'?'none':'inline-block' ?>;float:right;" class="mb-3">
								<?php if($formv->form==0){ ?>
								<a href="<?php echo base_url("Admin/updateForm2/"); ?><?php echo $formv->form==0?1:0 ?>/<?php echo $this->uri->segment(2); ?>/<?php echo $this->uri->segment(3); ?>/<?php echo $this->uri->segment(4); ?>" data-toggle="tooltip" class="btn btn-outline-danger plus" title="Maximize"><i class="align-middle" data-feather="plus"></i></a>
								<?php }elseif($formv->form==1){ ?>
								<a href="<?php echo base_url("Admin/updateForm2/"); ?><?php echo $formv->form==0?1:0 ?>/<?php echo $this->uri->segment(2); ?>/<?php echo $this->uri->segment(3); ?>/<?php echo $this->uri->segment(4); ?>" data-toggle="tooltip" class="btn btn-outline-danger minus" title="Minimize"><i class="align-middle" data-feather="minus"></i></a>
								<?php } ?>
							</div>
						</div>
						<div class="card-body mydiv" style="display:<?php if($formv->form==0){echo 'none';} ?>;">
							<?php 
								if($this->uri->segment(5)=='update'){
									echo form_open_multipart ('Admin/updateUCourses/'.$this->uri->segment(3).'/'.$this->uri->segment(4)); 
							?>
 							<input type="hidden" name="id" value="<?php echo $this->uri->segment(6);?>">
							<?php 
								}else{
  								echo form_open_multipart ('Admin/addUCourses/'.$this->uri->segment(3).'/'.$this->uri->segment(4));
								}
  						?>
								<div class="row">
									
									<div class="form-group col-md-4">
                    <label class="form-label sr-only" for="sg">Major Subject</label>
              			<select class="form-control mb-2 mr-sm-2 select2" data-toggle="select2"  id="sg" name="sg" required>
                      <option value="">Select Subject..</option>
                      <?php
                        foreach($SubjectGroup as $row){
                      ?>
                      <option value="<?php echo $row->id;?>" <?php $cls = $this->uri->segment(5)=='update'? $rec->sgid :''; if($cls==$row->id){echo 'Selected';}?>><?php echo $row->name;?></option>
                      <?php } ?>
                    </select>
                  </div>
									<div class="form-group col-md-4">
                    <label class="form-label sr-only" for="subject">Subject</label>
                    <select class="form-control mb-2 mr-sm-2 select2" id="subject" name="subject" required>
                      <?php if($this->uri->segment(5)=='update'){ ?>
                      <option value="<?php echo $rec->subjectid;?>"><?php echo $rec->subject;?></option>
                      <?php } ?>
                      <option value="">Select Specialization..</option>
                    </select>
                  </div>
                  <div class="form-group col-md-4">
                    <label class="form-label sr-only" for="course_name">
                    Course</label>
                    <select class="form-control mb-2 mr-sm-2 select2" id="course_name" name="course_name" onchange="showDiv()" required>
                      <?php if($this->uri->segment(5)=='update'){ ?>
                      <option value="<?php echo $rec->courseid;?>"><?php echo $rec->course_name;?></option>
                      <?php } ?>
                      <option value="">Select Course..</option>
                    </select>
                  </div>
                  <div id="custumCourse" class="form-group col-md-4" style="display: none">
										<label class="form-label sr-only" for="duration">Add Custom Course</label>
										<input name="cuscourse" placeholder="Add New" class="form-control" type="text" id="cuscourse">
									</div>
									<div class="form-group col-md-4">
										<label class="form-label sr-only" for="level">Education Level</label>
										<select class="form-control mb-2 mr-sm-2 select2" id="level" name="level" placeholder="Select Education level" required>
											<option value="">Select Education level</option>
											<option <?php $cls = $this->uri->segment(5)=='update'? $rec->level :''; if($cls=='CERTIFICATE'){echo 'Selected';}?>>CERTIFICATE</option>
											<option <?php $cls = $this->uri->segment(5)=='update'? $rec->level :''; if($cls=='PRE-UNIVERSITY'){echo 'Selected';}?>>PRE-UNIVERSITY</option>
											<option <?php $cls = $this->uri->segment(5)=='update'? $rec->level :''; if($cls=='DIPLOMA'){echo 'Selected';}?>>DIPLOMA</option>
											<option <?php $cls = $this->uri->segment(5)=='update'? $rec->level :''; if($cls=='UNDER-GRADUATE'){echo 'Selected';}?>>UNDER-GRADUATE</option>
											<option <?php $cls = $this->uri->segment(5)=='update'? $rec->level :''; if($cls=='POST-GRADUATE'){echo 'Selected';}?>>POST-GRADUATE</option>
											<option <?php $cls = $this->uri->segment(5)=='update'? $rec->level :''; if($cls=='PHD-DOCTORATE'){echo 'Selected';}?>>PHD-DOCTORATE</option>
										</select>
									</div>
									
									<div class="form-group col-md-4">
										<label class="form-label sr-only" for="duration">duration</label>
										<input type="text" class="form-control mb-2 mr-sm-2" id="duration" name="duration" placeholder="Enter Duration" value="<?php echo $this->uri->segment(5)=='update'? $rec->duration :'';?>" >
									</div>
									<div class="form-group col-md-4">
										<label class="form-label sr-only" for="study_mode">Study Mode</label>
										<select class="form-control mb-2 mr-sm-2 select2" id="study_mode" name="study_mode" placeholder="Select study mode" required>
											<option value="">Select study mode</option>
											<option <?php $cls = $this->uri->segment(5)=='update'? $rec->study_mode :''; if($cls=='FULL TIME'){echo 'Selected';}?>>FULL TIME</option>
											<option <?php $cls = $this->uri->segment(5)=='update'? $rec->study_mode :''; if($cls=='PART TIME'){echo 'Selected';}?>>PART TIME</option>
											<option <?php $cls = $this->uri->segment(5)=='update'? $rec->study_mode :''; if($cls=='ONLINE'){echo 'Selected';}?>>ONLINE</option>
											
										</select>
									</div>
									<div class="form-group col-md-4">
										<label class="form-label sr-only" for="intake">intake</label>
										<input type="text" class="form-control mb-2 mr-sm-2" id="intake" name="intake" placeholder="Enter Intake" value="<?php echo $this->uri->segment(5)=='update'? $rec->intake :'';?>" >
									</div>
									<div class="form-group col-md-4">
										<label class="form-label sr-only" for="tution_fee">tution_fee</label>
										<input type="text" class="form-control mb-2 mr-sm-2" id="tution_fee" name="tution_fee" placeholder="Enter fees" value="<?php echo $this->uri->segment(5)=='update'? $rec->tution_fee :'';?>" >
									</div>
								
									<!-- <div class="form-group col-md-12">
										<label class="form-label sr-only" for="coverview">Short Note </label>
										<textarea rows="6" class="form-control mb-2 mr-sm-2" id="coverview" name="coverview" placeholder="Enter Overview"><?php echo $this->uri->segment(5)=='update'? $rec->coverview :'';?></textarea>
									</div> -->

									

									<div class="form-group col-md-4">
										
										<button type="submit" class="btn btn-primary mb-2">
											<?php
												echo $this->uri->segment(5)=='update'? 'Update' :'Add';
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
							<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Course List</h5>

						</div>
						<div class="card-body">
							<table style="font-size:small" id="datatables-basic" class="table table-striped">
								<thead>
									<tr>
										<th>S.No.</th>
										<th>Course Name</th>
										<th>Level</th>
										<th>Subject</th>
										<th>Specialization</th>
										<th>Duration</th>
										<th>Study Mode</th>
										<th>Intake</th>
										<th>Fees</th>
										<th>Content</th>
										<!-- <th>Status</th> -->
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									<?php
										$i=1;
										foreach($unicourse as $row){
									?>
									<tr>
										<td><?php echo $i; $i++; ?></td>
										<td><?php echo $row->course_name; ?></td>
										<td><?php echo $row->level; ?></td>
										<td><?php echo $row->sg; ?></td>
										<td><?php echo $row->subject; ?></td>
										<td><?php echo $row->duration; ?></td>
										<td><?php echo $row->study_mode; ?></td>
										<td><?php echo $row->intake; ?></td>
										<td><?php echo $row->tution_fee; ?></td>
										<td><a href="<?php echo base_url("Admin/UCContent") ?>/<?php echo $row->id; ?>/<?php echo $row->u_id.'_'.$row->uname.'_'.$row->slug; ?>" data-toggle="tooltip" class="btn btn-outline-warning btn-sm" title="Go to content"><i class="align-middle" data-feather="eye"></i></a></td>
										<td>
											<a onclick="return confirm('Are you sure?')" href="<?php echo base_url("Admin/DeleteUCourses/") ?><?php echo $this->uri->segment(3).'/'.$this->uri->segment(4) ?>/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
											<a href="<?php echo base_url("Admin/UCourses/") ?><?php echo $this->uri->segment(3).'/'.$this->uri->segment(4) ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
       $('#subject').html('<option value="">Select Specialization</option>');
      }
     }); 

     $('#subject').change(function(){
      var sid = $('#subject').val();
      if(sid != '')
      {
       $.ajax({
        url:"<?php echo base_url(); ?>Admin/fetch_course",
        method:"POST",
        data:{sid:sid},
        success:function(data)
        {
         $('#course_name').html(data);
        }
       });
      }
      else
      {
       $('#course_name').html('<option value="">Select Course</option>');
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
	<script type="text/javascript">
		
		CKEDITOR.replace('coverview');
	</script>
	<script type="text/javascript">
		function showDiv(){
			if(document.getElementById("course_name").value=="empty"){
				document.getElementById("custumCourse").style.display="block";
			}else{
				document.getElementById("custumCourse").style.display="none";
			}
		}
	</script>