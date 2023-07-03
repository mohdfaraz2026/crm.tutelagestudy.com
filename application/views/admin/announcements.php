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
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"><?php
                                                                                              echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add New';
                                                                                              ?> Announcements</h5>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="card-body">
                <form action="<?php echo base_url($this->uri->segment(3) == 'update' ? 'Admin/updAnnouncements/' : 'Admin/addAnnouncements/'); ?>" method="post" enctype="multipart/form-data">
                  <?php
                  if ($this->uri->segment(3) == 'update') {
                  ?>
                    <input type="hidden" name="id" value="<?php echo $this->uri->segment(4); ?>">
                  <?php } ?>
                  <div class="row">
                    <div class="form-group col-md-4 col-sm-12">
                      <label class="form-label" for="role">For</label>
                      <select name="role<?php echo $this->uri->segment(3) == 'update' ? '' : '[]'; ?>" id="role" class="form-control select2" required="" <?php echo $this->uri->segment(3) == 'update' ? '' : 'multiple'; ?> <?php echo $this->uri->segment(3) == 'update' ? 'disabled' : ''; ?>>
                        <option value="">Select</option>

                        <option value="employee" <?php echo $rec->role == 'employee' ? 'selected' : ''; ?>>employee</option>
                      </select>
                    </div>
                  </div>
                  <div class="row">
                    <div class="form-group col-md-12 col-sm-12">
                      <label class="form-label " for="message">Enter Message</label>
                      <textarea name="message" placeholder="Enter Message" class="form-control" id="message"><?php echo $this->uri->segment(3) == 'update' ? $rec->message : ''; ?></textarea>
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
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Announcements</h5>
          </div>
          <div class="card-body">
            <table style="font-size:small" id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Role</th>
                  <th>Message</th>
                  <th>Date</th>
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
                    <td><?php echo $row->role; ?></td>
                    <td><?php echo $row->message; ?></td>
                    <td><?php echo date('d M , Y - h:i A', strtotime($row->created_at)); ?></td>
                    <!-- <td>
										<?php if ($row->ub == 1) { ?>
										<a id="hvperon<?php echo $row->id; ?>" onclick="onOffAjax('<?php echo $row->id; ?>','0')" data-toggle="tooltip" title="Click to Change Status"><span class="badge badge-success">On</span></a>
										<?php } ?>
										<?php if ($row->ub == 0) { ?>
										<a id="hvperoff<?php echo $row->id; ?>" onclick="onOffAjax('<?php echo $row->id; ?>','1')" data-toggle="tooltip" title="Click to Change Status"><span class="badge badge-danger">Off</span></a>
										<?php } ?>
										<a id="hvtempon<?php echo $row->id; ?>" style="display:none;" onclick="onOffAjax('<?php echo $row->id; ?>','0')" data-toggle="tooltip" title="Click to Change Status"><span class="badge badge-success">On</span></a>
										<a id="hvtempoff<?php echo $row->id; ?>" style="display:none;" onclick="onOffAjax('<?php echo $row->id; ?>','1')" data-toggle="tooltip" title="Click to Change Status"><span class="badge badge-danger">Off</span></a>
									</td> -->
                    <td>
                      <a onclick="deleteAjax('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
                      <a href="<?php echo base_url("Admin/Announcements"); ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
  function onOffAjax(id, val) {
    //alert(id+' , '+val);
    var tbl = 'tbl_announcements';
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

  function deleteAjax(id) {
    //alert(id+' , '+val);
    var tbl = 'tbl_announcements';
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Admin/deleteAjax",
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