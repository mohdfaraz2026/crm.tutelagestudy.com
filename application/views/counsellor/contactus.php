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
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">Enquiry List </h5>
          </div>
          <div class="card-body">
            <table id="datatables-basic" class="table table-striped" style="width:100%">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Mobile</th>
                  <!-- <th>Subject</th> -->
                  <th>Message</th>
                  <th>Date</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                foreach ($contactus as $row) {
                ?>
                  <tr>
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td><?php echo $row->name; ?></td>
                    <td><?php echo $row->email; ?></td>
                    <td><?php echo $row->mobile; ?></td>
                    <!--  <td><?php //echo $row->subject; 
                              ?></td> -->
                    <td><?php echo $row->message; ?></td>
                    <td>
                      <?php echo date("D", strtotime($row->created_at)); ?><br>
                      <?php echo date("d M Y", strtotime($row->created_at)); ?><br>
                      <?php echo date("h:i A", strtotime($row->created_at)); ?>
                    </td>
                    <td>
                      <a onclick="return confirm('Are you sure?')" href="<?php echo base_url('Admin/DeleteContactus/') ?><?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="fas fa-trash"></i></a>
                      <a href="<?php echo base_url('Admin/SendMail/') ?><?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-warning btn-sm" title="Delete"><i class="align-middle" data-feather="mail"></i></a>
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