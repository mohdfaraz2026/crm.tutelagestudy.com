<?php
if ($this->uri->segment(4)) {
  $emp_page_tab = $this->uri->segment(4);
} else {
  $emp_page_tab = 'info';
}
?>
<main class="content">
  <div class="container-fluid p-0">
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xl-12">
        <div class="tab-content">
          <div class="card">
            <div class="card-header">
              <div style="float:left">
                <select class="form-control select2 mb-2 mr-sm-2" id="empid">
                  <?php
                  $whr = '(role != "admin")';
                  $rows = $this->mm->getAllData7($whr, 'users');
                  foreach ($rows as $row) {
                  ?>
                    <option value="<?php echo $row->id; ?>" <?php echo $this->uri->segment(3) == $row->id ? 'Selected' : ''; ?>>
                      <?php echo ucwords($row->name); ?> (<?php echo ucwords($row->role); ?>)</option>
                  <?php } ?>
                </select>
              </div>
              <div style="float:right">
                <a data-toggle="tooltip" onclick="setPageTab('info')" href="javascript:void()" class="btn <?php echo $emp_page_tab == 'info' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm" title="View Details" id="info">Personal Info</a>

                <!-- <a data-toggle="tooltip" onclick="setPageTab('document')" href="javascript:void()"
                  class="btn <?php echo $emp_page_tab == 'document' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm">Document</a> -->

                <a data-toggle="tooltip" onclick="setPageTab('login-detail')" href="javascript:void()" class="btn <?php echo $emp_page_tab == 'login-detail' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm">Login Detail</a>

                <a data-toggle="tooltip" onclick="setPageTab('manage-leads')" href="javascript:void()" class="btn <?php echo $emp_page_tab == 'manage-leads' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm">Manage Lead</a>

                <a data-toggle="tooltip" onclick="setPageTab('task')" href="javascript:void()" class="btn <?php echo $emp_page_tab == 'task' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm">Task</a>

                <a data-toggle="tooltip" onclick="setPageTab('daily-report')" href="javascript:void()" class="btn <?php echo $emp_page_tab == 'daily-report' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm">Daily Report</a>
              </div>
            </div>
          </div>
          <?php $this->load->view('admin/userprofile/' . $emp_page_tab); ?>
        </div>
      </div>
    </div>
  </div>
