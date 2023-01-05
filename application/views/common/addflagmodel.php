<div class="modal fade" id="flagModel" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Move To</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
			</div>
			<div class="modal-body m-3">
				<div class="row">
					<div class="col-md-6">
						<div class="card">
							<div class="card-body">
								<form action="<?php echo base_url('Common/AddFlag/'.$this->uri->segment(2).'/'.$this->uri->segment(3)) ?>" method="post">
		 							<input type="hidden" id="addflagId" name="id" value="<?php echo $row->id;?>">
		 							<input type="hidden" name="retpath" value="<?php echo $this->uri->uri_string(); ?>">
									<div class="row">
										<div class="form-group col-md-12 col-sm-12">
											<label class="form-label sr-only" for="comment">comment </label>
											<textarea rows="6" class="form-control mb-2 mr-sm-2" id="comment" name="comment" placeholder="Add Comment" required></textarea>
										</div>
										<div class="form-group col-md-4">
											<button type="submit" name="send" class="btn btn-primary mb-2">Send</button>
										</div>
										<div class="form-group col-md-4">
											<button onclick="clearFlag()" type="button" name="clear" class="btn btn-danger mb-2">Clear</button>
										</div>
									</div>
								</form>
							</div>
						</div>
					</div>
					<div class="col-md-6">
						<div class="card">
							<div class="card-body">
								<ul class="timeline" id="flaglist">
									No Chat Yet.
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
			
		</div>
	</div>
</div>
<script>
	function clearFlag(){
		var std_id = $('#addflagId').val();
		//alert(std_id);
		if(std_id != ''){
     	$.ajax({
	      url:"<?php echo base_url(); ?>Common/clearFlag",
	      method:"POST",
	      data:{std_id:std_id},
	      success:function(data)
	      {
	      	location.reload(true);
	      }
     	});
    }
	}
</script>