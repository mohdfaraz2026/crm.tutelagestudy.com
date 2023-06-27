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
            <div style="display:inline-block;float:left;" class="mb-3">
              
            </div>      
          </div>
          <div class="card-body">
          	
          </div>
        </div> -->
        <div class="card">
          <div class="card-header">
            <h4>Comments</h4>
          </div>
          <div class="card-body">
            <table id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Name</th>
                  <th>Followup Date</th>
                  <th>Comment</th>
                  <th>Created On</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                $where = array('userid' => $this->session->userdata('userid'));
                $tbl = 'lead_followups';
                $sl = $this->mm->getAllData7($where, $tbl);
                foreach ($sl as $row) {
                  $tblu = 'tbl_users';
                  $std = $this->mm->getDataById($row->std_id, $tblu);
                ?>
                  <tr>
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td>
                      <?php echo $std->name; ?><br>
                      <?php echo $std->email; ?><br>
                      <?php echo $std->mobile; ?><br>
                      <span class="text-danger"><?php echo $std->lead_type; ?></span> | <span class="text-info"><?php echo $std->source; ?></span>
                    </td>
                    <td><?php echo $row->followup; ?></td>
                    <td><?php echo $row->comment; ?></td>
                    <td><?php echo date('d M, Y - h:i A', strtotime($row->created_on)); ?></td>
                    <td>
                      <a href="<?php echo base_url('Counsellor/user/' . $row->std_id); ?>" data-toggle="tooltip" class="btn btn-outline-warning btn-sm" title="Go to profile"><i class="align-middle" data-feather="user"></i></a>
                      <!-- <a onclick="return confirm('Are you sure?')" href="<?php echo base_url('Counsellor/DeleteComment/' . $row->id . '/' . $this->uri->segment(2)); ?>" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash-2"></i></a> -->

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