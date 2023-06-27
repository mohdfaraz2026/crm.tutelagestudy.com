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
            <div style="float:left;" class="mb-3">
              <?php if (isset($_SESSION['program'])) { ?>
                <a href="<?php echo base_url("Admin/Clear2/program/" . $this->uri->segment(3)) ?>" data-toggle="tooltip" class="btn btn-outline-faraz"> <?php echo $_SESSION['program']; ?> <i class="align-middle" data-feather="x"></i></a>
              <?php } ?>
              <?php if (isset($_SESSION['country'])) { ?>
                <a href="<?php echo base_url("Admin/Clear2/country/" . $this->uri->segment(3)) ?>" data-toggle="tooltip" class="btn btn-outline-faraz"> <?php echo $_SESSION['country']; ?> <i class="align-middle" data-feather="x"></i></a>
              <?php } ?>
              <?php if (isset($_SESSION['state'])) { ?>
                <a href="<?php echo base_url("Admin/Clear2/state/" . $this->uri->segment(3)) ?>" data-toggle="tooltip" class="btn btn-outline-faraz"> <?php echo $_SESSION['state']; ?> <i class="align-middle" data-feather="x"></i></a>
              <?php } ?>
            </div>
            <div style="float:right;" class="mb-3">
              <?php if (isset($_SESSION['program']) || isset($_SESSION['country']) || isset($_SESSION['state'])) { ?>
                <a href="<?php echo base_url("Admin/ClearAll2/" . $this->uri->segment(3)) ?>" data-toggle="tooltip" class="btn btn-outline-success"> Clear All <i class="align-middle" data-feather="x"></i></a>
              <?php } ?>

            </div>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-12">
                <div class="card-body">
                  <form action="<?php echo base_url('Admin/StudentLeads3/') ?>" id="filterForm" method="post">
                    <div class="row">
                      <div class="form-group col-md-4 col-sm-12">
                        <label class="form-label" for="program">
                          Program</label>
                        <select name="program" class="form-control mb-2 mr-sm-2 select2" id="program">
                          <option value="">Select Program</option>
                          <?php
                          $order = array('intrested_course' => 'ASC',);
                          $where = array(
                            'intrested_course !=' => '',
                            'lead_type' => 'contact-info'
                          );
                          $tbl = 'tbl_users';
                          $groupby = 'intrested_course';
                          $program = $this->mm->getDataByGroup2($where, $order, $tbl, $groupby);
                          foreach ($program as $row) {
                          ?>
                            <option value="<?php echo $row->intrested_course; ?>"><?php echo ucwords($row->intrested_course); ?></option>
                          <?php } ?>
                        </select>
                      </div>
                      <div class="form-group col-md-4 col-sm-12">
                        <label class="form-label" for="country">
                          Country</label>
                        <select name="country" class="form-control mb-2 mr-sm-2 select2" id="country">
                          <option value="">Select Country</option>
                          <?php
                          $order = array('country' => 'ASC',);
                          $where = array(
                            'country !=' => '',
                            'lead_type' => 'contact-info'
                          );
                          $tbl = 'tbl_users';
                          $groupby = 'country';
                          $program = $this->mm->getDataByGroup2($where, $order, $tbl, $groupby);
                          foreach ($program as $row) {
                          ?>
                            <option value="<?php echo $row->country; ?>"><?php echo ucwords($row->country); ?></option>
                          <?php } ?>
                        </select>
                      </div>
                      <div class="form-group col-md-4 col-sm-12">
                        <label class="form-label" for="state">
                          State</label>
                        <select name="state" class="form-control mb-2 mr-sm-2 select2" id="state">
                          <option value="">Select State</option>
                          <?php
                          $order = array('state' => 'ASC',);
                          $where = array(
                            'state !=' => '',
                            'lead_type' => 'contact-info'
                          );
                          $tbl = 'tbl_users';
                          $groupby = 'state';
                          $program = $this->mm->getDataByGroup2($where, $order, $tbl, $groupby);
                          foreach ($program as $row) {
                          ?>
                            <option value="<?php echo $row->state; ?>"><?php echo ucwords($row->state); ?></option>
                          <?php } ?>
                        </select>
                      </div>

                      <div class="form-group col-md-4">

                        <button type="submit" id="filterBtn" onclick="showLoad()" class="btn btn-primary mb-2">Fetch</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <h4>List</h4>
          </div>
          <div class="col-sm-12 col-md-6">
            <div class="dataTables_length" id="datatables-basic_length">
              <label>
                Show
                <select name="limit_per_page" id="limit_per_page" aria-controls="datatables-basic" class="custom-select custom-select-sm form-control form-control-sm">
                  <option value="10" <?php if ($_SESSION['limit_per_page'] == '10') {
                                        echo "selected";
                                      } ?>>10</option>
                  <option value="25" <?php if ($_SESSION['limit_per_page'] == '25') {
                                        echo "selected";
                                      } ?>>25</option>
                  <option value="50" <?php if ($_SESSION['limit_per_page'] == '50') {
                                        echo "selected";
                                      } ?>>50</option>
                  <option value="100" <?php if ($_SESSION['limit_per_page'] == '100') {
                                        echo "selected";
                                      } ?>>100</option>
                  <option value="150" <?php if ($_SESSION['limit_per_page'] == '150') {
                                        echo "selected";
                                      } ?>>150</option>
                  <option value="200" <?php if ($_SESSION['limit_per_page'] == '200') {
                                        echo "selected";
                                      } ?>>200</option>
                </select>
                entries
              </label>
            </div>
          </div>
          <form name="actionForm" action="<?php echo base_url('Admin/Test/' . $this->uri->segment(3)); ?>" method="post" enctype="multipart/form-data" id="bigForm" />
          <div class="card-body">
            <table id="" class="table table-striped">
              <thead>
                <tr>
                  <th><input type="checkbox" name="check_all" id="check_all" value="" /></th>
                  <th>S.No.</th>
                  <th>Action</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>mobile</th>
                  <th>Course</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                if (isset($_SESSION['program'])) {
                  $wd['intrested_course'] = $_SESSION['program'];
                }
                if (isset($_SESSION['state'])) {
                  $wd['state'] = $_SESSION['state'];
                }
                if (isset($_SESSION['country'])) {
                  $wd['country'] = $_SESSION['country'];
                }
                $wd['lead_type'] = 'contact-info';
                $tbl = 'tbl_users';
                $oc = 'id';
                $ov = 'ASC';
                if (isset($_SESSION['limit_per_page'])) {
                  $limit_per_page = $_SESSION['limit_per_page'];
                } else {
                  $limit_per_page = '100';
                }
                $page = is_numeric($this->uri->segment(3)) ? ($this->uri->segment(3) - 1) : 0;
                $count = $this->mm->getCount($wd, $tbl);
                $sl = $this->mm->getAllData9PerPage($limit_per_page, $page * $limit_per_page, $wd, $tbl);

                if ($this->uri->segment(3) == '') {
                  $pn = 1;
                } else {
                  $pn =  $this->uri->segment(3);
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
                  $t3 = 'asigned_leads';
                  $wr3 = array('std_id' => $row->id);
                  $asnl = $this->mm->getCount($wr3, $t3);
                  $asnl2 = $this->mm->getAllData3('std_id', $row->id, $t3);
                  $clr_id = $asnl2->clr_id;
                  $clr = $this->mm->getAllData3('id', $clr_id, 'tbl_counsellor');
                ?>
                  <tr>
                    <td><input type="checkbox" name="selected_id[]" class="checkbox" value="<?php echo $row->id; ?>" /></td>
                    <td>
                      <?php echo $i;
                      $i++; ?>
                      <?php if ($row->called == 1) { ?>
                        <span title="Called" data-toggle="tooltip"><i style="color:green;" class="align-middle" data-feather="phone-outgoing"></i></span>
                      <?php } ?>
                      <?php if ($row->wapp == 1) { ?>
                        <span title="Whatsapp" data-toggle="tooltip"><i style="color:green;" class="align-middle fab fa-fw fa-whatsapp"></i></span>
                      <?php } ?>
                      <?php if ($setrem > 0) { ?>
                        <span title="On Reminder" data-toggle="tooltip"><i style="color:green;" class="align-middle" data-feather="bell"></i></span>
                      <?php } ?>
                      <?php if ($mailsent > 0) { ?>
                        <span title="Mail Sent" data-toggle="tooltip"><i style="color:green;" class="align-middle" data-feather="mail"></i></span>
                      <?php } ?>
                      <?php if ($asnl > 0) { ?>
                        <span title="Asigned to <?= $clr->name; ?> (<?= $clr->loginid; ?>)" data-toggle="tooltip"><i style="color:green;" class="align-middle" data-feather="user-plus"></i></span>
                      <?php } ?>
                    </td>
                    <td>
                      <a href="<?php echo base_url('Admin/Communication/' . $row->id); ?>" data-toggle="tooltip" class="btn btn-outline-warning btn-sm" title="Go to profile"><i class="align-middle" data-feather="user"></i></a>

                    </td>
                    <td><?php echo $row->name; ?></td>
                    <td><?php echo $row->email; ?></td>
                    <td><?php echo $row->mobile; ?></td>
                    <td><?php echo $row->intrested_course; ?></td>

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
              if ($this->uri->segment(3) == '') {
                $segment4 = 1;
              } else {
                $segment4 = $this->uri->segment(3);
              }
              $count;
              $tp = intval(($count / $limit_per_page) + 1);
              $ppage = $segment4 - 1;
              $npage = $segment4 + 1;

              $b1 = $segment4 - 2;
              $b2 = $segment4 - 1;
              $b3 = $segment4;
              $b4 = $segment4 + 1;
              $b5 = $segment4 + 2;
              ?>
              <ul class="pagination pagination-lg">
                <?php if ($ppage > 0) { ?>
                  <li class="page-item"><a class="page-link" href="<?php echo base_url('Admin/ContactInfoLeads/' . $ppage); ?>"><i class="fas fa-angle-left"></i></a></li>
                <?php } ?>

                <?php if ($b1 > 0) { ?>
                  <li class="page-item"><a class="page-link" href="<?php echo base_url('Admin/ContactInfoLeads/' . $b1); ?>"><?php echo $b1; ?></a></li>
                <?php } ?>
                <?php if ($b2 > 0) { ?>
                  <li class="page-item"><a class="page-link" href="<?php echo base_url('Admin/ContactInfoLeads/' . $b2); ?>"><?php echo $b2; ?></a></li>
                <?php } ?>
                <?php if ($b3 > 0) { ?>
                  <li class="page-item active"><a class="page-link" href="<?php echo base_url('Admin/ContactInfoLeads/' . $b3); ?>"><?php echo $b3; ?></a></li>
                <?php } ?>
                <?php if ($b4 < $tp) { ?>
                  <li class="page-item"><a class="page-link" href="<?php echo base_url('Admin/ContactInfoLeads/' . $b4); ?>"><?php echo $b4; ?></a></li>
                <?php } ?>
                <?php if ($b5 < $tp) { ?>
                  <li class="page-item"><a class="page-link" href="<?php echo base_url('Admin/ContactInfoLeads/' . $b5); ?>"><?php echo $b5; ?></a></li>
                <?php } ?>
                <?php if ($npage <= $tp) { ?>
                  <li class="page-item"><a class="page-link" href="<?php echo base_url('Admin/ContactInfoLeads/' . $npage); ?>"><i class="fas fa-angle-right"></i></a></li>
                <?php } ?>
              </ul>
            </div>
          </div>
          <div class="card-body">
            <div style="display:none;float:left;" class="mb-3" id="submitBtn">

              <button onclick="return confirm('Are you sure?')" type="submit" data-toggle="tooltip" class="btn btn-outline-faraz" name="btn_delete1" value="delete" title="Click to delete"><i class="align-middle" data-feather="trash-2"></i> Delete</button>

              <!-- <button type="submit" data-toggle="tooltip" class="btn btn-outline-faraz" name="btn_delete1" value="view" title="Send Email">Send Email</button> -->

              <!-- <button type="submit" data-toggle="tooltip" class="btn btn-outline-faraz" name="btn_delete1" title="Asign To Counsellor" value="asign">Asign to Counsellor</button> -->

              <button type="submit" data-toggle="tooltip" class="btn btn-outline-faraz" name="btn_delete1" title="Move To" value="moveto">Move To</button>

              <!-- <button type="submit" data-toggle="tooltip" class="btn btn-outline-faraz" name="btn_delete1" title="Mark as called" value="markcall"><i class="align-middle" data-feather="phone"></i></button>

	            	<button type="submit" data-toggle="tooltip" class="btn btn-outline-faraz" name="btn_delete1" title="Mark as not called" value="marknotcall"><i class="align-middle" data-feather="phone-off"></i></button> -->

            </div>
          </div>
          </form>
        </div>
      </div>
    </div>

  </div>
</main>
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