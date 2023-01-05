<?php
	$ids = '';
	foreach($allbrochure as $row1){
 		$ids .= $row1->id.',';
 	}
?>
<style>
	div.card {
	  background-color:#fff;
	  border: 1px solid orange;
	}
	
	div.signBox{
	  border: 1px solid #cc3300!important;
	}
	div.ex3 {
	  height: 555px;
	  overflow: auto;
	}
</style>
<main class="content" onload="showButton()">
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
		<?php
			if($this->session->flashdata('emsg')){
		?>
		<div class="alert alert-danger alert-outline-coloured alert-dismissible" role="alert">
			<div class="alert-icon">
				<i class="far fa-fw fa-bell"></i>
			</div>
			<div class="alert-message">
				<strong>
					<?php echo $this->session->flashdata('emsg'); ?>
				</strong>
			</div>
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
				<span aria-hidden="true">&times;</span>
			</button>
		</div>
		<?php } ?>
		
		<div class="row">
			<div class="col-md-4 col-sm-12">
				<div class="card ex3">
					<div class="card-header">
						Asign following University.
					</div>
					<?php
			    	foreach($allbrochure as $row){ 
					?>
					<div class="list-group" style="font-weight:bold;color:#fff!important">
						<a href="javascript:void()" class="list-group-item">
							<div class="row no-gutters align-items-center">
								<div class="col-12">
									<div class="text-dark"><?php echo ucwords($row->name); ?></div>
								</div>
							</div>
						</a>
					</div>
					<?php } ?>
				</div>
			</div>
			<div class="col-lg-8 col-xl-8 col-sm-12 order-2 order-lg-1">
				<div class="card">
					<form action="<?php echo base_url('Admin/AsignBrochure/'); ?>" method="post">
            <input id="ids" name="ids" type="hidden" class="form-control" value="<?php echo $ids; ?>">
            <input id="utype" name="utype" type="hidden" class="form-control" value="<?php echo $utype; ?>">
						<div class="card-body h-100">
							<div class="form-group col-md-12 col-sm-12">
                <label class="form-label sr-only" for="agentid"></label>
          			<select class="form-control mb-2 mr-sm-2 select2" data-toggle="select2"  id="agentid" name="agentid" required>
                  <option value="">Select <?php echo $utype; ?>..</option>
                  <?php
                		$tbl = 'tbl_'.$utype;
                		if($utype=='alluser'){
                  		$data = $this->mm->getAllData7(array('role'=>'counsellor'),$tbl);
                		}else{
                			$data = $this->mm->getAllData($tbl);
                		}
                    foreach($data as $row){
                  ?>
                  <option value="<?php echo $utype=='agent' ? $row->agentid:$row->loginid; ?>"><?php echo $row->name;?> (<?php echo $utype=='agent' ? $row->agentid:$row->loginid; ?>)</option>
                  <?php } ?>
                </select>
              </div>
							<div class="form-group col-md-12 col-sm-12">
								<button type="submit" class="btn btn-primary mb-2" style="float:right;">
									<i class="align-middle" data-feather="send"></i>&nbsp;Submit
								</button>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>

	</div>
</main>