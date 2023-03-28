<div class="card">
  <div class="card-header">
    <h3 style="color:#cd2122" class="card-title">Document
      <div style="float:right">
        <button onclick="showForm();" data-toggle="tooltip" class="btn btn-outline-success btn-sm updbtn"
          title="Add Document"><i class="align-middle" data-feather="plus"></i></button>
        <button style="display:none;" onclick="showForm4();" data-toggle="tooltip"
          class="btn btn-outline-warning btn-sm updphotobtn" title="Cancel"><i class="align-middle"
            data-feather="x"></i></button>
      </div>
    </h3>
  </div>
  <div class="card-body">
    <div class="row tblDiv" style="display:block;">
      <div class="col-md-12 col-lg-12 col-xl-12">
        <table id="datatables-basic" class="table table-striped">
          <thead>
            <tr>
              <th>S.No.</th>
              <th>Doc Name</th>
              <th>File</th>
              <th>Date</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $i=1;
              $rows = $this->mm->getAllData7(['user_id'=>$emp->id],'user_documents');
              foreach($rows as $row){
            ?>
            <tr id="row<?php echo $row->id; ?>">
              <td><?php echo $i; $i++; ?></td>
              <td><?php echo $row->document_name; ?></td>
              <td>
                <a href="<?php echo base_url($row->file_path); ?>" target="_blank">view</a> | <a href="<?php echo base_url($row->file_path); ?>" download>download</a>
              </td>
              <td><?php echo date('d M Y, h:i A',strtotime($row->created_at)); ?></td>
              <td>
                <a onclick="DeleteAjax('<?php echo $row->id ?>','user_documents')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
                <!-- <a href="<?php echo base_url("counsellor-report") ?>/update/<?php echo $row->id; ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a> -->
              </td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
    <div class="row formDiv" style="display:none;">
      <div class="col-12 col-lg-12 col-xl-12 col-sm-12 order-2 order-lg-1 mb-0">
        <form action="<?php echo base_url($this->uri->segment(2)=='update'?'Admin/updateDocument/':'Admin/addDocument/'); ?>" method="post" enctype="multipart/form-data">
          <input type="hidden" name="retpath" value="<?php echo $this->uri->uri_string(); ?>">
          <input type="hidden" name="user_id" value="<?php echo $emp->id; ?>">
          <?php if($this->uri->segment(2)=='update'){ ?>
          <input type="hidden" name="id" value="<?php echo $this->uri->segment(3);?>">
          <?php } ?>
          <div class="row">
            <div class="form-group col-md-4 col-sm-12">
              <label class="form-label sr-only" for="document_name"></label>
              <input name="document_name" placeholder="Enter document name" class="form-control" type="text" id="document_name" value="<?php echo $this->uri->segment(2)=='update'? $rec->document_name :'';?>" required>
            </div>
            <div class="form-group col-md-4 col-sm-12">
              <label class="form-label sr-only" for="files">Upload Document</label>
              <input type="file" onChange="validate(this.value)" class="form-control mb-2 mr-sm-2 files" id="files" name="upload_Files[]" multiple>
              <span id="imageFileError" style="color:#000;font-weight:700"></span><span id="imageFileError2" style="color:#000;font-weight:700"></span>
            </div>
            <div class="form-group col-md-12 col-sm-12">
              <button type="submit" class="btn btn-primary mb-2">
                <?php echo $this->uri->segment(2)=='update'? 'Update' :'Save'; ?>
              </button>                   
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>