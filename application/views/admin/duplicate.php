	<?php
  if (isset($_SESSION['duplpp'])) {
    $limit_per_page = $_SESSION['duplpp'];
  } else {
    $limit_per_page = '100';
  }
  if (isset($_SESSION['dup_lead_oc'])) {
    $lead_oc = $_SESSION['dup_lead_oc'];
  } else {
    $lead_oc = 'mobile';
  }
  if (isset($_SESSION['dup_lead_ov'])) {
    $lead_ov = $_SESSION['dup_lead_ov'];
  } else {
    $lead_ov = 'ASC';
  }
  ?>
	<?php $by = $this->uri->segment(3); ?>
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
	            <label>
	              Show
	              <select name="limit_per_page" id="limit_per_page" class=" ">
	                <option value="100" <?php if ($limit_per_page == '100') {
                                        echo "selected";
                                      } ?>>100</option>
	                <option value="200" <?php if ($limit_per_page == '200') {
                                        echo "selected";
                                      } ?>>200</option>
	                <option value="300" <?php if ($limit_per_page == '300') {
                                        echo "selected";
                                      } ?>>300</option>
	                <option value="400" <?php if ($limit_per_page == '400') {
                                        echo "selected";
                                      } ?>>400</option>
	                <option value="500" <?php if ($limit_per_page == '500') {
                                        echo "selected";
                                      } ?>>500</option>
	              </select>
	              entries
	            </label>
	            <select name="lead_oc" id="lead_oc">
	              <option value="email" <?php if ($lead_oc == 'email') {
                                        echo "selected";
                                      } ?>>Email</option>
	              <option value="mobile" <?php if ($lead_oc == 'mobile') {
                                          echo "selected";
                                        } ?>>Mobile</option>
	            </select>
	            <!-- <select name="lead_ov" id="lead_ov">
								<option value="ASC" <?php //if ($lead_ov == 'ASC') {
                                    //echo "selected";
                                    //} 
                                    ?>>ASC</option>
								<option value="DESC" <?php //if ($lead_ov == 'DESC') {
                                      //echo "selected";
                                      //} 
                                      ?>>DESC</option>
							</select> -->
	          </div>
	          <div class="card-body">
	            <table id="myTable" class="table table-striped">
	              <thead>
	                <tr>
	                  <th><input type="checkbox" name="check_all" id="check_all" value="" /></th>
	                  <th>S.No.</th>
	                  <th>Name</th>
	                  <th>Email</th>
	                  <th>mobile</th>
	                  <th>Comment</th>
	                  <th>Action</th>
	                </tr>
	              </thead>
	              <tbody>
	                <?php


                  $tbl = 'tbl_users';
                  $oc = $lead_oc;
                  $ov = $lead_ov;

                  if (isset($_SESSION['dup_pn'])) {
                    $page_number = $_SESSION['dup_pn'];
                  } else {
                    $page_number = 1;
                  }

                  $page = is_numeric($page_number) ? ($page_number - 1) : 0;

                  // if ($lead_oc == 'email') {
                  // 	$whereA = ['email !=' => ''];
                  // } else if ($lead_oc == 'mobile') {
                  // 	$whereA = ['mobile !=' => ''];
                  // }
                  $whereA = array('id !=' => 0);
                  $count = $this->mm->getCount($whereA, $tbl);
                  $sl = $this->mm->getAllData9PerPageByO($limit_per_page, $page * $limit_per_page, $whereA, $tbl, $oc, $ov);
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
                  $i = $start;

                  foreach ($sl as $row) {
                    if ($lead_oc == 'email') {
                      $wr = array('email' => $row->email);
                    } else {
                      $wr = array('mobile' => $row->mobile);
                    }
                    $countLead = $this->mm->getCount($wr, 'tbl_users');
                    if ($countLead > 1) {
                  ?>
	                    <tr id="row<?php echo $row->id ?>">
	                      <td><input type="checkbox" name="selected_id[]" class="checkbox" value="<?php echo $row->id; ?>" /></td>
	                      <td><?php echo $i;
                            $i++; ?></td>
	                      <td><?php echo $row->name; ?></td>
	                      <td><?php echo $row->email; ?></td>
	                      <td><?php echo $row->mobile; ?></td>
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
	                      <td>
	                        <a href="<?php echo base_url("Admin/Communication/") ?><?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-warning btn-sm" title="Go to Profile"><i class="align-middle" data-feather="user"></i></a>

	                        <a onclick="DeleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
	                      </td>
	                    </tr>
	                <?php
                    }
                  }
                  ?>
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
	              <ul class="pagination pagination-md">
	                <?php if ($ppage > 0) { ?>
	                  <li class="page-item"><a class="page-link loaderClass" href="javascript:void()" onclick="myfunction(<?php echo $ppage; ?>)"><i class="fas fa-angle-left"></i></a></li>
	                <?php } ?>

	                <?php if ($b1 > 0) { ?>
	                  <li class="page-item"><a class="page-link loaderClass" href="javascript:void()" onclick="myfunction(<?php echo $b1; ?>)"><?php echo $b1; ?></a></li>
	                <?php } ?>
	                <?php if ($b2 > 0) { ?>
	                  <li class="page-item"><a class="page-link loaderClass" href="javascript:void()" onclick="myfunction(<?php echo $b2; ?>)"><?php echo $b2; ?></a></li>
	                <?php } ?>
	                <?php if ($b3 > 0) { ?>
	                  <li class="page-item active"><a class="page-link loaderClass" href="javascript:void()" onclick="myfunction(<?php echo $b3; ?>)"><?php echo $b3; ?></a></li>
	                <?php } ?>
	                <?php if ($b4 <= $tp) { ?>
	                  <li class="page-item"><a class="page-link loaderClass" href="javascript:void()" onclick="myfunction(<?php echo $b4; ?>)"><?php echo $b4; ?></a></li>
	                <?php } ?>
	                <?php if ($b5 <= $tp) { ?>
	                  <li class="page-item"><a class="page-link loaderClass" href="javascript:void()" onclick="myfunction(<?php echo $b5; ?>)"><?php echo $b5; ?></a></li>
	                <?php } ?>
	                <?php if ($npage <= $tp) { ?>
	                  <li class="page-item"><a class="page-link loaderClass" href="javascript:void()" onclick="myfunction(<?php echo $npage; ?>)"><i class="fas fa-angle-right"></i></a></li>
	                <?php } ?>
	              </ul>
	            </div>
	          </div>
	          <div class="card-body">
	            <div style="display:none;float:left;" class="mb-3" id="submitBtn">
	              <a onclick="ajaxBulkDelete()" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-faraz" value="delete" title="Click to delete" id="deleteBulkBtn"><i class="align-middle" data-feather="trash-2"></i> Delete</a>
	            </div>
	          </div>
	        </div>
	      </div>
	    </div>
	  </div>
	</main>
	<script>
	  $(document).ready(function() {
	    $('#limit_per_page').change(function() {
	      var sn = 'duplpp';
	      var sv = $('#limit_per_page').val();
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
	    $('#dup_lead_oc').change(function() {
	      var sv = $('#dup_lead_oc').val();
	      var sn = 'dup_lead_oc';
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
	    $('#dup_lead_ov').change(function() {
	      var sv = $('#dup_lead_ov').val();
	      var sn = 'dup_lead_ov';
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

	  function myfunction(id1) {
	    var sv = id1;
	    var sn = 'dup_pn';
	    if (id1 != '') {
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
	          location.reload(true);
	          //$('#row'+id).remove();
	        }
	      });
	    }
	    //}
	  }
	</script>