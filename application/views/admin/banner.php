    <main class="content">
      <div class="container-fluid p-0">
        <?php
          if($this->session->flashdata('smsg')){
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
        <?php if($this->uri->segment(3)=='add' || $this->uri->segment(3)=='update'){ ?>
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <div class="card-header" style="background-color:#fff">
                <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"><?php 
                    echo $this->uri->segment(3)=='update'? 'Update' :'Add';
                  ?> Banner </h5>
                <div style="display:inline-block;float:right;" class="mb-3">
                  <button style="display:none;" id="show" data-toggle="tooltip" class="btn btn-outline-danger plus" title="Maximize"><i class="align-middle" data-feather="plus"></i></button>
                  <button style="display:;" id="hide" data-toggle="tooltip" class="btn btn-outline-danger minus" title="Minimize"><i class="align-middle" data-feather="minus"></i></button>
                </div>
              </div>
              <div class="card-body mydiv">
                <?php 
                  if($this->uri->segment(3)=='update'){
                    echo form_open_multipart ('Admin/updateBanner/'); 
                ?>
                  <input type="hidden" name="id" value="<?php echo $this->uri->segment(4);?>">
                <?php 
                  }else{
                    echo form_open_multipart ('Admin/addBanner/');
                  }
                ?>
                <div class="row">
                  
                    <div class="form-group col-md-4" style="display:<?php if($this->uri->segment(3)=='add' || $this->uri->segment(6)=='add' ){echo 'block';}else{echo 'none';} ?>">
                      <label class="form-label" for="page">Page</label>
                      <input type="text" class="form-control mb-2 mr-sm-2" id="page" name="page" placeholder="Enter page name" value="<?php echo $this->uri->segment(3)=='update'? $rec->page :'';?>" >
                    </div>
                    <div class="form-group col-md-4" style="display:<?php if($this->uri->segment(3)=='add' || $this->uri->segment(6)=='add' ){echo 'block';}else{echo 'none';} ?>">
                      <label class="form-label" for="uri">URI</label>
                      <input type="text" class="form-control mb-2 mr-sm-2" id="uri" name="uri" placeholder="Enter uri name" value="<?php echo $this->uri->segment(3)=='update'? $rec->uri :'';?>">
                    </div>
            
                  
                  <div class="form-group col-md-4">
                      <label class="form-label" for="files2">Upload Banner Image</label>
                      <input type="file" onChange="validateBanner(this.value)" class="form-control mb-2 mr-sm-2 files2" id="files2" name="files2" value="" multiple <?php echo $this->uri->segment(3)=='update'? '' :'required';?>>
                      <span id="bannerSizeError" style="color:#000;font-weight:700"></span><span id="bannerExtError" style="color:#000;font-weight:700"></span>
                    </div>
                  <div class="form-group col-md-4">
                    <button type="submit" class="btn btn-primary mb-2">
                      <?php
                        echo $this->uri->segment(3)=='update'? 'Update' :'Add';
                      ?>
                    </button> 
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php } ?>
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Banner</h5>
              </div>
              <div class="card-body">
                <table id="datatables-basic" class="table table-striped" style="width:100%">
                  <thead>
                    <tr>
                      <th>S.No.</th>
                      <th>Page</th>
                      <th>URI</th>
                      <th>Banner</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                      $i=1;
                      foreach($banner as $row){
                    ?>
                    <tr>
                      <td><?php echo $i; $i++; ?></td>
                      <td><?php echo $row->page; ?></td>
                      <td><?php echo $row->uri; ?></td>
                      <td><img src="<?php echo base_url('assets/uploadFiles/study') ?>/<?php echo $row->bannerpath; ?>" height="100" width="100"></td>
                      <td>
                        <?php if($this->uri->segment(3)=='add'){ ?>
                        <a onclick="return confirm('Are you sure?')" href="<?php echo base_url("Admin/DeleteBanner") ?>/<?php echo $row->id; ?>/<?php echo $row->bannerpath; ?>" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
                      <?php } ?>
                        <a href="<?php echo base_url("Admin/Banner/") ?>update/<?php echo $row->id; ?>/<?php echo $row->bannerpath; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
                        <?php
                          $col = 'uri';
                          $val = 'common';
                          $tbl = 'tbl_cbanner';
                          $cbanner = $this->mm->getAllData3($col,$val,$tbl);
                        ?>
                        <a href="<?php echo base_url("Admin/ApplyCBanner/") ?>/<?php echo $row->id; ?>/<?php echo $cbanner->bannerpath; ?>" data-toggle="tooltip" class="btn btn-outline-success btn-sm" title="apply common banner"><i class="align-middle" data-feather="upload"></i></a>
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
      function validateLogo(file) {
        var ext = file.split(".");
        ext = ext[ext.length-1].toLowerCase();      
        var arrayExtensions = ["jpg" , "jpeg" , "png"];

        if (arrayExtensions.lastIndexOf(ext) == -1) {
            //alert("Wrong extension type.");
            $("#logoExtError").html("<p style='color:#FF0000'>Wrong extension type. Only jpg , jpeg and png allowed.</p>");
            $(".files").val("");
        }else{
          $("#logoExtError").html("");
        }
      }
      function validateBanner(file) {
        var ext = file.split(".");
        ext = ext[ext.length-1].toLowerCase();      
        var arrayExtensions = ["jpg" , "jpeg" , "png"];

        if (arrayExtensions.lastIndexOf(ext) == -1) {
            //alert("Wrong extension type.");
            $("#bannerExtError").html("<p style='color:#FF0000'>Wrong extension type. Only jpg , jpeg and png allowed.</p>");
            $(".files").val("");
        }else{
          $("#bannerExtError").html("");
        }
      }
    </script>
    <script>
      $(document).ready(function(){
        $("#files").change(function(){
          $("#logoSizeError").html("");
          $(".files").css("border-color","#F0F0F0");
          var file_size = $('#files')[0].files[0].size;
          if(file_size>204800) {
            $("#logoSizeError").html("<p style='color:#FF0000'>File should not be more than of 200kb.</p>");
            $(".files").css("border-color","#FF0000");
            $(".files").val("");
            return false;
          }
          return true;
        });
        $("#files2").change(function(){
          $("#bannerSizeError").html("");
          $(".files2").css("border-color","#F0F0F0");
          var file_size = $('#files2')[0].files[0].size;
          if(file_size>512000) {
            $("#bannerSizeError").html("<p style='color:#FF0000'>File should not be more than of 500kb.</p>");
            $(".files2").css("border-color","#FF0000");
            $(".files2").val("");
            return false;
          }
          return true;
        });
      });
    </script>