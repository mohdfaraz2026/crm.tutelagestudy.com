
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
				<h1 class="h3 mb-3">Profile</h1>
				<div class="row">
					<div class="col-md-4 col-xl-3">
						<div class="card mb-3">
							<div class="card-header">
								<h5 class="card-title mb-0">Profile Details</h5>
							</div>
							<div class="card-body text-center">
								<img src="<?php echo base_url('assets/admin/') ?>img/icon/avatar.jpg" alt="Marie Salter" class="img-fluid rounded-circle mb-2" width="128" height="128" />
							</div>
							<hr class="my-0" />
							<div class="card-body">
								<ul class="list-unstyled mb-0">
									<li class="mb-1"><span data-feather="home" class="feather-sm mr-1"></span> <b>Name</b> : <?php echo $profile->name; ?></li>

									<li class="mb-1"><span data-feather="briefcase" class="feather-sm mr-1"></span> <b>login id</b> : <?php echo $profile->loginid; ?></li>
								</ul>
							</div>
						</div>
					</div>
					<div class="col-md-8 col-xl-9">
						<div class="card">
							<div class="card-header">
								<h5 class="card-title mb-0">Update Details
									<div style="display:inline-block;float:right;" class="mb-3">
										<a style="color:red" onclick="viewUpdate();" role="button" title="Edit" data-toggle="tooltip" class="editbtn"><i class="align-middle" data-feather="edit-2"></i></a>
									</div>
								</h5>
							</div>
							<div class="card-body h-100">
								<div class="media">
									<form id="validation-form" method="post" enctype="multipart/form-data" action="<?php echo base_url('Counsellor/UpdateProfile') ?>">
										<div class="row">
											<div class="form-group col-md-4">
												<label class="form-label" for="name">Name</label>
												<input type="text" class="form-control mb-2 mr-sm-2" id="name" name="name" placeholder="Enter name" value="<?php echo $profile->name; ?>" required readonly>
											</div>
											<!-- <div class="form-group col-md-4">
												<label class="form-label" for="username">Username</label>
												<input type="text" class="form-control mb-2 mr-sm-2" id="username" name="username" placeholder="Enter Username" value="<?php echo $profile->loginid; ?>" required readonly>
											</div> -->
											<div class="form-group col-md-4">
												<label class="form-label" for="password">Password</label>
												<input type="password" class="form-control mb-2 mr-sm-2" id="password" name="password" placeholder="Enter Password" value="<?php echo $profile->password; ?>" required readonly>
											</div>
											<div class="form-group col-md-4">
												<label class="form-label" for="email">Email</label>
												<input type="email" class="form-control mb-2 mr-sm-2" id="email" name="email" placeholder="Enter Password" value="<?php echo $profile->email; ?>" required readonly>
											</div>
										
											<div class="form-group col-md-12 updbtn" style="display:none">
												<button type="submit" name="update" class="btn btn-primary mb-2">Update</button>
											</div>
											<!-- <div class="form-group col-md-12 editbtn">
												<a style="color:#fff" onclick="viewUpdate();" role="button" class="btn btn-primary mb-2">Edit</a>
											</div> -->
										</div>
									</form>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</main>
		<script>
			function viewUpdate(){
				$('.updbtn').show();
				$('.editbtn').hide();
				$("#name,#email,#username,#password").removeAttr('readonly');
			}
		</script>