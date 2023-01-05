
		<main class="content">
			<div class="container-fluid p-0">
				
				<script>
					// window.setTimeout(function() {
					// window.location = 'main.php?Media';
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
				<div class="row">
					<div class="col-md-12">
						<div class="card">
							<div class="card-header" style="background-color:#fff">
								<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"><?php 
										echo $this->uri->segment(3)=='update'? 'Update' :'Add';
									?> Media</h5>
								<div style="display:inline-block;float:right;" class="mb-3">
									
									<button style="display:none;" id="show" data-toggle="tooltip" class="btn btn-outline-danger plus" title="Maximize"><i class="align-middle" data-feather="plus"></i></button>
									<button id="hide" data-toggle="tooltip" class="btn btn-outline-danger minus" title="Minimize"><i class="align-middle" data-feather="minus"></i></button>
								</div>
							</div>
							<div class="card-body mydiv">
								<?php 
									if($this->uri->segment(3)=='update'){
										echo form_open_multipart ('Admin/updateMedia'); 
								?>
	 							<input type="hidden" name="id" value="<?php echo $this->uri->segment(4);?>">
								<?php 
									}else{
	  								echo form_open_multipart ('Admin/addMedia');
									}
	  						?>
									<div class="row">

										<div class="form-group col-md-4">
											<label class="form-label sr-only" for="title">Title</label>
											<input type="text" class="form-control mb-2 mr-sm-2" id="title" name="title" placeholder="Enter title" value="<?php echo $this->uri->segment(3)=='update'? $rec->title :'';?>" >
										</div>

										<div class="form-group col-md-4">
											<label class="form-label sr-only" for="files">Upload Image</label>
											<input type="file" onChange="validate(this.value)" class="form-control mb-2 mr-sm-2 files" id="files" name="files" value="" multiple <?php echo $this->uri->segment(3)=='update'? '' :'required';?>>
											<span id="imageFileError" style="color:#000;font-weight:700"></span><span id="imageFileError2" style="color:#000;font-weight:700"></span>
										</div>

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
								<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Media</h5>

							</div>
							<div class="card-body">
								<table id="datatables-basic" class="table table-striped" style="width:100%">
									<thead>
										<tr>
											<th>S.No.</th>
											<th>Title</th>
											<th>Video</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
										<?php
											$i=1;

											foreach($Media as $row){
										?>
										<tr>
											<td><?php echo $i; $i++; ?></td>
											<td><?php echo $row->title; ?></td>
											<td>
												<img src="<?php echo base_url('assets/uploadFiles/Media') ?>/<?php echo $row->imgpath; ?>" height="100" width="100">
											</td>
											<td>
												<a onclick="return confirm('Are you sure?')" href="<?php echo base_url("Admin/DeleteMedia/") ?><?php echo $row->id; ?>/<?php echo $row->imgpath; ?>" data-toggle="tooltip" class="btn btn-danger" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
												<a href="<?php echo base_url("Admin/Media") ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-primary" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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