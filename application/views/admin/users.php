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
        <div class="card">
          <div class="card-header" style="background-color:#fff">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">All Students</h5>
            <!-- <div style="display:inline-block;float:left;" class="mb-3">
              <a href="<?php echo base_url("Admin/StudentLeads/new") ?>" data-toggle="tooltip" class="btn <?php echo $this->uri->segment(3) == 'new' ? 'btn-success' : 'btn-outline-warning'; ?>"> New (<?php echo $newcount; ?>)</a>
              <a href="<?php echo base_url("Admin/StudentLeads/ongoing") ?>" data-toggle="tooltip" class="btn <?php echo $this->uri->segment(3) == 'ongoing' ? 'btn-success' : 'btn-outline-warning'; ?>"> Ongoing (<?php echo $ongoingcount; ?>)</a>
              <a href="<?php echo base_url("Admin/StudentLeads/finished") ?>" data-toggle="tooltip" class="btn <?php echo $this->uri->segment(3) == 'finished' ? 'btn-success' : 'btn-outline-warning'; ?>"> Finished (<?php echo $finishedcount; ?>)</a>
            </div> -->

          </div>
          <div class="card-body">
            <table id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Mobile</th>
                  <th>Nationality</th>
                  <th>Date</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                foreach ($users as $row) {
                ?>
                  <tr>
                    <td>
                      <?php echo $i;
                      $i++; ?>
                    </td>
                    <td><?php echo ucwords($row->name); ?></td>
                    <td><?php echo ucwords($row->email); ?></td>
                    <td>+<?php echo ucwords($row->c_code); ?> <?php echo ucwords($row->mobile); ?></td>
                    <td>
                      <?php
                      $cntry = explode('|', $row->nationality);
                      $iso = $cntry[0];
                      $cntryname = $cntry[1];
                      $iso3 = $cntry[2];
                      ?>
                      <img src="<?php echo base_url('assets/country/fm/' . strtolower($iso) . '.png'); ?>" height="20" width="35" alt="<?php echo $cntryname; ?>" data-toggle="tooltip" title="<?php echo $cntryname; ?>">
                    </td>
                    <td>
                      <?php echo date("D", strtotime($row->created_at)); ?><br>
                      <?php echo date("d M Y", strtotime($row->created_at)); ?><br>
                      <?php echo date("h:i A", strtotime($row->created_at)); ?>
                    </td>
                    <td>
                      <a href="#" data-toggle="tooltip" class="btn btn-outline-info btn-sm" title="View Full Details"><i class="align-middle" data-feather="eye"></i></a>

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