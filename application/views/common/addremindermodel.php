<div class="modal fade" id="sizedModalMd" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-md" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Add Reminder</h5>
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
										<form id="add_reminder" method="post">
											<input type="hidden" id="reminderId" name="id" value="<?php echo $row->id; ?>">
											<input type="hidden" name="retpath" value="<?php echo $this->uri->uri_string(); ?>">
											<div class="row">
												<div class="form-group col-md-12">
													<label class="form-label sr-only" for="followup"></label>
													<input name="followup" placeholder="Enter Date" class="form-control" value="<?php echo date('Y-m-d'); ?>" type="date" id="followup" min="<?php echo date('Y-m-d'); ?>" required>
												</div>

												<div class="form-group col-md-12 col-sm-12">
													<label class="form-label sr-only" for="comment">comment </label>
													<textarea rows="6" class="form-control mb-2 mr-sm-2" id="comment" name="comment" placeholder="Add Comment" required></textarea>
												</div>

												<div class="form-group col-md-4">

													<button type="submit" class="btn btn-primary mb-2">Save</button>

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
		$('#add_reminder').on('submit', function(event) {
			event.preventDefault();
			var std_id = $('#reminderId').val();
			$.ajax({
				url: "<?php echo base_url(); ?>Common/AddReminderAjax",
				method: "POST",
				data: new FormData(this),
				contentType: false,
				cache: false,
				processData: false,
				success: function(data) {
					var msg = 'New Reminder has been added successfully. Refresh page to view new Reminder.';
					var ty = 'success';
					showToast(msg, ty);
					$('#add_reminder')[0].reset();
					$("#sizedModalMd").modal('hide');
					fetchLastReminder(std_id);
					//alert(this);
				}
			})
		});
	});

	function fetchLastReminder(id) {
		//alert(id);
		if (id != '') {
			$.ajax({
				url: "<?php echo base_url(); ?>Common/fetchLastReminder",
				method: "POST",
				data: {
					std_id: id
				},
				success: function(data) {
					//alert(data);
					$('#remindertd' + id).html(data);
				}
			});
		}
	}
</script>