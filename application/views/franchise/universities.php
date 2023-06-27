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
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Universities List</h5>
          </div>
          <div class="card-body">
            <table id="datatables-basic" class="table table-striped" style="width:100%">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Name</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                foreach ($alluni as $row) {
                  $whr = array('id' => $row->unid);
                  $unidet = $this->mm->getAllData3('id', $row->unid, 'tbl_universities');
                  $tbl2d = 'brochures';
                  $where = array('uid' => $row->unid);
                  $numoflead = $this->mm->getCount($where, $tbl2d);
                ?>
                  <tr>
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td><?php echo $unidet->name; ?> <?php if ($numoflead != 0) {
                                                        echo '<span class="badge badge-pill badge-warning">' . $numoflead . '</span>';
                                                      } ?></td>
                    <td>
                      <a href="<?php echo base_url("Franchise/Brochure/" . $unidet->id) ?>" data-toggle="tooltip" class="btn btn-outline-faraz btn-sm" title="View Brochure."><i class="align-middle" data-feather="plus"></i></a>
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
    ext = ext[ext.length - 1].toLowerCase();
    var arrayExtensions = ["jpg", "jpeg", "png"];

    if (arrayExtensions.lastIndexOf(ext) == -1) {
      //alert("Wrong extension type.");
      $("#logoExtError").html("<p style='color:#FF0000'>Wrong extension type. Only jpg , jpeg and png allowed.</p>");
      $(".files").val("");
    } else {
      $("#logoExtError").html("");
    }
  }

  function validateBanner(file) {
    var ext = file.split(".");
    ext = ext[ext.length - 1].toLowerCase();
    var arrayExtensions = ["jpg", "jpeg", "png"];

    if (arrayExtensions.lastIndexOf(ext) == -1) {
      //alert("Wrong extension type.");
      $("#bannerExtError").html("<p style='color:#FF0000'>Wrong extension type. Only jpg , jpeg and png allowed.</p>");
      $(".files").val("");
    } else {
      $("#bannerExtError").html("");
    }
  }
</script>
<script>
  $(document).ready(function() {
    $("#files").change(function() {
      $("#logoSizeError").html("");
      $(".files").css("border-color", "#F0F0F0");
      var file_size = $('#files')[0].files[0].size;
      if (file_size > 204800) {
        $("#logoSizeError").html("<p style='color:#FF0000'>File should not be more than of 200kb.</p>");
        $(".files").css("border-color", "#FF0000");
        $(".files").val("");
        return false;
      }
      return true;
    });
    $("#files2").change(function() {
      $("#bannerSizeError").html("");
      $(".files2").css("border-color", "#F0F0F0");
      var file_size = $('#files2')[0].files[0].size;
      if (file_size > 512000) {
        $("#bannerSizeError").html("<p style='color:#FF0000'>File should not be more than of 500kb.</p>");
        $(".files2").css("border-color", "#FF0000");
        $(".files2").val("");
        return false;
      }
      return true;
    });
  });
</script>