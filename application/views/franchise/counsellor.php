<main class="content">
	<div class="container-fluid p-0">
		<?php
		if ($this->session->flashdata('smsg')) {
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
																																															echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add New';
																																															?> Counsellor</h5>

					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="card-body">
								<form action="<?php echo base_url($this->uri->segment(3) == 'update' ? 'Franchise/updateCounsellor/' : 'Franchise/addCounsellor/'); ?>" method="post" enctype="multipart/form-data">
									<?php
									if ($this->uri->segment(3) == 'update') {
									?>
										<input type="hidden" name="id" value="<?php echo $this->uri->segment(4); ?>">
									<?php } ?>
									<div class="row">
										<div class="form-group col-md-4 col-sm-12">
											<label class="form-label sr-only" for="name"></label>
											<input name="name" placeholder="Enter name" class="form-control" type="text" id="name" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->name : ''; ?>" required>
										</div>
										<div class="form-group col-md-4 col-sm-12">
											<label class="form-label sr-only" for="email"></label>
											<input name="email" placeholder="Enter email" class="form-control" type="email" id="email" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->email : ''; ?>" required>
										</div>
										<div class="form-group col-md-4 col-sm-12">
											<label class="form-label sr-only" for="mobile"></label>
											<input name="mobile" placeholder="Enter mobile" class="form-control" type="text" id="mobile" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->mobile : ''; ?>" required>
										</div>
										<?php
										if ($this->uri->segment(3) == 'update') {
										?>
											<div class="form-group col-md-4 col-sm-12">
												<label class="form-label sr-only" for="password"></label>
												<input name="password" placeholder="Enter password" class="form-control" type="text" id="password" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->password : ''; ?>">
											</div>
										<?php } ?>
										<div class="form-group col-md-12 col-sm-12">
											<button type="submit" class="btn btn-primary mb-2">
												<?php
												echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add';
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
						<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Counsellor</h5>

					</div>
					<div class="card-body">
						<table style="font-size:small" id="datatables-basic" class="table table-striped">
							<thead>
								<tr>
									<th>S.No.</th>
									<th>Login Details</th>
									<th>Name</th>
									<th>Email</th>
									<th>Mobile</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i = 1;
								foreach ($counsellor as $row) {
								?>
									<tr>
										<td><?php echo $i;
												$i++; ?></td>
										<td>
											Loging Id : <b><?php echo $row->loginid; ?></b><br>
											Password : <b><?php echo $row->password; ?></b><br>
											Role : <b><?php echo $row->role; ?></b><br>
										</td>
										<td><?php echo $row->name; ?></td>
										<td><?php echo $row->email; ?></td>
										<td><?php echo $row->mobile; ?></td>

										<td>
											<a href="<?php echo base_url("Franchise/empProfile/") ?><?php echo $row->loginid; ?>" data-toggle="tooltip" class="btn btn-outline-warning btn-sm" title="Go to Profile"><i class="align-middle" data-feather="user"></i></a>
											<!-- <a onclick="return confirm('Are you sure?')" href="<?php echo base_url("Franchise/deleteCounsellor/") ?><?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a> -->
											<a href="<?php echo base_url("Franchise/Employees"); ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
	function onOffAjax(id, val) {
		//alert(id+' , '+val);
		var tbl = 'tbl_admin';
		var col = 'ub';
		if (id != '') {
			$.ajax({
				url: "<?php echo base_url(); ?>Franchise/onOffAjax",
				method: "POST",
				data: {
					id: id,
					tbl: tbl,
					col: col,
					val: val
				},
				success: function(data) {
					//location.reload(true);
					if (val == 0) {
						$('#hvperon' + id).hide();
						$('#hvperoff' + id).hide();
						$('#hvtempon' + id).hide();
						$('#hvtempoff' + id).show();
					}
					if (val == 1) {
						$('#hvperon' + id).hide();
						$('#hvperoff' + id).hide();
						$('#hvtempon' + id).show();
						$('#hvtempoff' + id).hide();
					}
				}
			});
		}
	}
</script>