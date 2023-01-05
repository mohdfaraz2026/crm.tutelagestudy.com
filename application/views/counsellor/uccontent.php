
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
			<div class="row">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header" style="background-color:#fff">
							<h5 style="display:inline-block;font-size:20px;color:orange" class="card-title">
								<?php 
									$us4 = explode('_', $this->uri->segment(4));
									$u_id = $us4[0]; 
									$uni = $us4[1]; 
									$crs = $us4[2]; 
									echo ucwords(str_replace('-', ' ', $crs)).' ('.ucwords(str_replace('-', ' ', $uni)).')';
								?>
							</h5>
							<div style="display:inline-block;float:right;" class="mb-3">
								<a href="<?php echo base_url("Admin/UCourses/"); ?><?php echo $u_id ?>/<?php echo $uni; ?>" data-toggle="tooltip" class="btn btn-outline-danger plus">Back to List</a>
							</div>
						</div>
					</div>
				</div>
			</div>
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
								?> Course Content</h5>
							<div style="display:<?php echo $this->uri->segment(5)=='update'?'none':'inline-block' ?>;float:right;" class="mb-3">
								<?php if($formv->form==0){ ?>
								<a href="<?php echo base_url("Admin/updateForm2/"); ?><?php echo $formv->form==0?1:0 ?>/<?php echo $this->uri->segment(2); ?>/<?php echo $this->uri->segment(3); ?>/<?php echo $this->uri->segment(4); ?>" data-toggle="tooltip" class="btn btn-outline-danger plus" title="Maximize"><i class="align-middle" data-feather="plus"></i></a>
								<?php }elseif($formv->form==1){ ?>
								<a href="<?php echo base_url("Admin/updateForm2/"); ?><?php echo $formv->form==0?1:0 ?>/<?php echo $this->uri->segment(2); ?>/<?php echo $this->uri->segment(3); ?>/<?php echo $this->uri->segment(4); ?>" data-toggle="tooltip" class="btn btn-outline-danger minus" title="Minimize"><i class="align-middle" data-feather="minus"></i></a>
								<?php } ?>
							</div>
						</div>
						<?php 
							if($this->uri->segment(5)=='update'){
								echo form_open_multipart ('Admin/updateUCContent/'.$this->uri->segment(3).'/'.$this->uri->segment(4)); 
						?>
							<input type="hidden" name="id" value="<?php echo $this->uri->segment(6);?>">
						<?php 
							}else{
								echo form_open_multipart ('Admin/addUCContent/'.$this->uri->segment(3).'/'.$this->uri->segment(4));
							}
						?>
						<div class="mydiv" style="display:<?php if($formv->form==0){echo 'none';} ?>;">

							<div id="para1" class="para1">
								<div class="card-header" style="background-color:#fff">
									<h5 style="display:inline-block;font-size:15px;color:#ff6600" class="card-title">Content</h5>
									<div style="float:right;" class="mb-3">
										<a style="display:none" onclick="par1f1();" role="button" title="Add Text Editor" data-toggle="tooltip" class="btn btn-outline-success btn-sm edtp1"><i class="align-middle" data-feather="edit-3"></i></a>
										<a onclick="par1f2();" role="button" title="Remove Text Editor" data-toggle="tooltip" class="btn btn-outline-danger btn-sm rmvp1"><i class="align-middle" data-feather="x"></i></a>
									</div>
								</div>
								<div class="card-body">
									<div class="row">
										<div class="form-group col-md-4">
											<label class="form-label sr-only" for="tab_title">Tab Title</label>
											<input type="text" class="form-control mb-2 mr-sm-2" id="tab_title" name="tab_title" placeholder="Enter Tab Title" value="<?php echo $this->uri->segment(5)=='update'? $rec->tab_title :'';?>" >
										</div>
										<div class="form-group col-md-8">
											<label class="form-label sr-only" for="h">Heading</label>
											<input type="text" class="form-control mb-2 mr-sm-2" id="h" name="heading" placeholder="Enter Heading" value="<?php echo $this->uri->segment(5)=='update'? $rec->heading :'';?>" >
										</div>
										<div class="form-group col-md-12">
											<label class="form-label sr-only" for="p">Paragraph</label>
											<div id="edttxrp1">
												<textarea rows="8" class="form-control mb-2 mr-sm-2 p" id="p" name="description" placeholder="Enter Paragraph"><?php echo $this->uri->segment(5)=='update'? $rec->description :'';?></textarea>
											</div>
											<div id="txrp1" style="display:none">
												
											</div>
										</div>
										
										<div class="form-group col-md-8" id="ui">
											<label class="form-label sr-only" for="files">Upload Image</label>
											<input type="file" onChange="validate(this.value)" class="form-control mb-2 mr-sm-2 files" id="files" name="files" value="" multiple>
											<span id="imageFileError" style="color:#000;font-weight:700"></span><span id="imageFileError2" style="color:#000;font-weight:700"></span>
										</div>
										<div class="form-group col-md-4" id="insertLink">
											<a onclick="changeInp1();" role="button" title="Remove Text Editor" data-toggle="tooltip" class="btn btn-outline-info btn-sm insertLink">Insert link</a>
										</div>

										<div class="form-group col-md-10" id="il" style="display: none">
											<label class="form-label sr-only" for="imgurl">imgurl</label>
											<input type="text" class="form-control mb-2 mr-sm-2" id="imgurl" name="imgurl" placeholder="Enter Url" value="<?php echo $this->uri->segment(5)=='update'? $rec->imgpath :'';?>" >
										</div>
										<div class="form-group col-md-2" id="uploadFile" style="display: none">
											<a onclick="changeInp2();" role="button" title="Remove Text Editor" data-toggle="tooltip" class="btn btn-outline-info btn-sm uploadFile">Upload File</a>
										</div>
									</div>
								</div>
							</div>
							<div class="card-body">
								<div class="row">
									<div class="form-group col-md-4">
										<button type="submit" class="btn btn-primary mb-2">
											<?php
												echo $this->uri->segment(5)=='update'? 'Update' :'Submit';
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
							<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">Course Content</h5>
						</div>
						<div class="card-body">
							<table id="datatables-basic" class="table table-striped" style="width:100%">
								<thead>
									<tr>
										<th>S.No.</th>
										<th>Tab Title</th>
										<th>Heading</th>
										<th>Image</th>
										<th>Description</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									<?php
										$i=1;
										foreach($uccontent as $row){
									?>
									<tr>
										<td><?php echo $i; $i++; ?></td>
										<td><?php echo $row->tab_title; ?></td>
										<td><?php echo $row->heading; ?></td>
										<td><img src="<?php echo $row->imgpath; ?>" height="100" width="100"></td>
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
											<a onclick="return confirm('Are you sure?')" href="<?php echo base_url("Admin/DeleteUCContent/") ?><?php echo $this->uri->segment(3).'/'.$this->uri->segment(4) ?>/<?php echo $row->id; ?>/<?php echo $row->imgname; ?>" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
											<a href="<?php echo base_url("Admin/UCContent/") ?><?php echo $this->uri->segment(3).'/'.$this->uri->segment(4) ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
			$('#txrp1').html('<textarea rows="8" class="form-control mb-2 mr-sm-2 p" id="" name="description" placeholder="Enter Paragraph"><?php echo $this->uri->segment(5)=='update'? $rec->description :'';?></textarea>');
			$('#edttxrp1').hide();
		}
	</script>
	<script>
		function changeInp1(){
			$('#ui').hide();
			$('#insertLink').hide();
			$('#il').show();
			$('#uploadFile').show();
		}
		function changeInp2(){
			$('#ui').show();
			$('#insertLink').show();
			$('#il').hide();
			$('#uploadFile').hide();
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
  <!-- CK Editor -->
	<script>
	  // Replace the <textarea> with a CKEditor
	  CKEDITOR.replace('p');
	</script>