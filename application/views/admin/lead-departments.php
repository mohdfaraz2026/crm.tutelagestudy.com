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
              <?php echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add'; ?> Department</h5>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="card-body">
                <form action="<?php echo base_url('Admin/'); ?><?php echo $this->uri->segment(3) == 'update' ? 'updateDepartment' : 'addDepartment'; ?>" method="post">
                  <?php if ($this->uri->segment(3) == 'update') { ?>
                    <input type="hidden" name="id" value="<?php echo $this->uri->segment(4); ?>">
                  <?php } ?>
                  <div class="row">
                    <div class="form-group col-md-9">
                      <label class="form-label sr-only" for="name"></label>
                      <input name="name" placeholder="Enter Department Name" class="form-control" type="text" id="name" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->name : ''; ?>">
                    </div>
                    <div class="form-group col-md-3">
                      <label class="form-label sr-only" for="position"></label>
                      <input name="position" placeholder="Enter Position" class="form-control" type="number" id="position" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->position : ''; ?>" min="1">
                    </div>
                    <div class="form-group col-md-4">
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
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">Lead Department List</h5>
          </div>
          <div class="card-body">
            <table style="font-size:small" id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Position</th>
                  <th>Title</th>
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
                    <td>
                      <input onchange="updatePriority('<?php echo $row->id; ?>',this.value)" style="width:60px!important;" type="number" value="<?php echo $row->position; ?>" min="1">
                      <i style="color:green;display:none" class="align-middle" data-feather="check" id="check<?php echo $row->id; ?>"></i>
                    </td>
                    <td>
                      <?php echo $row->name; ?>
                    </td>
                    <td>
                      <a href="<?php echo base_url("Admin/Departments") ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit">
                        <i class="align-middle" data-feather="edit"></i>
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
<script>
  function updatePriority(id, val) {
    $("#check" + id).hide();
    var tbl = 'lead_departments';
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
    var tbl = 'lead_types';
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
    var tbl = 'lead_types';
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