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
      <div class="col-md-12">
        <div class="card">
          <div class="card-header" style="background-color:#fff">
            <h5 style="font-size:20px;color:#cd2122" class="card-title">
              <?php echo $this->uri->segment(2) == 'update' ? 'Update leave' : 'Apply for leave'; ?></h5>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="card-body">
                <form action="<?php echo base_url($this->uri->segment(3) == 'update' ? 'Counsellor/updateLeave/' : 'Counsellor/addLeave/'); ?>" method="post" enctype="multipart/form-data">
                  <?php if ($this->uri->segment(3) == 'update') { ?>
                    <input type="hidden" name="id" value="<?php echo $this->uri->segment(4); ?>">
                  <?php } ?>
                  <div class="row">
                    <div class="form-group col-md-3 col-sm-12">
                      <label class="form-label sr-onl" for="leave_type">Leave Type</label>
                      <select name="leave_type" id="leave_type" class="form-control select2" required>
                        <option value="">Select</option>
                        <option value="Casual" <?php echo $rec->leave_type == 'Casual' ? 'Selected' : ''; ?>>Casual</option>
                        <option value="Emergency" <?php echo $rec->leave_type == 'Emergency' ? 'Selected' : ''; ?>>Emergency</option>
                        <option value="Week Off" <?php echo $rec->leave_type == 'Week Off' ? 'Selected' : ''; ?>>Week Off</option>
                      </select>
                    </div>
                    <div class="form-group col-md-3 col-sm-12">
                      <label class="form-label sr-onl" for="start_date">From</label>
                      <input name="start_date" placeholder="Enter From" class="form-control" type="date" id="start_date" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->start_date : ''; ?>" min="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group col-md-3 col-sm-12">
                      <label class="form-label sr-onl" for="end_date">To</label>
                      <input name="end_date" placeholder="Enter From" class="form-control" type="date" id="end_date" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->end_date : ''; ?>" min="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group col-md-12 col-sm-12">
                      <label class="form-label sr-onl" for="description">Description</label>
                      <textarea rows="2" name="description" class="form-control" id="description" required><?php echo $this->uri->segment(3) == 'update' ? $rec->description : ''; ?></textarea>
                    </div>
                    <div class="form-group col-md-12 col-sm-12">
                      <button type="submit" class="btn btn-primary mb-2">
                        <?php
                        echo $this->uri->segment(2) == 'update' ? 'Update' : 'Save';
                        ?>
                      </button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Leave List</h5>
          </div>
          <div class="card-body">
            <table id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Leave Type</th>
                  <th>Date</th>
                  <th>Description</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                foreach ($rows as $row) {
                ?>
                  <tr id="row<?php echo $row->id; ?>">
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td><?php echo $row->leave_type; ?></td>
                    <td><?php echo getFormattedDate($row->start_date, 'd/m/Y'); ?> to <?php echo getFormattedDate($row->end_date, 'd/m/Y'); ?></td>
                    <td><?php echo $row->description; ?></td>
                    <td><span class="badge sts-<?php echo $row->leave_status; ?>"><?php echo ucwords($row->leave_status); ?></span></td>
                    <td>
                      <?php if ($row->leave_status == 'applied') { ?>
                        <a onclick="DeleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
                      <?php } ?>
                      <a href="<?php echo base_url($this->uri->segment(1) . '/Leave'); ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
<script>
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