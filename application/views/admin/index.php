	<style>
	  /* div.card:hover {
			background-color: #fff0b3;
			border: 1px solid orange;
			border-radius: 5px;
			box-shadow: 1px 1px;
		} */

	  div.card {
	    background-color: #fff;
	    border: 1px solid orange;
	  }

	  .CountNum {
	    color: #ad1a1a;
	  }

	  div.carda {
	    cursor: pointer;
	  }
	</style>
	<main class="content">
	  <div class="container-fluid p-0">
	    <div class="row">

	      <div class="col-md-3 col-sm-6 col-xl-3 d-flex">
	        <div class="card flex-fill carda" onclick="window.location.href = '<?php echo base_url('Admin/ContactInfoLeads') ?>';">
	          <div class="card-body py-4">
	            <div class="row">
	              <div class="col-8">
	                <h3 class="mb-2 CountNum">
	                  <?php
                    $wr = array('lead_type' => 'contact-info');
                    echo $countu = $this->mm->getCount($wr, 'tbl_users');
                    ?>
	                </h3>
	                <div class="mb-0 " style="font-size:20px"><b>Contact info Leads</b></div>
	              </div>
	              <div class="col-4 ml-auto text-right">
	                <div class="d-inline-block mt-2">
	                  <i class="feather-lg text-primary" data-feather="user"></i>
	                </div>
	              </div>
	            </div>
	          </div>
	        </div>
	      </div>

	      <div class="col-md-3 col-sm-6 col-xl-3 d-flex">
	        <div class="card flex-fill carda" onclick="window.location.href = '<?php echo base_url('Admin/StudentLeads/new') ?>';">
	          <div class="card-body py-4">
	            <div class="row">
	              <div class="col-8">
	                <h3 class="mb-2 CountNum">
	                  <?php
                    $wr = array('lead_type' => 'new');
                    echo $countu = $this->mm->getCount($wr, 'tbl_users');
                    ?>
	                </h3>
	                <div class="mb-0 " style="font-size:20px"><b>New Lead</b></div>
	              </div>
	              <div class="col-4 ml-auto text-right">
	                <div class="d-inline-block mt-2">
	                  <i class="feather-lg text-primary" data-feather="user"></i>
	                </div>
	              </div>
	            </div>
	          </div>
	        </div>
	      </div>

	      <div class="col-md-3 col-sm-6 col-xl-3 d-flex">
	        <div class="card flex-fill carda" onclick="window.location.href = '<?php echo base_url('Admin/Counsellor') ?>';">
	          <div class="card-body py-4">
	            <div class="row">
	              <div class="col-8">
	                <h3 class="mb-2 CountNum">
	                  <?php
                    echo $countc = $this->mm->getTotalCount('users');
                    ?>
	                </h3>
	                <div class="mb-0 " style="font-size:20px"><b>Counsellor</b></div>
	              </div>
	              <div class="col-4 ml-auto text-right">
	                <div class="d-inline-block mt-2">
	                  <i class="feather-lg text-warning" data-feather="user-plus"></i>
	                </div>
	              </div>
	            </div>
	          </div>
	        </div>
	      </div>

	      <div class="col-md-3 col-sm-6 col-xl-3 d-flex">
	        <div class="card flex-fill" onclick="window.location.href = '<?php echo base_url('to-do-list') ?>';">
	          <div class="card-body py-4">
	            <div class="row">
	              <div class="col-8">
	                <h3 class="mb-2 CountNum">
	                  <?php
                    $tbl = 'tbl_todolist';
                    $where = array(
                      'userid' => 'admin',
                      'status' => 0
                    );
                    echo $countuser = $this->mm->getCount($where, $tbl);
                    ?>
	                </h3>
	                <div class="mb-0 " style="font-size:20px"><b>Incomplete Task</b></div>
	              </div>
	              <div class="col-4 ml-auto text-right">
	                <div class="d-inline-block mt-2">
	                  <i style="color:#f07fa6;font-size:45px" class="align-middle mr-2 fas fa-fw fa-tasks"></i>
	                </div>
	              </div>
	            </div>
	          </div>
	        </div>
	      </div>
	      <?php if ($this->session->userdata('role') == 'admin') { ?>
	        <div class="col-12 col-lg-12 col-xl-12 d-flex">
	          <div class="card flex-fill">
	            <div class="card-header">
	              <h5 class="card-title mb-0">
	                Follow Up Track
	                <span class="fright">
	                  <a href="<?php echo base_url('admin/leads-details'); ?>" class="btn btn-sm btn-primary">Lead Details</a>
	                </span>
	              </h5>
	            </div>
	            <table id="datatables-dashboard-products" class="table table-striped my-0">
	              <thead>
	                <tr>
	                  <th>User</th>
	                  <th class="d-none d-xl-table-cell">Today</th>
	                  <th class="d-none d-xl-table-cell">Total</th>
	                </tr>
	              </thead>
	              <tbody>
	                <?php
                  $user = $this->mm->getAllCF();
                  foreach ($user as $row) {
                    $todaycl = $this->mm->getTodayCountLead($row->id);
                    $todayalll = $this->mm->getAllCountLead($row->id);
                    $todaycc = $this->mm->getTodayCountCmnt($row->id);
                    $todayallc = $this->mm->getAllCountCmnt($row->id);
                  ?>
	                  <tr>
	                    <td><?php echo $row->name; ?> (<?php echo $row->role; ?>)</td>
	                    <td>
	                      Leads : <span class="badge badge-success"><?php echo $todaycl; ?></span><br>
	                      Comment : <span class="badge badge-success"><?php echo $todaycc; ?></span>
	                    </td>
	                    <td>
	                      Leads : <span class="badge badge-danger"><?php echo $todayalll; ?></span><br>
	                      Comment : <span class="badge badge-danger"><?php echo $todayallc; ?></span>
	                    </td>
	                  </tr>
	                <?php } ?>
	              </tbody>
	            </table>
	          </div>
	        </div>
	        <div class="col-12 col-lg-4 col-xl-4 d-flex">
	          <div class="card flex-fill">
	            <div class="card-header">
	              <div class="card-actions float-right">
	                <a href="<?php echo base_url('Fullcalendar'); ?>" target="_blank" class="btn btn-outline-faraz btn-md">Event</a>
	              </div>
	              <h5 class="card-title mb-0">Calendar</h5>
	            </div>
	            <div class="card-body d-flex">
	              <div class="align-self-center w-100">
	                <div class="chart">
	                  <div id="datetimepicker-dashboard"></div>
	                </div>
	              </div>
	            </div>
	          </div>
	          <script>
	            document.addEventListener("DOMContentLoaded", function(event) {
	              $('#datetimepicker-dashboard').datetimepicker({
	                inline: true,
	                sideBySide: false,
	                format: 'L'
	              });
	            });
	          </script>
	        </div>
	        <div class="col-12 col-lg-4 col-xl-4 d-flex">
	          <div class="card flex-fill w-100">
	            <div class="card-header">
	              <div class="card-actions float-right">
	              </div>
	              <h5 class="card-title mb-0">Schedule</h5>
	            </div>
	            <div class="p-4 border-bottom">
	              <h2 class="eventCountHead"></h2>
	            </div>
	            <div class="card-body">
	              <ul class="timeline eventD">

	              </ul>
	            </div>
	          </div>
	        </div>
	        <div class="col-12 col-lg-4 col-xl-4 d-flex">
	          <div class="card flex-fill w-100">
	            <div class="card-header">
	              <div class="card-actions float-right">
	              </div>
	              <h5 class="card-title mb-0">Schedule</h5>
	            </div>
	            <div class="p-4 border-bottom">
	              <h2 class="ndeventCountHead"></h2>
	            </div>
	            <div class="card-body">
	              <ul class="timeline eventNd">
	              </ul>
	            </div>
	          </div>
	        </div>
	      <?php } ?>
	    </div>
	  </div>
	</main>
	<script>
	  //eventCount();

	  function eventCount() {
	    //alert('yes');
	    var tbl = 'tbl_events';
	    var start_event = '<?php echo date('Y-m-d 00:00:00'); ?>';
	    var end_event = '<?php echo date('Y-m-d 00:00:00', strtotime('+1 day')); ?>';
	    //alert(end_event);
	    $.ajax({
	      url: '<?= base_url() ?>Common/eventCount',
	      type: 'post',
	      data: {
	        start_event: start_event,
	        end_event: end_event,
	        tbl: tbl
	      },
	      success: function(response) {
	        //alert(response);
	        $('.eventCountHead').text('You have ' + response + ' events today!')
	        //location.reload(true);
	        //eventCount();
	      }
	    });
	  }
	  //eventGet();

	  function eventGet() {
	    //alert('yes');
	    var tbl = 'tbl_events';
	    var start_event = '<?php echo date('Y-m-d 00:00:00'); ?>';
	    var end_event = '<?php echo date('Y-m-d 00:00:00', strtotime('+1 day')); ?>';
	    //alert(end_event);
	    $.ajax({
	      url: '<?= base_url() ?>Common/eventGet',
	      type: 'post',
	      data: {
	        start_event: start_event,
	        end_event: end_event,
	        tbl: tbl
	      },
	      success: function(response) {
	        //alert(response);
	        $('.eventD').html(response);
	        //location.reload(true);
	        //	eventGet();
	      }
	    });
	  }


	  //ndeventCount();

	  function ndeventCount() {
	    //alert('yes');
	    var tbl = 'tbl_events';
	    var start_event = '<?php echo date('Y-m-d 00:00:00', strtotime('+1 day')); ?>';
	    var end_event = '<?php echo date('Y-m-d 00:00:00', strtotime('+2 day')); ?>';
	    //alert(end_event);
	    $.ajax({
	      url: '<?= base_url() ?>Common/eventCount',
	      type: 'post',
	      data: {
	        start_event: start_event,
	        end_event: end_event,
	        tbl: tbl
	      },
	      success: function(response) {
	        //alert(response);
	        $('.ndeventCountHead').text('You have ' + response + ' event tmw!')
	        //location.reload(true);
	        //ndeventCount();
	      }
	    });
	  }
	  //ndeventGet();

	  function ndeventGet() {
	    //alert('yes');
	    var tbl = 'tbl_events';
	    var start_event = "<?php echo date('Y-m-d 00:00:00', strtotime('+1 day')); ?>";
	    var end_event = "<?php echo date('Y-m-d 00:00:00', strtotime('+2 day')); ?>";
	    //alert(end_event);
	    $.ajax({
	      url: '<?= base_url() ?>Common/eventGet',
	      type: 'post',
	      data: {
	        start_event: start_event,
	        end_event: end_event,
	        tbl: tbl
	      },
	      success: function(response) {
	        //alert(response);
	        $('.eventNd').html(response);
	        //location.reload(true);
	        //ndeventGet();
	      }
	    });
	  }
	</script>