</main>
<script>
  $(document).ready(function() {
    $('#empid').change(function() {
      var empid = $('#empid').val();
      if (empid != '') {
        window.location.href = "<?php echo base_url('Admin/emp/');  ?>" + empid + "/<?php echo $this->uri->segment(4); ?>";
      }
    });
  });

  function setPageTab(val) {
    //alert(val);
    window.open('<?php echo base_url('Admin/emp/' . $this->uri->segment(3) . '/'); ?>' + val, '_self');
  }

  function DeleteAjax(id, tbl) {
    var deleteConfirm = confirm("Are you sure?");
    if (deleteConfirm == true) {
      $.ajax({
        url: "<?php echo base_url(); ?>Admin/DeleteAjax",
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

  function showtitleformtd(id) {
    $('#titletd' + id).hide();
    $('#titleformtd' + id).show();
  }

  function showtitletd(id) {
    $('#titletd' + id).show();
    $('#titleformtd' + id).hide();
  }

  function showtaskformtd(id) {
    $('#tasktd' + id).hide();
    $('#taskformtd' + id).show();
  }

  function showtasktd(id) {
    $('#tasktd' + id).show();
    $('#taskformtd' + id).hide();
  }

  function showtaskdateformtd(id) {
    $('#task_datetd' + id).hide();
    $('#task_dateformtd' + id).show();
  }

  function showtaskdatetd(id) {
    $('#task_datetd' + id).show();
    $('#task_dateformtd' + id).hide();
  }

  function addTask() {
    var empid = '<?php echo $counsellor->loginid; ?>';
    var title = $('#title').val();
    var task = $('#task').val();
    var task_date = $('#task_date').val();
    //alert(task_date);
    if (task != '' && task_date != '') {
      if (task != '') {
        $('#taskerr').hide();
      }
      if (task_date != '') {
        $('#taskdateerr').hide();
      }
      if (title != '') {
        $('#titleerr').hide();
      }
      $.ajax({
        url: "<?php echo base_url(); ?>Common/addEmpTask",
        method: "POST",
        data: {
          task: task,
          empid: empid,
          task_date: task_date,
          title: title
        },
        success: function(data) {
          location.reload(true);
        }
      });
    } else {
      if (task == '') {
        $('#taskerr').show();
      } else {
        $('#taskerr').hide();
      }
      if (task_date == '') {
        $('#taskdateerr').show();
      } else {
        $('#taskdateerr').hide();
      }
      if (title == '') {
        $('#titleerr').show();
      } else {
        $('#titleerr').hide();
      }
    }
  }

  function updateField(id, col) {
    //alert(id+','+col);
    var tbl = 'to_do_lists';
    var val = $('#' + col + 'f' + id).val();
    //alert(id+','+col+','+val);
    if (val != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Admin/updateField",
        method: "POST",
        data: {
          id: id,
          col: col,
          val: val,
          tbl: tbl
        },
        success: function(data) {
          $('#' + col + 'td' + id).text(val);
          $('#' + col + 'td' + id).show();
          $('#' + col + 'formtd' + id).hide();
          //location.reload(true);
        }
      });
    }
  }

  function showForm4() {
    $('.tblDiv').show();
    $('.formDiv').hide();
    $('.updbtn').show();
    $('.updphotobtn').hide();
  }

  function showForm() {
    $('.tblDiv').hide();
    $('.updbtn').hide();
    $('.formDiv').show();
    $('.formDiv2').hide();
    $('.xBtn').show();
    $('.updphotobtn').show();
  }

  function showLoginHis() {
    $('#hisTbl').toggle();
    $('#llTbl').toggle();
    $('#hisbtn').toggle();
    $('#llbtn').toggle();
  }

  $(document).ready(function() {
    $('#check_all').on('click', function() {
      if (this.checked) {
        $('.checkbox').each(function() {
          this.checked = true;
        });
      } else {
        $('.checkbox').each(function() {
          this.checked = false;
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
  });

  function showLoad() {
    $('#filterBtn').html('Loading....');
  }

  $(document).ready(function() {
    $('#filterBtn').on('click', function() {
      var myForm = $("#filterForm");
      if (myForm) {
        $(this).prop('disabled', true);
        $(myForm).submit();
      }
    });
  });

  function myfunction(id1) {
    //var limit_per_page = $('#limit_per_page').val();
    if (id1 != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Admin/setPageNumber",
        method: "POST",
        data: {
          id1: id1
        },
        success: function(data) {
          location.reload(true);
        }
      });
    }
  }

  function myfunction2(uri3) {
    //alert(uri3);
    //var limit_per_page = $('#limit_per_page').val();
    if (uri3 != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Admin/setPageNumberCl",
        method: "POST",
        data: {
          uri3: uri3
        },
        success: function(data) {
          //location.reload(true);
          window.open('<?php echo base_url('Admin/counsellorProfile/' . $this->uri->segment(3) . '/'); ?>',
            '_SELF');
        }
      });
    }
  }

  function myfunction3(sval) {
    //alert(uri3);
    //var limit_per_page = $('#limit_per_page').val();
    if (sval != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Admin/ClearCl",
        method: "POST",
        data: {
          sval: sval
        },
        success: function(data) {
          location.reload(true);
          //window.open('<?php echo base_url('Admin/counsellorProfile/' . $this->uri->segment(3) . '/'); ?>','_SELF');
        }
      });
    }
  }

  function myfunction4() {
    $.ajax({
      url: "<?php echo base_url(); ?>Admin/ClearAllCl",
      method: "POST",
      //data:{sval:sval},
      success: function() {
        location.reload(true);
        //window.open('<?php echo base_url('Admin/counsellorProfile/' . $this->uri->segment(3) . '/'); ?>','_SELF');
      }
    });
  }

  $(document).ready(function() {
    $('#limit_per_page').change(function() {
      var limit_per_page = $('#limit_per_page').val();
      if (limit_per_page != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Admin/setNumber",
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
  });
</script>