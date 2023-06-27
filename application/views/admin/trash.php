<?php
if (isset($_SESSION['limit_per_page'])) {
  $limit_per_page = $_SESSION['limit_per_page'];
} else {
  $limit_per_page = '10';
}
?>
<main class="content">
  <div class="container-fluid p-0">
    <?php
    if ($this->session->flashdata('smsg')) {
    ?>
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
      <div class="col-12">

        <div class="card">
          <div class="card-header">
            <h3 class="card-title">
              Trash
            </h3>
          </div>
          <div class="card-header">
            <label>
              Show
              <select name="limit_per_page" id="limit_per_page" class="">
                <option value="10" <?php if ($limit_per_page == '10') {
                                      echo "selected";
                                    } ?>>10</option>
                <option value="25" <?php if ($limit_per_page == '25') {
                                      echo "selected";
                                    } ?>>25</option>
                <option value="50" <?php if ($limit_per_page == '50') {
                                      echo "selected";
                                    } ?>>50</option>
                <option value="100" <?php if ($limit_per_page == '100') {
                                      echo "selected";
                                    } ?>>100</option>
                <option value="150" <?php if ($limit_per_page == '150') {
                                      echo "selected";
                                    } ?>>150</option>
                <option value="200" <?php if ($limit_per_page == '200') {
                                      echo "selected";
                                    } ?>>200</option>
              </select>
              entries
            </label>
          </div>
          <div class="card-body">
            <table id="" class="table table-striped">
              <thead>
                <tr>
                  <th><input type="checkbox" name="check_all" id="check_all" value="" /></th>
                  <th>S.No.</th>
                  <th>Action</th>
                  <th>Name</th>
                  <th>Comment</th>
                  <th>mobile</th>
                  <th>Course</th>
                  <th>Email</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                $wd['lead_type'] = 'trash';
                $tbl = 'tbl_users';
                $oc = 'id';
                $ov = 'ASC';
                // if(isset($_SESSION['limit_per_page'])){
                // 	$limit_per_page = $_SESSION['limit_per_page'];
                // }else{
                // 	$limit_per_page = '100';
                // }
                if (isset($_SESSION['page_number'])) {
                  $page_number = $_SESSION['page_number'];
                } else {
                  $page_number = 1;
                }
                $page = is_numeric($page_number) ? ($page_number - 1) : 0;
                $count = $this->mm->getCount($wd, $tbl);
                $sl = $this->mm->getAllData9PerPage($limit_per_page, $page * $limit_per_page, $wd, $tbl);

                if ($page_number == '') {
                  $pn = 1;
                } else {
                  $pn =  $page_number;
                }
                $start = ((($pn - 1) * $limit_per_page) + 1);
                $tp = intval(($count / $limit_per_page));
                if ($pn > $tp) {
                  $end = $count;
                } else {
                  $end = $start + ($limit_per_page - 1);
                }
                foreach ($sl as $row) {
                  $t = 'tbl_reminder';
                  $wr = array('std_id' => $row->id, 'status' => '0');
                  $setrem = $this->mm->getCount($wr, $t);
                  $t2 = 'sent_mails';
                  $wr2 = array('enq_id' => $row->id);
                  $mailsent = $this->mm->getCount($wr2, $t2);
                ?>
                  <tr id="row<?php echo $row->id; ?>">
                    <td><input type="checkbox" name="selected_id[]" class="checkbox" value="<?php echo $row->id; ?>" />
                    </td>
                    <td>
                      <?php echo $i;
                      $i++; ?>
                      <?php if ($row->called == 1) { ?>
                        <span title="Called" data-toggle="tooltip"><i style="color:green;" class="align-middle" data-feather="phone-outgoing"></i></span>
                      <?php } ?>
                      <?php if ($row->wapp == 1) { ?>
                        <a href="https://api.whatsapp.com/send?phone=<?php echo $row->mobile; ?>" target="_blank"><span title="Whatsapp" data-toggle="tooltip"><i style="color:green;" class="align-middle fab fa-fw fa-whatsapp"></i></span></a>
                      <?php } ?>
                      <?php if ($setrem > 0) { ?>
                        <span title="On Reminder" data-toggle="tooltip"><i style="color:green;" class="align-middle" data-feather="bell"></i></span>
                      <?php } ?>
                      <?php if ($mailsent > 0) { ?>
                        <span title="Mail Sent" data-toggle="tooltip"><i style="color:green;" class="align-middle" data-feather="mail"></i></span>
                      <?php } ?>
                      <?php
                      $t3 = 'asigned_leads';
                      $wr3 = array('std_id' => $row->id);
                      $ord = array('id' => 'ASC');
                      $groupby = 'clr_id';
                      $asnl = $this->mm->getDataByGroup2($wr3, $ord, $t3, $groupby);
                      foreach ($asnl as $asnl) {
                        $clr_id = $asnl->clr_id;
                        $clr = $this->mm->getAllData3('id', $clr_id, 'users');
                      ?>
                        <span title="Asigned to <?= $clr->name; ?> (<?= $clr->loginid; ?>)" data-toggle="tooltip"><i style="color:green;" class="align-middle" data-feather="user-plus"></i></span>
                      <?php } ?>
                    </td>
                    <td>
                      <a href="<?php echo base_url('Admin/Communication/' . $row->id); ?>" data-toggle="tooltip" class="btn btn-outline-warning btn-sm" title="Go to profile"><i class="align-middle" data-feather="user"></i></a>
                      <a onclick="DeleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
                    </td>
                    <td><?php echo $row->name; ?></td>
                    <td>
                      <?php
                      $cwhr = array(
                        'userid' => 'admin',
                        'std_id' => $row->id
                      );
                      $ucmnt = $this->mm->getAllData10($cwhr, 'lead_followups');
                      echo $ucmnt->comment;
                      ?>
                    </td>
                    <td><?php echo $row->mobile; ?></td>
                    <td><?php echo $row->intrested_course; ?></td>
                    <td><?php echo $row->email; ?></td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
          <div class="card-body">
            <div style="float:left;" class="mb-3">
              <?php echo 'Showing ' . $start . ' to ' . $end . ' of ' . $count . ' entries'; ?>
            </div>
            <div style="float:right;" class="mb-3">
              <?php
              if ($page_number == '') {
                $segment4 = 1;
              } else {
                $segment4 = $page_number;
              }
              $count;
              $tp = intval(($count / $limit_per_page) + 1);

              $b1 = $segment4 - 2;
              $ppage = $b1 - 1;
              $b2 = $segment4 - 1;
              $b3 = $segment4;
              $b4 = $segment4 + 1;
              $b5 = $segment4 + 2;
              $npage = $b5 + 1;
              ?>
              <ul class="pagination pagination-lg">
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
                <?php if ($b4 <= $tp) { ?>
                  <li class="page-item"><a class="page-link" href="javascript:void()" onclick="myfunction(<?php echo $b4; ?>)"><?php echo $b4; ?></a></li>
                <?php } ?>
                <?php if ($b5 <= $tp) { ?>
                  <li class="page-item"><a class="page-link" href="javascript:void()" onclick="myfunction(<?php echo $b5; ?>)"><?php echo $b5; ?></a></li>
                <?php } ?>
                <?php if ($npage <= $tp) { ?>
                  <li class="page-item"><a class="page-link" href="javascript:void()" onclick="myfunction(<?php echo $npage; ?>)"><i class="fas fa-angle-right"></i></a></li>
                <?php } ?>
              </ul>
            </div>
          </div>
          <div class="card-body">
            <div style="display:none;float:left;" class="mb-3" id="submitBtn">
              <a onclick="showLtypeBtnDiv()" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-faraz" title="Move To" value="moveto">Move To <i class="align-middle" data-feather="move"></i></a>
              <a onclick="ajaxBulkDelete()" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-faraz" value="delete" title="Click to delete" id="deleteBulkBtn"><i class="align-middle" data-feather="trash-2"></i> Delete</a>
            </div>
            <div style="display:none;float:left;" class="mb-3" id="ltypeBtnDiv">
              <a onclick="ajaxBulkUpdate('lead_type','new')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-warning"> New</a>
              <a onclick="ajaxBulkUpdate('lead_type','ongoing')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-warning"> Ongoing</a>
              <a onclick="ajaxBulkUpdate('lead_type','finished')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-warning"> Finished</a>
              <?php
              $tbl = 'tbl_leadtype';
              $whrl = array('userid' => 'admin');
              $leadtype = $this->mm->getAllData7($whrl, $tbl);
              foreach ($leadtype as $lt) {
              ?>
                <a onclick="ajaxBulkUpdate('lead_type','<?php echo $lt->slug; ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-warning"> <?php echo ucwords($lt->title); ?></a>
              <?php } ?>
            </div>

          </div>
        </div>
      </div>
    </div>

  </div>
</main>
<script>
  function DeleteAjax(id) {
    //alert(id);
    var tbl = 'tbl_users';
    //var deleteConfirm = confirm("Are you sure?");
    //if (deleteConfirm == true) {
    if (id != '') {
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
    //}
  }

  function showLtypeBtnDiv() {
    $('#ltypeBtnDiv').toggle();
  }

  function showCnslrBtnDiv() {
    $('#CnslrBtnDiv').toggle();
  }

  function ajaxBulkDelete() {
    var deleteConfirm = confirm("Are you sure?");
    if (deleteConfirm == true) {
      $('#deleteBulkBtn').html('Deleting...');
      var tbl = 'tbl_users';
      var users_arr = [];
      $(".checkbox:checked").each(function() {
        var userid = $(this).val();
        //$('#showImgPath').text(userid);
        users_arr.push(userid);
      });
      $.ajax({
        url: '<?= base_url() ?>/Admin/ajaxBulkDelete',
        type: 'post',
        data: {
          ids: users_arr,
          tbl: tbl
        },
        success: function(response) {
          location.reload(true);
        }
      });
    }
  }

  function ajaxBulkUpdate(col, val) {
    if (val == 'trash') {
      var deleteConfirm = confirm("Are you sure?");
    } else {
      var deleteConfirm = true;
    }
    if (deleteConfirm == true) {
      var tbl = 'tbl_users';
      var users_arr = [];
      $(".checkbox:checked").each(function() {
        var userid = $(this).val();
        //$('#showImgPath').text(userid);
        users_arr.push(userid);
      });
      $.ajax({
        url: '<?= base_url() ?>/Admin/ajaxBulkUpdate',
        type: 'post',
        data: {
          ids: users_arr,
          val: val,
          col: col,
          tbl: tbl
        },
        success: function(response) {
          location.reload(true);
        }
      });
    }
  }

  function ajaxAsignLeads(clr_id) {
    var users_arr = [];
    $(".checkbox:checked").each(function() {
      var userid = $(this).val();
      //$('#showImgPath').text(userid);
      users_arr.push(userid);
    });
    $.ajax({
      url: '<?= base_url() ?>/Admin/ajaxAsignLeads',
      type: 'post',
      data: {
        ids: users_arr,
        clr_id: clr_id
      },
      success: function(response) {
        location.reload(true);
      }
    });
  }

  function ajaxMarkAsCall(id, col, val) {
    //alert(id+' '+val);
    var tbl = 'tbl_users';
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
        url: "<?php echo base_url(); ?>Admin/setPageNumber2",
        method: "POST",
        data: {
          uri3: uri3
        },
        success: function(data) {
          //location.reload(true);
          window.open('<?php echo base_url('Admin/StudentLeads/'); ?>' + uri3, '_SELF');
        }
      });
    }
  }
