<main class="content">
	<div class="container-fluid p-0">
		<?php if ($this->session->flashdata('smsg')) { ?>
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
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Universities List</h5>
						<div style="float:right;" class="mb-3">

						</div>
					</div>
					<div class="card-body">
						<table id="datatables-basic" class="table table-striped" style="width:100%">
							<thead>
								<tr>
									<th>S.No.</th>
									<th>Name</th>
									<!-- <th>Views</th>
									<th>City</th>
									<th>Rank</th>
									<th>Logo</th>
									<th>Banner</th>
									<th>Inst Type</th>
									<th>Short Note</th>
									<th>Home View</th> -->

									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i = 1;
								foreach ($alluni as $row) {
									$whr = array('id' => $row->unid);
									$unidet = $this->mm->getAllData3('id', $row->unid, 'tbl_universities');
								?>
									<tr>
										<td><?php echo $i;
												$i++; ?></td>
										<td><?php echo $unidet->name; ?></td>
										<!-- <td><?php echo $row->views; ?></td>
									<td><?php echo $row->city; ?></td>
									<td><?php echo $row->rank; ?></td>
									<td><img src="<?php echo base_url('assets/uploadFiles/study') ?>/<?php echo $row->imgpath; ?>" height="100" width="100"></td>
									<td>
										<img src="<?php echo base_url('assets/uploadFiles/study') ?>/<?php echo $row->bannerpath; ?>" height="100" width="100">
										
									</td>
									<td><?php echo $row->inst_type; ?></td>
									<td>
										<button type="button" class="btn btn-outline-warning btn-sm" data-toggle="modal" title="Click to view" data-target="#courseOverview<?php echo $row->id; ?>">
				              view
				            </button>
										<div class="modal fade" id="courseOverview<?php echo $row->id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
											<div class="modal-dialog modal-dialog-centered" role="document">
												<div class="modal-content">
													<div class="modal-header">
														<h5 class="modal-title">Short Note</h5>
														<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				                      <span aria-hidden="true">&times;</span>
				                    </button>
													</div>
													<div class="modal-body m-3">
														<p class="mb-0"><?php echo $row->shortnote; ?></p>
													</div>
													<div class="modal-footer">
														<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
														
													</div>
												</div>
											</div>
										</div>
									</td>
									<td>
										<a href="<?php echo base_url("Admin/changeHomeView") ?>/<?php echo $row->id; ?>/<?php echo $row->homeview == '1' ? '0' : '1'; ?>" data-toggle="tooltip" title="Click to Change Status">
										<?php if ($row->homeview == 1) { ?>
										<span class="badge badge-success">On</span>
										<?php } elseif ($row->homeview == 0) { ?>
										<span class="badge badge-danger">Off</span>
										<?php } ?>
										</a>
									</td> -->
										<td>
											<!-- <a onclick="return confirm('Are you sure?')" href="<?php echo base_url("Counsellor/DeleteUniversities/") ?><?php echo $row->id; ?>/<?php echo $row->imgpath; ?>" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
										<a href="<?php echo base_url("Counsellor/Universities") ?>/update/<?php echo $row->id; ?>/<?php echo $row->imgpath; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a> -->
											<a href="<?php echo base_url("Counsellor/Brochure/" . $unidet->id) ?>" data-toggle="tooltip" class="btn btn-outline-faraz btn-sm" title="View Brochure."><i class="align-middle" data-feather="plus"></i></a>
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
		ext = ext[ext.length - 1].toLowerCase();
		var arrayExtensions = ["jpg", "jpeg", "png"];

		if (arrayExtensions.lastIndexOf(ext) == -1) {
			//alert("Wrong extension type.");
			$("#logoExtError").html("<p style='color:#FF0000'>Wrong extension type. Only jpg , jpeg and png allowed.</p>");
			$(".files").val("");
		} else {
			$("#logoExtError").html("");
		}
	}

	function validateBanner(file) {
		var ext = file.split(".");
		ext = ext[ext.length - 1].toLowerCase();
		var arrayExtensions = ["jpg", "jpeg", "png"];

		if (arrayExtensions.lastIndexOf(ext) == -1) {
			//alert("Wrong extension type.");
			$("#bannerExtError").html("<p style='color:#FF0000'>Wrong extension type. Only jpg , jpeg and png allowed.</p>");
			$(".files").val("");
		} else {
			$("#bannerExtError").html("");
		}
	}
</script>
<script>
	$(document).ready(function() {
		$("#files").change(function() {
			$("#logoSizeError").html("");
			$(".files").css("border-color", "#F0F0F0");
			var file_size = $('#files')[0].files[0].size;
			if (file_size > 204800) {
				$("#logoSizeError").html("<p style='color:#FF0000'>File should not be more than of 200kb.</p>");
				$(".files").css("border-color", "#FF0000");
				$(".files").val("");
				return false;
			}
			return true;
		});
		$("#files2").change(function() {
			$("#bannerSizeError").html("");
			$(".files2").css("border-color", "#F0F0F0");
			var file_size = $('#files2')[0].files[0].size;
			if (file_size > 512000) {
				$("#bannerSizeError").html("<p style='color:#FF0000'>File should not be more than of 500kb.</p>");
				$(".files2").css("border-color", "#FF0000");
				$(".files2").val("");
				return false;
			}
			return true;
		});
	});
</script>
