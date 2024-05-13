<?php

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
          <?php if ($count > 0) { ?>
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
              <table id="" class="table table-striped">
                <thead>
                  <tr>
                    <th><input type="checkbox" name="check_all" id="check_all" value="" /></th>
                    <th>S.No.</th>
                    <th>Action</th>
                    <th>Name</th>
                    <th>mobile</th>
                    <th>Email</th>
                  </tr>
                </thead>
                <tbody>
                  <?php

                  foreach ($rows as $row) {
                  ?>
                    <tr id="row<?php echo $row->id; ?>">
                      <td><input type="checkbox" name="selected_id[]" class="checkbox" value="<?php echo $row->id; ?>" />
                      </td>
                      <td>
                        <?php echo $i;
                        $i++; ?>
                      </td>
                      <td>
                        <a onclick="DeleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
                      </td>
                      <td><?php echo $row->name; ?></td>
                      <td><?php echo $row->mobile; ?></td>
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
                $segment4 = $pn;

                $b1 = $segment4 - 2;
                $ppage = $b1 - 1;
                $b2 = $segment4 - 1;
                $b3 = $segment4;
                $b4 = $segment4 + 1;
                $b5 = $segment4 + 2;
                $npage = $b5 + 1;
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
                <!-- <a onclick="showLtypeBtnDiv()" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-faraz" title="Move To" value="moveto">Move To <i class="align-middle" data-feather="move"></i></a> -->

                <a onclick="restored('trash','0')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-success" title="Restore" value="Restore">Restore</a>

                <a onclick="ajaxBulkDelete()" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-faraz" value="delete" title="Click to delete" id="deleteBulkBtn"><i class="align-middle" data-feather="trash-2"></i> Delete</a>
              </div>
            </div>
          <?php } else { ?>
            <div class="card-body">
              <center>
                <h4>No Data Found</h4>
              </center>
            </div>
          <?php } ?>
        </div>
      </div>
    </div>

  </div>
</main>
<script>
  function DeleteAjax(id) {
    //alert(id);
    var tbl = 'leads';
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


  function ajaxBulkDelete() {
    var deleteConfirm = confirm("Are you sure?");
    if (deleteConfirm == true) {
      $('#deleteBulkBtn').html('Deleting...');
      var tbl = 'leads';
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

  function restored(col, val) {
    var deleteConfirm = confirm("Are you sure?");
    if (deleteConfirm == true) {
      var tbl = 'leads';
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
</script>