<?php
if (isset($_SESSION['app_lpp'])) {
  $limit_per_page = $_SESSION['app_lpp'];
} else {
  $limit_per_page = '10';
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
?>
<main class="content">
  <div class="container-fluid p-0">
    <?php if ($this->session->flashdata('smsg')) { ?>
      <div class="alert alert-success alert-outline-coloured alert-dismissible" role="alert">
        <div class="alert-icon">
          <i class="far fa-fw fa-bell"></i>
        </div>
        <div class="alert-message">
          <strong>
            <?php echo $this->session->flashdata('smsg'); ?>
          </strong>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    <?php } ?>
    <div class="row">
      <div class="col-md-12 col-sm-12 col-lg-12">
        <div class="card">
          <div class="card-body hidden-btn">
            <form method="get">
              <div class="row">
                <div class="form-group col-md-6 col-sm-12">
                  <label class="form-label sr-only" for="keyword">Keyword</label>
                  <input placeholder="search by App id , Std Id , Std Name and Program" type="text" name="keyword" id="keyword" class="form-control" value="<?php echo $_GET['keyword']; ?>" required="">
                </div>
                <div class="form-group col-md-6 col-sm-12">
                  <button type="submit" class="btn btn-primary mb-2">Search</button>

                  <button onclick="window.location.href = '<?php echo base_url($this->uri->uri_string()); ?>';" type="button" class="btn btn-warning mb-2">Reset</button>
                  <!-- <button id="showFilterBtn" onclick="advanceSearch('show')" type="button" class="btn btn-outline-umair mb-2 <?php echo $af == 'show' ? 'hidden-btn' : ''; ?>">Advance Search</button>
                  <button id="hideFilterBtn" onclick="advanceSearch('hide')" type="button" class="btn btn-outline-umair mb-2 <?php echo $af == 'hide' ? 'hidden-btn' : ''; ?>">Hide Filter</button> -->
                </div>
              </div>
            </form>
          </div>
          <div class="card-body">
            <form action="" method="get">
              <div class="row">
                <div class="form-group col-md-3 col-sm-12">
                  <label class="form-label" for="app_status">Status</label>
                  <select class="form-control select2" data-toggle="select2" id="app_statu" name="app_status" required="">
                    <option value="">Select..</option>
                    <?php
                    $whr1[] = '';
                    if (isset($_GET['stage']) && $_GET['stage'] != '') {
                      $whr1['stage'] = $_GET['stage'];
                    }
                    $sts = $this->mm->getAppStatus($whr1);
                    foreach ($sts as $row) {
                    ?>
                      <option value="<?php echo $row->app_status; ?>" <?php echo $_GET['app_status'] == $row->app_status ? 'Selected' : ''; ?>><?php echo $row->app_status; ?></option>
                    <?php } ?>
                  </select>
                </div>
                <div class="form-group col-md-3 col-sm-12">
                  <label class="form-label" for="stage">Stage</label>
                  <select class="form-control select2" data-toggle="select2" id="stag" name="stage">
                    <option value="">Select..</option>
                    <?php
                    $where[] = '';
                    if (isset($_GET['app_status']) && $_GET['app_status'] != '') {
                      $where['app_status'] = $_GET['app_status'];
                    }
                    $sg = $this->mm->getAppStage($where);
                    foreach ($sg as $row) {
                    ?>
                      <option value="<?php echo $row->stage; ?>" <?php echo $_GET['stage'] == $row->stage ? 'Selected' : ''; ?>><?php echo $row->stage; ?></option>
                    <?php } ?>
                  </select>
                </div>
                <div class="form-group col-md-3 col-sm-12">
                  <a href="<?php echo base_url($this->uri->uri_string()); ?>" class="btn btn-info btn-mrg">Clear filter</a>
                  <button type="submit" class="btn btn-primary btn-mrg">Apply Filter</button>
                </div>
              </div>
            </form>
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
            <select name="lead_oc" id="lead_oc">
              <option value="id" <?php echo $lead_oc == 'id' ? 'selected' : ''; ?>>Date</option>
            </select>
            <select name="lead_ov" id="lead_ov">
              <option value="ASC" <?php echo $lead_ov == 'ASC' ? 'selected' : ''; ?>>ASC</option>
              <option value="DESC" <?php echo $lead_ov == 'DESC' ? 'selected' : ''; ?>>DESC</option>
            </select>
          </div>
          <div class="card-body">
            <table id="myTable" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Date</th>
                  <th>App Id</th>
                  <th>Student</th>
                  <th>University</th>
                  <th>Status</th>
                  <th>Current Stage</th>
                  <!-- <th>Notes</th> -->
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                if (isset($_GET['keyword'])) {
                  $key = $_GET['keyword'];
                  $wd = '((id like "%' . $key . '%" or stdid like "%' . $key . '%" or program like "%' . $key . '%" or std_name like "%' . $key . '%") and status = "1")';
                } else {
                  if (isset($_GET['app_status']) && $_GET['app_status'] != '') {
                    $wd['app_status'] = $_GET['app_status'];
                  }
                  if (isset($_GET['stage']) && $_GET['stage'] != '') {
                    $wd['stage'] = $_GET['stage'];
                  }
                  $wd['status'] = '1';
                }
                $tbl = 'university_mails';
                $oc = $lead_oc;
                $ov = $lead_ov;
                $page = is_numeric($page_number) ? ($page_number - 1) : 0;

                $count = $this->mm->getCount($wd, $tbl);
                $sl = $this->mm->getAllData9PerPageByO($limit_per_page, $page * $limit_per_page, $wd, $tbl, $oc, $ov);

                $pn =  $page_number;
                $start = ((($pn - 1) * $limit_per_page) + 1);
                $tp = intval(($count / $limit_per_page));
                if ($pn > $tp) {
                  $end = $count;
                } else {
                  $end = $start + ($limit_per_page - 1);
                }
                $i = $start;
                foreach ($sl as $row) {
                  //$nos = $this->mm->getCount(['application_id' => $row->id], 'tbl_sended_applications');
                  $nos = 0;
                  $std  = $this->mm->getDataById($row->std_id, 'tbl_users');
                  $uni  = $this->mm->getDataById($row->university_id, 'universities');
                  $wcmnt = ['app_id' => $row->id];
                  $ln = $this->mm->getAllData10($wcmnt, 'app_notes');
                ?>
                  <tr id="row<?php echo $row->id; ?>">
                    <td>
                      <?php echo $i;
                      $i++; ?>
                    </td>
                    <td><?php echo getFormattedDate($row->created_at, 'd M Y | h:i A'); ?></td>
                    <td>
                      <a href="javascript:void()"><?php echo $row->id; ?></a><br>
                      <a target="_blank" href="<?php echo base_url($this->uri->segment(1) . '/user/' . $row->std_id); ?>">View All App.</a>
                    </td>
                    <td>
                      <a target="_blank" href="<?php echo base_url($this->uri->segment(1) . '/user/' . $row->std_id); ?>"><?php echo $row->std_id; ?></a><br>
                      <?php echo $std->name; ?>
                    </td>
                    <td>
                      <b>Uni : </b><?php echo $uni->name; ?><br>
                      <b>Sended To : </b><?php echo $row->email; ?><br>
                      <b>CC : </b><?php echo $row->cc; ?><br>
                    </td>
                    <td>
                      <a href="javascript:void()" onclick="changeAppStatusFun('<?php echo $row->id; ?>')" data-toggle="modal" data-target="#changeAppStatusModel" id="appststd<?php echo $row->id; ?>">
                        <?php echo $row->app_status; ?>
                      </a>
                    </td>
                    <td>
                      <a href="javascript:void()" onclick="changeAppStageFun('<?php echo $row->id; ?>')" data-toggle="modal" data-target="#changeAppStageModel" id="appstagetd<?php echo $row->id; ?>">
                        <?php echo $row->stage; ?>
                      </a>
                    </td>
                    <!-- <td>
											<span id="notesSpace<?php echo $row->id; ?>">
												<?php if ($ln != '') { ?>
													<h4><?php echo $ln->title ?></h4>
													<p><?php echo $ln->description ?></p>
												<?php } else { ?>
													Not added
												<?php } ?>
											</span>
											<br>
											<a href="javascript:void()" onclick="addNotesToApp('<?php echo $row->id; ?>','<?php echo $row->std_id; ?>')" data-toggle="modal" data-target="#addNotesToAppModel" class="btn btn-sm btn-success">Add</a> | <a href="javascript:void()" onclick="viewAppNotes('<?php echo $row->id; ?>')" data-toggle="modal" data-target="#viewNotesToAppModel" class="btn btn-sm btn-info">View</a>
										</td> -->
                    <td>
                      <a href="javascript:void()" onclick="deleteAjax('<?php echo $row->id; ?>')" class="btn btn-sm btn-outline-danger "><i class="align-middle" data-feather="trash-2"></i></a>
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
                    <li class="page-item"><a class="page-link " href="javascript:void()" onclick="myfunction(<?php echo $ppage; ?>)"><i class="fas fa-angle-left"></i></a></li>
                  <?php } ?>

                  <?php if ($b1 > 0) { ?>
                    <li class="page-item"><a class="page-link " href="javascript:void()" onclick="myfunction(<?php echo $b1; ?>)"><?php echo $b1; ?></a></li>
                  <?php } ?>
                  <?php if ($b2 > 0) { ?>
                    <li class="page-item"><a class="page-link " href="javascript:void()" onclick="myfunction(<?php echo $b2; ?>)"><?php echo $b2; ?></a></li>
                  <?php } ?>
                  <?php if ($b3 > 0) { ?>
                    <li class="page-item active"><a class="page-link " href="javascript:void()" onclick="myfunction(<?php echo $b3; ?>)"><?php echo $b3; ?></a></li>
                  <?php } ?>
                  <?php if ($b4 <= $tp) { ?>
                    <li class="page-item"><a class="page-link " href="javascript:void()" onclick="myfunction(<?php echo $b4; ?>)"><?php echo $b4; ?></a></li>
                  <?php } ?>
                  <?php if ($b5 <= $tp) { ?>
                    <li class="page-item"><a class="page-link " href="javascript:void()" onclick="myfunction(<?php echo $b5; ?>)"><?php echo $b5; ?></a></li>
                  <?php } ?>
                  <?php if ($npage <= $tp) { ?>
                    <li class="page-item"><a class="page-link " href="javascript:void()" onclick="myfunction(<?php echo $npage; ?>)"><i class="fas fa-angle-right"></i></a></li>
                  <?php } ?>
                  <select name="c_pagenum" id="c_pagenum" onchange="myfunction(this.value)">
                    <?php for ($i = 1; $i <= $tp; $i++) { ?>
                      <option value="<?php echo $i; ?>" <?php echo $i == $page_number ? 'selected' : ''; ?>><?php echo $i; ?></option>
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
<?php
$this->load->view('common/app_status_model');
$this->load->view('common/app_stage_model');
$this->load->view('common/add-app-notes');
$this->load->view('common/view-app-notes');
//$this->load->view('common/send_doc_to_uni');
//$this->load->view('common/application-send-list');
?>
<!-- END  modal -->
<script>
  function viewAppNotes(id) {
    //alert(id);
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/viewAppNotes",
        method: "POST",
        data: {
          id: id
        },
        success: function(data) {
          //alert(data);
          $('#allnotesmodelid').html(data);
        }
      });
    }
  }

  function viewApplicationSendList(id) {
    //alert(id);
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/viewApplicationSendList",
        method: "POST",
        data: {
          id: id
        },
        success: function(data) {
          //alert(data);
          $('#allcommentsmodelid').html(data);
        }
      });
    }
  }

  function sendDocToUni(std_id, app_id, to, cc) {
    $('#std_id').val(std_id);
    $('#app_id').val(app_id);
    $('#to').val(to);
    $('#cc').val(cc);
    $.ajax({
      url: "<?php echo base_url(); ?>Common/getStdDoc",
      method: "POST",
      data: {
        std_id: std_id
      },
      success: function(data) {
        $('#docsListDiv').html(data);
      }
    });
  }

  function addNotesToApp(id, student_id) {
    $('#app_id').val(id);
    $('#student_id').val(student_id);
  }

  function changeAppStatusFun(id) {
    $('#stdid').val(id);
  }

  function changeAppStageFun(id) {
    $('#appid').val(id);
  }

  function deleteAjax(id) {
    var tbl = 'university_mails';
    var deleteConfirm = confirm("Are you sure?");
    if (deleteConfirm == true) {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/deleteAjax",
        method: "POST",
        data: {
          id: id,
          tbl: tbl
        },
        success: function(data) {
          $('#row' + id).remove();
        }
      });
    }
  }

  function ajaxMoveLead(col, val) {
    //alert(id+' '+val);
    var tbl = 'tbl_users';
    var id = moveToModelId;
    //alert(id+' '+col+' '+val);
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Admin/ajaxUpdate",
        method: "POST",
        data: {
          id: id,
          val: val,
          tbl: tbl,
          col: col
        },
        success: function(data) {
          location.reload(true);
        }
      });
    }
  }

  function myfunction(id1) {
    if (id1 != '') {
      window.open('<?php echo base_url($this->uri->uri_string() . '/?pn='); ?>' + id1, '_SELF');
    }
  }
  $(document).ready(function() {
    $('#app_status').change(function() {
      var app_status = $('#app_status').val();
      if (app_status != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/getAppStage",
          method: "POST",
          data: {
            app_status: app_status,
          },
          success: function(data) {
            $('#stage').html(data);
          }
        });
      }
    });


    $('#limit_per_page').change(function() {
      var sv = $('#limit_per_page').val();
      var sn = 'app_lpp';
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
        $('.sbmtBtndiv').hide();
      }
    });
    $('#check_all').on('click', function() {
      if ($('.checkbox:checked').length > 0) {
        $('#submitBtn').show();
      } else {
        $('#submitBtn').hide();
        $('.sbmtBtndiv').hide();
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