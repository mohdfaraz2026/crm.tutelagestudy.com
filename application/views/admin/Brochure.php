		<style>
		  div.ex3 {
		    background-color: lightblue;
		    /*width: 110px;*/
		    height: 555px;
		    overflow: auto;
		  }
		</style>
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
		      <div class="col-md-3 col-sm-12">
		        <div class="card ex3">
		          <?php
              $tbl = 'tbl_universities';
              $uni = $this->mm->getAllData($tbl);
              foreach ($uni as $row) {
              ?>
		            <div class="list-group" style="font-weight:bold;color:#fff!important">
		              <a href="<?php echo base_url('Admin/Brochure/' . $row->id) ?>" class="list-group-item" style="background-color:<?php echo $this->uri->segment(3) == $row->id ? '#ffff66' : ''; ?>;">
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
		      <div class="col-md-9 col-sm-12">
		        <div class="row">
		          <div class="col-md-12">
		            <div class="card">
		              <div class="card-header" style="background-color:#fff">
		                <h5 style="display:inline-block;font-size:20px;color:#990100" class="card-title">
		                  <?php
                      $tbl = 'tbl_universities';
                      $uni = $this->mm->getDataById($this->uri->segment(3), $tbl);
                      echo $uni->name;
                      ?>
		                </h5>
		              </div>
		            </div>
		          </div>
		          <div class="col-md-12 col-sm-12">
		            <div class="card">
		              <div class="card-header" style="background-color:#fff">
		                <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"><?php
                                                                                                      echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add';
                                                                                                      ?> Brochure</h5>
		                <div style="display:inline-block;float:right;" class="mb-3">

		                  <button style="display:none;" id="show" data-toggle="tooltip" class="btn btn-outline-danger btn-sm plus" title="Maximize"><i class="align-middle" data-feather="maximize"></i></button>
		                  <button id="hide" data-toggle="tooltip" class="btn btn-outline-danger btn-sm minus" title="Minimize"><i class="align-middle" data-feather="minimize"></i></button>
		                </div>
		              </div>
		              <div class="card-body mydiv">

		                <form action="<?php echo base_url(); ?><?php echo $this->uri->segment(3) == 'update' ? 'Admin/updateBrochure' : 'Admin/addBrochure'; ?>" id="filterForm" method="post" enctype="multipart/form-data">
		                  <?php if ($this->uri->segment(3) == 'update') { ?>
		                    <input type="hidden" name="id" value="<?php echo $this->uri->segment(4); ?>">
		                  <?php } ?>
		                  <div class="row">
		                    <div class="form-group col-md-4 col-sm-12" style="display:none;">
		                      <label class="form-label sr-only" for="uid">
		                        university</label>
		                      <select name="uid" class="form-control mb-2 mr-sm-2 select2" id="uid" required="">
		                        <option value="">Select...</option>
		                        <?php
                            $tbl = 'tbl_universities';
                            $uni = $this->mm->getAllData($tbl);
                            foreach ($uni as $row) {
                            ?>
		                          <option value="<?php echo $row->id; ?>" <?php if ($row->id == $this->uri->segment(3)) {
                                                                        echo 'Selected';
                                                                      } ?><?php if ($this->uri->segment(3) == 'update') {
                                                                                                                                      if ($row->id == $rec->uid) {
                                                                                                                                        echo "selected";
                                                                                                                                      }
                                                                                                                                    } ?>><?php echo ucwords($row->name); ?></option>
		                        <?php } ?>
		                      </select>
		                    </div>

		                    <div class="form-group col-md-4 col-sm-12">
		                      <label class="form-label sr-only" for="title">Title</label>
		                      <input type="text" class="form-control mb-2 mr-sm-2" id="title" name="title" placeholder="Enter title" value="<?php echo $this->uri->segment(3) == 'update' ? $rec->title : ''; ?>" required>
		                    </div>

		                    <div class="form-group col-md-4 col-sm-12">
		                      <label class="form-label sr-only" for="files">Upload Image</label>
		                      <input type="file" onChange="validate(this.value)" class="form-control mb-2 mr-sm-2 files" id="files" name="upload_Files[]" multiple <?php echo $this->uri->segment(3) == 'update' ? '' : 'required'; ?>>
		                      <span id="imageFileError" style="color:#000;font-weight:700"></span><span id="imageFileError2" style="color:#000;font-weight:700"></span>
		                    </div>

		                    <div class="form-group col-md-4">

		                      <button type="submit" id="filterBtn" onclick="showLoad()" class="btn btn-primary mb-2">
		                        <?php
                            echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add';
                            ?>
		                      </button>

		                    </div>
		                  </div>
		                </form>
		              </div>
		            </div>
		          </div>
		          <div class="col-md-12 col-sm-12">
		            <div class="card">
		              <div class="card-header">
		                <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Brochure</h5>

		              </div>
		              <div class="card-body">
		                <table id="datatables-basic" class="table table-striped" style="width:100%">
		                  <thead>
		                    <tr>
		                      <th>S.No.</th>
		                      <!-- 	<th>university</th> -->
		                      <th>Title</th>
		                      <th>File type</th>
		                      <th>File</th>
		                      <th>Action</th>
		                    </tr>
		                  </thead>
		                  <tbody>
		                    <?php
                        $i = 1;
                        $tbl = 'brochures';
                        if ($this->uri->segment(3) != '' || $this->uri->segment(3) != 'update') {
                          $where = array('uid' => $this->uri->segment(3));
                          $Brochure = $this->mm->getAllData7($where, $tbl);
                        }
                        if ($this->uri->segment(3) == 'all' || $this->uri->segment(3) == 'update' || $this->uri->segment(3) == '') {
                          $Brochure = $this->mm->getAllData($tbl);
                        }
                        foreach ($Brochure as $row) {
                          $tbl = 'tbl_universities';
                          $uni = $this->mm->getDataById($row->uid, $tbl);
                        ?>
		                      <tr>
		                        <td><?php echo $i;
                                $i++; ?></td>
		                        <td><?php echo $row->title; ?></td>
		                        <td><?php echo $row->file_type; ?></td>
		                        <td>
		                          <a href="<?php echo $row->imgpath; ?>" target="_blank">view</a> | <a href="<?php echo $row->imgpath; ?>" download>download</a>
		                        </td>
		                        <td>
		                          <a onclick="return confirm('Are you sure?')" href="<?php echo base_url("Admin/DeleteBrochure/") ?><?php echo $row->id; ?>/<?php echo $row->imgname; ?>/<?php echo $this->uri->segment(3); ?>" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
		                          <a href="<?php echo base_url("Admin/Brochure") ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-faraz btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
		    </div>

		  </div>
		</main>
		<script>
		  function validate(file) {
		    var ext = file.split(".");
		    ext = ext[ext.length - 1].toLowerCase();
		    var arrayExtensions = ["jpg", "jpeg", "png", "pdf", "gif", "doc", "docx", "mp4", "xlsm", "xlsb", "xltx", "xltm", "csv", "xlsx"];
		    if (arrayExtensions.lastIndexOf(ext) == -1) {
		      //alert("Wrong extension type.");
		      $("#imageFileError2").html("<p style='color:#FF0000'>Wrong extension type. Only jpg , jpeg , png , pdf , gif , doc , docx , mp4, xlsm, xlsb, xltx, xltm, csv and xlsx allowed.</p>");
		      $(".files").val("");
		    } else {
		      $("#imageFileError2").html("");
		    }
		  }
		</script>
		<script>
		  // $(document).ready(function(){
		  //   $("#files").change(function(){
		  //     $("#imageFileError").html("");
		  //     $(".files").css("border-color","#F0F0F0");
		  //     var file_size = $('#files')[0].files[0].size;
		  //     if(file_size>2097152) {
		  //       $("#imageFileError").html("<p style='color:#FF0000'>File should be maximum of 2MB.</p>");
		  //       $(".files").css("border-color","#FF0000");
		  //       $(".files").val("");
		  //       return false;
		  //     }
		  //     return true;
		  //   });
		  // });
		</script>
		<script>
		  function showLoad() {
		    $('#filterBtn').html('Loading....');
		  }
		</script>
		<script type="text/javascript">
		  $(document).ready(function() {
		    $('#filterBtn').on('click', function() {
		      var myForm = $("#filterForm");
		      if (myForm) {
		        $(this).prop('disabled', true);
		        $(myForm).submit();
		      }
		    });
		  });
		</script>