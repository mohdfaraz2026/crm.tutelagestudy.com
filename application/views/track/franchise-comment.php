<?php
if (isset($_SESSION['limit_per_page'])) {
  $limit_per_page = $_SESSION['limit_per_page'];
} else {
  $limit_per_page = '100';
}
if (isset($_SESSION['lead_oc'])) {
  $lead_oc = $_SESSION['lead_oc'];
} else {
  $lead_oc = 'id';
}
if (isset($_SESSION['lead_ov'])) {
  $lead_ov = $_SESSION['lead_ov'];
} else {
  $lead_ov = 'DESC';
}
if (isset($_GET['pn'])) {
  $page_number = $_GET['pn'];
} else {
  $page_number = 1;
}
unset($_GET['pn']);
$url_arr = array_filter($_GET);
//printArray($url_arr);
$qs = http_build_query($url_arr);
?>
<main class="content">
  <div class="container-fluid p-0">
    <?php if ($this->session->flashdata('smsg')) { ?>
      <div class="alert alert-success alert-outline-coloured alert-dismissible" role="alert">
        <div class="alert-icon"><i class="far fa-fw fa-bell"></i></div>
        <div class="alert-message">
          <strong><?php echo $this->session->flashdata('smsg'); ?></strong>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
    <?php } ?>
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-body <?php echo $af == 'hide' ? 'hidden-btn' : ''; ?>" id="filterDiv">
            <form id="filterForm" method="get">
              <div class="row">
                <div class="form-group col-md-3 col-sm-12">
                  <label class="form-label" for="user">User</label>
                  <select name="user" class="form-control mb-2 mr-sm-2 select2" id="user" required>
                    <option value="">Select Users</option>
                    <optgroup label="Franchise">
                      <?php
                      //$where = '(role = "franchise")';
                      $where = ['role' => 'franchise', 'status' => 1];
                      $program = $this->mm->getAllData7($where, 'users');
                      foreach ($program as $row) {
                      ?>
                        <option value="<?php echo $row->id; ?>" <?php echo isset($_GET['user']) && $_GET['user'] == $row->id ? 'Selected' : ''; ?>>
                          <?php echo $row->name; ?></option>
                      <?php } ?>
                    </optgroup>
                    <optgroup label="Counselor">
                      <?php
                      //$where = '(role = "counsellor")';
                      $where = ['role' => 'counsellor', 'status' => 1];
                      $program = $this->mm->getAllData7($where, 'users');
                      foreach ($program as $row) {
                        $cb = $this->mm->getAllData3('id', $row->created_by, 'users');
                      ?>
                        <option value="<?php echo $row->id; ?>" <?php echo isset($_GET['user']) && $_GET['user'] == $row->id ? 'Selected' : ''; ?>>
                          <?php echo $row->name; ?> <b>(<?php echo $cb->name; ?>)</b></option>
                      <?php } ?>
                    </optgroup>
                  </select>
                </div>
                <div class="form-group col-md-4 col-sm-12">
                  <label class="form-label" for="date">Comment Date</label>
                  <input type="date" name="date" id="date" class="form-control" max="<?php echo date("Y-m-d"); ?>" value="<?php echo $_GET['date'] ?? ''; ?>">
                </div>

                <div class="form-group col-md-4 col-sm-12 mb-2 mr-sm-2" id="filterBtnDiv">
                  <button type="submit" id="filterBtn" class="btn btn-primary mb-2">Fetch</button>
                  <a href="<?php echo base_url($this->uri->uri_string()); ?>" class="btn btn-primary mb-2">Reset</a>
                </div>
              </div>
            </form>
            <hr>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <label>
              Show
              <select name="limit_per_page" id="limit_per_page" class="">
                <option value="10" <?php echo $limit_per_page == '10' ? 'selected' : ''; ?>>10</option>
                <option value="25" <?php echo $limit_per_page == '25' ? 'selected' : ''; ?>>25</option>
                <option value="50" <?php echo $limit_per_page == '50' ? 'selected' : ''; ?>>50</option>
                <option value="100" <?php echo $limit_per_page == '100' ? 'selected' : ''; ?>>100</option>
              </select>
              entries
            </label>
          </div>
          <div class="card-body">
            <table id="myTable" class="table table-striped">
              <thead>
                <tr>
                  <th>S. N.</th>
                  <th>Student</th>
                  <th>Comment</th>
                  <th>Date</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $page = is_numeric($page_number) ? ($page_number - 1) : 0;
                $starts = $page * $limit_per_page;
                if (isset($_GET['user'])) {
                  $user_id = $_GET['user'];
                } else {
                  $user_id = $this->session->userdata('userid');
                }
                if (isset($_GET['date'])) {
                  $date = $_GET['date'];
                  $sl = $this->mm->getAllCommentByUserByDate($limit_per_page, $starts, $date, $user_id);
                  $count = $this->mm->getAllCommentByUserByDateCount($date, $user_id);
                } else {
                  $sl = $this->mm->getAllCommentByUser($limit_per_page, $starts, $user_id);
                  $count = $this->mm->getAllCommentByUserCount($user_id);
                }



                $pn = $page_number;
                $start = ((($pn - 1) * $limit_per_page) + 1);
                $i = $start;
                $tp = intval(($count / $limit_per_page));

                if ($count > $limit_per_page * $tp) {
                  $tp = $tp + 1;
                }

                if ($pn == $tp) {
                  $end = $count;
                } else {
                  $end = $start + ($limit_per_page - 1);
                }

                foreach ($sl as $row) {
                  $std = $this->mm->getDataById($row->std_id, 'leads');
                  $user = $this->mm->getDataById($row->userid, 'users');
                  $ls = $this->mm->getDataById($row->lead_status_id, 'lead_statuses');
                  $lss = $this->mm->getDataById($row->lead_sub_status_id, 'lead_sub_statuses');
                ?>
                  <tr id="row<?php echo $row->id; ?>">
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td>
                      Name : <b><?php echo $std->name; ?></b><br>
                      Email : <b><?php echo $std->email; ?></b><br>
                      Mobile : <b><?php echo $std->mobile; ?></b><br>
                      Website : <b><?php echo $std->website; ?></b><br>
                    </td>
                    <td id="commenttd<?php echo $row->id; ?>">
                      <h4><?php echo $user->name; ?> (<?php echo $user->role; ?>)</h4>
                      <hr>
                      <?php if ($row->lead_status_id != null) { ?>
                        <span class="btn btn-sm btn-info"><?php echo $ls->title ?></span> <?php echo $row->lead_sub_status_id != null ? '<span class="btn btn-sm btn-primary">' . $lss->sub_status . '</span>' : '' ?>
                      <?php } ?>
                      <p style="text-align: justify;width:400px;">
                        <?php echo $row->comment; ?>
                      </p>
                      <?php if ($row->followup_date != null) { ?>
                        <b>Next Followup</b> - <b class="text-danger"><?php echo getFormattedDate($row->followup_date, 'd, M Y'); ?></b>
                      <?php } ?>
                    </td>
                    <td>
                      <?php echo date('d M , Y - h:i A', strtotime($row->created_at)); ?>
                    </td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
          <?php if ($count > 0) { ?>
            <div class="card-body">
              <div style="float:left;" class="mb-3">
                <?php echo 'Showing ' . $start . ' to ' . $end . ' of ' . $count . ' entries'; ?>
              </div>
              <div style="float:right;" class="mb-3">
                <?php
                $segment4 = $page_number;
                $tp = ceil($count / $limit_per_page);
                $ppage = $segment4 - 1;
                $npage = $segment4 + 1;

                $b1 = $segment4 - 2;
                $b2 = $segment4 - 1;
                $b3 = $segment4;
                $b4 = $segment4 + 1;
                $b5 = $segment4 + 2;
                ?>
                <ul class="pagination pagination-md">
                  <?php if ($ppage > 0) { ?>
                    <li class="page-item"><a class="page-link" href="javascript:void()" onclick="myfunction(<?php echo $ppage; ?>)"><i class="fas fa-angle-left"></i></a></li>
                  <?php } ?>

                  <?php if ($b1 > 0) { ?>
                    <li class="page-item"><a class="page-link" href="javascript:void()" onclick="myfunction(<?php echo $b1; ?>)"><?php echo $b1; ?></a></li>
                  <?php } ?>
                  <?php if ($b2 > 0) { ?>
                    <li class="page-item"><a class="page-link" href="javascript:void()" onclick="myfunction(<?php echo $b2; ?>)"><?php echo $b2; ?></a></li>
                  <?php } ?>
                  <?php if ($b3 > 0) { ?>
                    <li class="page-item active"><a class="page-link" href="javascript:void()" onclick="myfunction(<?php echo $b3; ?>)"><?php echo $b3; ?></a></li>
                  <?php } ?>
                  <?php if ($b4 < $tp) { ?>
                    <li class="page-item"><a class="page-link" href="javascript:void()" onclick="myfunction(<?php echo $b4; ?>)"><?php echo $b4; ?></a></li>
                  <?php } ?>
                  <?php if ($b5 < $tp) { ?>
                    <li class="page-item"><a class="page-link" href="javascript:void()" onclick="myfunction(<?php echo $b5; ?>)"><?php echo $b5; ?></a></li>
                  <?php } ?>
                  <?php if ($npage <= $tp) { ?>
                    <li class="page-item"><a class="page-link" href="javascript:void()" onclick="myfunction(<?php echo $npage; ?>)"><i class="fas fa-angle-right"></i></a></li>
                  <?php } ?>
                  <select name="c_pagenum" id="c_pagenum" onchange="myfunction(this.value)">
                    <?php for ($i = 1; $i <= $tp; $i++) { ?>
                      <option value="<?php echo $i; ?>" <?php echo $i == $page_number ? 'selected' : ''; ?>>
                        <?php echo $i; ?></option>
                    <?php } ?>
                  </select>
                </ul>
              </div>
            </div>
          <?php } ?>
        </div>
      </div>
    </div>
  </div>
</main>

<script>
  function myfunction(id1) {
    if (id1 != '') {
      window.open("<?php echo base_url($this->uri->uri_string() . '/?pn='); ?>" + id1 + '&<?php echo $qs ?>',
        '_SELF');
    }
  }

  $(document).ready(function() {
    $('#limit_per_page').change(function() {
      var limit_per_page = $('#limit_per_page').val();
      if (limit_per_page != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Franchise/setNumber",
          method: "POST",
          data: {
            limit_per_page: limit_per_page
          },
          success: function(data) {
            location.reload(true);
          }
        });
      }
    });
    $('#lead_oc').change(function() {
      var sv = $('#lead_oc').val();
      var sn = 'lead_oc';
      if (sv != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/setSession",
          method: "POST",
          data: {
            sn: sn,
            sv: sv,
          },
          success: function(data) {
            location.reload(true);
          }
        });
      }
    });
    $('#lead_ov').change(function() {
      var sv = $('#lead_ov').val();
      var sn = 'lead_ov';
      if (sv != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/setSession",
          method: "POST",
          data: {
            sn: sn,
            sv: sv,
          },
          success: function(data) {
            location.reload(true);
          }
        });
      }
    });
  });

  $(document).ready(function() {
    $('#filterBtn').on('click', function() {
      var myForm = $("#filterForm");
      if (myForm) {
        $(this).prop('disabled', true);
        $(myForm).submit();
      }
    });
  });

  $(document).ready(function() {
    $('#check_all').on('click', function() {
      if (this.checked) {
        $('.checkbox').each(function() {
          this.checked = true;
          $(this).closest('tr').addClass('selectedRow');
        });
      } else {
        $('.checkbox').each(function() {
          this.checked = false;
          $(this).closest('tr').removeClass('selectedRow');
        });
      }
    });

    $('.checkbox').on('click', function() {
      if ($('.checkbox:checked').length == $('.checkbox').length) {
        $('#check_all').prop('checked', true);
      } else {
        $('#check_all').prop('checked', false);
      }
    });

    $('.checkbox').on('click', function() {
      if ($('.checkbox:checked').length > 0) {
        $('#submitBtn').show();
      } else {
        $('#submitBtn').hide();
      }
    });

    $('#check_all').on('click', function() {
      if ($('.checkbox:checked').length > 0) {
        $('#submitBtn').show();
      } else {
        $('#submitBtn').hide();
      }
    });
    $('.checkbox').click(function() {
      if ($(this).is(':checked')) {
        $(this).closest('tr').addClass('selectedRow');
      } else {
        $(this).closest('tr').removeClass('selectedRow');
      }
    });

  });
</script>