<main class="content">
	<div class="container-fluid p-0">
		<?php if($this->session->flashdata('smsg')){?>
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
		<nav aria-label="breadcrumb">
		  <ol class="breadcrumb">
		    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Dashboard</a></li>
		    <li class="breadcrumb-item"><a href="<?php echo base_url('Admin/LandingPage'); ?>">Landing Page</a></li>
		    <li class="breadcrumb-item active" aria-current="page">Profile</li>
		  </ol>
		</nav>
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h5 style="font-size:20px;color:#cd2122" class="card-title"> Landing Page University</h5>
					</div>
					<div class="card-body">
						<table id="datatables-basic" class="table table-striped">
							<thead>
								<tr>
									<th>S.No.</th>
									<th>Name</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
									$i=1;
									foreach($rows as $row){
										$uni = $this->mm->getAllData3('id',$row->uni_id,'tbl_universities');
								?>
								<tr id="row<?php echo $row->id; ?>">
									<td><?php echo $i; $i++; ?></td>
									<td><?php echo $uni->name; ?></td>
									<td>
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
	function DeleteAjax(id){
    var tbl = 'tbl_asignuni';
    var deleteConfirm = confirm("Are you sure?");
    if (deleteConfirm == true) {
      if(id != ''){
        $.ajax({
          url:"<?php echo base_url(); ?>Common/DeleteAjax",
          method:"POST",
          data:{id:id,tbl:tbl},
          success:function(data)
          {
            $('#row'+id).remove();
          }
        });
      }
    }
  }
</script>