<div class="modal fade" id="commentModel2" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-md" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Add Comment Bulk</h5>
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
										<form method="post">
											<div class="row">
			                  <div class="form-group col-md-12">
													<label class="form-label sr-only" for="bulkfollowup"></label>
													<input placeholder="Enter Date" class="form-control" value="<?php echo date('Y-m-d'); ?>" type="date" id="bulkfollowup" min="<?php echo date('Y-m-d'); ?>" >
												</div>
												<div class="form-group col-md-12 col-sm-12">
													<label class="form-label sr-only" for="bulkcomment">comment </label>
													<textarea rows="6" class="form-control mb-2 mr-sm-2" id="bulkcomment" placeholder="Add Comment" ></textarea>
												</div>
												<div class="form-group col-md-4">
													<button onclick="ajaxAddBulkComment()" type="button" class="btn btn-primary mb-2">Save</button>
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
	function ajaxAddBulkComment() {
    var users_arr = [];
    $(".checkbox:checked").each(function(){
      var userid = $(this).val();
      users_arr.push(userid);
    });
    var followup = $('#bulkfollowup').val();
    var comment = $('#bulkcomment').val();
    if(comment != ''){
			$.ajax({
			  url: '<?= base_url() ?>/Common/ajaxAddBulkComment',
			  type: 'post',
			  data: {ids:users_arr,followup:followup,comment:comment},
			  success: function(response){
			    location.reload(true);
			  }
			});
		}
	}
</script>