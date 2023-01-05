<script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
<script type="text/javascript" src="<?php echo base_url('assets/'); ?>ckeditor/adapters/jquery.js"></script>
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
								echo $this->uri->segment(3)=='update'? 'Update' :'New';
							?> Email</h5>
							<div style="display:<?php echo $this->uri->segment(3)=='update'?'none':'inline-block' ?>;float:right;" class="mb-3">
								<?php if($formv->form==0){ ?>
								<a href="<?php echo base_url("Admin/updateForm1/"); ?><?php echo $formv->form==0?1:0 ?>/<?php echo $this->uri->segment(2); ?>" data-toggle="tooltip" class="btn btn-outline-danger plus" title="Maximize"><i class="align-middle" data-feather="plus"></i></a>
								<?php }elseif($formv->form==1){ ?>
								<a href="<?php echo base_url("Admin/updateForm1/"); ?><?php echo $formv->form==0?1:0 ?>/<?php echo $this->uri->segment(2); ?>" data-toggle="tooltip" class="btn btn-outline-danger minus" title="Minimize"><i class="align-middle" data-feather="minus"></i></a>
								<?php } ?>
							</div>
						</div>
						<div class="row mydiv" style="display:<?php if($formv->form==0){echo 'none';} ?>;">
							<div class="col-md-12">
								<div class="card-body">
									<?php 
										if($this->uri->segment(3)=='update'){
											echo form_open_multipart ('Admin/updateSenderEmail/'); 
									?>
		 							<input type="hidden" name="id" value="<?php echo $this->uri->segment(4);?>">
									<?php 
										}else{
		  								echo form_open_multipart ('Admin/addSenderEmail/');
										}
		  						?>
									<div class="row">
									
	                  <div class="form-group col-md-6 col-sm-12">
											<label class="form-label sr-only" for="sender_name"></label>
											<input name="sender_name" placeholder="Enter Name" class="form-control" type="text" id="sender_name" value="<?php echo $this->uri->segment(3)=='update'? $rec->sender_name :'';?>">
										</div>
										<div class="form-group col-md-6 col-sm-12">
											<label class="form-label sr-only" for="email"></label>
											<input name="email" placeholder="Enter Email" class="form-control" type="text" id="email" value="<?php echo $this->uri->segment(3)=='update'? $rec->email :'';?>">
										</div>
										

										<div class="form-group col-md-4">
											
											<button type="submit" class="btn btn-primary mb-2">
												<?php
													echo $this->uri->segment(3)=='update'? 'Update' :'Save';
												?>
											</button>
											
										</div>
									</div>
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
							<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Email List</h5>

						</div>
						<div class="card-body">
							<table style="font-size:small" id="datatables-basic" class="table table-striped">
								<thead>
									<tr>
										<th>S.No.</th>
										<th>Name</th>
										<th>Email</th>
										<th>Is Default</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									<?php
										$i=1;
										foreach($senderemail as $row){
									?>
									<tr>
										<td><?php echo $i; $i++; ?></td>
										<td><?php echo $row->email; ?></td>
										<td><?php echo $row->sender_name; ?></td>
										<td>
											<?php if($row->is_default == 1){ ?>
											<span class="badge badge-success">Default</span>
											<?php }elseif($row->is_default == 0){ ?>
											<a href="<?php echo base_url("Admin/SetDefaultEmail") ?>/<?php echo $row->id; ?>" data-toggle="tooltip" title="Click to set as default signature">
												<span class="badge badge-danger">Make default</span>
											</a>
											<?php } ?>
										</td>
										<td>
											<a onclick="return confirm('Are you sure?')" href="<?php echo base_url("Admin/DeleteSenderEmail/") ?>/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
											<a href="<?php echo base_url("Admin/SenderEmail") ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
	<script type="text/javascript">
		
		CKEDITOR.replace('signature');
	</script>
	<script>
		function CopyData(){
			var signature = CKEDITOR.instances['signature'].getData();
			$(".preview").html(signature);
		}
		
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