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
							?> News</h5>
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
								echo form_open_multipart ('Admin/updateUNews/'.$this->uri->segment(3).'/'.$this->uri->segment(4)); 
						?>
							<input type="hidden" name="id" value="<?php echo $this->uri->segment(6);?>">
						<?php 
							}else{
								echo form_open_multipart ('Admin/addUNews/'.$this->uri->segment(3).'/'.$this->uri->segment(4));
							}
						?>
						<div class="row">
							
							<div class="form-group col-md-4">
								<label class="form-label sr-only" for="headline">Headline</label>
								<input type="text" class="form-control mb-2 mr-sm-2" id="headline" name="headline" placeholder="Enter headline" value="<?php echo $this->uri->segment(5)=='update'? $rec->headline :'';?>" >
							</div>
							<div class="form-group col-md-4">
								<label class="form-label sr-only" for="files">Upload Image</label>
								<input type="file" onChange="validate(this.value)" class="form-control mb-2 mr-sm-2 files" id="files" name="files" value="" multiple <?php echo $this->uri->segment(5)=='update'? '' :'required';?>>
								<span id="imageFileError" style="color:#000;font-weight:700"></span><span id="imageFileError2" style="color:#000;font-weight:700"></span>
							</div>
							<div class="form-group col-md-12">
								<label class="form-label" for="description"><h3>Desctiption</h3> </label>
								<textarea rows="12" class="form-control mb-2 mr-sm-2" id="description" name="description" placeholder="Enter description"><?php echo $this->uri->segment(5)=='update'? $rec->description :'';?></textarea>
							</div>
							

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
						<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> News List</h5>
					</div>
					<div class="card-body">
						<table id="datatables-basic" class="table table-striped" style="width:100%">
							<thead>
								<tr>
									<th>S.No.</th>
									<th>Headline</th>
									<th>Image</th>
									<th>Description</th>
									
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
									$i=1;
									foreach($unews as $row){
								?>
								<tr>
									<td><?php echo $i; $i++; ?></td>
									<td><?php echo $row->headline; ?></td>
									<td><img src="<?php echo base_url('assets/uploadFiles/study') ?>/<?php echo $row->imgpath; ?>" height="100" width="100"></td>
									<td>
										<button type="button" class="btn btn-outline-warning btn-sm" data-toggle="modal" title="Click to view" data-target="#courseOverview<?php echo $row->id; ?>">
				              view
				            </button>
										<div class="modal fade" id="courseOverview<?php echo $row->id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
											<div class="modal-dialog modal-dialog-centered" role="document">
												<div class="modal-content">
													<div class="modal-header">
														<h5 class="modal-title">Description</h5>
														<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				                      <span aria-hidden="true">&times;</span>
				                    </button>
													</div>
													<div class="modal-body m-3">
														<p class="mb-0"><?php echo $row->description; ?></p>
													</div>
													<div class="modal-footer">
														<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
														
													</div>
												</div>
											</div>
										</div>
									</td>

									
									<td>
										<a onclick="return confirm('Are you sure?')" href="<?php echo base_url("Admin/DeleteUNews/") ?><?php echo $this->uri->segment(3).'/'.$this->uri->segment(4) ?>/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
										<a href="<?php echo base_url("Admin/UNews/") ?><?php echo $this->uri->segment(3).'/'.$this->uri->segment(4) ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
	//<![CDATA[
		CKEDITOR.replace('description');
	//]]>
</script>