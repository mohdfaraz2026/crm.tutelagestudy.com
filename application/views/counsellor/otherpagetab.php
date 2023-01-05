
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
			if($this->uri->segment(4)=='update'){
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
								echo $this->uri->segment(3)=='update'? 'Update' :'Add New';
							?> Page Tab</h5>
						<div style="display:<?php echo $this->uri->segment(4)=='update'?'none':'inline-block' ?>;float:right;" class="mb-3">
							<?php if($formv->form==0){ ?>
							<a href="<?php echo base_url("Admin/updateForm2/"); ?><?php echo $formv->form==0?1:0 ?>/<?php echo $this->uri->segment(2); ?>/<?php echo $this->uri->segment(3); ?>" data-toggle="tooltip" class="btn btn-outline-danger plus" title="Maximize"><i class="align-middle" data-feather="plus"></i></a>
							<?php }elseif($formv->form==1){ ?>
							<a href="<?php echo base_url("Admin/updateForm2/"); ?><?php echo $formv->form==0?1:0 ?>/<?php echo $this->uri->segment(2); ?>/<?php echo $this->uri->segment(3); ?>" data-toggle="tooltip" class="btn btn-outline-danger minus" title="Minimize"><i class="align-middle" data-feather="minus"></i></a>
							<?php } ?>
						</div>
					</div>
					<div class="card-body mydiv" style="display:<?php if($formv->form==0){echo 'none';} ?>;">
						<?php 
							if($this->uri->segment(4)=='update'){
								echo form_open_multipart ('Admin/updateOtherPageTab/'.$this->uri->segment(3)); 
						?>
							<input type="hidden" name="id" value="<?php echo $this->uri->segment(5);?>">
						<?php 
							}else{
								echo form_open_multipart ('Admin/addOtherPageTab/'.$this->uri->segment(3));
							}
						?>
						<div class="row">
							
							<div class="form-group col-md-4">
								<label class="form-label sr-only" for="tab_title">Tab Title</label>
								<input type="text" class="form-control mb-2 mr-sm-2" id="tab_title" name="tab_title" placeholder="Enter tab title" value="<?php echo $this->uri->segment(4)=='update'? $rec->tab_title :'';?>" >
							</div>
							
							<div class="form-group col-md-12">
								<label class="form-label" for="tab_content"><h3>Tab Content</h3> </label>
								<textarea rows="12" class="form-control mb-2 mr-sm-2" id="tab_content" name="tab_content" placeholder="Enter tab_content"><?php echo $this->uri->segment(4)=='update'? $rec->tab_content :'';?></textarea>
							</div>
							

							<div class="form-group col-md-4">
								<button type="submit" class="btn btn-primary mb-2">
									<?php
										echo $this->uri->segment(4)=='update'? 'Update' :'Add';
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
						<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Tab List</h5>
					</div>
					<div class="card-body">
						<table id="datatables-basic" class="table table-striped" style="width:100%">
							<thead>
								<tr>
									<th>S.No.</th>
									<th>Tab Title</th>
									<th>Tab Content</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
									$i = 1;
	                $col = 'pageid';
	                $val = $this->uri->segment(3);
	                $tbl = 'tbl_otherpagestab';
	                $oc = 'id';
	                $ov = 'ASC';
	                $alltab = $this->mm->getAllData5($col,$val,$tbl,$oc,$ov);
	                foreach ($alltab as $row) {
								?>
								<tr>
									<td><?php echo $i; $i++; ?></td>
									<td><?php echo $row->tab_title; ?></td>
									<td><?php echo $row->tab_content; ?></td>
									<td>
										<a onclick="return confirm('Are you sure?')" href="<?php echo base_url("Admin/DeleteOtherPageTab/") ?><?php echo $row->id; ?>/<?php echo $this->uri->segment(3); ?>" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>

										<a href="<?php echo base_url("Admin/OtherPageTab/") ?><?php echo $this->uri->segment(3); ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
										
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
<!-- <script type="text/javascript">
  bkLib.onDomLoaded(function() { nicEditors.allTextAreas() });
</script> -->
<script type="text/javascript">
	//<![CDATA[
	// bkLib.onDomLoaded(function() {
	//     nicEditors.editors.push(
	//         new nicEditor().panelInstance(
	//             document.getElementById('tab_content')
	//         )
	//     );
	// });
	//]]>
	CKEDITOR.replace('tab_content');
</script>