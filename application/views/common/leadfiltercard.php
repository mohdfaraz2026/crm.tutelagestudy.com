<?php
$logger = $this->mm->getDataById($this->session->userdata('userid'), 'users');
$tbl = 'tbl_users';
if ($logger->role != 'admin') {
  $whr = array('clr_id' => $this->session->userdata('userid'));
  $tbllead = 'asigned_leads';
  $al = $this->mm->getAllData7($whr, $tbllead);
  $room_id = array();
  foreach ($al as $row1) {
    $room_id[] = $row1->std_id;
  }
  $ids = $room_id;
}
//printArray($logger);
if (isset($_SESSION['af'])) {
  $af = $_SESSION['af'];
} else {
  $af = 'hide';
}
?>
<div class="card">
  <?php if (!empty($_SESSION['ls'])) { ?>
    <div class="card-header">
      <div style="float:left;" class="mb-3">
        <?php if (!empty($_SESSION['ls'])) {
          foreach ($_SESSION['ls'] as $key => $value) {
        ?>
            <a href="<?php echo base_url("Common/Clear/" . $key . '/' . $this->uri->segment(3) . '/' . $this->uri->segment(1)); ?>" data-toggle="tooltip" class="btn btn-sm btn-outline-ahmed">
              <?php
              if ($key == 'asigned') {
                $cb = $this->mm->getAllData3('id', $value, 'users');
                echo $cb->name;
              } else if ($key == 'flag_send' || $key == 'flag_rcv') {
                echo 'Flag';
              } else {
                echo $value;
              }
              //echo $key . ' -> ' . $value;
              ?>
              <i class="align-middle" data-feather="x"></i>
            </a>
        <?php }
        } ?>
      </div>
      <div style="float:right;" class="mb-3">
        <?php if (!empty($_SESSION['ls'])) { ?>
          <a href="<?php echo base_url("Common/ClearAll/" . $this->uri->segment(3) . '/' . $this->uri->segment(1)); ?>" data-toggle="tooltip" class="btn btn-sm btn-outline-success loaderClass"> Clear All <i class="align-middle" data-feather="x"></i></a>
        <?php } ?>
      </div>
    </div>
  <?php } ?>
  <div class="card-body">
    <form action="<?php echo base_url('Common/SearchByKey'); ?>" method="post">
      <input type="hidden" name="retpath" value="<?php echo $this->uri->uri_string(); ?>">
      <div class="row">
        <div class="form-group col-md-6 col-sm-12">
          <label class="form-label sr-only" for="keyword">Keyword</label>
          <input placeholder="search by Name , Mobile and Email" type="text" name="keyword" id="keyword" value="<?php echo $_GET['key']; ?>" class="form-control" required="">
        </div>
        <div class="form-group col-md-6 col-sm-12">
          <button type="submit" class="btn btn-primary mb-2">Search</button>
          <button onclick="window.location.href = '<?php echo base_url($this->uri->uri_string()); ?>';" type="button" class="btn btn-warning mb-2">Reset</button>
          <button id="showFilterBtn" onclick="advanceSearch('show')" type="button" class="btn btn-outline-umair mb-2 <?php echo $af == 'show' ? 'hidden-btn' : ''; ?>">Advance Search</button>
          <button id="hideFilterBtn" onclick="advanceSearch('hide')" type="button" class="btn btn-outline-umair mb-2 <?php echo $af == 'hide' ? 'hidden-btn' : ''; ?>">Hide Filter</button>
        </div>
      </div>
    </form>
  </div>
  <div class="card-body <?php echo $af == 'hide' ? 'hidden-btn' : ''; ?>" id="filterDiv">
    <form action="<?php echo base_url('Common/setFilters/' . $this->uri->segment(3)) ?>" id="filterForm" method="post">
      <input type="hidden" name="retpath" value="<?php echo $this->uri->uri_string(); ?>">
      <div class="row">
        <?php
        $where = array('intrested_course !=' => '');
        $groupby = 'intrested_course';
        if ($logger->role == 'admin') {
          $prog = $this->mm->getByWOG($where, 'intrested_course', 'ASC', $tbl, $groupby);
        } else {
          //printArray($ids);
          $prog = $this->mm->getByWOGWI($where, $ids, 'intrested_course', 'ASC', $tbl, $groupby);
        }
        ?>
        <div class="form-group col-md-3 col-sm-12">
          <label class="form-label" for="program">
            Program</label>
          <select name="intrested_course" class="form-control mb-2 mr-sm-2 select2" id="intrested_course">
            <option value="">Select Program</option>
            <?php
            foreach ($prog as $row) {
            ?>
              <option value="<?php echo $row->intrested_course; ?>"><?php echo $row->intrested_course; ?></option>
            <?php } ?>
          </select>
        </div>
        <?php
        $where = array('country !=' => '');
        $groupby = 'country';
        if ($logger->role == 'admin') {
          $countrys = $this->mm->getByWOG($where, 'country', 'ASC', $tbl, $groupby);
        } else {
          //printArray($ids);
          $countrys = $this->mm->getByWOGWI($where, $ids, 'country', 'ASC', $tbl, $groupby);
        }
        ?>
        <div class="form-group col-md-3 col-sm-12">
          <label class="form-label" for="country">
            Country</label>
          <select name="country" class="form-control mb-2 mr-sm-2 select2">
            <option value="">Select Country</option>
            <?php
            foreach ($countrys as $row) {
              //$cn = $this->mm->getAllData3('iso',$row->country,'countries');
            ?>
              <option value="<?php echo $row->country; ?>"><?php echo $row->country; ?></option>
            <?php } ?>
          </select>
        </div>
        <?php
        $where = array('state !=' => '');
        $groupby = 'state';
        if ($logger->role == 'admin') {
          $states = $this->mm->getByWOG($where, 'state', 'ASC', $tbl, $groupby);
        } else {
          //printArray($ids);
          $states = $this->mm->getByWOGWI($where, $ids, 'state', 'ASC', $tbl, $groupby);
        }
        ?>
        <div class="form-group col-md-3 col-sm-12">
          <label class="form-label" for="state">
            State</label>
          <select name="state" class="form-control mb-2 mr-sm-2 select2" id="state">
            <option value="">Select State</option>
            <?php
            foreach ($states as $row) {
              //$cn = $this->mm->getAllData3('iso',$row->country,'countries');
            ?>
              <option value="<?php echo $row->state; ?>"><?php echo $row->state; ?></option>
            <?php } ?>
          </select>
        </div>
        <?php
        $where = array('event !=' => '');
        $groupby = 'event';
        if ($logger->role == 'admin') {
          $events = $this->mm->getByWOG($where, 'event', 'ASC', $tbl, $groupby);
        } else {
          //printArray($ids);
          $events = $this->mm->getByWOGWI($where, $ids, 'event', 'ASC', $tbl, $groupby);
        }
        ?>
        <div class="form-group col-md-3 col-sm-12">
          <label class="form-label" for="source">
            Source</label>
          <select name="event" class="form-control mb-2 mr-sm-2 select2" id="f_source" onchange="showFilterBtnDiv()">
            <option value="">Select Source</option>
            <?php
            foreach ($events as $row) {
            ?>
              <option value="<?php echo $row->event; ?>"><?php echo $row->event; ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="form-group col-md-3 col-sm-12">
          <label class="form-label" for="start_date">
            Start Date</label>
          <input type="date" name="start_date" id="start_date" class="form-control">
        </div>
        <div class="form-group col-md-3 col-sm-12">
          <label class="form-label" for="end_date">
            End Date</label>
          <input type="date" name="end_date" id="end_date" class="form-control">
        </div>
        <div class="form-group col-md-2 col-sm-12">
          <label class="form-label" for="followup_date">Next Follow up</label>
          <input type="date" name="followup_date" id="followup_date" class="form-control">
        </div>
        <div class="form-group col-md-2 col-sm-12">
          <label class="form-label" for="comment_date">Last Comment</label>
          <input type="date" name="comment_date" id="comment_date" class="form-control" max="<?php echo date("Y-m-d"); ?>">
        </div>
        <div class="form-group col-md-2 col-sm-12">
          <label class="form-label" for="reminder_date">Reminder</label>
          <input type="date" name="reminder_date" id="reminder_date" class="form-control">
        </div>
        <?php if ($logger->role == 'admin') { ?>
          <div class="form-group col-md-3 col-sm-12">
            <label class="form-label" for="asigned">Asigned</label>
            <select name="asigned" class="form-control mb-2 mr-sm-2 select2" id="asigned">
              <option value="">Select Users</option>
              <optgroup label="Franchise">
                <?php
                $where = '(role = "franchise")';
                $program = $this->mm->getAllData7($where, 'users');
                foreach ($program as $row) {
                ?>
                  <option value="<?php echo $row->id; ?>"><?php echo $row->name; ?></option>
                <?php } ?>
              </optgroup>
              <optgroup label="Counselor">
                <?php
                $where = '(role = "counsellor")';
                $program = $this->mm->getAllData7($where, 'users');
                foreach ($program as $row) {
                  $cb = $this->mm->getAllData3('id', $row->created_by, 'users');
                ?>
                  <option value="<?php echo $row->id; ?>"><?php echo $row->name; ?> <b>(<?php echo $cb->name; ?>)</b>
                  </option>
                <?php } ?>
              </optgroup>
            </select>
          </div>
        <?php } else if ($logger->role == 'franchise') { ?>
          <div class="form-group col-md-3 col-sm-12 ">
            <label class="form-label" for="asigned">Asigned</label>
            <select name="asigned" class="form-control mb-2 mr-sm-2 select2" id="asigned">
              <option value="">Select Users</option>
              <?php
              $where = '(role = "counsellor" and created_by = "' . $logger->id . '")';
              $program = $this->mm->getAllData7($where, 'users');
              foreach ($program as $row) {
              ?>
                <option value="<?php echo $row->id; ?>"><?php echo $row->name; ?></option>
              <?php } ?>
            </select>
          </div>
        <?php } ?>
        <div class="form-group col-md-3 col-sm-12">
          <label class="form-label" for="lead_status">Lead Status</label>
          <select name="lead_status" class="form-control mb-2 mr-sm-2 select2" id="f_lead_status">
            <option value="">Select</option>
            <option value="Fresh">Fresh</option>
            <?php
            $ldsts = $this->mm->getAllData('tbl_leadstatus');
            foreach ($ldsts as $row) {
            ?>
              <option value="<?php echo $row->title; ?>"><?php echo ucwords($row->title); ?></option>
            <?php } ?>
          </select>
        </div>
        <div class=" form-group col-md-3">
          <label class="form-label sr-onl" for="lead_sub_status">Lead Sub Status</label>
          <select name="lead_sub_status" id="f_lead_sub_status" class="form-control select2">
            <option value="">Select...</option>
          </select>
        </div>
      </div>
      <div class="row">
        <div class="form-group col-md-4 col-sm-12" id="filterBtnDiv">
          <button type="submit" id="filterBtn" class="btn btn-primary mb-2">Apply</button>
        </div>
      </div>
    </form>
  </div>
</div>
<script>
  function advanceSearch(af) {
    //alert(af);
    $.ajax({
      url: "<?php echo base_url(); ?>Common/advanceSearch",
      method: "POST",
      data: {
        af: af
      },
      success: function(data) {
        if (af == 'show') {
          $('#filterDiv').show();
          $('#showFilterBtn').hide();
          $('#hideFilterBtn').show();
        }
        if (af == 'hide') {
          $('#filterDiv').hide();
          $('#showFilterBtn').show();
          $('#hideFilterBtn').hide();
        }
        //location.reload(true);
      }
    });
  }
  $(document).ready(function() {
    $('#f_lead_status').on('change', function(event) {
      var lead_status = $('#f_lead_status').val();
      //alert(lead_status);
      $.ajax({
        url: "<?php echo base_url(); ?>Common/getLeadSubStatus2",
        method: "POST",
        data: {
          lead_status: lead_status
        },
        success: function(result) {
          $('#f_lead_sub_status').html(result);
        }
      })
    });
  });
</script>