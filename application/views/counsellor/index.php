<style>
  div.card:hover {
    background-color: #fff0b3;
    border: 1px solid orange;
    border-radius: 5px;
    box-shadow: 1px 1px;
  }

  div.card {
    background-color: #fff;
    border: 1px solid orange;
  }
</style>
<main class="content">
  <div class="container-fluid p-0">
    <div class="row">

      <div class="col-md-3 col-sm-6 col-xl-3 d-flex">
        <div class="card flex-fill" onclick="window.location.href = '<?php echo base_url('counsellor-task') ?>';">
          <div class="card-body py-4">
            <div class="row">
              <div class="col-8">
                <h3 class="mb-2">
                  <?php
                  $tbl = 'to_do_lists';
                  $where = array(
                    'empid' => $this->session->userdata('loginid')
                  );
                  $where['created_on >='] = date('Y-m-d 00:00:00');
                  $where['created_on <='] = date('Y-m-d 23:59:59');
                  echo $countu = $this->mm->getCount($where, $tbl);
                  ?>
                </h3>
                <div class="mb-0">New Task</div>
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
                    'status' => 0,
                    'task_date <' => date('Y-m-d')
                  );
                  //$where['created_on >='] = date('Y-m-d 00:00:00');
                  //$where['created_on <='] = date('Y-m-d 23:59:59');
                  echo $countu = $this->mm->getCount($where, $tbl);
                  ?>
                </h3>
                <div class="mb-0" style="color:red">Task cross due date</div>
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
      <!-- ********** -->
      <div class="col-ms-12 col-lg-12 col-xl-12">
        <div class="card flex-fill w-100">
          <div class="card-header">
            <div class="card-actions float-right">
            </div>
            <h5 class="card-title mb-0">Announcement</h5>
          </div>
          <?php
          //$whr = array('role' => 'employee' );
          $whr = '(role = "employee" or role = "other" or role = "counsellor" )';
          $ann = $this->mm->getDataByOW('id', 'DESC', $whr, 'tbl_announcements');
          if ($ann != FALSE) {
            foreach ($ann as $row) {
          ?>
              <div class="p-4 border-bottom">
                <span style="float:left;text-decoration:underline;"><?php echo date('d M , Y - h:i A', strtotime($row->created_on)); ?></span>&nbsp;
                <h3 class="">
                  <?php echo $row->message; ?>
                </h3>
              </div>
          <?php }
          } ?>
          <div class="card-body">
            <ul class="timeline ">

            </ul>
          </div>
        </div>
      </div>
      <!-- ********** -->


    </div>
  </div>
</main>