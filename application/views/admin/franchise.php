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
              <?php
							echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add New' . ' Franchise';
							?></h5>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="card-body">
                <form
                  action="<?php echo base_url($this->uri->segment(3) == 'update' ? 'Admin/updatefranchise/' : 'Admin/addfranchise/'); ?>"
                  method="post" enctype="multipart/form-data">
                  <?php
									if ($this->uri->segment(3) == 'update') {
									?>
                  <input type="hidden" name="id" value="<?php echo $this->uri->segment(4); ?>">
                  <?php } ?>
                  <div class="row">
                    <div class="form-group col-md-4 col-sm-12">
                      <label class="form-label sr-only" for="branch"></label>
                      <input name="branch" placeholder="Enter branch Name" class="form-control" type="text" id="branch"
                        value="<?php echo $this->uri->segment(3) == 'update' ? $rec->branch : ''; ?>">
                    </div>
                    <div class="form-group col-md-4 col-sm-12">
                      <label class="form-label sr-only" for="name"></label>
                      <input name="name" placeholder="Enter name" class="form-control" type="text" id="name"
                        value="<?php echo $this->uri->segment(3) == 'update' ? $rec->name : ''; ?>">
                    </div>
                    <div class="form-group col-md-4 col-sm-12">
                      <label class="form-label sr-only" for="email"></label>
                      <input name="email" placeholder="Enter email" class="form-control" type="email" id="email"
                        value="<?php echo $this->uri->segment(3) == 'update' ? $rec->email : ''; ?>">
                    </div>
                    <div class="form-group col-md-4 col-sm-12">
                      <label class="form-label sr-only" for="mobile"></label>
                      <input name="mobile" placeholder="Enter mobile" class="form-control" type="text" id="mobile"
                        value="<?php echo $this->uri->segment(3) == 'update' ? $rec->mobile : ''; ?>">
                    </div>
                    <?php
										if ($this->uri->segment(3) == 'update') {
										?>
                    <div class="form-group col-md-4 col-sm-12">
                      <label class="form-label sr-only" for="password"></label>
                      <input name="password" placeholder="Enter password" class="form-control" type="text" id="password"
                        value="<?php echo $this->uri->segment(3) == 'update' ? $rec->password : ''; ?>">
                    </div>
                    <?php } ?>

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
            <h5 style="font-size:20px;color:#cd2122" class="card-title">Franchise
              <div class="float-right">
                <a href="<?php echo base_url('Admin/franchise'); ?>" class="btn btn-sm btn-outline-success">Active</a>
                <a href="<?php echo base_url('Admin/franchise'); ?>?status=inactive"
                  class="btn btn-sm btn-outline-danger">Inactive</a>
              </div>
            </h5>
          </div>
          <div class="card-body">
            <table style="font-size:small" id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Login Details</th>
                  <th>Contact</th>
                  <th>Setting</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
								$i = 1;
								if (isset($_GET['status'])) {
									$sts = 0;
								} else {
									$sts = 1;
								}
								foreach ($franchise as $row) {
									if ($row->status == $sts) {
								?>
                <tr id="row<?php echo $row->id; ?>">
                  <td><?php echo $i;
													$i++; ?></td>
                  <td>
                    Loging Id : <b><?php echo $row->loginid; ?></b><br>
                    Password : <b><?php echo $row->password; ?></b><br>
                    Role : <b><?php echo $row->role; ?></b><br>
                  </td>
                  <td>
                    Name : <b><?php echo $row->name; ?></b><br>
                    Branch : <b><?php echo $row->branch; ?></b><br>
                    Email : <b><?php echo $row->email; ?></b><br>
                    Mobile : <b><?php echo $row->mobile; ?></b>
                  </td>
                  <td>
                    Brochure :
                    <?php if ($row->ub == 1) { ?>
                    <a id="hvperon<?php echo $row->id; ?>" onclick="onOffAjax('<?php echo $row->id; ?>','0')"
                      data-toggle="tooltip" title="Click to Change Status"><span
                        class="badge badge-success">On</span></a>
                    <?php } ?>
                    <?php if ($row->ub == 0) { ?>
                    <a id="hvperoff<?php echo $row->id; ?>" onclick="onOffAjax('<?php echo $row->id; ?>','1')"
                      data-toggle="tooltip" title="Click to Change Status"><span
                        class="badge badge-danger">Off</span></a>
                    <?php } ?>
                    <a id="hvtempon<?php echo $row->id; ?>" style="display:none;"
                      onclick="onOffAjax('<?php echo $row->id; ?>','0')" data-toggle="tooltip"
                      title="Click to Change Status"><span class="badge badge-success">On</span></a>
                    <a id="hvtempoff<?php echo $row->id; ?>" style="display:none;"
                      onclick="onOffAjax('<?php echo $row->id; ?>','1')" data-toggle="tooltip"
                      title="Click to Change Status"><span class="badge badge-danger">Off</span></a>
                    <br>
                    Auto Asign Lead :
                    <?php if ($row->automatic_asign_lead == 1) { ?>
                    <a id="aalperon<?php echo $row->id; ?>" onclick="onOffAjax2('<?php echo $row->id; ?>','0')"
                      data-toggle="tooltip" title="Click to Change Status"><span
                        class="badge badge-success">On</span></a>
                    <?php } ?>
                    <?php if ($row->automatic_asign_lead == 0) { ?>
                    <a id="aalperoff<?php echo $row->id; ?>" onclick="onOffAjax2('<?php echo $row->id; ?>','1')"
                      data-toggle="tooltip" title="Click to Change Status"><span
                        class="badge badge-danger">Off</span></a>
                    <?php } ?>
                    <a id="aaltempon<?php echo $row->id; ?>" style="display:none;"
                      onclick="onOffAjax2('<?php echo $row->id; ?>','0')" data-toggle="tooltip"
                      title="Click to Change Status"><span class="badge badge-success">On</span></a>
                    <a id="aaltempoff<?php echo $row->id; ?>" style="display:none;"
                      onclick="onOffAjax2('<?php echo $row->id; ?>','1')" data-toggle="tooltip"
                      title="Click to Change Status"><span class="badge badge-danger">Off</span></a>
                    <br>
                    Status :
                    <?php if ($row->status == 1) { ?>
                    <a id="dfsdfs<?php echo $row->id; ?>" onclick="changeStatus('<?php echo $row->id; ?>','0')"
                      data-toggle="tooltip" title="Click to Change Status"><span
                        class="badge badge-success">ACtive</span></a>
                    <?php } ?>
                    <?php if ($row->status == 0) { ?>
                    <a id="sdfsdf<?php echo $row->id; ?>" onclick="changeStatus('<?php echo $row->id; ?>','1')"
                      data-toggle="tooltip" title="Click to Change Status"><span
                        class="badge badge-danger">Inactive</span></a>
                    <?php } ?>
                  </td>
                  <td>
                    <a href="<?php echo base_url("Admin/franchiseProfile/") ?><?php echo $row->loginid; ?>"
                      data-toggle="tooltip" class="btn btn-outline-warning btn-sm" title="Go to Profile"><i
                        class="align-middle" data-feather="user"></i></a>
                    <!-- <a onclick="return confirm('Are you sure?')" href="<?php echo base_url("Admin/deletefranchise/") ?><?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a> -->
                    <a href="<?php echo base_url("Admin/franchise"); ?>/update/<?php echo $row->id; ?>"
                      data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle"
                        data-feather="edit"></i></a>
                  </td>
                </tr>
                <?php }
								} ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
<script>
function onOffAjax(id, val) {
  //alert(id+' , '+val);
  var tbl = 'users';
  var col = 'ub';
  if (id != '') {
    $.ajax({
      url: "<?php echo base_url(); ?>Common/onOffAjax",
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
          $('#hvperon' + id).hide();
          $('#hvperoff' + id).hide();
          $('#hvtempon' + id).hide();
          $('#hvtempoff' + id).show();
        }
        if (val == 1) {
          $('#hvperon' + id).hide();
          $('#hvperoff' + id).hide();
          $('#hvtempon' + id).show();
          $('#hvtempoff' + id).hide();
        }
      }
    });
  }
}

function onOffAjax2(id, val) {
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
          $('#aalperon' + id).hide();
          $('#aalperoff' + id).hide();
          $('#aaltempon' + id).hide();
          $('#aaltempoff' + id).show();
        }
        if (val == 1) {
          $('#aalperon' + id).hide();
          $('#aalperoff' + id).hide();
          $('#aaltempon' + id).show();
          $('#aaltempoff' + id).hide();
        }
      }
    });
  }
}

function changeStatus(id, val) {
  //alert(id+' , '+val);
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