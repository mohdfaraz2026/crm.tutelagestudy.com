<?php
$tbl = 'leads';
if (isset($_SESSION['af'])) {
  $af = $_SESSION['af'];
} else {
  $af = 'hide';
}
?>
<div class="card">
  <div class="card-body">
    <form method="get">
      <div class="row">
        <div class="form-group col-md-6 col-sm-12">
          <label class="form-label sr-only" for="search">Search</label>
          <input placeholder="Search by id, Name , Mobile and Email" type="text" name="search" id="search" value="<?php echo $_GET['search']; ?>" class="form-control" required="">
        </div>
        <div class="form-group col-md-6 col-sm-12">
          <button type="submit" class="btn btn-primary mb-2">Search</button>
          <button onclick="window.location.href = '<?php echo base_url($this->uri->uri_string()); ?>';" type="button" class="btn btn-warning mb-2">Reset</button>

          <button id="showFilterBtn" onclick="advanceSearch('show')" type="button" class="btn btn-outline-umair mb-2 <?php echo $af == 'show' ? 'hidden-btn' : ''; ?>">
            Advance Search
          </button>
          <button id="hideFilterBtn" onclick="advanceSearch('hide')" type="button" class="btn btn-outline-umair mb-2 <?php echo $af == 'hide' ? 'hidden-btn' : ''; ?>">
            Hide Filter
          </button>
        </div>
      </div>
    </form>
  </div>
  <?php if (!empty($_SESSION['ls'])) { ?>
    <div class="card-header">
      <div style="float:left;" class="mb-3">
        <?php
        if (!empty($_SESSION['ls'])) {
          foreach ($_SESSION['ls'] as $key => $value) {
        ?>
            <a onclick="removeFilter('<?php echo $key; ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-ahmed">
              <?php
              if ($key == 'asigned') {
                $cb = $this->mm->getAllData3('id', $value, 'users');
                echo $cb->name;
              } else if ($key == 'flag_send' || $key == 'flag_rcv') {
                echo 'Flag';
              } else {
                echo $value;
              }
              ?>
              <i class="align-middle" data-feather="x"></i></a>
        <?php
          }
        }
        ?>
      </div>
      <div style="float:right;" class="mb-3">
        <?php if (!empty($_SESSION['ls'])) { ?>
          <a onclick="removeAllFilter()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-success loaderClass">
            Clear All <i class="align-middle" data-feather="x"></i>
          </a>
        <?php } ?>
      </div>
    </div>
  <?php } ?>

  <div class="card-body <?php echo $af == 'hide' ? 'hidden-btn' : ''; ?>" id="filterDiv">
    <form action="<?php echo base_url('Common/setFilters/' . $this->uri->segment(3)) ?>" id="filterForm" method="post">
      <input type="hidden" name="retpath" value="<?php echo $this->uri->uri_string(); ?>">
      <div class="row">
        <div class="form-group col-md-3 col-sm-12">
          <label class="form-label" for="program">Program</label>
          <select name="intrested_course" class="form-control mb-2 mr-sm-2 select2" id="f_program">
            <option value="">Select Program</option>
            <?php
            $prog = $this->mm->getByWOG(['intrested_course !=' => ''], 'intrested_course', 'ASC', $tbl, 'intrested_course');
            foreach ($prog as $row) {
            ?>
              <option value="<?php echo $row->intrested_course; ?>"><?php echo ucwords($row->intrested_course); ?>
              </option>
            <?php } ?>
          </select>
        </div>
        <div class="form-group col-md-3 col-sm-12">
          <label class="form-label" for="country">Nationality</label>
          <select name="nationality" class="form-control mb-2 mr-sm-2 select2" id="f_country">
            <option value="">Select Nationality</option>
            <?php
            $countrys = $this->mm->getByWOG(['nationality !=' => ''], 'nationality', 'ASC', $tbl, 'nationality');
            foreach ($countrys as $row) {
            ?>
              <option value="<?php echo $row->nationality; ?>"><?php echo ucwords($row->nationality); ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="form-group col-md-3 col-sm-12">
          <label class="form-label" for="state">State</label>
          <select name="state" class="form-control mb-2 mr-sm-2 select2" id="f_state">
            <option value="">Select State</option>
            <?php
            $states = $this->mm->getByWOG(['state !=' => ''], 'state', 'ASC', $tbl, 'state');
            foreach ($states as $row) {
            ?>
              <option value="<?php echo $row->state; ?>"><?php echo ucwords($row->state); ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="form-group col-md-3 col-sm-12">
          <label class="form-label" for="city">City</label>
          <select name="city" class="form-control mb-2 mr-sm-2 select2" id="f_city">
            <option value="">Select City</option>
            <?php
            $cities = $this->mm->getByWOG(['city !=' => ''], 'city', 'ASC', $tbl, 'city');
            foreach ($cities as $row) {
            ?>
              <option value="<?php echo $row->city; ?>"><?php echo ucwords($row->city); ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="form-group col-md-3 col-sm-12">
          <label class="form-label" for="neet_qualified">Neet Qualified</label>
          <select name="neet_qualified" class="form-control mb-2 mr-sm-2 select2" id="f_neet_qualified">
            <option value="">Select</option>
            <?php
            $ns = $this->mm->getByWOG(['neet_qualified !=' => ''], 'neet_qualified', 'ASC', $tbl, 'neet_qualified');
            foreach ($ns as $row) {
            ?>
              <option value="<?php echo $row->neet_qualified; ?>"><?php echo ucwords($row->neet_qualified); ?></option>
            <?php } ?>
          </select>
        </div>

        <div class="form-group col-md-3 col-sm-12">
          <label class="form-label" for="neet_qualified">12th %</label>
          <input type="number" name="intr_result" class="form-control">
        </div>

        <div class="form-group col-md-3 col-sm-12">
          <label class="form-label" for="program">University</label>
          <select name="intrested_university" id="f_university" class="form-control mb-2 mr-sm-2 select2" id="intrested_university">
            <option value="">Select University</option>
            <?php
            $prog = $this->mm->getByWOG(['intrested_university !=' => ''], 'intrested_university', 'ASC', $tbl, 'intrested_university');
            foreach ($prog as $row) {
            ?>
              <option value="<?php echo $row->intrested_university; ?>"><?php echo $row->intrested_university; ?>
              </option>
            <?php } ?>
          </select>
        </div>
        <div class="form-group col-md-3 col-sm-12">
          <label class="form-label" for="event">Source</label>
          <select name="event" class="form-control mb-2 mr-sm-2 select2" id="f_source">
            <option value="">Select Source</option>
            <?php
            $events = $this->mm->getByWOG(['event !=' => ''], 'event', 'ASC', $tbl, 'event');
            foreach ($events as $row) {
            ?>
              <option value="<?php echo $row->event; ?>"><?php echo ucwords($row->event); ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="form-group col-md-3 col-sm-12">
          <label class="form-label" for="start_date">Start Date</label>
          <input type="date" name="start_date" id="start_date" max="<?php echo date('Y-m-d'); ?>" class="form-control">
        </div>
        <div class="form-group col-md-3 col-sm-12">
          <label class="form-label" for="end_date">End Date</label>
          <input type="date" name="end_date" id="end_date" max="<?php echo date('Y-m-d'); ?>" class="form-control">
        </div>
        <!-- <div class="form-group col-md-2 col-sm-12">
          <label class="form-label" for="followup_date">Follow up Date</label>
          <input type="date" name="followup_date" id="followup_date" class="form-control">
        </div> -->
        <div class="form-group col-md-2 col-sm-12">
          <label class="form-label" for="followup_date_from">Follow up Date From</label>
          <input type="date" name="followup_date_from" id="followup_date_from" class="form-control">
        </div>
        <div class="form-group col-md-2 col-sm-12">
          <label class="form-label" for="followup_date_to">Follow up Date To</label>
          <input type="date" name="followup_date_to" id="followup_date_to" class="form-control">
        </div>
        <div class="form-group col-md-2 col-sm-12">
          <label class="form-label" for="comment_date">Comment</label>
          <input type="date" name="comment_date" id="comment_date" class="form-control" max="<?php echo date("Y-m-d"); ?>">
        </div>


        <div class="form-group col-md-3 col-sm-12 ">
          <label class="form-label" for="asigned">Asigned</label>
          <select name="asigned" class="form-control mb-2 mr-sm-2 select2" id="asigned">
            <option value="">Select Users</option>
            <optgroup label="Franchise">
              <?php
              $where = '(role = "franchise"  and status = "1")';
              $program = $this->mm->getAllData7($where, 'users');
              foreach ($program as $row) {
              ?>
                <option value="<?php echo $row->id; ?>"><?php echo $row->name; ?></option>
              <?php } ?>
            </optgroup>
            <optgroup label="Counselor">
              <?php
              $where = '(role = "counsellor"  and status = "1")';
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

        <div class="form-group col-md-3 col-sm-12">
          <label class="form-label" for="lead_status_id">Lead Status</label>
          <select name="lead_status_id" class="form-control mb-2 mr-sm-2 select2" id="f_lead_status">
            <option value="">Select</option>
            <option value="Fresh">Fresh</option>
            <?php
            //$ldsts = $this->mm->getAllData7(['department_id' => $c_department_id], 'lead_statuses');
            $ldsts = $this->mm->getAllData('lead_statuses');
            foreach ($ldsts as $row) {
            ?>
              <option value="<?php echo $row->id; ?>"><?php echo ucwords($row->title); ?></option>
            <?php } ?>
          </select>
        </div>
        <div class=" form-group col-md-3">
          <label class="form-label sr-onl" for="lead_sub_status_id">Lead Sub Status</label>
          <select name="lead_sub_status_id" id="f_lead_sub_status" class="form-control select2">
            <option value="">Select...</option>
          </select>
        </div>
        <div class=" form-group col-md-3">
          <label class="form-label sr-onl" for="mode">Select Mode</label>
          <select name="mode" id="mode" class="form-control select2">
            <option value="Include" select>Include</option>
            <option value="Exclude">Exclude</option>
          </select>
        </div>
      </div>
      <div class="row">
        <div class="form-group col-md-4 col-sm-12 mb-2 mr-sm-2" id="filterBtnDiv">
          <button type="submit" id="filterBtn" class="btn btn-primary mb-2">Fetch</button>
        </div>
      </div>
    </form>
    <hr>
  </div>
</div>
<script>
  function removeFilter(key) {
    //alert(key);
    $.ajax({
      url: "<?php echo base_url('Common/remove_filter/'); ?>",
      method: "GET",
      data: {
        key: key
      },
      success: function(data) {
        location.reload(true);
      }
    });
  }

  function removeAllFilter() {
    //alert(key);
    $.ajax({
      url: "<?php echo base_url('Common/remove_all_filter/'); ?>",
      method: "GET",
      data: {},
      success: function(data) {
        location.reload(true);
      }
    });
  }

  function advanceSearch(af) {
    //alert(af);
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
    $.ajax({
      url: "<?php echo base_url(); ?>Common/advanceSearch",
      method: "POST",
      data: {
        af: af
      },
      success: function(data) {
        //location.reload(true);
      }
    });
  }

  $(document).ready(function() {
    $('#f_lead_status').on('change', function(event) {
      var lead_status = $('#f_lead_status').val();
      //alert(lead_status);
      $.ajax({
        url: "<?php echo base_url(); ?>CommonLeadFollowupController/getLeadSubStatusByStatusForFilter",
        method: "POST",
        data: {
          lead_status: lead_status
        },
        success: function(result) {
          $('#f_lead_sub_status').html(result);
        }
      })
    });
    $('#f_website').on('change', function(event) {
      var website = $('#f_website').val();
      var role = '<?php echo $logger->role; ?>';
      var ids = '<?php echo json_encode($ids); ?>';
      //alert(ids);
      $.ajax({
        url: "<?php echo base_url(); ?>Common/getUniversityByWebsiteForLead",
        method: "POST",
        data: {
          website: website,
          role: role,
          ids: ids,
        },
        success: function(result) {
          //alert(result);
          $('#f_university').html(result);
        }
      })
    });
  });
</script>