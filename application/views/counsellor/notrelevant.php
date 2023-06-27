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
          <div class="card-header">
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
                  <!-- <th>Date</th> -->
                  <th>Name</th>
                  <!-- <th>Father</th>
									<th>Mother</th> -->
                  <th>Email</th>
                  <th>mobile</th>
                  <th>Course</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                $col = 'lead_type';
                $val = 'not_relevant';
                $tbl = 'leads';
                $oc = 'id';
                $ov = 'ASC';
                $sl = $this->mm->getAllData5($col, $val, $tbl, $oc, $ov);
                foreach ($sl as $row) {
                ?>
                  <tr>
                    <td>
                      <?php echo $i;
                      $i++; ?>
                      <?php if ($row->called == 1) { ?>
                        <span title="Called" data-toggle="tooltip"><i style="color:green;" class="align-middle" data-feather="phone-outgoing"></i></span>
                      <?php } ?>
                    </td>
                    <!-- <td>
									<?php echo date("D", strtotime($row->created_on)); ?><br>
									<?php echo date("d M Y", strtotime($row->created_on)); ?><br>
									<?php echo date("h:i A", strtotime($row->created_on)); ?>
								</td> -->
                    <td><?php echo ucwords($row->name); ?></td>
                    <!-- <td><?php echo $row->father; ?></td>
                <td><?php echo $row->mother; ?></td> -->
                    <td>
                      <?php echo $row->email; ?><br>
                      <?php echo $row->email2; ?><br>
                      <?php echo $row->email3; ?>
                    </td>
                    <td>
                      <?php echo $row->mobile; ?><br>
                      <?php echo $row->mobile2; ?><br>
                      <?php echo $row->mobile3; ?>
                    </td>
                    <td><?php echo $row->intrested_course; ?></td>
                    <td>
                      <div class="btn-group btn-group-sm">
                        <button type="button" class="btn btn-warning dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        </button>
                        <div class="dropdown-menu dropdown-menu-right">

                          <a style="display:<?php if ($this->uri->segment(3) == 'new') {
                                              echo 'none';
                                            } ?>" class="dropdown-item" href="<?php echo base_url('Admin/MoveTo/new/' . $row->id . '/new') ?>"><i class="align-middle" data-feather="plus-square"></i>&nbsp;Move to New</a>

                          <a style="display:<?php if ($this->uri->segment(3) == 'ongoing') {
                                              echo 'none';
                                            } ?>" class="dropdown-item" href="<?php echo base_url('Admin/MoveTo/ongoing/' . $row->id . '/ongoing') ?>"><i class="align-middle" data-feather="refresh-cw"></i>&nbsp;Move to Ongoing</a>

                          <a style="display:<?php if ($this->uri->segment(3) == 'finished') {
                                              echo 'none';
                                            } ?>" class="dropdown-item" href="<?php echo base_url('Admin/MoveTo/finished/' . $row->id . '/finished') ?>"><i class="align-middle" data-feather="check-square"></i>&nbsp;Move to Finished</a>

                          <div class="dropdown-divider"></div>
                          <a class="dropdown-item" href="#">Separated link</a>
                        </div>
                      </div>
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