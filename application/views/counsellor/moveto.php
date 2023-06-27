<?php
// $emails = array();
// $leadtype = array();
$emails = '';
$leadtype = '';
$ids = '';
//$ids = array();
foreach ($alllead as $row1) {
  $emails .= $row1->email . ',';
  $leadtype .= $row1->lead_type . ',';
  $ids .= $row1->id . ',';
}
//print_r($ids);
// print_r($emails);
// echo "<br>";
// print_r($leadtype);
?>
<style>
  div.card {
    background-color: #fff;
    border: 1px solid orange;
  }

  div.signBox {
    border: 1px solid #cc3300 !important;
  }

  div.ex3 {
    height: 555px;
    overflow: auto;
  }
</style>
<main class="content" onload="showButton()">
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
    <?php
    if ($this->session->flashdata('emsg')) {
    ?>
      <div class="alert alert-danger alert-outline-coloured alert-dismissible" role="alert">
        <div class="alert-icon">
          <i class="far fa-fw fa-bell"></i>
        </div>
        <div class="alert-message">
          <strong>
            <?php echo $this->session->flashdata('emsg'); ?>
          </strong>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    <?php } ?>

    <div class="row">
      <div class="col-md-4 col-sm-12">
        <div class="card ex3">
          <div class="card-header">
            Move following.
          </div>
          <?php
          foreach ($alllead as $row) {
          ?>
            <div class="list-group" style="font-weight:bold;color:#fff!important">
              <a href="javascript:void()" class="list-group-item" style="background-color:<?php echo $this->uri->segment(3) == $row->id ? '#ffff66' : ''; ?>;">
                <div class="row no-gutters align-items-center">
                  <div class="col-12">
                    <div class="text-dark"><?php echo ucwords($row->name); ?></div>
                  </div>
                </div>
              </a>
            </div>
          <?php } ?>
        </div>
      </div>
      <div class="col-lg-8 col-xl-8 col-sm-12 order-2 order-lg-1">
        <div class="card">
          <form action="<?php echo base_url('Counsellor/MoveLeads/' . $this->uri->segment(3)); ?>" method="post">
            <input id="ids" name="ids" type="hidden" class="form-control" value="<?php echo $ids; ?>">
            <div class="card-body h-100">
              <div class="form-group col-md-12 col-sm-12">
                <label class="form-label sr-only" for="lead_type">Select</label>
                <select class="form-control mb-2 mr-sm-2 select2" data-toggle="select2" id="lead_type" name="lead_type" required>
                  <option value="">Select Leadtype..</option>
                  <option value="new" <?php if ($this->uri->segment(3) == 'new') {
                                        echo 'disabled';
                                      } ?>>NEW</option>
                  <option value="ongoing" <?php if ($this->uri->segment(3) == 'ongoing') {
                                            echo 'disabled';
                                          } ?>>ONGOING</option>
                  <option value="finished" <?php if ($this->uri->segment(3) == 'finished') {
                                              echo 'disabled';
                                            } ?>>FINISHED</option>
                  <?php
                  $where = array('userid' => $this->session->userdata('userid'));
                  $mailTemplate = $this->mm->getAllData7($where, 'lead_types');
                  foreach ($mailTemplate as $row) {
                  ?>
                    <option value="<?php echo $row->slug; ?>"><?php echo $row->title; ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="form-group col-md-12 col-sm-12">
                <button type="submit" class="btn btn-primary mb-2" style="float:right;">
                  <i class="align-middle" data-feather="move"></i>&nbsp;Move
                </button>
              </div>
              <div class="form-group col-md-12 col-sm-12">
                <a href="<?php echo base_url('Counsellor/StudentLeads/' . $this->uri->segment(3)) ?>" class="btn btn-outline-faraz mb-2" style="float:left;">
                  <i class="align-middle" data-feather="x"></i>&nbsp;Cancel
                </a>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

  </div>
</main>