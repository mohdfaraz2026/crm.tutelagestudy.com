<div class="card mb-3">
  <div class="card-header">
    <h3 class="card-title mb-1">Document
      <div style="float:right">
        <button onclick="showForm();" data-toggle="tooltip" class="btn btn-outline-success btn-sm updbtn" title="Upload Document"><i class="align-middle" data-feather="upload"></i> Upload Dcument</button>
        <button style="display: none;" onclick="showTbl();" data-toggle="tooltip"
          class="btn btn-outline-info btn-sm xBtn" title="Cancel"><i class="align-middle"
            data-feather="x"></i></button>
      </div>
    </h3>
  </div>
  <div class="card-body text-center">
    <div class="row formDiv" style="display:none;">
      <div class="col-12 col-lg-12 col-xl-12 col-sm-12 order-2 order-lg-1 mb-0">
        <form id="validation-form" action="<?php echo base_url('Common/uploadDocument/'); ?>"  method="post" enctype="multipart/form-data">
          <input type="hidden" name="id" value="<?php echo $student->id; ?>">
          <input type="hidden" name="retpath" value="<?php echo $this->uri->uri_string(); ?>">
          <div class="row">
            <div class="form-group col-md-6">
              <label class="form-label sr-only" for="doc_name">doc_name</label>
              <input type="text" class="form-control mb-2 mr-sm-2" id="doc_name" name="doc_name"
                placeholder="ENTER Document title">
            </div>
            <div class="form-group col-md-6">
              <label class="form-label sr-only" for="files">Upload Image</label>
              <input type="file" onChange="validate(this.value)" class="form-control mb-2 mr-sm-2 files"
                id="files" name="files" required>
              <span id="imageFileError" style="color:#000;font-weight:700"></span><span id="imageFileError2"
                style="color:#000;font-weight:700"></span>
            </div>
            <div class="form-group col-md-4">
              <button onclick="wait()" id="sbtBtnDu" name="uploadDoc" type="submit"
                class="btn btn-primary mb-2"><i class="align-middle" data-feather="upload"></i>
                Upload</button>
              <button style="display:none;" id="wtnBtnDu" type="button" class="btn btn-warning mb-2"
                disabled><i class="align-middle" data-feather="upload"></i> Uploading...</button>
            </div>
          </div>
        </form>
      </div>
    </div>
    <div class="row tblDiv">
      <div class="col-12 col-lg-12 col-xl-12 col-sm-12 order-2 order-lg-1 mb-0">
      <table class="table table-striped">
        <thead>
          <tr>
            <th>S.N.</th>
            <th>Doc Name</th>
            <th>URL</th>
            <th>File</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $i=1;
            $whered = ['std_id' => $student->id];
            $tbld = 'tbl_studentdocument';
            $stdDoc = $this->mm->getAllData7($whered, $tbld);
            foreach ($stdDoc as $row) {
          ?>
          <tr id="row<?php echo $row->id; ?>">
            <td><?php echo $i; $i++; ?></td>
            <td>
              <?php echo $row->doc_name; ?>
            </td>
            <td>
              <input type="text" id="url<?php echo $row->id; ?>"
                value="<?php echo $row->imgpath; ?>">&nbsp;&nbsp;
              <a onclick="copyFunc('<?php echo $row->id; ?>')" href="javascript:void()"
                data-toggle="tooltip" class="btn btn-outline-success btn-sm"
                title="Copy to clipboard">Copy</a>
            </td>
            <td>
              <a href="<?php echo $row->imgpath; ?>" target="_blank">view</a> | <a
                href="<?php echo $row->imgpath; ?>" download>download</a>
            </td>
            <td>
              <a onclick="deleteDocs('<?php echo $row->id; ?>','<?php echo $row->imgname; ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-success btn-sm plus" title="Upload Document"><i class="align-middle" data-feather="trash-2"></i></a>
            </td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
      </div>
    </div>
  </div>
</div>
<script>
  function wait() {
    $('#sbtBtnDu').hide();
    $('#wtnBtnDu').show();
  }

  function copyFunc(id) {
    var copyText = document.getElementById("url" + id);
    copyText.select();
    copyText.setSelectionRange(0, 99999);
    document.execCommand("copy");

    var tooltip = document.getElementById("myTooltip");
    tooltip.innerHTML = "Copied: " + copyText.value;
  }
  function deleteDocs(id,img) {
    //alert(`${id} , ${img}`);
    if (confirm("Are you sure?")) {
      if (id != '') {
        $.ajax({
          url: "<?php echo base_url('Common/DeleteDocument'); ?>",
          method: "POST",
          data: {
            id: id,
            img: img,
          },
          success: function(data) {
            //alert(data);
            $('#row' + id).remove();
          }
        });
      }
    }
  }
  function showForm() {
    $('.tblDiv').hide();
    $('.updbtn').hide();
    $('.formDiv').show();
    $('.formDiv2').hide();
    $('.xBtn').show();
    $('.updphotobtn').show();
  }
  function showTbl() {
    $('.tblDiv').show();
    $('.formDiv').hide();
    $('.formDiv2').hide();
    $('.xBtn').hide();
    $('.updbtn').show();
    $('.updphotobtn').show();
  }
</script>