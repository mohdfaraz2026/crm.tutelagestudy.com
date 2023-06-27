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
</style>
<main class="content">
  <div class="container-fluid p-0">
    <div class="row">

      <div class="col-md-3 col-sm-6 col-xl-3 d-flex">
        <div class="card flex-fill" onclick="window.location.href = '<?php echo base_url('Franchise/StudentLeads/new') ?>';">
          <div class="card-body py-4">
            <div class="row">
              <div class="col-8">
                <h3 class="mb-2">
                  <?php
                  $tbl = 'asigned_leads';
                  $where = array(
                    'lead_type' => 'new',
                    'clr_id' => $this->session->userdata('userid'),
                  );
                  echo $countu = $this->mm->getCount($where, $tbl);
                  ?>
                </h3>
                <div class="mb-0">New Leads</div>
              </div>
              <div class="col-4 ml-auto text-right">
                <div class="d-inline-block mt-2">
                  <i class="feather-lg text-primary" data-feather="users"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6 col-xl-3 d-flex">
        <div class="card flex-fill" onclick="window.location.href = '<?php echo base_url('counsellor-task') ?>';">
          <div class="card-body py-4">
            <div class="row">
              <div class="col-8">
                <h3 class="mb-2">
                  <?php
                  $tbl = 'asigned_leads';
                  $where2 = array(
                    'clr_id' => $this->session->userdata('userid'),
                  );
                  echo $countu = $this->mm->getCount($where2, $tbl);
                  ?>
                </h3>
                <div class="mb-0">Total Leads</div>
              </div>
              <div class="col-4 ml-auto text-right">
                <div class="d-inline-block mt-2">
                  <i class="feather-lg text-primary" data-feather="users"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6 col-xl-3 d-flex">
        <div class="card flex-fill" onclick="window.location.href = '<?php echo base_url('counsellor-task') ?>';">
          <div class="card-body py-4">
            <div class="row">
              <div class="col-8">
                <h3 class="mb-2">
                  <?php
                  $tbl = 'users';
                  $where3 = array(
                    'created_by' => $this->session->userdata('userid')
                  );
                  echo $countu = $this->mm->getCount($where3, $tbl);
                  ?>
                </h3>
                <div class="mb-0" style="color:red">Counsellor</div>
              </div>
              <div class="col-4 ml-auto text-right">
                <div class="d-inline-block mt-2">
                  <i class="feather-lg text-primary" data-feather="user-check"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6 col-xl-3 d-flex">
        <div class="card flex-fill" onclick="window.location.href = '<?php echo base_url('franchise/Task') ?>';">
          <div class="card-body py-4">
            <div class="row">
              <div class="col-8">
                <h3 class="mb-2">
                  <?php
                  $tbl = 'to_do_lists';
                  $where = array(
                    'empid' => $this->session->userdata('loginid'),
                    'status' => 0,
                  );
                  echo $countu = $this->mm->getCount($where, $tbl);
                  ?>
                </h3>
                <div class="mb-0">Pending Task</div>
              </div>
              <div class="col-4 ml-auto text-right">
                <div class="d-inline-block mt-2">
                  <i class="feather-lg text-primary" data-feather="award"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6 col-xl-3 d-flex">
        <div class="card flex-fill" onclick="window.location.href = '<?php echo base_url('counsellor-task') ?>';">
          <div class="card-body py-4">
            <div class="row">
              <div class="col-8">
                <h3 class="mb-2">
                  <?php
                  $tbl = 'to_do_lists';
                  $where = array(
                    'empid' => $this->session->userdata('loginid'),
                    'status' => 1,
                  );
                  echo $countu = $this->mm->getCount($where, $tbl);
                  ?>
                </h3>
                <div class="mb-0">Complete Task</div>
              </div>
              <div class="col-4 ml-auto text-right">
                <div class="d-inline-block mt-2">
                  <i class="feather-lg text-primary" data-feather="award"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12 col-lg-12 col-xl-12 d-flex">
        <div class="card flex-fill">
          <div class="card-header">
            <h5 class="card-title mb-0">Follow Up Track</h5>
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
      <!-- ********** -->
      <div class="col-ms-12 col-lg-12 col-xl-12">
        <div class="card flex-fill w-100">
          <div class="card-header">
            <div class="card-actions float-right">
            </div>
            <h5 class="card-title mb-0">Announcement</h5>
          </div>
          <?php
          $whr = array('role' => 'franchise');
          //$whr = '(role = "employee" or role = "other" or role = "counsellor" )';
          $ann = $this->mm->getDataByOW('id', 'DESC', $whr, 'tbl_announcements');
          foreach ($ann as $row) {
          ?>
            <div class="p-4 border-bottom">
              <span style="float:left;text-decoration:underline;"><?php echo date('d M , Y - h:i A', strtotime($row->created_on)); ?></span>&nbsp;
              <h3 class="">
                <?php echo $row->message; ?>
              </h3>
            </div>
          <?php } ?>
          <div class="card-body">
            <ul class="timeline ">

            </ul>
          </div>
        </div>
      </div>
      <!-- ********** -->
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

    </div>
  </div>
</main>
<script>
  eventCount();

  function eventCount() {
    //alert('yes');
    var tbl = 'events';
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
        eventCount();
      }
    });
  }
  eventGet();

  function eventGet() {
    //alert('yes');
    var tbl = 'events';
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
        eventGet();
      }
    });
  }


  ndeventCount();

  function ndeventCount() {
    //alert('yes');
    var tbl = 'events';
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
        ndeventCount();
      }
    });
  }
  ndeventGet();

  function ndeventGet() {
    //alert('yes');
    var tbl = 'events';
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
        ndeventGet();
      }
    });
  }
</script>