<main class="content">
  <div class="container-fluid p-0">
    <?php if ($this->session->flashdata('smsg')) { ?>
      <div class="alert alert-success alert-outline-coloured alert-dismissible" role="alert">
        <div class="alert-icon"><i class="far fa-fw fa-bell"></i></div>
        <div class="alert-message">
          <strong><?php echo $this->session->flashdata('smsg'); ?></strong>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    <?php } ?>
    <?php if ($this->session->flashdata('emsg')) { ?>
      <div class="alert alert-danger alert-outline-coloured alert-dismissible" role="alert">
        <div class="alert-icon"><i class="far fa-fw fa-bell"></i></div>
        <div class="alert-message">
          <strong><?php echo $this->session->flashdata('emsg'); ?></strong>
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
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">
              <?php echo $this->uri->segment(4) == 'update' ? 'Update' : 'Add'; ?> Department</h5>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="card-body">
                <form action="<?php echo base_url('StatusLeadTypes/'); ?><?php echo $this->uri->segment(4) == 'update' ? 'updateleadtype' : 'addleadtype'; ?>" method="post">
                  <?php if ($this->uri->segment(4) == 'update') { ?>
                    <input type="hidden" name="id" value="<?php echo $this->uri->segment(5); ?>">
                  <?php } ?>
                  <div class="row">
                    <div class="form-group col-md-4 col-sm-12">
                      <label class="form-label sr-onl" for="department_id">Department</label>
                      <select name="department_id" class="form-control select2" required>
                        <option value="">Select Department</option>
                        <?php foreach ($departments as $row) { ?>
                          <option value="<?php echo $row->id; ?>" <?php echo $rec->department_id == $row->id ? 'selected' : ''; ?>><?php echo $row->name; ?>
                          </option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-4 col-sm-12">
                      <label class="form-label sr-onl" for="name">Lead Type</label>
                      <input name="name" placeholder="Enter Lead Type" class="form-control" type="text" id="name" value="<?php echo $this->uri->segment(4) == 'update' ? $rec->name : ''; ?>">
                    </div>
                    <div class="form-group col-md-4">
                      <button type="submit" class="btn btn-primary mb-2">
                        <?php echo $this->uri->segment(4) == 'update' ? 'Update' : 'Save'; ?>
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
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">Lead Department List</h5>
          </div>
          <div class="card-body">
            <table style="font-size:small" id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Position</th>
                  <th>Name</th>
                  <th>Department</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                foreach ($leadtype as $row) {
                  $tbl2d = 'leads';
                  $where = array('status_lead_type_id' => $row->id);
                  $numoflead = $this->mm->getCount($where, $tbl2d);
                  $department = $this->mm->getDataById($row->department_id, 'lead_departments');
                ?>
                  <tr id="row<?php echo $row->id; ?>">
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td><input onchange="updatePriority('<?php echo $row->id; ?>',this.value)" style="width:60px!important;" type="number" value="<?php echo $row->position; ?>" min="0">
                    </td>

                    <td>
                      <?php echo $row->name; ?>
                      <?php echo '<span class="badge badge-pil badge-info">' . $numoflead . '</span>'; ?>
                    </td>
                    <td>
                      <?php echo $department->name; ?>
                    </td>

                    <td>
                      <a href="<?php echo base_url("ad/leads/" . $row->department_id . '/' . $row->id) ?>" data-toggle="tooltip" class="btn btn-github btn-sm" title="Go to table"><i class="align-middle" data-feather="list"></i></a>
                      <?php if ($numoflead == 0) { ?>
                        <a onclick="DeleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
                      <?php } ?>
                      <a href="<?php echo base_url("admin/status/lead-types") ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
  function updatePriority(id, val) {
    $("#check" + id).hide();
    var tbl = 'lead_department_leadtypes';
    var col = 'position';
    //alert(id + ' , ' + val + ' , ' + tbl + ' , ' + col);
    $.ajax({
      url: "<?php echo base_url(); ?>Common/updateField",
      method: "POST",
      data: {
        id: id,
        tbl: tbl,
        col: col,
        val: val
      },
      success: function(data) {
        $("#check" + id).show();
      }
    });
  }

  function DeleteAjax(id) {
    var tbl = 'lead_department_leadtypes';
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