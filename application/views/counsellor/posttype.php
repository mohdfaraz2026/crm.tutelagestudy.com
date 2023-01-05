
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
								?> Post Type</h5>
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
									echo form_open_multipart ('Admin/updatePosttype/'.$this->uri->segment(5)); 
							?>
 							<input type="hidden" name="id" value="<?php echo $this->uri->segment(4);?>">
							<?php 
								}else{
  								echo form_open_multipart ('Admin/addPosttype');
								}
  						?>
								<div class="row">
									<div class="form-group col-md-4">
										<label class="form-label sr-only" for="title"></label>
										<input type="text" class="form-control mb-2 mr-sm-2" id="title" name="title" placeholder="Enter Post Type Name" value="<?php echo $this->uri->segment(3)=='update'? $rec->title :'';?>" >
									</div>

								<div class="form-group col-md-4">
									<label class="form-label" for="files2">Upload Banner</label>
									<input type="file" onChange="validateBanner(this.value)" class="form-control mb-2 mr-sm-2 files2" id="files2" name="files2" value="" multiple <?php echo $this->uri->segment(3)=='update'? '' :'required';?>>
									<span id="bannerSizeError" style="color:#000;font-weight:700"></span><span id="bannerExtError" style="color:#000;font-weight:700"></span>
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
							<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Post Type</h5>
							<div style="display:inline-block;float:right;" class="mb-3">
								<a onclick="return confirm('Are you sure?')" href="<?php echo base_url("Admin/Delete/tbl_posttype/".$this->uri->segment(2)) ?>" data-toggle="tooltip" class="btn btn-outline-danger" title="Delete"><i class="fas fa-trash"></i> Empty Table</a>
							</div>
						</div>
						<div class="card-body">
							<table id="datatables-basic" class="table table-striped" style="width:100%">
								<thead>
									<tr>
										<th>S.No.</th>
										<th>Title</th>
										<th>Banner</th>
										<!-- <th>Short Note</th> -->
										<!-- <th>Status</th>-->
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									<?php
										$i=1;
										foreach($posttype as $row){
									?>
									<tr>
										<td><?php echo $i; $i++; ?></td>
										<td><?php echo $row->title; ?></td>
										<td><img src="<?php echo base_url('assets/uploadFiles/study') ?>/<?php echo $row->bannerpath; ?>" height="100" width="100"></td>
										<!-- <td>
											<textarea><?php echo $row->shortnote; ?></textarea>
										</td> -->
										<td>
											<a onclick="return confirm('Are you sure?')" href="<?php echo base_url("Admin/DeletePosttype/") ?><?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
											<a href="<?php echo base_url("Admin/Posttype") ?>/update/<?php echo $row->id; ?>>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
											<a href="<?php echo base_url("Admin/Posts/".$row->title); ?>" data-toggle="tooltip" class="btn btn-outline-warning btn-sm" title="add Information"><i class="align-middle" data-feather="plus"></i></a>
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
  function validateLogo(file) {
    var ext = file.split(".");
    ext = ext[ext.length-1].toLowerCase();      
    var arrayExtensions = ["jpg" , "jpeg" , "png"];

    if (arrayExtensions.lastIndexOf(ext) == -1) {
        //alert("Wrong extension type.");
        $("#logoExtError").html("<p style='color:#FF0000'>Wrong extension type. Only jpg , jpeg and png allowed.</p>");
        $(".files").val("");
    }else{
      $("#logoExtError").html("");
    }
  }
  function validateBanner(file) {
    var ext = file.split(".");
    ext = ext[ext.length-1].toLowerCase();      
    var arrayExtensions = ["jpg" , "jpeg" , "png"];

    if (arrayExtensions.lastIndexOf(ext) == -1) {
        //alert("Wrong extension type.");
        $("#bannerExtError").html("<p style='color:#FF0000'>Wrong extension type. Only jpg , jpeg and png allowed.</p>");
        $(".files").val("");
    }else{
      $("#bannerExtError").html("");
    }
  }
</script>
<script>
  $(document).ready(function(){
    $("#files").change(function(){
      $("#logoSizeError").html("");
      $(".files").css("border-color","#F0F0F0");
      var file_size = $('#files')[0].files[0].size;
      if(file_size>204800) {
        $("#logoSizeError").html("<p style='color:#FF0000'>File should not be more than of 200kb.</p>");
        $(".files").css("border-color","#FF0000");
        $(".files").val("");
        return false;
      }
      return true;
    });
    $("#files2").change(function(){
      $("#bannerSizeError").html("");
      $(".files2").css("border-color","#F0F0F0");
      var file_size = $('#files2')[0].files[0].size;
      if(file_size>512000) {
        $("#bannerSizeError").html("<p style='color:#FF0000'>File should not be more than of 500kb.</p>");
        $(".files2").css("border-color","#FF0000");
        $(".files2").val("");
        return false;
      }
      return true;
    });
  });
</script>