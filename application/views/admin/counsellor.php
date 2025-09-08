<?php
$alasd = [];
if ($this->uri->segment(3) == 'update') {
  $asdep = $this->mm->getAllData7(['user_id' => $rec->id], 'asign_departments');
  foreach ($asdep as $ad) {
    $alasd[] = $ad->department_id;
  }
  //printArray($alasd);
}
$uba_list = [];
if ($this->uri->segment(3) == 'update') {
  $asdep = $this->mm->getAllData7(['user_id' => $rec->id], 'asign_branches');
  foreach ($asdep as $uba) {
    $uba_list[] = $uba->office_branch_id;
  }
  //printArray($uba_list);
}
$roles_list = [];
if ($this->uri->segment(3) == 'update') {
  $asdep = $this->mm->getAllData7(['user_id' => $rec->id], 'user_roles');
  foreach ($asdep as $role) {
    $roles_list[] = $role->role;
  }
  //printArray($roles_list);
}
?>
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
          <div class="card-header" style="background-color:#fff">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">
              <?php
              echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add New' . ' Counsellor';
              ?>
            </h5>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="card-body">
                <form action="<?php echo base_url($this->uri->segment(3) == 'update' ? 'Admin/updateCounsellor/' : 'Admin/addCounsellor/'); ?>" method="post" enctype="multipart/form-data">
                  <?php
                  if ($this->uri->segment(3) == 'update') {
                  ?>
                    <input type="hidden" name="id" value="<?php echo $this->uri->segment(4); ?>">
                  <?php } ?>
                  <div class="row">
                    <div class="form-group col-md-3 col-sm-12">
                      <label class="form-label sr-onl" for="branch">Office Branch</label>
                      <select name="branch_id" id="branch_id" class="form-control select2">
                        <option value="">Select</option>
                        <?php foreach ($branches as $row) { ?>
                          <option value="<?php echo $row->id; ?>" <?php echo $row->id == $rec->branch_id ? 'selected' : ''; ?>><?php echo $row->branch_name; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-3 col-sm-12 hidden-btn">
                      <label class="form-label sr-onl" for="role">Role</label>
                      <select name="role" id="role" placeholder="Enter name" class="form-control select2 mb-2 mr-sm-2" required="">
                        <!-- <option value="">Select</option> -->
                        <option value="counsellor" <?php echo $rec->role == 'counsellor' ? 'selected' : ''; ?>>
                          Counsellor</option>
                      </select>
                    </div>
                    <div class="form-group col-md-3 col-sm-12">
                      <label class="form-label sr-onl" for="name">Name</label>
                      <input name="name" placeholder="Enter name" class="form-control" type="text" id="name" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->name : ''; ?>">
                    </div>
                    <div class="form-group col-md-3 col-sm-12">
                      <label class="form-label sr-onl" for="email">Email</label>
                      <input name="email" placeholder="Enter email" class="form-control" type="email" id="email" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->email : ''; ?>">
                    </div>
                    <div class="form-group col-md-3 col-sm-12">
                      <label class="form-label sr-onl" for="mobile">Mobile</label>
                      <input name="mobile" placeholder="Enter mobile" class="form-control" type="text" id="mobile" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->mobile : ''; ?>">
                    </div>
                    <?php if ($this->uri->segment(3) == 'update') { ?>
                      <div class="form-group col-md-4 col-sm-12">
                        <label class="form-label sr-onl" for="password">Password</label>
                        <input name="password" placeholder="Enter password" class="form-control" type="password" id="password">
                      </div>
                    <?php } ?>
                    <div class="form-group col-md-9 col-sm-12">
                      <label class="form-label sr-onl" for="department_id">Select Department</label>
                      <select name="department_id[]" id="department_id" class="form-control select2" data-toggle="select2" multiple>
                        <?php
                        $depart = $this->mm->getByWO(['status' => 1], 'position', 'ASC', 'lead_departments');
                        foreach ($depart as $row) {
                        ?>
                          <option value="<?php echo $row->id; ?>" <?php echo $this->uri->segment(3) == 'update' && in_array($row->id, $alasd) ? 'selected' : ''; ?>><?php echo $row->name; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-3 col-sm-12 hidden-btn">
                      <label class="form-label sr-onl" for="franchise">Branch</label>
                      <select name="franchise" id="franchise" class="form-control select2">
                        <option value="">Select Branch</option>
                        <?php foreach ($franchise as $row) { ?>
                          <option value="<?php echo $row->id; ?>" <?php echo $this->uri->segment(3) == 'update' && $row->id == $rec->created_by ? 'selected' : ''; ?>><?php echo $row->name; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-6 col-sm-12">
                      <label class="form-label sr-onl" for="office_branch_id">Branch Access</label>
                      <select name="office_branch_id[]" id="office_branch_id" class="form-control select2" multiple>
                        <?php
                        $branchesForAccess = $this->mm->getAllData('branches');
                        foreach ($branchesForAccess as $row) {
                        ?>
                          <option value="<?php echo $row->id; ?>" <?php echo $this->uri->segment(3) == 'update' && in_array($row->id, $uba_list) ? 'selected' : ''; ?>><?php echo $row->branch_name; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="form-group col-md-6 col-sm-12">
                      <label class="form-label sr-onl" for="user_role">Roles</label>
                      <select name="user_role[]" id="user_role" class="form-control select2" multiple>
                        <?php
                        $roles = ['admin', 'sub-admin', 'franchise', 'counsellor'];
                        foreach ($roles as $row) {
                        ?>
                          <option value="<?php echo $row; ?>" <?php echo $this->uri->segment(3) == 'update' && in_array($row, $roles_list) ? 'selected' : ''; ?>><?php echo ucfirst($row); ?></option>
                        <?php } ?>
                      </select>
                    </div>

                    <div class="form-group col-md-12 col-sm-12">
                      <button type="submit" class="btn btn-primary mb-2">
                        <?php
                        echo $this->uri->segment(3) == 'update' ? 'Update' : 'Save';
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
            <h5 style="font-size:20px;color:#cd2122" class="card-title">Counsellor
              <div class="float-right">
                <a href="<?php echo base_url('Admin/Counsellor'); ?>" class="btn btn-sm <?php echo $sts == 1 ? 'btn-success' : 'btn-outline-info' ?>">Active</a>
                <a href="<?php echo base_url('Admin/Counsellor'); ?>?status=inactive" class="btn btn-sm <?php echo $sts == 0 ? 'btn-success' : 'btn-outline-info' ?>">Inactive</a>
              </div>
            </h5>
          </div>
          <div class="card-body">
            <table style="font-size:small" id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Login Details</th>
                  <th>Emp</th>
                  <th>Permission</th>
                  <th>Department</th>
                  <th>Branch Access</th>
                  <th>Roles</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                foreach ($counsellor as $row) {
                  $department = $this->mm->getUserDepartment($row->id);
                  $createdBy = $this->mm->getDataById($row->created_by, 'users');
                  $branch = $this->mm->getDataById($row->branch_id, 'branches');
                  $userBranches = $this->mm->getUserBranches($row->id);
                  $userRoles = $this->mm->getUserRoles($row->id);
                ?>
                  <tr id="row<?php echo $row->id; ?>">
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td>
                      Loging Id : <b><?php echo $row->loginid; ?></b><br>
                      Role : <b><?php echo $row->role; ?></b><br>
                      Branch : <b><?php echo $branch->branch_name; ?></b><br>
                    </td>
                    <td>
                      Name : <b><?php echo $row->name; ?></b><br>
                      Email : <b><?php echo $row->email; ?></b><br>
                      Mobile : <b><?php echo $row->mobile; ?></b><br>
                    </td>
                    <td>
                      <table class="table table-sm">
                        <thead>
                          <tr>
                            <th>Module</th>
                            <th>Status</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>Login</td>
                            <td>
                              <span>
                                <?php if ($row->status == 1) { ?>
                                  <a id="hvperon<?php echo $row->id; ?>" onclick="changeStatus('<?php echo $row->id; ?>','0')" data-toggle="tooltip" title="Click to Change Status"><span class="badge badge-success">On</span></a>
                                <?php } ?>
                                <?php if ($row->status == 0) { ?>
                                  <a id="hvperoff<?php echo $row->id; ?>" onclick="changeStatus('<?php echo $row->id; ?>','1')" data-toggle="tooltip" title="Click to Change Status"><span class="badge badge-danger">Off</span></a>
                                <?php } ?>
                              </span>
                            </td>
                          </tr>
                          <?php
                          $actions = ['Brochure' => 'ub', 'Auto Asign Leads' => 'automatic_asign_lead', 'Asign Lead' => 'asign_lead_permission', 'Un-Asign Lead' => 'unasign_lead_permission'];
                          foreach ($actions as $key => $value) {
                          ?>
                            <tr>
                              <td><?php echo $key; ?></td>
                              <td>
                                <span>
                                  <a class="<?php echo $row->$value == 1 ? '' : 'hidden-btn'; ?>" id="<?php echo $value; ?>_on<?php echo $row->id; ?>" onclick="changePermission('<?php echo $row->id; ?>','<?php echo $value; ?>','0')" data-toggle="tooltip" title="Click to Change Status"><span class="badge badge-success">On</span></a>

                                  <a class="<?php echo $row->$value == 0 ? '' : 'hidden-btn'; ?>" id="<?php echo $value; ?>_off<?php echo $row->id; ?>" onclick="changePermission('<?php echo $row->id; ?>','<?php echo $value; ?>','1')" data-toggle="tooltip" title="Click to Change Status"><span class="badge badge-danger">Off</span></a>
                                </span>
                              </td>
                            </tr>
                          <?php } ?>
                        </tbody>
                      </table>
                    </td>
                    <td>
                      <table class="table table-sm">
                        <tbody>
                          <?php foreach ($department as $dep) { ?>
                            <tr id="ur<?php echo $dep->id; ?>">
                              <td><?php echo $dep->name; ?></td>
                              <td>
                                <a onclick="deleteAjax('<?php echo $dep->id; ?>')" href="javascript:void()" data-toggle="tooltip" class="btn  btn-sm" title="Delete">
                                  <i class="align-middle text-danger" data-feather="x"></i>
                                </a>
                              </td>
                            </tr>
                          <?php } ?>
                        </tbody>
                      </table>
                    </td>
                    <td>
                      <table class="table table-sm">
                        <tbody>
                          <?php foreach ($userBranches as $ofcbaList) { ?>
                            <tr id="baltr<?php echo $ofcbaList->id; ?>">
                              <td><?php echo $ofcbaList->branch_name; ?></td>
                              <td>
                                <a onclick="deleteBranchAccess('<?php echo $ofcbaList->id; ?>')" href="javascript:void()" data-toggle="tooltip" class="btn  btn-sm" title="Delete">
                                  <i class="align-middle text-danger" data-feather="x"></i>
                                </a>
                              </td>
                            </tr>
                          <?php } ?>
                        </tbody>
                      </table>
                    </td>
                    <td>
                      <table class="table table-sm">
                        <tbody>
                          <?php foreach ($userRoles as $urd) { ?>
                            <tr id="ura<?php echo $urd->id; ?>">
                              <td><?php echo $urd->role; ?></td>
                              <td>
                                <a onclick="deleteUserRole('<?php echo $urd->id; ?>')" href="javascript:void()" data-toggle="tooltip" class="btn  btn-sm" title="Delete">
                                  <i class="align-middle text-danger" data-feather="x"></i>
                                </a>
                              </td>
                            </tr>
                          <?php } ?>
                        </tbody>
                      </table>
                    </td>
                    <td>
                      <a href="<?php echo base_url("Admin/emp/" . $row->id); ?>" data-toggle="tooltip" class="btn btn-outline-info btn-sm" title="Go to Profile"><i class="align-middle" data-feather="user"></i></a>

                      <!-- <a href="<?php echo base_url("Admin/counsellorProfile/") ?><?php echo $row->loginid; ?>" data-toggle="tooltip" class="btn btn-outline-warning btn-sm" title="Go to Profile"><i class="align-middle" data-feather="user"></i></a> -->

                      <a href="<?php echo base_url("Admin/Counsellor") ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
  function changePermission(id, col, val) {
    //alert(id+' , '+val);
    var tbl = 'users';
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
            $('#' + col + '_on' + id).hide();
            $('#' + col + '_off' + id).show();
          }
          if (val == 1) {
            $('#' + col + '_on' + id).show();
            $('#' + col + '_off' + id).hide();
          }
        }
      });
    }
  }

  function deleteAjax(id) {
    //alert(id);
    var tbl = 'asign_departments';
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
          $('#ur' + id).remove();
        }
      });
    }
    //}
  }

  function deleteBranchAccess(id) {
    //alert(id);
    var tbl = 'asign_branches';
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
          $('#baltr' + id).remove();
        }
      });
    }
    //}
  }

  function deleteUserRole(id) {
    //alert(id);
    var tbl = 'user_roles';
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
          $('#ura' + id).remove();
        }
      });
    }
    //}
  }

  function onOffAjax(id, val) {
    //alert(id+' , '+val);
    var tbl = 'users';
    var col = 'ub';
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
            $('#bpon' + id).hide();
            $('#bpoff' + id).show();
          }
          if (val == 1) {
            $('#bpon' + id).show();
            $('#bpoff' + id).hide();
          }
        }
      });
    }
  }

  function onOffAjax3(id, val) {
    //alert(id+' , '+val);
    var tbl = 'users';
    var col = 'automatic_asign_lead';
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
            $('#aalpon' + id).hide();
            $('#aalpoff' + id).show();
          }
          if (val == 1) {
            $('#aalpon' + id).show();
            $('#aalpoff' + id).hide();
          }
        }
      });
    }
  }

  function changeStatus(id, val) {
    //alert(id+' , '+val);
    if (val == 0) {
      onOffAjax(id, '0');
      onOffAjax3(id, '0');
    }
    var tbl = 'users';
    var col = 'status';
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
          $('#row' + id).remove();
        }
      });
    }
  }
</script>