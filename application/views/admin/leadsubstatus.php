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
            <h5 style="font-size:20px;color:#cd2122" class="card-title">
              <?php echo $this->uri->segment(3) == 'update' ? 'Update' : 'New'; ?> Lead Sub Status</h5>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="card-body">
                <?php
                if ($this->uri->segment(3) == 'update') {
                  echo form_open_multipart('Admin/updateleadsubstatus/');
                ?>
                <input type="hidden" name="id" value="<?php echo $this->uri->segment(4); ?>">
                <?php
                } else {
                  echo form_open_multipart('Admin/addleadsubstatus/');
                }
                ?>
                <div class="row">
                  <div class="form-group col-md-4">
                    <label class="form-label sr-onl" for="sub_status">Select Status</label>
                    <select name="status_id" id="status_id" class="form-control select2" required>
                      <option value="">Select</option>
                      <?php
                      $status = $this->mm->getAllData('tbl_leadstatus');
                      foreach ($status as $row) {
                      ?>
                      <option value="<?php echo $row->id; ?>"
                        <?php echo $row->id == $rec->status_id ? 'Selected' : ''; ?>><?php echo $row->title; ?></option>
                      <?php } ?>
                    </select>
                  </div>
                  <div class="form-group col-md-4">
                    <label class="form-label sr-onl" for="sub_status">Enter Sub Status</label>
                    <input name="sub_status" placeholder="Enter sub status" class="form-control" type="text"
                      id="sub_status" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->sub_status : ''; ?>">
                  </div>
                  <div class="form-group col-md-4">
                    <label class="form-label sr-onl" for="move_to">Move Lead to (optional)</label>
                    <select name="move_to" class="form-control select2" id="move_to">
                      <option value="">Select</option>
                      <?php
                      $lt = $this->mm->getAllData('tbl_leadtype');
                      foreach ($lt as $lt) {
                      ?>
                      <option value="<?php echo $lt->id; ?>"
                        <?php echo $rec->move_to == $lt->id ? 'Selected' : ''; ?>><?php echo $lt->title; ?></option>
                      <?php } ?>
                    </select>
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
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">Sub Status List</h5>
          </div>
          <div class="card-body">
            <table style="font-size:small" id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Status</th>
                  <th>Sub Status</th>
                  <th>Move To</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                foreach ($leadsubstatus as $row) {
                  $lt = $this->mm->getDataById($row->move_to,'tbl_leadtype');
                ?>
                <tr id="row<?php echo $row->id; ?>">
                  <td><?php echo $i;
                        $i++; ?></td>
                  <td><?php echo $row->title; ?></td>
                  <td><?php echo $row->sub_status; ?></td>
                  <td><?php echo $lt->title; ?></td>
                  <td>
                    <a onclick="DeleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip"
                      class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle"
                        data-feather="trash"></i></a>
                    <a href="<?php echo base_url("Admin/leadsubstatus") ?>/update/<?php echo $row->id; ?>"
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
function prom() {
  return new Promise(function(resolve, reject) {
    console.log("Data fetching....");
    setTimeout(() => {
      $.get("<?php echo base_url('Common/getLeadStatus'); ?>", function(data) {
        resolve(data);
      }).fail(err => {
        reject("Failed to load json");
      });
    }, 1000);
  });
}
prom().then((result) => {
  console.log(result);
  $("#test_status").html(result);
}).catch((error) => {
  console.log(error);
});

function DeleteAjax(id) {
  var tbl = 'tbl_leadsubstatus';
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