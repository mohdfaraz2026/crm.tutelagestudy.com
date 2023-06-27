<main class="content">
  <div class="container-fluid p-0">
    <?php if ($this->session->flashdata('smsg')) { ?>
      <div class="alert alert-success alert-outline-coloured alert-dismissible" role="alert">
        <div class="alert-icon"><i class="far fa-fw fa-bell"></i></div>
        <div class="alert-message">
          <strong><?php echo $this->session->flashdata('smsg'); ?></strong>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    <?php } ?>
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header">
            <h5 style="font-size:20px;color:#cd2122" class="card-title"><?php
                                                                        echo $this->uri->segment(2) == 'update' ? 'Update' : 'Add New';
                                                                        ?> Employee</h5>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="card-body">
                <form action="<?php echo base_url($this->uri->segment(2) == 'update' ? 'Admin/updateAppTrackStudent/' : 'Admin/addAppTrackStudent/'); ?>" method="post" enctype="multipart/form-data">
                  <?php if ($this->uri->segment(2) == 'update') { ?>
                    <input type="hidden" name="id" value="<?php echo $this->uri->segment(3); ?>">
                  <?php } ?>
                  <div class="row">
                    <div class="form-group col-md-4 col-sm-12">
                      <label class="form-label sr-only" for="name"></label>
                      <input name="name" placeholder="Enter name" class="form-control" type="text" id="name" value="<?php echo $this->uri->segment(2) == 'update' ? $rec->name : ''; ?>">
                    </div>
                    <div class="form-group col-md-4 col-sm-12">
                      <label class="form-label sr-only" for="email"></label>
                      <input name="email" placeholder="Enter email" class="form-control" type="email" id="email" value="<?php echo $this->uri->segment(2) == 'update' ? $rec->email : ''; ?>">
                    </div>
                    <div class="form-group col-md-4 col-sm-12">
                      <label class="form-label sr-only" for="mobile"></label>
                      <input name="mobile" placeholder="Enter mobile" class="form-control" type="text" id="mobile" value="<?php echo $this->uri->segment(2) == 'update' ? $rec->mobile : ''; ?>">
                    </div>
                    <div class="form-group col-md-4 col-sm-12">
                      <label class="form-label sr-only" for="course"></label>
                      <input name="course" placeholder="Enter course" class="form-control" type="text" id="course" value="<?php echo $this->uri->segment(2) == 'update' ? $rec->course : ''; ?>">
                    </div>
                    <div class="form-group col-md-4 col-sm-12">
                      <label class="form-label sr-only" for="country">&nbsp;</label>
                      <select class="form-control select2" id="country" name="country">
                        <option value="">Select Country..</option>
                        <?php
                        $oc = 'name';
                        $ov = 'ASC';
                        $tbl = 'countries';
                        $groupby = 'name';
                        $country = $this->mm->getDataByGroup3($oc, $ov, $tbl, $groupby);
                        foreach ($country as $row) {
                        ?>
                          <option value="<?php echo $row->name; ?>" <?php echo $row->name == $rec->country ? 'Selected' : ''; ?>><?php echo $row->name; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <?php if ($this->uri->segment(2) != 'update') { ?>
                      <div class="form-group col-md-4 col-sm-12">
                        <label class="form-label sr-only" for="files">Upload Document</label>
                        <input type="file" onChange="validate(this.value)" class="form-control mb-2 mr-sm-2 files" id="files" name="upload_Files[]" multiple <?php echo $this->uri->segment(3) == 'update' ? '' : 'required'; ?>>
                        <span id="imageFileError" style="color:#000;font-weight:700"></span><span id="imageFileError2" style="color:#000;font-weight:700"></span>
                      </div>
                    <?php } ?>
                    <div class="form-group col-md-12 col-sm-12">
                      <button type="submit" class="btn btn-primary mb-2">
                        <?php
                        echo $this->uri->segment(2) == 'update' ? 'Update' : 'Save';
                        ?>
                      </button>
                    </div>
                  </div>
                </form>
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
            <h5 style="font-size:20px;color:#cd2122" class="card-title"> Employees</h5>
          </div>
          <div class="card-body">
            <table style="font-size:small" id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Mobile</th>
                  <th>Course</th>
                  <th>Country</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                foreach ($employees as $row) {
                ?>
                  <tr id="row<?php echo $row->id; ?>">
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td><?php echo $row->name; ?></td>
                    <td><?php echo $row->email; ?></td>
                    <td><?php echo $row->mobile; ?></td>
                    <td><?php echo $row->course; ?></td>
                    <td><?php echo $row->country; ?></td>
                    <td>
                      <a href="<?php echo base_url('application-track-profile/' . $row->loginid) ?>" data-toggle="tooltip" class="btn btn-outline-warning btn-sm" title="Go to Profile"><i class="align-middle" data-feather="user"></i></a>
                      <a onclick="DeleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
                      <a href="<?php echo base_url("application-track") ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
  function DeleteAjax(id) {
    //alert(id);
    var tbl = 'tbl_apptrackstudent';
    //var deleteConfirm = confirm("Are you sure?");
    //if (deleteConfirm == true) {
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
    //}
  }

  function myfunction(id, val) {
    //alert(id+,+val);
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Admin/setuB",
        method: "POST",
        data: {
          id: id,
          val: val
        },
        success: function(data) {
          location.reload(true);
        }
      });
    }
  }

  function validate(file) {
    var ext = file.split(".");
    ext = ext[ext.length - 1].toLowerCase();
    var arrayExtensions = ["jpg", "jpeg", "png", "pdf", "gif", "doc", "docx", "mp4", "xlsm", "xlsb", "xltx", "xltm", "csv"];

    if (arrayExtensions.lastIndexOf(ext) == -1) {
      //alert("Wrong extension type.");
      $("#imageFileError2").html("<p style='color:#FF0000'>Wrong extension type. Only jpg , jpeg and png allowed.</p>");
      $(".files").val("");
    } else {
      $("#imageFileError2").html("");
    }
  }
</script>