<script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
<script type="text/javascript" src="<?php echo base_url('assets/'); ?>ckeditor/adapters/jquery.js"></script>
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
              echo $this->uri->segment(3) == 'update' ? 'Update' : 'Create New';
              ?> Signature</h5>
            <div style="float:right;" class="mb-3">

            </div>
          </div>
          <div class="row mydiv">
            <div class="col-md-6">
              <div class="card-body">

                <form action="<?php echo base_url('Admin') ?>/<?php echo $this->uri->segment(3) == 'update' ? 'updateEmailSignature' : 'addEmailSignature' ?>" method="post" enctype="multipart/form-data">
                  <?php if ($this->uri->segment(3) == 'update') { ?>
                    <input type="hidden" name="id" value="<?php echo $this->uri->segment(4); ?>">
                  <?php } ?>
                  <div class="row">

                    <div class="form-group col-md-12">
                      <label class="form-label sr-only" for="title"></label>
                      <input name="title" placeholder="Enter Title" class="form-control" type="text" id="title" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->title : ''; ?>">
                    </div>

                    <div class="form-group col-md-12 col-sm-12">
                      <label class="form-label sr-only" for="signature">Template </label>
                      <textarea rows="6" class="form-control mb-2 mr-sm-2" id="signature" name="signature" placeholder="Enter Signature"><?php echo $this->uri->segment(3) == 'update' ? $rec->signature : ''; ?></textarea>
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
            <div class="col-md-6">
              <div class="card-header" style="background-color:#fff">
                <h5>
                  <center><button type="button" onclick="CopyData()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Click to preview">Preview</button></center>
                </h5>
              </div>
              <div class="card-body">
                <div id="preview" class="preview">
                  <?php echo $this->uri->segment(3) == 'update' ? $rec->signature : ''; ?>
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
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Signature List</h5>

          </div>
          <div class="card-body">
            <table style="font-size:small" id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Title</th>
                  <th>Signature</th>
                  <th>Is Default</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                foreach ($emailsignature as $row) {
                ?>
                  <tr>
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td><?php echo $row->title; ?></td>
                    <td>
                      <button type="button" class="btn btn-outline-warning btn-sm" data-toggle="modal" title="Click to view" data-target="#courseOverview<?php echo $row->id; ?>">
                        view
                      </button>
                      <div class="modal fade" id="courseOverview<?php echo $row->id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title">Template</h5>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <div class="modal-body m-3">
                              <p class="mb-0"><?php echo $row->signature; ?></p>
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

                            </div>
                          </div>
                        </div>
                      </div>
                    </td>
                    <td>
                      <?php if ($row->is_default == 1) { ?>
                        <span class="badge badge-success">Default</span>
                      <?php } elseif ($row->is_default == 0) { ?>
                        <a href="<?php echo base_url("Admin/SetDefaultSign") ?>/<?php echo $row->id; ?>" data-toggle="tooltip" title="Click to set as default signature">
                          <span class="badge badge-danger">Make default</span>
                        </a>
                      <?php } ?>
                    </td>
                    <td>
                      <a onclick="return confirm('Are you sure?')" href="<?php echo base_url("Admin/DeleteEmailSignature/") ?>/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
                      <a href="<?php echo base_url("Admin/EmailSignature") ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
<script type="text/javascript">
  CKEDITOR.replace('signature');
</script>
<script>
  function CopyData() {
    var signature = CKEDITOR.instances['signature'].getData();
    $(".preview").html(signature);
  }
</script>
<script>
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
</script>
<script>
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