<div class="content-body">
  <!-- row -->
  <div class="col-lg-12">
    <?php
      if($this->session->flashdata('smsg')){
    ?>
    <div class="alert alert-success solid alert-dismissible fade show">
      <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="mr-2"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
      <strong>Success!</strong> <?php echo $this->session->flashdata('smsg'); ?>
      <button type="button" class="close h-100" data-dismiss="alert" aria-label="Close"><span><i class="mdi mdi-close"></i></span></button>
    </div>
    <?php } ?>
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">AGENT DOCUMENTS</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover table-responsive-sm">
            <tbody>
              <tr>
                <th>1</th>
                <td>Agent Agreement (unsigned)</td>
                <?php if($agentd->agreement_path!=''){ ?>
                <td><?php echo date('M d , Y, h:i:s A',strtotime($agentd->agreement_date)); ?></td>
                <td><span><a href="<?php echo $agentd->agreement_path; ?>" class="btn btn-primary"> DOWNLOAD</a></span>
                </td>
                <?php }else{ ?>
                <td colspan="2">Not uploaded yet.</td>
                <?php } ?>
              </tr>
              <tr>
                <th>2</th>
                <td>Agent Certificate (unsigned)</td>
                <?php if($agentd->certificate_path!=''){ ?>
                <td><?php echo date('M d , Y, h:i:s A',strtotime($agentd->certificate_date)); ?></td>
                <td><span><a href="<?php echo $agentd->certificate_path; ?>" class="btn btn-primary"> DOWNLOAD</a></span>
                </td>
                <?php }else{ ?>
                <td colspan="2">Not uploaded yet.</td>
                <?php } ?>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <!-- /# card -->
  </div>
  <div class="col-xl-12 col-lg-12 col-md-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Upload Document</h4>
        <p>Please upload your signed Agent Agreement here!</p>
      </div>
      <div class="card-body">
        <div class="basic-form custom_file_input">
          <form action="<?php echo base_url('Agent/uploadDoc'); ?>" method="post" enctype="multipart/form-data">
            <div class="form-group row">
              <label class="col-sm-3 col-form-label">Title:</label>
              <div class="col-sm-9">
                <input type="text" name="title" class="form-control" placeholder="Document Title">
              </div>
            </div>
            <div class="input-group">
              <div class="custom-file">
                <input type="file" name="files" class="custom-file-input">
                <label class="custom-file-label">Choose file</label>
              </div>
            </div>
            <br>
            <div class="form-group row">
              <div class="col-sm-12">
                <button type="submit" class="btn btn-primary">UPLOAD</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>