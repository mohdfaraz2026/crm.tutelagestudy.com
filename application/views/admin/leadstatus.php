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
      <div class="col-md-12">
        <div class="card">
          <div class="card-header" style="background-color:#fff">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">
              <?php echo $this->uri->segment(3) == 'update' ? 'Update' : 'New'; ?> Lead Status</h5>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="card-body">
                <?php
                if ($this->uri->segment(3) == 'update') {
                  echo form_open_multipart('Admin/updateleadstatus/');
                ?>
                  <input type="hidden" name="id" value="<?php echo $this->uri->segment(4); ?>">
                <?php
                } else {
                  echo form_open_multipart('Admin/addleadstatus/');
                }
                ?>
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
                  <div class="form-group col-md-4">
                    <label class="form-label sr-onl" for="title">Status Name</label>
                    <input name="title" placeholder="Enter title" class="form-control" type="text" id="title" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->title : ''; ?>">
                  </div>
                  <div class="form-group col-md-4">
                    <label class="form-label sr-onl" for="move_to">Move Lead to (optional)</label>
                    <select name="move_to" class="form-control select2" id="move_to">
                      <option value="">Select</option>
                      <?php
                      $lt = $this->mm->getAllData('tbl_leadtype');
                      foreach ($lt as $lt) {
                      ?>
                        <option value="<?php echo $lt->slug; ?>" <?php echo $rec->move_to == $lt->slug ? 'Selected' : ''; ?>><?php echo $lt->title; ?></option>
                      <?php } ?>
                    </select>
                  </div>
                  <div class="form-group col-md-4">
                    <button type="submit" class="btn btn-primary mb-2">
                      <?php
                      echo $this->uri->segment(3) == 'update' ? 'Update' : 'Save';
                      ?>
                    </button>
                  </div>
                </div>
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
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Lead Status List</h5>

          </div>
          <div class="card-body">
            <table style="font-size:small" id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Position</th>
                  <th>Title</th>
                  <th>Move To</th>
                  <th>Department</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                foreach ($leadstatus as $row) {
                  $department = $this->mm->getDataById($row->department_id, 'lead_departments');
                ?>
                  <tr id="row<?php echo $row->id; ?>">
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td>
                      <input onchange="updatePriority('<?php echo $row->id; ?>',this.value)" style="width:60px!important;" type="number" value="<?php echo $row->priority; ?>" min="0">
                    </td>
                    <td><?php echo $row->title; ?></td>
                    <td><?php echo $row->move_to; ?></td>
                    <td>
                      <?php echo $department->name; ?>
                    </td>
                    <td>
                      <a onclick="DeleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
                      <a href="<?php echo base_url("Admin/leadstatus") ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
    var tbl = 'lead_statuses';
    var col = 'priority';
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
        //alert(data);
      }
    });
  }

  function DeleteAjax(id) {
    var tbl = 'lead_statuses';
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

  function onOffAjax(id, val, tag, col) {
    //alert(id+' , '+val);
    var tbl = 'lead_statuses';
    var col = col;
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Admin/onOffAjax",
        method: "POST",
        data: {
          id: id,
          tbl: tbl,
          col: col,
          val: val
        },
        success: function(data) {
          //location.reload(true);
          if (val == 0) {
            $('#' + tag + 'peron' + id).hide();
            $('#' + tag + 'peroff' + id).hide();
            $('#' + tag + 'tempon' + id).hide();
            $('#' + tag + 'tempoff' + id).show();
          }
          if (val == 1) {
            $('#' + tag + 'peron' + id).hide();
            $('#' + tag + 'peroff' + id).hide();
            $('#' + tag + 'tempon' + id).show();
            $('#' + tag + 'tempoff' + id).hide();
          }
        }
      });
    }
  }
</script>