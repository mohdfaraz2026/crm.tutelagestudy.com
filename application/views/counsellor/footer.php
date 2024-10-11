			</div>
			</div>
			<script src="<?php echo base_url("assets/admin/") ?>js/app.js"></script>
			<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.0/xlsx.full.min.js"></script>
			<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
			<script>
			  function notifyMe(faraz) {
			    if (faraz != '') {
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
			        Notification.requestPermission().then(function(permission) {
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

			  function checkNewMsg() {
			    var me = '<?php echo $this->session->userdata('userid'); ?>';
			    //alert(me);
			    $.ajax({
			      url: "<?php echo base_url(); ?>Common/checkNewMsg",
			      method: "POST",
			      data: {
			        me: me
			      },
			      success: function(data) {
			        if (data > 0) {
			          $.ajax({
			            url: "<?php echo base_url(); ?>Common/fetchLastMsg",
			            method: "POST",
			            data: {
			              me: me
			            },
			            success: function(res) {
			              //alert(res);
			              notifyMe(res);
			              clearNotif();
			            }
			          });
			        }
			        //checkNewMsg();
			      }
			    });
			  }

			  function clearNotif() {
			    var me = '<?php echo $this->session->userdata('userid'); ?>';
			    //alert(me);
			    $.ajax({
			      url: "<?php echo base_url(); ?>Common/clearNotif",
			      method: "POST",
			      data: {
			        me: me
			      },
			      success: function(data) {}
			    });
			  }
			</script>
			<script>
			  document.addEventListener("DOMContentLoaded", function(event) {
			    // Datatables basic
			    $('#datatables-basic').DataTable({
			      responsive: true
			    });
			    $('#datatables-basic-dailyreport').DataTable({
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


			    // Initialize validation
			    $('#validation-form').validate({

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
			  $(document).ready(function() {
			    $("#hide").click(function() {
			      $(".mydiv").hide();
			      $(".minus").hide();
			      $(".plus").show();
			    });
			    $("#show").click(function() {
			      $(".mydiv").show();
			      $(".minus").show();
			      $(".plus").hide();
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
			    $('.multiselect2').each(function() {
			      $(this)
			        .wrap('<div class="position-relative"></div>')
			        .select2({
			          dropdownParent: $(this).parent()
			        });
			    })
			  });
			</script>
			<script>
			  // document.addEventListener('contextmenu', function(event) {
			  //   event.preventDefault();
			  // });
			  // document.addEventListener('copy', function(event) {
			  //   event.preventDefault();
			  // });

			  // document.addEventListener('keydown', function(event) {
			  //   if (event.ctrlKey && event.key === 'c') {
			  //     event.preventDefault();
			  //   }
			  // });
			</script>
			</body>

			</html>