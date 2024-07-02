<script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
<script type="text/javascript" src="<?php echo base_url('assets/'); ?>ckeditor/adapters/jquery.js"></script>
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
							<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"><?php 
								echo $this->uri->segment(3)=='update'? 'Update' :'New';
							?> Leadtype</h5>
							
						</div>
						<div class="row">
							<div class="col-md-12">
								<div class="card-body">
									<?php 
										if($this->uri->segment(3)=='update'){
											echo form_open_multipart ('Franchise/updateleadtype/'); 
									?>
		 							<input type="hidden" name="id" value="<?php echo $this->uri->segment(4);?>">
									<?php 
										}else{
		  								echo form_open_multipart ('Franchise/addleadtype/');
										}
		  						?>
									<div class="row">
									
	                  <div class="form-group col-md-12">
											<label class="form-label sr-only" for="title"></label>
											<input name="title" placeholder="Enter title" class="form-control" type="text" id="title" value="<?php echo $this->uri->segment(3)=='update'? $rec->title :'';?>">
										</div>
										
										<div class="form-group col-md-4">
											<button type="submit" class="btn btn-primary mb-2">
												<?php
													echo $this->uri->segment(3)=='update'? 'Update' :'Save';
												?>
											</button>
										</div>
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
							<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Leadtype List</h5>

						</div>
						<div class="card-body">
							<table id="datatables-basic" class="table table-striped">
								<thead>
									<tr>
										<th>S.No.</th>
										<th>Title</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									<?php
										$i=1;
										foreach($leadtype as $row){
											$tbl2d = 'asigned_leads';
											$where = array(
												'lead_type' => $row->slug,
												'clr_id' => $this->session->userdata('userid')
											);
											$numoflead = $this->mm->getCount($where,$tbl2d);
									?>
									<tr>
										<td><?php echo $i; $i++; ?></td>
										<td><?php echo $row->title; ?> <?php echo '<span class="badge badge-pill badge-warning">'.$numoflead.'</span>'; ?></td>
										<td>
											<a href="<?php echo base_url("Franchise/StudentLeads/".$row->slug) ?>" data-toggle="tooltip" class="btn btn-github btn-sm" title="Go to table"><i class="align-middle" data-feather="list"></i></a>
											<?php if($numoflead==0){ ?>
											<a onclick="return confirm('Are you sure?')" href="<?php echo base_url("Franchise/deleteleadtype/") ?><?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
											<?php } ?>
											<a href="<?php echo base_url("Franchise/leadtype") ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
