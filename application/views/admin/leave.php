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
          <div class="card-header">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Leave Request List</h5>
          </div>
          <div class="card-body">
            <table id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Name</th>
                  <th>Leave Type</th>
                  <th>Date</th>
                  <th>Description</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                foreach ($rows as $row) {
                  $user = $this->mm->getUserDetails($row->emp_id);
                ?>
                  <tr id="row<?php echo $row->id; ?>">
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td><?php echo $user->name; ?></td>
                    <td><?php echo $row->leave_type; ?></td>
                    <td><?php echo getFormattedDate($row->start_date, 'd/m/Y'); ?> to <?php echo getFormattedDate($row->end_date, 'd/m/Y'); ?></td>
                    <td><?php echo $row->description; ?></td>
                    <td>
                      <a href="javascript:void()" onclick="changeStatusModelFunc('<?php echo $row->id; ?>')" data-toggle="modal" data-target="#changeStatusModel">
                        <span class="badge sts-<?php echo $row->leave_status; ?>"><?php echo ucwords($row->leave_status); ?></span>
                      </a>
                    </td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
<div class="modal fade" id="changeStatusModel" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Update Status</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body m-3">
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <div class="card-body">
                <form id="changeStatusForm" method="post">
                  <input type="hidden" id="csId" name="id" value="<?php echo $row->id; ?>">
                  <input type="hidden" name="retpath" value="<?php echo $this->uri->uri_string(); ?>">
                  <div class="row">
                    <div class="form-group col-md-12">
                      <label class="form-label sr-only" for="leave_status"></label>
                      <select name="leave_status" id="leave_status" class="form-control select2">
                        <option value="">Select...</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                      </select>
                    </div>
                    <div class="form-group col-md-4">
                      <button type="submit" id="changeStatusForm_btn" class="btn btn-primary mb-2">Save</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
  $(document).ready(function() {
    $('#changeStatusForm').on('submit', function(event) {
      event.preventDefault();
      var std_id = $('#csId').val();
      $.ajax({
        url: "<?php echo base_url(); ?>Common/changeLeaveStatus",
        method: "POST",
        data: new FormData(this),
        contentType: false,
        cache: false,
        processData: false,
        success: function(result) {
          location.reload(true);
        }
      })
    });
  });

  function showToast(msg, ty) {
    var message = msg;
    var title = '';
    var type = ty;
    toastr[type](message, title, {
      positionClass: 'toast-top-center',
      closeButton: 'checked',
      progressBar: 'checked',
      newestOnTop: 'checked',
      rtl: $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl',
      timeOut: '5000'
    });
  }

  function fetchLastStatus(id) {
    //alert(id);
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/fetchLastStatus",
        method: "POST",
        data: {
          std_id: id
        },
        success: function(data) {
          //alert(data);
          $('#lsspan' + id).text(data);
        }
      });
    }
  }
</script>
<script>
  function changeStatusModelFunc(id) {
    $('#csId').val(id);
  }

  function DeleteAjax(id) {
    //alert(id);
    var tbl = 'employee_leaves';
    //var deleteConfirm = confirm("Are you sure?");
    //if (deleteConfirm == true) {
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/DeleteAjax",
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
  $(document).ready(function() {
    $('#leave_type').change(function() {
      var leave_type = $('#leave_type').val();
      var nv = '<?php echo date('Y-m-d', strtotime('+2 days')); ?>';
      //alert(leave_type + ' , ' + start_date + ' , ' + nv);
      if (leave_type == 'Casual') {
        $('#start_date').val('');
        $('#start_date').attr('min', nv);
        $('#end_date').val('');
        $('#end_date').attr('min', nv);
      } else {
        $('#start_date').val('');
        $('#start_date').attr('min', '<?php echo date('Y-m-d'); ?>');
        $('#end_date').val('');
        $('#end_date').attr('min', '<?php echo date('Y-m-d'); ?>');
      }
    });
  });
</script>