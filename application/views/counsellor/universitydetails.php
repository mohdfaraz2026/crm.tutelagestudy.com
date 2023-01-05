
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
							<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">
								<?php 
									echo str_replace("_", " ", $this->uri->segment(4));
								?>
							</h5>
						</div>
					</div>
				</div>
				
				<div class="col-md-4 text-center">
					<div class="card py-2 py-md-3 ">
						<div class="card-body ">
							<a href="<?php echo base_url("Admin/UOverview") ?>/<?php echo $this->uri->segment(3); ?>/<?php echo $this->uri->segment(4); ?>" data-toggle="tooltip" class="btn btn-warning" title="View">Overview</a>
						</div>
					</div>
				</div>
				<div class="col-md-4 text-center">
					<div class="card py-2 py-md-3 ">
						<div class="card-body ">
							<a href="<?php echo base_url("Admin/UCourses") ?>/<?php echo $this->uri->segment(3); ?>/<?php echo $this->uri->segment(4); ?>" data-toggle="tooltip" class="btn btn-warning" title="View">Courses</a>
						</div>
					</div>
				</div>
				<div class="col-md-4 text-center">
					<div class="card py-2 py-md-3 ">
						<div class="card-body ">
							<a href="<?php echo base_url("Admin/UScholarship") ?>/<?php echo $this->uri->segment(3); ?>/<?php echo $this->uri->segment(4); ?>" data-toggle="tooltip" class="btn btn-warning" title="View">Scholarship</a>
						</div>
					</div>
				</div>
				<div class="col-md-4 text-center">
					<div class="card py-2 py-md-3 ">
						<div class="card-body ">
							<a href="<?php echo base_url("Admin/UGallery") ?>/<?php echo $this->uri->segment(3); ?>/<?php echo $this->uri->segment(4); ?>" data-toggle="tooltip" class="btn btn-warning" title="View">Gallery</a>
						</div>
					</div>
				</div>
				<div class="col-md-4 text-center">
					<div class="card py-2 py-md-3 ">
						<div class="card-body ">
							<a href="<?php echo base_url("Admin/UFacilities") ?>/<?php echo $this->uri->segment(3); ?>/<?php echo $this->uri->segment(4); ?>" data-toggle="tooltip" class="btn btn-warning" title="View">Facilities</a>
						</div>
					</div>
				</div>
				<div class="col-md-4 text-center">
					<div class="card py-2 py-md-3 ">
						<div class="card-body ">
							<a href="<?php echo base_url("Admin/UNews") ?>/<?php echo $this->uri->segment(3); ?>/<?php echo $this->uri->segment(4); ?>" data-toggle="tooltip" class="btn btn-warning" title="View">News</a>
						</div>
					</div>
				</div>
				
			</div>
		</div>
	</main>
	