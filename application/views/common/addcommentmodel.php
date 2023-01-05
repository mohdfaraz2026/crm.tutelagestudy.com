<div class="modal fade" id="commentModel" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-md" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Add Comment</h5>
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
										<form id="add_comment" method="post">
											<input type="hidden" id="commentId" name="id" value="<?php echo $row->id; ?>">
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
													<button type="submit" id="add_comment_btn" class="btn btn-primary mb-2">Save</button>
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
		$('#add_comment').on('submit', function(event) {
			event.preventDefault();
			var std_id = $('#commentId').val();
			$.ajax({
				url: "<?php echo base_url(); ?>Common/AddCommentAjax",
				method: "POST",
				data: new FormData(this),
				contentType: false,
				cache: false,
				processData: false,
				success: function(result) {
					var msg = 'Comment has been added successfully.';
					var ty = 'success';
					showToast(msg, ty);
					$('#add_comment')[0].reset();
					$("#commentModel").modal('hide');
					fetchLastComment(std_id);
					//alert(this);
				}
			})
		});
	});

	function showToast(msg, ty) {
		var message = msg;
		var title = '';
		var type = ty;
		toastr[type](message, title, {
			positionClass: 'toast-top-center',
			closeButton: 'checked',
			progressBar: 'checked',
			newestOnTop: 'checked',
			rtl: $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl',
			timeOut: '5000'
		});
	}

	function fetchLastComment(id) {
		//alert(id);
		if (id != '') {
			$.ajax({
				url: "<?php echo base_url(); ?>Common/fetchLastComment",
				method: "POST",
				data: {
					std_id: id
				},
				success: function(data) {
					//alert(data);
					$('#commenttd' + id).html(data);
				}
			});
		}
	}
</script>