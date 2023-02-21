<script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
<script type="text/javascript" src="<?php echo base_url('assets/'); ?>ckeditor/adapters/jquery.js"></script>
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
              <?php echo $this->uri->segment(3) == 'update' ? 'Update' : 'New'; ?> Leadtype
            </h5>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="card-body">
                <?php
                if ($this->uri->segment(3) == 'update') {
                  echo form_open_multipart('Admin/updateleadtype/');
                ?>
                <input type="hidden" name="id" value="<?php echo $this->uri->segment(4); ?>">
                <?php
                } else {
                  echo form_open_multipart('Admin/addleadtype/');
                }
                ?>
                <div class="row">
                  <div class="form-group col-md-4 col-sm-12">
                    <label class="form-label sr-onl" for="department_id">Department</label>
                    <select name="department_id" class="form-control select2" required>
                      <option value="">Select Department</option>
                      <?php foreach ($departments as $row) { ?>
                      <option value="<?php echo $row->id; ?>"
                        <?php echo $rec->department_id == $row->id ? 'selected' : ''; ?>><?php echo $row->name; ?>
                      </option>
                      <?php } ?>
                    </select>
                  </div>
                  <div class="form-group col-md-4 col-sm-12">
                    <label class="form-label sr-onl" for="title">Lead Type</label>
                    <input name="title" placeholder="Enter Lead Type" class="form-control" type="text" id="title"
                      value="<?php echo $this->uri->segment(3) == 'update' ? $rec->title : ''; ?>">
                  </div>
                  <div class="form-group col-md-4">
                    <button type="submit" class="btn btn-primary mb-2">
                      <?php echo $this->uri->segment(3) == 'update' ? 'Update' : 'Save'; ?>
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
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">Leadtype List</h5>
          </div>
          <div class="card-body">
            <table style="font-size:small" id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Position</th>
                  <th>Title</th>
                  <th>Department</th>
                  <th>Show to University</th>
                  <th>Pin to Sidebar</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                foreach ($leadtype as $row) {
                  $tbl2d = 'tbl_users';
                  $where = array('lead_type' => $row->slug);
                  $numoflead = $this->mm->getCount($where, $tbl2d);
                  $department = $this->mm->getDataById($row->department_id,'lead_departments');
                ?>
                <tr id="row<?php echo $row->id; ?>">
                  <td><?php echo $i;
                        $i++; ?></td>
                  <td><input onchange="updatePriority('<?php echo $row->id; ?>',this.value)"
                      style="width:60px!important;" type="number" value="<?php echo $row->order_weight; ?>" min="0">
                  </td>

                  <td>
                    <?php echo $row->title; ?>
                    <?php echo '<span class="badge badge-pil badge-info">' . $numoflead . '</span>'; ?>
                  </td>
                  <td>
                    <?php echo $department->name; ?>
                  </td>
                  <td>
                    <?php if ($row->uni == 1) { ?>
                    <a id="hvperon<?php echo $row->id; ?>" onclick="onOffAjax('<?php echo $row->id; ?>','0','hv','uni')"
                      data-toggle="tooltip" title="Click to Change Status"><span
                        class="badge badge-success">Yes</span></a>
                    <?php } ?>
                    <?php if ($row->uni == 0) { ?>
                    <a id="hvperoff<?php echo $row->id; ?>"
                      onclick="onOffAjax('<?php echo $row->id; ?>','1','hv','uni')" data-toggle="tooltip"
                      title="Click to Change Status"><span class="badge badge-danger">No</span></a>
                    <?php } ?>
                    <a id="hvtempon<?php echo $row->id; ?>" style="display:none;"
                      onclick="onOffAjax('<?php echo $row->id; ?>','0','hv','uni')" data-toggle="tooltip"
                      title="Click to Change Status"><span class="badge badge-success">Yes</span></a>
                    <a id="hvtempoff<?php echo $row->id; ?>" style="display:none;"
                      onclick="onOffAjax('<?php echo $row->id; ?>','1','hv','uni')" data-toggle="tooltip"
                      title="Click to Change Status"><span class="badge badge-danger">No</span></a>
                  </td>
                  <td>
                    <?php if ($row->quick == 1) { ?>
                    <a id="qvperon<?php echo $row->id; ?>"
                      onclick="onOffAjax('<?php echo $row->id; ?>','0','qv','quick')" data-toggle="tooltip"
                      title="Click to Change Status"><span class="badge badge-success">Yes</span></a>
                    <?php } ?>
                    <?php if ($row->quick == 0) { ?>
                    <a id="qvperoff<?php echo $row->id; ?>"
                      onclick="onOffAjax('<?php echo $row->id; ?>','1','qv','quick')" data-toggle="tooltip"
                      title="Click to Change Status"><span class="badge badge-danger">No</span></a>
                    <?php } ?>
                    <a id="qvtempon<?php echo $row->id; ?>" style="display:none;"
                      onclick="onOffAjax('<?php echo $row->id; ?>','0','qv','quick')" data-toggle="tooltip"
                      title="Click to Change Status"><span class="badge badge-success">Yes</span></a>
                    <a id="qvtempoff<?php echo $row->id; ?>" style="display:none;"
                      onclick="onOffAjax('<?php echo $row->id; ?>','1','qv','quick')" data-toggle="tooltip"
                      title="Click to Change Status"><span class="badge badge-danger">No</span></a>
                  </td>
                  <td>
                    <a href="<?php echo base_url("Admin/StudentLeads/" . $row->slug) ?>" data-toggle="tooltip"
                      class="btn btn-github btn-sm" title="Go to table"><i class="align-middle"
                        data-feather="list"></i></a>
                    <?php if ($numoflead == 0) { ?>
                    <a onclick="DeleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip"
                      class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle"
                        data-feather="trash"></i></a>
                    <?php } ?>
                    <a href="<?php echo base_url("Admin/leadtype") ?>/update/<?php echo $row->id; ?>"
                      data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle"
                        data-feather="edit"></i></a>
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
  var tbl = 'tbl_leadtype';
  var col = 'order_weight';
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
  var tbl = 'tbl_leadtype';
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
  var tbl = 'tbl_leadtype';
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