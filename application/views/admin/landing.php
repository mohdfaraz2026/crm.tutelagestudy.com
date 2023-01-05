<main class="content">
	<div class="container-fluid p-0">
		<?php if ($this->session->flashdata('smsg')) { ?>
			<div class="alert alert-success alert-outline-coloured alert-dismissible" role="alert">
				<div class="alert-icon"><i class="far fa-fw fa-bell"></i></div>
				<div class="alert-message">
					<strong><?php echo $this->session->flashdata('smsg'); ?></strong>
				</div>
				<button type="button" class="close" data-dismiss="alert" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
		<?php } ?>
		<div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-header">
						<h5 style="font-size:20px;color:#cd2122" class="card-title">
							<?php
							echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add';
							?> Landing Page
							<div style="display:block;float:right;" class="mb-3">
								<button id="show" data-toggle="tooltip" class="btn btn-outline-danger btn-sm plus" title="Maximize"><i class="align-middle" data-feather="maximize"></i></button>
								<button style="display:none;" id="hide" data-toggle="tooltip" class="btn btn-outline-danger btn-sm minus" title="Minimize"><i class="align-middle" data-feather="minimize"></i></button>
							</div>
						</h5>
					</div>
					<div class="row mydiv" style="display:none;">
						<div class="col-md-12">
							<div class="card-body">
								<form action="<?php echo base_url($this->uri->segment(3) == 'update' ? 'Admin/updLandingPage/' : 'Admin/addLandingPage/'); ?>" method="post" enctype="multipart/form-data">
									<?php if ($this->uri->segment(3) == 'update') { ?>
										<input type="hidden" name="id" value="<?php echo $this->uri->segment(4); ?>">
									<?php } ?>
									<div class="row">
										<div class="form-group col-md-4 col-sm-12">
											<label class="form-label " for="name">Page Name</label>
											<input name="name" placeholder="Enter name" class="form-control" type="text" id="name" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->name : ''; ?>">
										</div>
										<div class="form-group col-md-4 col-sm-12">
											<label class="form-label " for="course">Course Name</label>
											<input name="course" placeholder="Enter course" class="form-control" type="text" id="course" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->course : ''; ?>">
										</div>
										<div class="form-group col-md-12 col-sm-12">
											<label class="form-label " for="heading1">Section 1 Heading</label>
											<textarea name="heading1" placeholder="Enter heading" class="form-control" type="text" id="heading1"><?php echo $this->uri->segment(3) == 'update' ? $rec->heading1 : ''; ?></textarea>
										</div>
										<div class="form-group col-md-12 col-sm-12">
											<label class="form-label " for="heading2">Section 2 Heading</label>
											<textarea name="heading2" placeholder="Enter heading" class="form-control" type="text" id="heading2"><?php echo $this->uri->segment(3) == 'update' ? $rec->heading2 : ''; ?></textarea>
										</div>
										<div class="form-group col-md-12 col-sm-12">
											<label class="form-label " for="heading3">Section 3 Heading</label>
											<textarea name="heading3" placeholder="Enter heading" class="form-control" type="text" id="heading3"><?php echo $this->uri->segment(3) == 'update' ? $rec->heading3 : ''; ?></textarea>
										</div>
										<div class="form-group col-md-12 col-sm-12">
											<label class="form-label " for="content">Section 3 Content</label>
											<textarea name="content" placeholder="Enter Content" class="form-control" type="text" id="content"><?php echo $this->uri->segment(3) == 'update' ? $rec->content : ''; ?></textarea>
										</div>
										<div class="form-group col-md-12 col-sm-12">
											<button type="submit" class="btn btn-primary mb-2">
												<?php
												echo $this->uri->segment(3) == 'update' ? 'Update' : 'Save';
												?>
											</button>
										</div>
									</div>
								</form>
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
						<h5 style="font-size:20px;color:#cd2122" class="card-title"> Landing Page</h5>
					</div>
					<div class="card-body">
						<table style="font-size:small" id="datatables-basic" class="table table-striped">
							<thead>
								<tr>
									<th>S.No.</th>
									<th>Name</th>
									<th>URL</th>
									<th>Course</th>
									<th>Sec 1 Heading</th>
									<th>Sec 2 Heading</th>
									<th>Sec 3 Heading</th>
									<th>Sec 3 Content</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i = 1;
								foreach ($rows as $row) {
								?>
									<tr id="row<?php echo $row->id; ?>">
										<td><?php echo $i;
												$i++; ?></td>
										<td><?php echo $row->name; ?></td>
										<td><?php echo $row->slug; ?></td>
										<td><?php echo $row->course; ?></td>
										<td style="width:18%!important"><?php echo $row->heading1; ?></td>
										<td style="width:18%!important"><?php echo $row->heading2; ?></td>
										<td style="width:18%!important"><?php echo $row->heading3; ?></td>
										<td>
											<button type="button" class="btn btn-outline-warning btn-sm" data-toggle="modal" title="Click to view" data-target="#courseOverview<?php echo $row->id; ?>">
												view
											</button>
											<div class="modal fade" id="courseOverview<?php echo $row->id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
												<div class="modal-dialog modal-dialog-centered" role="document">
													<div class="modal-content">
														<div class="modal-header">
															<h5 class="modal-title">Template</h5>
															<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																<span aria-hidden="true">&times;</span>
															</button>
														</div>
														<div class="modal-body m-3">
															<p class="mb-0"><?php echo $row->content; ?></p>
														</div>
														<div class="modal-footer">
															<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

														</div>
													</div>
												</div>
											</div>
										</td>
										<td>
											<a onclick="DeleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
											<a href="<?php echo base_url("Admin/LandingPage") ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
											<a href="<?php echo base_url("Admin/LandingPageUniversity/") ?><?php echo $row->id; ?>" target="_blank" data-toggle="tooltip" class="btn btn-outline-umair btn-sm" title="university"><i class="align-middle" data-feather="plus"></i></a>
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
	function DeleteAjax(id) {
		//alert(id);
		var tbl = 'tbl_landingpage';
		var deleteConfirm = confirm("Are you sure?");
		if (deleteConfirm == true) {
			if (id != '') {
				$.ajax({
					url: "<?php echo base_url(); ?>Common/DeleteAjax",
					method: "POST",
					data: {
						id: id,
						tbl: tbl
					},
					success: function(data) {
						$('#row' + id).remove();
					}
				});
			}
		}
	}
	CKEDITOR.replace('content');
</script>