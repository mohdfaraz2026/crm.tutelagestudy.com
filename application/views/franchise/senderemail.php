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
      <div class="col-md-12">
        <div class="card">
          <div class="card-header" style="background-color:#fff">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">
              <?php
              echo $this->uri->segment(3) == 'update' ? 'Update' : 'New';
              ?> Email</h5>

          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="card-body">
                <?php
                if ($this->uri->segment(3) == 'update') {
                  echo form_open_multipart('Franchise/updateSenderEmail/');
                ?>
                  <input type="hidden" name="id" value="<?php echo $this->uri->segment(4); ?>">
                <?php
                } else {
                  echo form_open_multipart('Franchise/addSenderEmail/');
                }
                ?>
                <div class="row">
                  <div class="form-group col-md-3 col-sm-12">
                    <label class="form-label sr-onl" for="sender_name">Name</label>
                    <input name="sender_name" placeholder="Enter Name" class="form-control" type="text" id="sender_name" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->sender_name : ''; ?>">
                  </div>
                  <div class="form-group col-md-3 col-sm-12">
                    <label class="form-label sr-onl" for="email">Email</label>
                    <input name="email" placeholder="Enter Email" class="form-control" type="text" id="email" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->email : ''; ?>">
                  </div>
                  <div class="form-group col-md-3 col-sm-12">
                    <label class="form-label sr-onl" for="smtp_host">SMTP Host</label>
                    <input name="smtp_host" placeholder="Enter smtp host" class="form-control" type="text" id="smtp_host" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->smtp_host : ''; ?>">
                  </div>
                  <div class="form-group col-md-3 col-sm-12">
                    <label class="form-label sr-onl" for="smtp_pass">SMTP Password</label>
                    <input name="smtp_pass" placeholder="Enter smtp password" class="form-control" type="text" id="smtp_pass" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->smtp_pass : ''; ?>">
                  </div>
                  <div class="form-group col-md-3 col-sm-12">
                    <label class="form-label sr-onl" for="protocol">Protocol</label>
                    <select class="form-control select2" name="protocol" id="protocol">
                      <option <?php if ($this->uri->segment(3) == 'update') {
                                echo $rec->protocol == 'sendmail' ? 'Selected' : '';
                              } ?>>sendmail</option>
                      <option <?php if ($this->uri->segment(3) == 'update') {
                                echo $rec->protocol == 'smtp' ? 'Selected' : '';
                              } ?>>smtp</option>
                    </select>
                  </div>
                  <div class="form-group col-md-4">
                    <button type="submit" class="btn btn-primary mb-2">
                      <?php
                      echo $this->uri->segment(3) == 'update' ? 'Update' : 'Save';
                      ?>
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
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Email List</h5>

          </div>
          <div class="card-body">
            <table style="font-size:small" id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>SMTP</th>
                  <th>Is Default</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                foreach ($senderemail as $row) {
                ?>
                  <tr id="row<?php echo $row->id; ?>">
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td><?php echo $row->email; ?></td>
                    <td><?php echo $row->sender_name; ?></td>
                    <td>
                      <b>Protocol : </b><?php echo $row->protocol; ?><br>
                      <b>SMTP Host : </b><?php echo $row->smtp_host; ?><br>
                      <b>SMTP Pass : </b><?php echo $row->smtp_pass; ?>
                    </td>
                    <td>
                      <?php if ($row->defaultaddrs == 1) { ?>
                        <span class="badge badge-success">Default</span>
                      <?php } elseif ($row->defaultaddrs == 0) { ?>
                        <a onclick="setDefaultAddrs('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="tooltip" title="Click to set as default signature">
                          <span class="badge badge-danger">Make default</span>
                        </a>
                      <?php } ?>
                    </td>
                    <td>
                      <?php if ($row->status == 0) {
                        echo "<span class='badge badge-danger'>Inactive</span>";
                      }
                      if ($row->status == 1) {
                        echo "<span class='badge badge-success'>Active</span>";
                      } ?>
                    </td>
                    <td>
                      <a onclick="return confirm('Are you sure?')" href="<?php echo base_url("Franchise/DeleteSenderEmail/") ?>/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
                      <a href="<?php echo base_url("Franchise/SenderEmail") ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
  function setDefaultAddrs(id) {
    var tbl = 'tbl_senderemail';
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Franchise/setDefaultAddrs",
        method: "POST",
        data: {
          id: id,
          tbl: tbl
        },
        success: function(data) {
          location.reload(true);
        }
      });
    }
  }

  function deleteAjax(id) {
    var tbl = 'tbl_senderemail';
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/deleteAjax",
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

  CKEDITOR.replace('signature');

  function CopyData() {
    var signature = CKEDITOR.instances['signature'].getData();
    $(".preview").html(signature);
  }

  function validate(file) {
    var ext = file.split(".");
    ext = ext[ext.length - 1].toLowerCase();
    var arrayExtensions = ["jpg", "jpeg", "png"];

    if (arrayExtensions.lastIndexOf(ext) == -1) {
      //alert("Wrong extension type.");
      $("#imageFileError2").html("<p style='color:#FF0000'>Wrong extension type. Only jpg , jpeg and png allowed.</p>");
      $(".files").val("");
    } else {
      $("#imageFileError2").html("");
    }
  }

  $(document).ready(function() {
    $("#files").change(function() {
      $("#imageFileError").html("");
      $(".files").css("border-color", "#F0F0F0");
      var file_size = $('#files')[0].files[0].size;
      if (file_size > 204800) {
        $("#imageFileError").html("<p style='color:#FF0000'>File should be maximum of 200kb.</p>");
        $(".files").css("border-color", "#FF0000");
        $(".files").val("");
        return false;
      }
      return true;
    });
  });
</script>