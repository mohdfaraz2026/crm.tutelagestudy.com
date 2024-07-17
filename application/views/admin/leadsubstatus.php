<main class="content">
  <div class="container-fluid p-0">
    <?php if ($this->session->flashdata('smsg')) { ?>
      <div class="alert alert-success alert-outline-coloured alert-dismissible" role="alert">
        <div class="alert-icon"><i class="far fa-fw fa-bell"></i></div>
        <div class="alert-message">
          <strong> <?php echo $this->session->flashdata('smsg'); ?> </strong>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    <?php } ?>

    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header" style="background-color:#fff">
            <h5 style="font-size:20px;color:#cd2122" class="card-title"><?php echo $this->uri->segment(3) == 'update' ? 'Update' : 'New'; ?> Lead Sub Status</h5>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="card-body">
                <form action="<?php echo base_url('Admin/'); ?><?php echo $this->uri->segment(3) == 'update' ? 'updateleadsubstatus' : 'addleadsubstatus'; ?>" method="post">
                  <?php if ($this->uri->segment(3) == 'update') { ?>
                    <input type="hidden" name="id" value="<?php echo $this->uri->segment(4); ?>">
                  <?php } ?>
                  <div class="row">
                    <div class="form-group col-md-3">
                      <label class="form-label sr-onl" for="sub_status">Select Status</label>
                      <select name="status_id" id="status_id" class="form-control select2" required>
                        <option value="">Select</option>
                        <?php
                        $status = $this->mm->getAllData('lead_statuses');
                        foreach ($status as $row) {
                        ?>
                          <option value="<?php echo $row->id; ?>" <?php echo $row->id == $rec->status_id ? 'Selected' : ''; ?>><?php echo $row->title; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="form-label sr-onl" for="sub_status">Enter Sub Status</label>
                      <input name="sub_status" placeholder="Enter sub status" class="form-control" type="text" id="sub_status" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->sub_status : ''; ?>">
                    </div>

                    <div class="form-group col-md-3">
                      <label class="form-label sr-onl" for="department_id">Move to Department</label>
                      <select name="department_id" class="form-control select2" id="department_id">
                        <option value="">Select</option>
                        <?php
                        $ld = $this->mm->getAllDataByO('position', 'asc', 'lead_departments');
                        foreach ($ld as $ld) {
                        ?>
                          <option value="<?php echo $ld->id; ?>" <?php echo $rec->department_id == $ld->id ? 'Selected' : ''; ?>><?php echo $ld->name; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-3">
                      <label class="form-label sr-onl" for="status_lead_type_id">Move to Lead Type</label>
                      <select name="status_lead_type_id" class="form-control select2" id="status_lead_type_id">
                        <option value="">Select</option>
                        <?php
                        if ($this->uri->segment(3) == 'update' && $rec->department_id != '') {
                          $lt = $this->mm->getAllDataByWO('position', 'asc', ['department_id' => $rec->department_id], 'lead_department_leadtypes');
                          foreach ($lt as $lt) {
                        ?>
                            <option value="<?php echo $lt->id; ?>" <?php echo $rec->status_lead_type_id == $lt->id ? 'Selected' : ''; ?>><?php echo $lt->name; ?></option>
                          <?php } ?>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-4">
                      <button type="submit" class="btn btn-primary mb-2">
                        <?php echo $this->uri->segment(3) == 'update' ? 'Update' : 'Save'; ?>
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
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">Sub Status List</h5>
          </div>
          <div class="card-body">
            <table style="font-size:small" id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Sub Status</th>
                  <th>Move To (Department)</th>
                  <th>Move To (Lead Type)</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                foreach ($leadsubstatus as $row) {
                  $department = $this->mm->getDataById($row->status_department_id, 'lead_departments');
                ?>
                  <tr id="row<?php echo $row->id; ?>">
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td>
                      <?php echo $row->sub_status; ?> <br>
                      Status : <b><?php echo $row->title; ?></b> <br>
                      Department : <b><?php echo $department->name; ?></b>
                    </td>
                    <td><?php echo $row->department_name; ?></td>
                    <td><?php echo $row->lead_type_name; ?></td>
                    <td>
                      <a onclick="DeleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
                      <a href="<?php echo base_url("Admin/leadsubstatus") ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
  $(document).ready(function() {
    $('#department_id').change(function() {
      var department = $('#department_id').val();
      if (department != '') {
        $.ajax({
          url: "<?php echo base_url('BulkLeadManagementController/getLeadType'); ?>",
          method: "POST",
          data: {
            department_id: department
          },
          success: function(data) {
            $('#status_lead_type_id').html(data);
          }
        });
      }
    });
  });

  function DeleteAjax(id) {
    var tbl = 'lead_sub_statuses';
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
  }
</script>