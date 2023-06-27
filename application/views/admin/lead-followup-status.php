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
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">
              <?php echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add'; ?> Lead Follow up Status</h5>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="card-body">
                <form action="<?php echo base_url('Admin/') ?><?php echo $this->uri->segment(3) == 'update' ? 'updLFS' : 'addLFS'; ?>" method="post">
                  <?php if ($this->uri->segment(3) == 'update') { ?>
                    <input type="hidden" name="id" value="<?php echo $this->uri->segment(4); ?>">
                  <?php } ?>
                  <div class="row">
                    <div class="form-group col-md-4">
                      <label class="form-label sr-onl" for="title">Status</label>
                      <input name="status" placeholder="Enter status" class="form-control" type="text" id="status" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->status : ''; ?>" required>
                    </div>
                    <div class="form-group col-md-12">
                      <label class="form-label sr-onl" for="shortnote">Shortnote</label>
                      <textarea name="shortnote" class="form-control" id="shortnote" rows="2"><?php echo $this->uri->segment(3) == 'update' ? $rec->shortnote : ''; ?></textarea>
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
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">Lead Follow up Statuses</h5>
          </div>
          <div class="card-body">
            <table style="font-size:small" id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Status</th>
                  <th>Shortnote</th>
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
                    <td><?php echo $row->status; ?></td>
                    <td><?php echo $row->shortnote; ?></td>
                    <td>
                      <a onclick="DeleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>

                      <a href="<?php echo base_url("Admin/lead_followup_status") ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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