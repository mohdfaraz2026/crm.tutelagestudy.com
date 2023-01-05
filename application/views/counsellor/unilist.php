
<main class="content">
	<div class="container-fluid p-0">
		
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Universities List</h5>

					</div>
					<div class="card-body">
						<table id="datatables-basic" class="table table-striped" style="width:100%">
							<thead>
								<tr>
									<th>S.No.</th>
									<th>Image</th>
									<th>Name</th>
									<!-- <th>Code/ID</th>
									<th>Views</th> -->
									<!-- <th>City</th>
									<th>Rank</th>
									<th>Inst Type</th>
									<th>Short Note</th> -->
									<!-- <th>Status</th> -->
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
									$i=1;
									foreach($Universities as $row){
								?>
								<tr>
									<td><?php echo $i; $i++; ?></td>
									<td><img src="<?php echo base_url('assets/uploadFiles/study') ?>/<?php echo $row->imgpath; ?>" height="100" width="100"></td>
									<!-- <td><?php echo $row->inst_type; ?></td> -->
									<td><?php echo $row->name; ?></td>
									<!-- <td><?php echo $row->code; ?></td>
									<td><?php echo $row->views; ?></td>
									<td><?php echo $row->city; ?></td>
									<td><?php echo $row->rank; ?></td> -->
									
									<!-- <td>
										<textarea><?php echo $row->shortnote; ?></textarea>
									</td> -->
									<td>
										<!-- <a onclick="return confirm('Are you sure?')" href="<?php echo base_url("Admin/DeleteUniversities/") ?><?php echo $row->id; ?>/<?php echo $row->imgpath; ?>" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
										<a href="<?php echo base_url("Admin/Universities") ?>/update/<?php echo $row->id; ?>/<?php echo $row->imgpath; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a> -->
										<a href="<?php echo base_url("Admin/".$this->uri->segment(3)) ?>/<?php echo $row->id; ?>/<?php echo $row->uname; ?>" data-toggle="tooltip" class="btn btn-outline-warning btn-sm" title="Add"><i class="align-middle" data-feather="plus"></i></a>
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