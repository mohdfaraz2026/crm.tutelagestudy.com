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
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header">
            <h5 style="font-size:20px;color:#cd2122" class="card-title"><?php
																																				echo $this->uri->segment(2) == 'update' ? 'Update' : 'Add New';
																																				?> Employee</h5>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="card-body">
                <form
                  action="<?php echo base_url($this->uri->segment(2) == 'update' ? 'Admin/updateEmployees/' : 'Admin/addEmployees/'); ?>"
                  method="post" enctype="multipart/form-data">
                  <?php if ($this->uri->segment(2) == 'update') { ?>
                  <input type="hidden" name="id" value="<?php echo $this->uri->segment(3); ?>">
                  <?php } ?>
                  <div class="row">
                    <div class="form-group col-md-4 col-sm-12">
                      <label class="form-label sr-only" for="name"></label>
                      <input name="name" placeholder="Enter name" class="form-control" type="text" id="name"
                        value="<?php echo $this->uri->segment(2) == 'update' ? $rec->name : ''; ?>">
                    </div>
                    <div class="form-group col-md-4 col-sm-12">
                      <label class="form-label sr-only" for="email"></label>
                      <input name="email" placeholder="Enter email" class="form-control" type="email" id="email"
                        value="<?php echo $this->uri->segment(2) == 'update' ? $rec->email : ''; ?>">
                    </div>
                    <div class="form-group col-md-4 col-sm-12">
                      <label class="form-label sr-only" for="mobile"></label>
                      <input name="mobile" placeholder="Enter mobile" class="form-control" type="text" id="mobile"
                        value="<?php echo $this->uri->segment(2) == 'update' ? $rec->mobile : ''; ?>">
                    </div>
                    <?php if ($this->uri->segment(2) != 'update') { ?>
                    <div class="form-group col-md-4 col-sm-12">
                      <label class="custom-control custom-checkbox d-block">
                        <input type="checkbox" class="custom-control-input" name="sendemail" value="yes">
                        <span class="custom-control-label">Send Mail</span>
                      </label>
                    </div>
                    <?php } ?>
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
            <h5 style="font-size:20px;color:#cd2122" class="card-title"> Employees</h5>
          </div>
          <div class="card-body">
            <table style="font-size:small" id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Login Details</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Mobile</th>
                  <th>Task Asign</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
								$i = 1;
								foreach ($employees as $row) {
								?>
                <tr id="row<?php echo $row->id; ?>">
                  <td><?php echo $i;
												$i++; ?></td>
                  <td>
                    Loging Id : <b><?php echo $row->loginid; ?></b><br>
                    Password : <b><?php echo $row->password; ?></b><br>
                  </td>
                  <td><?php echo $row->name; ?></td>
                  <td><?php echo $row->email; ?></td>
                  <td><?php echo $row->mobile; ?></td>
                  <td>
                    <?php if ($row->tp == 1) { ?>
                    <a id="pertpon<?php echo $row->id; ?>" onclick="onOff('<?php echo $row->id; ?>','tp','0')"
                      data-toggle="tooltip" title="Click to Change Status"><span
                        class="badge badge-success">On</span></a>
                    <?php } elseif ($row->tp == 0) { ?>
                    <a id="pertpoff<?php echo $row->id; ?>" onclick="onOff('<?php echo $row->id; ?>','tp','1')"
                      data-toggle="tooltip" title="Click to Change Status"><span
                        class="badge badge-danger">Off</span></a>
                    <?php } ?>
                    <a style="display:none;" id="temptpon<?php echo $row->id; ?>"
                      onclick="onOff('<?php echo $row->id; ?>','tp','0')" data-toggle="tooltip"
                      title="Click to Change Status"><span class="badge badge-success">On</span></a>
                    <a style="display:none;" id="temptpoff<?php echo $row->id; ?>"
                      onclick="onOff('<?php echo $row->id; ?>','tp','1')" data-toggle="tooltip"
                      title="Click to Change Status"><span class="badge badge-danger">Off</span></a>
                  </td>
                  <td>
                    <a href="<?php echo base_url('employee/' . $row->loginid) ?>" data-toggle="tooltip"
                      class="btn btn-outline-warning btn-sm" title="Go to Profile"><i class="align-middle"
                        data-feather="user"></i></a>
                    <a onclick="DeleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip"
                      class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle"
                        data-feather="trash"></i></a>
                    <a href="<?php echo base_url("employees") ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip"
                      class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle"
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
function DeleteAjax(id) {
  //alert(id);
  var tbl = 'users';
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

function onOff(id, col, val) {
  //alert(id+' , '+col+' , '+val);
  var tbl = 'users';
  if (id != '') {
    $.ajax({
      url: "<?php echo base_url(); ?>Common/OnOff",
      method: "POST",
      data: {
        id: id,
        col: col,
        val: val,
        tbl: tbl
      },
      success: function(data) {
        if (val == 0) {
          $('#pertpoff' + id).hide()
          $('#pertpon' + id).hide()
          $('#temptpon' + id).hide()
          $('#temptpoff' + id).show()
        }
        if (val == 1) {
          $('#pertpoff' + id).hide()
          $('#pertpon' + id).hide()
          $('#temptpon' + id).show()
          $('#temptpoff' + id).hide()
        }

        //location.reload(true);
      }
    });
  }
}
</script>