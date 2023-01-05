<div class="modal fade" id="enrollStudentModel" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Enroll Student</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body m-3">
				<div class="row">
					<div class="col-md-12">
						<div class="card">
							<div class="row">
								<div class="col-md-12">
									<div class="card-body">
										<form action="<?php echo base_url('Common/enrollStd/') ?>" method="post">
											<input type="hidden" name="stdid" value="<?php echo $this->uri->segment(3); ?>">
											<input type="hidden" name="retpath" value="<?php echo $this->uri->uri_string(); ?>">
											<div class="row">
												<div class="form-group col-md-6 col-sm-12">
													<label class="form-label" for="country">country</label>
													<select class="form-control mb-2 mr-sm-2 select2" name="country" id="country">
														<option value="">Select country</option>
														<?php
														$tbl = 'tbl_universities';
														$whrc = array('id !=' => 0,);
														$program = $this->mm->getDataByOWG('country', 'ASC', $whrc, 'country', $tbl);
														foreach ($program as $row) {
														?>
															<option value="<?php echo $row->country; ?>"><?php echo $row->country; ?></option>
														<?php } ?>
													</select>
												</div>
												<div class="form-group col-md-6 col-sm-12">
													<label class="form-label" for="university">Select University</label>
													<select class="form-control select2" data-toggle="select2" name="uname" id="euniversity" required="">
														<option value="">Select...</option>
														<?php
														$univ = $this->mm->getAllData('tbl_universities');
														foreach ($univ as $row) {
														?>
															<option value="<?php echo $row->uname; ?>"><?php echo $row->name; ?></option>
														<?php } ?>
													</select>
												</div>
												<div class="form-group col-md-6 col-sm-12">
													<label class="form-label" for="prog_id">Program</label>
													<input type="text" class="form-control" name="course">
												</div>
												<div class="form-group col-md-6 col-sm-12">
													<label class="form-label" for="prog_id">Total Fees</label>
													<input type="number" class="form-control" name="total_fees">
												</div>
												<div class="form-group col-md-6 col-sm-12">
													<label class="form-label" for="prog_id">Deposit Date</label>
													<input type="date" class="form-control" name="next_fees_date">
												</div>
												<div class=" form-group col-md-4 mb-2 mr-sm-2">
													<button type="submit" class="btn btn-primary mb-2">Submit</button>
												</div>
											</div>
										</form>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<script>
	$(document).ready(function() {
		$('#country').change(function() {
			var country = $('#country').val();
			//alert(country);
			if (country != '') {
				$.ajax({
					url: "<?php echo base_url(); ?>Common/fetchUByWeb",
					method: "POST",
					data: {
						country: country
					},
					success: function(data) {
						//alert(data);
						$('#euniversity').html(data);
					}
				});
			}
		});
		$('#euniversity').change(function() {
			var u_id = $('#euniversity').val();
			//alert(u_id);
			if (u_id != '') {
				$.ajax({
					url: "<?php echo base_url(); ?>Common/fetchCrsByU",
					method: "POST",
					data: {
						u_id: u_id
					},
					success: function(data) {
						$('#eprog_id').html(data);
					}
				});
			}
		});
	});
</script>