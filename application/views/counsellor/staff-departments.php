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
        <div style="float:right;" class="mb-3">
          <a href="<?php echo base_url('counsellor/add-leads'); ?>" data-toggle="tooltip" class="btn btn-success btn-sm" title="Add Leads"><i class="align-middle" data-feather="plus"></i> Add Leads</a>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">Department</h5>
          </div>
          <div class="card-body">
            <div style="float:left;" class="mb-3">
              <?php foreach ($departments as $row) { ?>
                <a onclick="getLeadTypeCount('<?php echo $row->department_id; ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-info ">
                  <?php echo ucwords($row->name); ?>
                </a>
              <?php } ?>
            </div>
          </div>
        </div>
        <div class="testingLTList">

        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 style="font-size:20px;color:#cd2122" class="card-title">Department</h5>
          </div>
          <div class="card-body">
            <div style="float:left;" class="mb-3">
              <?php foreach ($departments as $row) { ?>
                <a href="<?php echo base_url('stafff/leads/' . $row->department_id); ?>" data-toggle="tooltip" class="btn btn-sm btn-outline-info ">
                  <?php echo ucwords($row->name); ?>
                </a>
              <?php } ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
<script>
  function getLeadTypeCount(c_department_id) {
    //alert(c_department_id);
    $.ajax({
      url: "<?= base_url('StaffStudentLeads/getLeadTypeCount2'); ?>",
      type: "post",
      data: {
        c_department_id: c_department_id,
      },
      success: function(response) {
        $('.testingLTList').html(response);

        //alert(response);
      }
    });
  }
</script>