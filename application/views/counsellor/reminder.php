<?php
$tbl = 'tbl_reminder';
$today = date('Y-m-d');
$where = array(
  'followup' => $today,
  'status' => 0,
  'userid' => $this->session->userdata('userid')
);
$newcount = $this->mm->getCount($where, $tbl);

$where = array(
  'followup <' => $today,
  'status' => 0,
  'userid' => $this->session->userdata('userid')
);
$ongoingcount = $this->mm->getCount($where, $tbl);

$where = array(
  'status' => 1,
  'userid' => $this->session->userdata('userid')
);
$finishedcount = $this->mm->getCount($where, $tbl);

$where = array(
  'followup >' => $today,
  'status' => 0,
  'userid' => $this->session->userdata('userid')
);
$upcomingcount = $this->mm->getCount($where, $tbl);
?>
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
      <div class="col-12">
        <!-- <div class="card">
          <div class="card-header">
            <div style="float:left;" class="mb-3">
              
            </div>      
          </div>
          <div class="card-body">
          	
          </div>
        </div> -->
        <div class="card">
          <div class="card-header">
            <div style="float:left;" class="mb-3">

              <a href="<?php echo base_url("Counsellor/Reminder/today") ?>" data-toggle="tooltip" class="btn <?php echo $this->uri->segment(3) == 'today' ? 'btn-success' : 'btn-outline-warning'; ?>"> Today (<?php echo $newcount; ?>)</a>

              <a href="<?php echo base_url("Counsellor/Reminder/expired") ?>" data-toggle="tooltip" class="btn <?php echo $this->uri->segment(3) == 'expired' ? 'btn-success' : 'btn-outline-warning'; ?>"> Expired (<?php echo $ongoingcount; ?>)</a>

              <a href="<?php echo base_url("Counsellor/Reminder/cleared") ?>" data-toggle="tooltip" class="btn <?php echo $this->uri->segment(3) == 'cleared' ? 'btn-success' : 'btn-outline-warning'; ?>"> Cleared (<?php echo $finishedcount; ?>)</a>

              <a href="<?php echo base_url("Counsellor/Reminder/upcoming") ?>" data-toggle="tooltip" class="btn <?php echo $this->uri->segment(3) == 'upcoming' ? 'btn-success' : 'btn-outline-warning'; ?>"> Upcoming (<?php echo $upcomingcount; ?>)</a>

            </div>

          </div>
          <div class="card-body">
            <table id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Name</th>
                  <th>Followup Date</th>
                  <th>Comment</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                if ($this->uri->segment(3) == 'today') {
                  $where = array('followup' => $today, 'status' => 0, 'userid' => $this->session->userdata('userid'));
                }
                if ($this->uri->segment(3) == 'expired') {
                  $where = array('followup <' => $today, 'status' => 0, 'userid' => $this->session->userdata('userid'));
                }
                if ($this->uri->segment(3) == 'cleared') {
                  $where = array('status' => 1, 'userid' => $this->session->userdata('userid'));
                }
                if ($this->uri->segment(3) == 'upcoming') {
                  $where = array(
                    'followup >' => $today,
                    'status' => 0,
                    'userid' => $this->session->userdata('userid')
                  );
                }
                if ($this->uri->segment(3) == '') {
                  $where = array('followup' => $today, 'status' => 0, 'userid' => $this->session->userdata('userid'));
                }
                $tbl = 'tbl_reminder';
                $sl = $this->mm->getAllData7($where, $tbl);
                foreach ($sl as $row) {
                  $tblu = 'leads';
                  $std = $this->mm->getDataById($row->std_id, $tblu);
                ?>
                  <tr>
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td><?php echo ucwords($std->name); ?></td>
                    <td><?php echo $row->followup; ?></td>
                    <td><?php echo $row->comment; ?></td>
                    <td>
                      <a href="<?php echo base_url('Counsellor/Communication/' . $row->std_id); ?>" data-toggle="tooltip" class="btn btn-outline-warning btn-sm" title="Go to profile"><i class="align-middle" data-feather="user"></i></a>
                      <a onclick="return confirm('Are you sure?')" href="<?php echo base_url('Counsellor/DeleteReminder/' . $row->id . '/' . $this->uri->segment(2) . '/' . $this->uri->segment(3)); ?>" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash-2"></i></a>
                      <?php if ($this->uri->segment(3) != 'cleared') { ?>
                        <a onclick="return confirm('Are you sure?')" href="<?php echo base_url('Counsellor/ChangeStatus/' . $row->id . '/1/tbl_reminder/' . $this->uri->segment(2) . '/' . $this->uri->segment(3)); ?>" data-toggle="tooltip" class="btn btn-pinterest btn-sm" title="Clear"><i class="align-middle" data-feather="check-circle"></i> Clear</a>
                      <?php } ?>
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