</script>
<script>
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
<script>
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

  // $(document).ready(function () {   
  // 	$('#moveToBtnBF').on('click', function () {   
  // 		var myForm = $("#bigForm");   
  // 		if (myForm) {   
  // 			$(this).prop('disabled', true);   
  // 			$(myForm).submit();   
  // 		}   
  // 	});   
  // });   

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

  $(document).ready(function() {

    // load_data();

    // function load_data()
    // {
    // 	$.ajax({
    // 		url:"<?php echo base_url(); ?>csv_import/load_data",
    // 		method:"POST",
    // 		success:function(data)
    // 		{
    // 			$('#imported_csv_data').html(data);
    // 		}
    // 	})
    // }

    $('#import_csv').on('submit', function(event) {
      event.preventDefault();
      $.ajax({
        url: "<?php echo base_url(); ?>Admin/import",
        method: "POST",
        data: new FormData(this),
        contentType: false,
        cache: false,
        processData: false,
        beforeSend: function() {
          $('#import_csv_btn').html('Importing...');
        },
        success: function(data) {
          $('#import_csv')[0].reset();
          $('#import_csv_btn').attr('disabled', false);
          $('#import_csv_btn').html('Import Done');
          load_data();
        }
      })
    });

  });

  function showCsvDiv() {
    $('.minus').show();
    $('.csvDiv').show();
    $('.manualDiv').hide();
    $('.plus').hide();
  }

  function showManualDiv() {
    $('.minus').hide();
    $('.csvDiv').hide();
    $('.manualDiv').show();
    $('.plus').show();
  }

  document.addEventListener("DOMContentLoaded", function(event) {
    // Trigger validation on tagsinput change
    $('input[name="validation-bs-tagsinput"]').on('itemAdded itemRemoved', function() {
      $(this).valid();
    });
    // Initialize validation
    $('#validation-form').validate({
      ignore: '.ignore, .select2-input',
      focusInvalid: false,
      rules: {
        'name': {
          //required: true
        },
        'father': {
          //required: true
        },
        'mother': {
          //required: true
        },
        'email': {
          //required: true,
          email: true
        },
        'email2': {
          //required: true,
          email: true
        },
        'mobile': {
          //required: true
        },
        'mobile2': {
          //required: true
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