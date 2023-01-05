			<div class="row">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header" style="background-color:#fff">
							<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">
								<?php 
									echo strtoupper(str_replace("-", " ", $this->uri->segment(4)));
								?>
							</h5>
							<div style="display:inline-block;float:right;font-size:20px;color:#cd2122" class="mb-3">
								<?php 
									echo ltrim($this->uri->segment(2), $this->uri->segment(2)[0]);
								?>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<div class="card">
							<div class="card-header" style="background-color:#fff">
							
								<a href="<?php echo base_url("Admin/Universities") ?>" data-toggle="tooltip" class="btn btn<?php echo $this->uri->segment(2)=='Universities'?'-':'-outline-'; ?>warning">Back to list</a>
							
								<a href="<?php echo base_url("Admin/UOverview") ?>/<?php echo $this->uri->segment(3); ?>/<?php echo $this->uri->segment(4); ?>" data-toggle="tooltip" class="btn btn<?php echo $this->uri->segment(2)=='UOverview'?'-':'-outline-'; ?>warning">Overview</a>
							
								<a href="<?php echo base_url("Admin/UCourses") ?>/<?php echo $this->uri->segment(3); ?>/<?php echo $this->uri->segment(4); ?>" data-toggle="tooltip" class="btn btn<?php echo $this->uri->segment(2)=='UCourses'?'-':'-outline-'; ?>warning">Courses</a>
							
						
								<a href="<?php echo base_url("Admin/UGallery") ?>/<?php echo $this->uri->segment(3); ?>/<?php echo $this->uri->segment(4); ?>" data-toggle="tooltip" class="btn btn<?php echo $this->uri->segment(2)=='UGallery'?'-':'-outline-'; ?>warning">Gallery</a>
							
						
								<a href="<?php echo base_url("Admin/UFacilities") ?>/<?php echo $this->uri->segment(3); ?>/<?php echo $this->uri->segment(4); ?>" data-toggle="tooltip" class="btn btn<?php echo $this->uri->segment(2)=='UFacilities'?'-':'-outline-'; ?>warning">Facilities</a>
							
						
							
								<a href="<?php echo base_url("Admin/UNews") ?>/<?php echo $this->uri->segment(3); ?>/<?php echo $this->uri->segment(4); ?>" data-toggle="tooltip" class="btn btn<?php echo $this->uri->segment(2)=='UNews'?'-':'-outline-'; ?>warning">News</a>
							
						
								<a href="<?php echo base_url("Admin/UScholarship") ?>/<?php echo $this->uri->segment(3); ?>/<?php echo $this->uri->segment(4); ?>" data-toggle="tooltip" class="btn btn<?php echo $this->uri->segment(2)=='UScholarship'?'-':'-outline-'; ?>warning">Scholarship</a>
							</div>
						</div>
					</div>
				</div>
			</div>