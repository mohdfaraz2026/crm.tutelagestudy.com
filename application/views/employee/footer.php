			</div>
		</div>
		<script src="<?php echo base_url("assets/admin/") ?>js/app.js"></script>
		<script>
			function notifyMe(faraz) {
				if(faraz!=''){
				  // Let's check if the browser supports notifications
				  if (!("Notification" in window)) {
				    alert("This browser does not support desktop notification");
				  }
				  // Let's check whether notification permissions have already been granted
				  else if (Notification.permission === "granted") {
				    // If it's okay let's create a notification
				    var notification = new Notification(faraz);
				  }
				  // Otherwise, we need to ask the user for permission
				  else if (Notification.permission !== "denied") {
				    Notification.requestPermission().then(function (permission) {
				      // If the user accepts, let's create a notification
				      if (permission === "granted") {
				        var notification = new Notification(faraz);
				      }
				    });
				  }
				  // At last, if the user has denied notifications, and you
				  // want to be respectful there is no need to bother them any more.
				}
			}
			checkNewMsg();
			function checkNewMsg(){
		    var me = '<?php echo $this->session->userdata('loginid'); ?>';
		    //alert(me);
		    $.ajax({
		      url:"<?php echo base_url(); ?>Common/checkNewMsg",
		      method:"POST",
		      data:{me:me},
		      success:function(data)
		      {
		      	if(data>0){
		      		$.ajax({
					      url:"<?php echo base_url(); ?>Common/fetchLastMsg",
					      method:"POST",
					      data:{me:me},
					      success:function(res)
					      {
					      	//alert(res);
				      		notifyMe(res);
				      		clearNotif();
					      }
					    });
		      	}
		        checkNewMsg();
		      }
		    });
			}
			function clearNotif(){
		    var me = '<?php echo $this->session->userdata('loginid'); ?>';
		    //alert(me);
		    $.ajax({
		      url:"<?php echo base_url(); ?>Common/clearNotif",
		      method:"POST",
		      data:{me:me},
		      success:function(data)
		      {
		      }
		    });
			}
		</script>
		<script>
			document.addEventListener("DOMContentLoaded", function(event) {
				// Datatables basic
				$('#datatables-basic').DataTable({
					responsive: true
				});
				// Datatables with Buttons
				var datatablesButtons = $('#datatables-buttons').DataTable({
					lengthChange: !1,
					buttons: ["copy", "print"],
					responsive: true
				});
				datatablesButtons.buttons().container().appendTo("#datatables-buttons_wrapper .col-md-6:eq(0)")
			});
		</script>
		<script>
			document.addEventListener("DOMContentLoaded", function(event) {
				// Initialize Select2 select box
				$('select[name="c_id"]').select2({
					allowClear: true,
					placeholder: 'Select Category...',
				}).change(function() {
					$(this).valid();
				});
				$('select[name="sc_id"]').select2({
					allowClear: true,
					placeholder: 'Select Sub Category...',
				}).change(function() {
					$(this).valid();
				});
				$('select[name="sscname"]').select2({
					allowClear: true,
					placeholder: 'Select Sub Sub Category...',
				}).change(function() {
					$(this).valid();
				});					
				
				// Initialize validation
				$('#validation-form').validate({
					ignore: '.ignore, .select2-input',
					focusInvalid: false,
					rules: {
						
						'c_id': {
							required: true
						},
						'sc_id': {
							required: true
						},
						'sscname': {
							required: true
						},
					},
					
					

					// Errors
					errorPlacement: function errorPlacement(error, element) {
						var $parent = $(element).parents('.form-group');
						// Do not duplicate errors
						if ($parent.find('.jquery-validation-error').length) {
							return;
						}
						$parent.append(
							error.addClass('jquery-validation-error small form-text invalid-feedback')
						);
					},
					highlight: function(element) {
						var $el = $(element);
						var $parent = $el.parents('.form-group');
						$el.addClass('is-invalid');
						// Select2 and Tagsinput
						if ($el.hasClass('select2-hidden-accessible') || $el.attr('data-role') === 'tagsinput') {
							$el.parent().addClass('is-invalid');
						}

					},
					unhighlight: function(element) {
						$(element).parents('.form-group').find('.is-invalid').removeClass('is-invalid');
					}
				});
			});
		</script>
		<script>
			$(document).ready(function(){
			  $("#hide").click(function(){
			    $(".mydiv").hide(1000);
			    $(".minus").hide(1000);
			    $(".plus").show(1000);
			  });
			  $("#show").click(function(){
			    $(".mydiv").show(1000);
			    $(".minus").show(1000);
			    $(".plus").hide(1000);
			  });
			});
		</script>
		<script>
			document.addEventListener("DOMContentLoaded", function(event) {
				// Select2
				$('.select2').each(function() {
					$(this)
						.wrap('<div class="position-relative"></div>')
						.select2({
							dropdownParent: $(this).parent()
						});
				})
			});
		</script>
	</body>
</html>