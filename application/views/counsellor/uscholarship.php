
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
		<?php $this->load->view('admin/uheader'); ?>
		<?php 
				if($this->uri->segment(5)=='update'){
					$formv->form = 1;
				}else{
	        $col = 'uri';
	        $val = $this->uri->segment(2);
	        $tbl = 'tbl_uri';
	        $formv = $this->mm->getAllData3($col,$val,$tbl);
      	}
     	?>
		<div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-header" style="background-color:#fff">
						<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"><?php 
								echo $this->uri->segment(5)=='update'? 'Update' :'Add';
							?> Scholarship</h5>
						<div style="display:<?php echo $this->uri->segment(5)=='update'?'none':'inline-block' ?>;float:right;" class="mb-3">
								<?php if($formv->form==0){ ?>
								<a href="<?php echo base_url("Admin/updateForm2/"); ?><?php echo $formv->form==0?1:0 ?>/<?php echo $this->uri->segment(2); ?>/<?php echo $this->uri->segment(3); ?>/<?php echo $this->uri->segment(4); ?>" data-toggle="tooltip" class="btn btn-outline-danger plus" title="Maximize"><i class="align-middle" data-feather="plus"></i></a>
								<?php }elseif($formv->form==1){ ?>
								<a href="<?php echo base_url("Admin/updateForm2/"); ?><?php echo $formv->form==0?1:0 ?>/<?php echo $this->uri->segment(2); ?>/<?php echo $this->uri->segment(3); ?>/<?php echo $this->uri->segment(4); ?>" data-toggle="tooltip" class="btn btn-outline-danger minus" title="Minimize"><i class="align-middle" data-feather="minus"></i></a>
								<?php } ?>
							</div>
					</div>
					<div class="card-body mydiv" style="display:<?php if($formv->form==0){echo 'none';} ?>;">
						<?php 
							if($this->uri->segment(5)=='update'){
								echo form_open_multipart ('Admin/updateUScholarship/'.$this->uri->segment(3).'/'.$this->uri->segment(4)); 
						?>
							<input type="hidden" name="id" value="<?php echo $this->uri->segment(6);?>">
						<?php 
							}else{
								echo form_open_multipart ('Admin/addUScholarship/'.$this->uri->segment(3).'/'.$this->uri->segment(4));
							}
						?>
						<div class="row">
							<div class="form-group col-md-4">
								<label class="form-label sr-only" for="sch_name">Scholarship Name</label>
								<input type="text" class="form-control mb-2 mr-sm-2" id="sch_name" name="sch_name" placeholder="Enter Scholarship Name" value="<?php echo $this->uri->segment(5)=='update'? $rec->sch_name :'';?>" >
							</div>
							<div class="form-group col-md-4">
								<label class="form-label sr-only" for="last_date"></label>
								<input type="text" class="form-control mb-2 mr-sm-2" id="last_date" name="last_date" placeholder="Enter Last Date" value="<?php echo $this->uri->segment(5)=='update'? $rec->last_date :'';?>" >
							</div>
							<div class="form-group col-md-4">
								<label class="form-label sr-only" for="level">Education Level</label>
								<select class="form-control mb-2 mr-sm-2" id="level" name="level" placeholder="Select Education level" required>
									<option value="">Select Education level</option>
									<option <?php $cls = $this->uri->segment(5)=='update'? $rec->level :''; if($cls=='CERTIFICATE'){echo 'Selected';}?>>CERTIFICATE</option>
									<option <?php $cls = $this->uri->segment(5)=='update'? $rec->level :''; if($cls=='PRE-UNIVERSITY'){echo 'Selected';}?>>PRE-UNIVERSITY</option>
									<option <?php $cls = $this->uri->segment(5)=='update'? $rec->level :''; if($cls=='DIPLOMA'){echo 'Selected';}?>>DIPLOMA</option>
									<option <?php $cls = $this->uri->segment(5)=='update'? $rec->level :''; if($cls=='UNDER-GRADUATE'){echo 'Selected';}?>>UNDER-GRADUATE</option>
									<option <?php $cls = $this->uri->segment(5)=='update'? $rec->level :''; if($cls=='POST-GRADUATE'){echo 'Selected';}?>>POST-GRADUATE</option>
									<option <?php $cls = $this->uri->segment(5)=='update'? $rec->level :''; if($cls=='PHD-DOCTORATE'){echo 'Selected';}?>>PHD-DOCTORATE</option>
								</select>
							</div>
							<div class="form-group col-md-4">
								<label class="form-label sr-only" for="discipline">Discipline</label>
								<input type="text" class="form-control mb-2 mr-sm-2" id="discipline" name="discipline" placeholder="Enter Discipline" value="<?php echo $this->uri->segment(5)=='update'? $rec->discipline :'';?>" >
							</div>
							<div class="form-group col-md-4">
								<label class="form-label sr-only" for="amount">Amount</label>
								<input type="text" class="form-control mb-2 mr-sm-2" id="amount" name="amount" placeholder="Enter Amount" value="<?php echo $this->uri->segment(5)=='update'? $rec->amount :'';?>" >
							</div>
							
							<div class="form-group col-md-12">
								<label class="form-label" for="shortnote"><h3>Overview</h3> </label>
								<textarea rows="12" class="form-control mb-2 mr-sm-2" id="shortnote" name="shortnote" placeholder="Enter description"><?php echo $this->uri->segment(5)=='update'? $rec->shortnote :'';?></textarea>
							</div>
							<div class="form-group col-md-12">
								<label class="form-label" for="criteria"><h3>Criteria</h3> </label>
								<textarea rows="6" class="form-control mb-2 mr-sm-2" id="criteria" name="criteria" placeholder="Enter description"><?php echo $this->uri->segment(5)=='update'? $rec->criteria :'';?></textarea>
							</div>
							<div class="form-group col-md-12">
								<label class="form-label" for="howapply"><h3>How to Apply</h3> </label>
								<textarea rows="6" class="form-control mb-2 mr-sm-2" id="howapply" name="howapply" placeholder="Enter description"><?php echo $this->uri->segment(5)=='update'? $rec->howapply :'';?></textarea>
							</div>

							<div class="form-group col-md-4">
								<button type="submit" class="btn btn-primary mb-2">
									<?php
										echo $this->uri->segment(5)=='update'? 'Update' :'Add';
									?>
								</button>	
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
						<h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Scholarship List</h5>
					</div>
					<div class="card-body">
						<table id="datatables-basic" class="table table-striped" style="width:100%">
							<thead>
								<tr>
									<th>S.No.</th>
									<th>Scholarship Name</th>
									<th>Last Date</th>
									<th>Level</th>
									<th>Amount</th>
									<th>Discipline</th>
									<th>More</th>
									<!-- 
									<th>Criteria</th>
									<th>How to apply</th> -->
									<!-- <th>Status</th> -->
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
									$i=1;
									foreach($uscholarship as $row){
								?>
								<tr>
									<td><?php echo $i; $i++; ?></td>
									<td><?php echo $row->sch_name; ?></td>
									<td><?php echo $row->last_date; ?></td>
									<td><?php echo $row->level; ?></td>
									<td><?php echo $row->amount; ?></td>
									<td><?php echo $row->discipline; ?></td>
									<td>
										<button type="button" class="btn btn-outline-warning btn-sm" data-toggle="modal" title="Click to view" data-target="#courseOverview<?php echo $row->id; ?>">
				              view
				            </button>
										<div class="modal fade" id="courseOverview<?php echo $row->id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
											<div class="modal-dialog modal-dialog-centered" role="document">
												<div class="modal-content">
													<div class="modal-header">
														<h5 class="modal-title">Shortnote</h5>
													</div>
													<div class="modal-body m-3">
														<p class="mb-0"><?php echo $row->shortnote; ?></p>
													</div>

													<div class="modal-header">
														<h5 class="modal-title">Criteria</h5>
													</div>
													<div class="modal-body m-3">
														<p class="mb-0"><?php echo $row->criteria; ?></p>
													</div>

													<div class="modal-header">
														<h5 class="modal-title">How to apply</h5>
													</div>
													<div class="modal-body m-3">
														<p class="mb-0"><?php echo $row->howapply; ?></p>
													</div>

													<div class="modal-footer">
														<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
														
													</div>
												</div>
											</div>
										</div>
									</td>
									<!-- <td>
										<textarea><?php //echo $row->criteria; ?></textarea>
									</td>
									<td>
										<textarea><?php //echo $row->howapply; ?></textarea>
									</td> -->
									
									<td>
										<a onclick="return confirm('Are you sure?')" href="<?php echo base_url("Admin/DeleteUScholarship/") ?><?php echo $this->uri->segment(3).'/'.$this->uri->segment(4) ?>/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
										<a href="<?php echo base_url("Admin/UScholarship/") ?><?php echo $this->uri->segment(3).'/'.$this->uri->segment(4) ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
<!-- <script type="text/javascript">
  bkLib.onDomLoaded(function() { nicEditors.allTextAreas() });
</script> -->
<script type="text/javascript">
	//<![CDATA[
	CKEDITOR.replace('shortnote');
	CKEDITOR.replace('criteria');
	CKEDITOR.replace('howapply');
	//]]>
</script>
<script>
	document.addEventListener("DOMContentLoaded", function(event) {
		
		// Daterangepicker
		$('input[name="daterange"]').daterangepicker({
			opens: 'left'
		});
		$('input[name="datetimes"]').daterangepicker({
			timePicker: true,
			opens: 'left',
			startDate: moment().startOf('hour'),
			endDate: moment().startOf('hour').add(32, 'hour'),
			locale: {
				format: 'M/DD hh:mm A'
			}
		});
		$('input[name="last_date"]').daterangepicker({
			singleDatePicker: true,
			showDropdowns: true
		});
		var start = moment().subtract(29, 'days');
		var end = moment();

		function cb(start, end) {
			$('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
		}
		$('#reportrange').daterangepicker({
			startDate: start,
			endDate: end,
			ranges: {
				'Today': [moment(), moment()],
				'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
				'Last 7 Days': [moment().subtract(6, 'days'), moment()],
				'Last 30 Days': [moment().subtract(29, 'days'), moment()],
				'This Month': [moment().startOf('month'), moment().endOf('month')],
				'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
			}
		}, cb);
		cb(start, end);
	});
</script>