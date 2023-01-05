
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
								echo $this->uri->segment(3)=='update'? 'Update' :'Add New';
							?> Page</h5>
						<div style="display:<?php echo $this->uri->segment(3)=='update'?'none':'inline-block' ?>;float:right;" class="mb-3">
							<?php if($formv->form==0){ ?>
							<a href="<?php echo base_url("Admin/updateForm1/"); ?><?php echo $formv->form==0?1:0 ?>/<?php echo $this->uri->segment(2); ?>" data-toggle="tooltip" class="btn btn-outline-danger plus" title="Maximize"><i class="align-middle" data-feather="plus"></i></a>
							<?php }elseif($formv->form==1){ ?>
							<a href="<?php echo base_url("Admin/updateForm1/"); ?><?php echo $formv->form==0?1:0 ?>/<?php echo $this->uri->segment(2); ?>" data-toggle="tooltip" class="btn btn-outline-danger minus" title="Minimize"><i class="align-middle" data-feather="minus"></i></a>
							<?php } ?>
						</div>
					</div>
					<?php 
							if($this->uri->segment(3)=='update'){
								echo form_open_multipart ('Admin/updateOtherPage/'); 
						?>
							<input type="hidden" name="id" value="<?php echo $this->uri->segment(4);?>">
						<?php 
							}else{
								echo form_open_multipart ('Admin/addOtherPage/');
							}
						?>
					<div class="mydiv" style="display:<?php if($formv->form==0){echo 'none';} ?>;">
						<div class="card-body">
							<div class="row">
								<div class="form-group col-md-6">
									<label class="form-label sr-only" for="page_name">Page Name</label>
									<input type="text" class="form-control mb-2 mr-sm-2" id="page_name" name="page_name" placeholder="Enter Page Name" value="<?php echo $this->uri->segment(3)=='update'? $rec->page_name :'';?>" >
								</div>
								<div class="form-group col-md-6">
									<label class="form-label sr-only" for="headline">Headline</label>
									<input type="text" class="form-control mb-2 mr-sm-2" id="headline" name="headline" placeholder="Enter headline" value="<?php echo $this->uri->segment(3)=='update'? $rec->headline :'';?>" >
								</div>
								<div class="form-group col-md-6">
									<label class="form-label" for="files">Upload Image</label>
									<input type="file" onChange="validateLogo(this.value)" class="form-control mb-2 mr-sm-2 files" id="files" name="files" value="" multiple <?php echo $this->uri->segment(3)=='update'? '' :'required';?>>
									<span id="logoSizeError" style="color:#000;font-weight:700"></span><span id="logoExtError" style="color:#000;font-weight:700"></span>
								</div>
								<div class="form-group col-md-6">
									<label class="form-label" for="files2">Upload Banner</label>
									<input type="file" onChange="validateBanner(this.value)" class="form-control mb-2 mr-sm-2 files2" id="files2" name="files2" value="" multiple >
									<span id="bannerSizeError" style="color:#000;font-weight:700"></span><span id="bannerExtError" style="color:#000;font-weight:700"></span>
								</div>
							</div>
						</div>

						<div id="para1" class="para1">
							<div class="card-header" style="background-color:#fff">
								<h5 style="display:inline-block;font-size:15px;color:#ff6600" class="card-title">Paragraph 1</h5>

								<div style="float:right;" class="mb-3">
									<a style="display:none" onclick="par1f1();" role="button" title="Add Text Editor" data-toggle="tooltip" class="btn btn-outline-success btn-sm edtp1"><i class="align-middle" data-feather="edit-3"></i></a>
									<a onclick="par1f2();" role="button" title="Remove Text Editor" data-toggle="tooltip" class="btn btn-outline-danger btn-sm rmvp1"><i class="align-middle" data-feather="x"></i></a>
								</div>
							</div>
							<div class="card-body">
								<div class="row">
									<div class="form-group col-md-12">
										<label class="form-label sr-only" for="h1">Heading 1</label>
										<input type="text" class="form-control mb-2 mr-sm-2" id="h1" name="h1" placeholder="Enter Heading" value="<?php echo $this->uri->segment(3)=='update'? $rec->h1 :'';?>" >
									</div>
									<div class="form-group col-md-12">
										<label class="form-label sr-only" for="p1">Paragraph 1</label>
										<div id="edttxrp1">
											<textarea rows="8" class="form-control mb-2 mr-sm-2 p1" id="p1" name="p1" placeholder="Enter Paragraph"><?php echo $this->uri->segment(3)=='update'? $rec->p1 :'';?></textarea>
										</div>
										<div id="txrp1" style="display:none">
											<!-- <textarea rows="8" class="form-control mb-2 mr-sm-2 p1" id="" name="p1" placeholder="Enter Paragraph"><?php echo $this->uri->segment(3)=='update'? $rec->p1 :'';?></textarea> -->
										</div>
									</div>
								</div>
							</div>
						</div>
						<!-- <div class="card-header" style="background-color:#fff">
							<div style="float:center;" class="mb-3">
								<a onclick="addform1();" role="button" title="Add More Paragraph" data-toggle="tooltip" class="btn btn-outline-danger btn-sm addformbtn1"><i class="align-middle" data-feather="plus"></i></a>
							</div>
						</div> -->
						<div id="para2" class="para2" style="display:block;">
							<div class="card-header" style="background-color:#fff">
								<h5 style="display:inline-block;font-size:15px;color:#ff6600" class="card-title">Paragraph 2</h5>

								<div style="float:right;" class="mb-3">
									<a style="display:none" onclick="par2f1();" role="button" title="Add Text Editor" data-toggle="tooltip" class="btn btn-outline-success btn-sm edtp2"><i class="align-middle" data-feather="edit-3"></i></a>
									<a onclick="par2f2();" role="button" title="Remove Text Editor" data-toggle="tooltip" class="btn btn-outline-danger btn-sm rmvp2"><i class="align-middle" data-feather="x"></i></a>
								</div>
							</div>
							<div class="card-body">
								<div class="row">
									<div class="form-group col-md-12">
										<label class="form-label sr-only" for="h2">Heading 2</label>
										<input type="text" class="form-control mb-2 mr-sm-2" id="h2" name="h2" placeholder="Enter Heading" value="<?php echo $this->uri->segment(3)=='update'? $rec->h2 :'';?>" >
									</div>
									<div class="form-group col-md-12">
										<label class="form-label sr-only" for="p2">Paragraph 2</label>
										<div id="edttxrp2">
											<textarea rows="8" class="form-control mb-2 mr-sm-2 p2" id="p2" name="p2" placeholder="Enter Paragraph"><?php echo $this->uri->segment(3)=='update'? $rec->p2 :'';?></textarea>
										</div>
										<div id="txrp2" style="display:none">
											<!-- <textarea rows="8" class="form-control mb-2 mr-sm-2 p2" id="" name="p2" placeholder="Enter Paragraph"><?php echo $this->uri->segment(3)=='update'? $rec->p2 :'';?></textarea> -->
										</div>
									</div>
								</div>
							</div>
						</div>
						<div id="para3" class="para3" style="display:block;">
							<div class="card-header" style="background-color:#fff">
								<h5 style="display:inline-block;font-size:15px;color:#ff6600" class="card-title">Paragraph 3</h5>

								<div style="float:right;" class="mb-3">
									<a style="display:none" onclick="par3f1();" role="button" title="Add Text Editor" data-toggle="tooltip" class="btn btn-outline-success btn-sm edtp3"><i class="align-middle" data-feather="edit-3"></i></a>
									<a onclick="par3f2();" role="button" title="Remove Text Editor" data-toggle="tooltip" class="btn btn-outline-danger btn-sm rmvp3"><i class="align-middle" data-feather="x"></i></a>
								</div>
							</div>
							<div class="card-body">
								<div class="row">
									<div class="form-group col-md-12">
										<label class="form-label sr-only" for="h3">Heading 3</label>
										<input type="text" class="form-control mb-2 mr-sm-2" id="h3" name="h3" placeholder="Enter Heading" value="<?php echo $this->uri->segment(3)=='update'? $rec->h3 :'';?>" >
									</div>
									<div class="form-group col-md-12">
										<label class="form-label sr-only" for="p3">Paragraph 3</label>
										<div id="edttxrp3">
											<textarea rows="8" class="form-control mb-2 mr-sm-2 p3" id="p3" name="p3" placeholder="Enter Paragraph"><?php echo $this->uri->segment(3)=='update'? $rec->p3 :'';?></textarea>
										</div>
										<div id="txrp3" style="display:none">
											<!-- <textarea rows="8" class="form-control mb-2 mr-sm-2 p3" id="" name="p3" placeholder="Enter Paragraph"><?php echo $this->uri->segment(3)=='update'? $rec->p3 :'';?></textarea> -->
										</div>
									</div>
								</div>
							</div>
						</div>
						<div id="para4" class="para4" style="display:block;">
							<div class="card-header" style="background-color:#fff">
								<h5 style="display:inline-block;font-size:15px;color:#ff6600" class="card-title">Paragraph 4</h5>

								<div style="float:right;" class="mb-3">
									<a style="display:none" onclick="par4f1();" role="button" title="Add Text Editor" data-toggle="tooltip" class="btn btn-outline-success btn-sm edtp4"><i class="align-middle" data-feather="edit-3"></i></a>
									<a onclick="par4f2();" role="button" title="Remove Text Editor" data-toggle="tooltip" class="btn btn-outline-danger btn-sm rmvp4"><i class="align-middle" data-feather="x"></i></a>
								</div>
							</div>
							<div class="card-body">
								<div class="row">
									<div class="form-group col-md-12">
										<label class="form-label sr-only" for="h4">Heading 4</label>
										<input type="text" class="form-control mb-2 mr-sm-2" id="h4" name="h4" placeholder="Enter Heading" value="<?php echo $this->uri->segment(3)=='update'? $rec->h4 :'';?>" >
									</div>
									<div class="form-group col-md-12">
										<label class="form-label sr-only" for="p4">Paragraph 4</label>
										<div id="edttxrp4">
											<textarea rows="8" class="form-control mb-2 mr-sm-2 p4" id="p4" name="p4" placeholder="Enter Paragraph"><?php echo $this->uri->segment(3)=='update'? $rec->p4 :'';?></textarea>
										</div>
										<div id="txrp4" style="display:none">
											<!-- <textarea rows="8" class="form-control mb-2 mr-sm-2 p4" id="" name="p4" placeholder="Enter Paragraph"><?php echo $this->uri->segment(3)=='update'? $rec->p4 :'';?></textarea> -->
										</div>
									</div>
								</div>
							</div>
						</div>
						<div id="para5" class="para5" style="display:block;">
							<div class="card-header" style="background-color:#fff">
								<h5 style="display:inline-block;font-size:15px;color:#ff6600" class="card-title">Paragraph 5</h5>

								<div style="float:right;" class="mb-3">
									<a style="display:none" onclick="par5f1();" role="button" title="Add Text Editor" data-toggle="tooltip" class="btn btn-outline-success btn-sm edtp5"><i class="align-middle" data-feather="edit-3"></i></a>
									<a onclick="par5f2();" role="button" title="Remove Text Editor" data-toggle="tooltip" class="btn btn-outline-danger btn-sm rmvp5"><i class="align-middle" data-feather="x"></i></a>
								</div>
							</div>
							<div class="card-body">
								<div class="row">
									<div class="form-group col-md-12">
										<label class="form-label sr-only" for="h5">Heading 5</label>
										<input type="text" class="form-control mb-2 mr-sm-2" id="h5" name="h5" placeholder="Enter Heading" value="<?php echo $this->uri->segment(3)=='update'? $rec->h5 :'';?>" >
									</div>
									<div class="form-group col-md-12">
										<label class="form-label sr-only" for="p5">Paragraph 5</label>
										<div id="edttxrp5">
											<textarea rows="8" class="form-control mb-2 mr-sm-2 p5" id="p5" name="p5" placeholder="Enter Paragraph"><?php echo $this->uri->segment(3)=='update'? $rec->p5 :'';?></textarea>
										</div>
										<div id="txrp5" style="display:none">
											<!-- <textarea rows="8" class="form-control mb-2 mr-sm-2 p5" id="" name="p5" placeholder="Enter Paragraph"><?php echo $this->uri->segment(3)=='update'? $rec->p5 :'';?></textarea> -->
										</div>
									</div>
								</div>
							</div>
						</div>
						
						<div class="card-body">
							<div class="row">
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
		</div>
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Pages List</h5>
					</div>
					<div class="card-body">
						<table id="datatables-basic" class="table table-striped" style="width:100%">
							<thead>
								<tr>
									<th>S.No.</th>
									<th>Page Name</th>
									<th>Headline</th>
									<th>Image</th>
									<th>Banner</th>
									<th>Description</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
									$i=1;
									foreach($otherpage as $row){
								?>
								<tr>
									<td><?php echo $i; $i++; ?></td>
									<td title="<?php echo $row->uri; ?>"><?php echo $row->page_name; ?></td>
									<td><?php echo $row->headline; ?></td>
									<td><img src="<?php echo base_url('assets/uploadFiles/study') ?>/<?php echo $row->imgpath; ?>" height="100" width="100"></td>
									<td><img src="<?php echo base_url('assets/uploadFiles/study') ?>/<?php echo $row->bannerpath; ?>" height="100" width="100"></td>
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
														<h3><?php echo $row->h1; ?></h3>
														<p class="mb-0"><?php echo $row->p1; ?></p>
														<hr>
														<h3><?php echo $row->h2; ?></h3>
														<p class="mb-0"><?php echo $row->p2; ?></p>
														<hr>
														<h3><?php echo $row->h3; ?></h3>
														<p class="mb-0"><?php echo $row->p3; ?></p>
														<hr>
														<h3><?php echo $row->h4; ?></h3>
														<p class="mb-0"><?php echo $row->p4; ?></p>
														<hr>
														<h3><?php echo $row->h5; ?></h3>
														<p class="mb-0"><?php echo $row->p5; ?></p>
														
													</div>
													<div class="modal-footer">
														<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
														
													</div>
												</div>
											</div>
										</div>
									</td>
									
									<td>
										<a onclick="return confirm('Are you sure?')" href="<?php echo base_url("Admin/DeleteOtherPage/") ?><?php echo $row->id; ?>/<?php echo $row->bannerpath; ?>" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>

										<a href="<?php echo base_url("Admin/OtherPage/") ?>update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
										<a href="<?php echo base_url("Admin/OtherPageTab/"); ?><?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-warning btn-sm" title="Add Tab"><i class="align-middle" data-feather="plus"></i></a>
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
	function par1f1(){
		$('.edtp1').hide();
		$('.rmvp1').show();
		$('#edttxrp1').show();
		$('#txrp1').hide();
	}
	function par1f2(){
		$('.rmvp1').hide();
		$('.edtp1').show();
		$('#txrp1').show();
		$('#txrp1').html('<textarea rows="8" class="form-control mb-2 mr-sm-2 p1" id="" name="p1" placeholder="Enter Paragraph"><?php echo $this->uri->segment(3)=='update'? $rec->p1 :'';?></textarea>');
		$('#edttxrp1').hide();
	}
	function par2f1(){
		$('.edtp2').hide();
		$('.rmvp2').show();
		$('#edttxrp2').show();
		$('#txrp2').hide();
	}
	function par2f2(){
		$('.rmvp2').hide();
		$('.edtp2').show();
		$('#txrp2').show();
		$('#txrp2').html('<textarea rows="8" class="form-control mb-2 mr-sm-2 p2" id="" name="p2" placeholder="Enter Paragraph"><?php echo $this->uri->segment(3)=='update'? $rec->p2 :'';?></textarea>');
		$('#edttxrp2').hide();
	}
	function par3f1(){
		$('.edtp3').hide();
		$('.rmvp3').show();
		$('#edttxrp3').show();
		$('#txrp3').hide();
	}
	function par3f2(){
		$('.rmvp3').hide();
		$('.edtp3').show();
		$('#txrp3').show();
		$('#txrp3').html('<textarea rows="8" class="form-control mb-2 mr-sm-2 p3" id="" name="p3" placeholder="Enter Paragraph"><?php echo $this->uri->segment(3)=='update'? $rec->p3 :'';?></textarea>');
		$('#edttxrp3').hide();
	}
	function par4f1(){
		$('.edtp4').hide();
		$('.rmvp4').show();
		$('#edttxrp4').show();
		$('#txrp4').hide();
	}
	function par4f2(){
		$('.rmvp4').hide();
		$('.edtp4').show();
		$('#txrp4').show();
		$('#txrp4').html('<textarea rows="8" class="form-control mb-2 mr-sm-2 p4" id="" name="p4" placeholder="Enter Paragraph"><?php echo $this->uri->segment(3)=='update'? $rec->p4 :'';?></textarea>');
		$('#edttxrp4').hide();
	}
	function par5f1(){
		$('.edtp5').hide();
		$('.rmvp5').show();
		$('#edttxrp5').show();
		$('#txrp5').hide();
	}
	function par5f2(){
		$('.rmvp5').hide();
		$('.edtp5').show();
		$('#txrp5').show();
		$('#txrp5').html('<textarea rows="8" class="form-control mb-2 mr-sm-2 p5" id="" name="p5" placeholder="Enter Paragraph"><?php echo $this->uri->segment(3)=='update'? $rec->p5 :'';?></textarea>');
		$('#edttxrp5').hide();
	}
</script>
<script>
	// function addform1(){
	// 	$('.addformbtn1').hide();
	// 	$('.para2').show();
	// }
</script>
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
      if(file_size>512000) {
        $("#logoSizeError").html("<p style='color:#FF0000'>File should not be more than of 500kb.</p>");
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
	//<![CDATA[
	bkLib.onDomLoaded(function() {
	    nicEditors.editors.push(
	        new nicEditor().panelInstance(
	            document.getElementById('p1')
	        )
	    );
	});
	//]]>
	//<![CDATA[
	bkLib.onDomLoaded(function() {
	    nicEditors.editors.push(
	        new nicEditor().panelInstance(
	            document.getElementById('p2')
	        )
	    );
	});
	//]]>
	//<![CDATA[
	bkLib.onDomLoaded(function() {
	    nicEditors.editors.push(
	        new nicEditor().panelInstance(
	            document.getElementById('p3')
	        )
	    );
	});
	//]]>
	//<![CDATA[
	bkLib.onDomLoaded(function() {
	    nicEditors.editors.push(
	        new nicEditor().panelInstance(
	            document.getElementById('p4')
	        )
	    );
	});
	//]]>
	//<![CDATA[
	bkLib.onDomLoaded(function() {
	    nicEditors.editors.push(
	        new nicEditor().panelInstance(
	            document.getElementById('p5')
	        )
	    );
	});
	//]]>
	
</script> -->
<script>
  // Replace the <textarea> with a CKEditor
  CKEDITOR.replace('p1');
  CKEDITOR.replace('p2');
  CKEDITOR.replace('p3');
  CKEDITOR.replace('p4');
  CKEDITOR.replace('p5');
</script>