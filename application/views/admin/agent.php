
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
				<div class="col-12">
					<div class="card">
						<div class="card-header">
							<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Agent</h5>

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
										<th>Login</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									<?php
										$i=1;
										foreach($agent as $row){
									?>
									<tr>
										<td><?php echo $i; $i++; ?></td>
										<td>
											Loging Id : <b><?php echo $row->agentid; ?></b><br>
											Password : <b><?php echo $row->password; ?></b><br>
										</td>
										<td><?php echo $row->name; ?></td>
										<td><?php echo $row->email; ?></td>
										<td><?php echo $row->mobile; ?></td>
										<td>
											<a onclick="myfunction('<?php echo $row->id; ?>','<?php echo $row->is_valid; ?>')" data-toggle="tooltip" title="Click to Change Status">
											<?php if($row->is_valid == 1){ ?>
											<span class="badge badge-success">On</span>
											<?php }elseif($row->is_valid == 0){ ?>
											<span class="badge badge-danger">Off</span>
											<?php } ?>
											</a>
										</td>
										<td>
											<a href="<?php echo base_url("Admin/AgentProfile/") ?><?php echo $row->agentid; ?>" data-toggle="tooltip" class="btn btn-outline-warning btn-sm" title="Go to Profile"><i class="align-middle" data-feather="user"></i></a>
											<a href="<?php echo base_url("Admin/AgentStudent/".$row->agentid) ?>" data-toggle="tooltip" class="btn btn-outline-faraz btn-sm" title="Go to Agent Student"><i class="align-middle" data-feather="user-plus"></i></a>
											<a onclick="DeleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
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
		function myfunction(id,val){
			//alert(id+,+val);
	    if(id != ''){
	     $.ajax({
	      url:"<?php echo base_url(); ?>Admin/allowLogin",
	      method:"POST",
	      data:{id:id,val:val},
	      success:function(data)
	      {
	      	location.reload(true);
	      }
	     });
	    }
		}
		function DeleteAjax(id){
			//alert(id);
			var tbl = 'tbl_agent';
			var deleteConfirm = confirm("Are you sure?");
			if (deleteConfirm == true) {
		    if(id != ''){
		     $.ajax({
		      url:"<?php echo base_url(); ?>Admin/DeleteAjax",
		      method:"POST",
		      data:{id:id,tbl:tbl},
		      success:function(data)
		      {
		      	location.reload(true);
		      }
		     });
		    }
		  }
		}
	</script>