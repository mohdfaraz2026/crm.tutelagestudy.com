<?php
$uri3 = $this->uri->segment(3);
if ($uri3 == 'cost') {
  $dtype = 'Amount';
} else {
  $dtype = 'Rank';
}
?>
<style>
  <?php if ($uri3 == 'cost') { ?>.remarkfield {
    display: block;
  }

  <?php } else { ?>.remarkfield {
    display: none;
  }

  <?php } ?>
</style>
<style>
  .amb {
    margin-top: 30px;
  }
</style>
<main class="content">
  <div class="container-fluid p-0">
    <?php if ($this->session->flashdata('smsg')) { ?>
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
            <h5 style="font-size:20px;color:#cd2122" class="card-title">
              Add <?php echo ucwords($uri3); ?>
              <div style="display:block;float:right;" class="mb-3">
                <button id="show" data-toggle="tooltip" class="btn btn-outline-danger btn-sm plus" title="Maximize"><i class="align-middle" data-feather="maximize"></i></button>
                <button style="display:none;" id="hide" data-toggle="tooltip" class="btn btn-outline-danger btn-sm minus" title="Minimize"><i class="align-middle" data-feather="minimize"></i></button>
              </div>
            </h5>
          </div>
          <div class="card-body mydiv" style="display:block;">
            <form action="<?php echo base_url('Admin/AddUniRank'); ?>" method="post" enctype="multipart/form-data">
              <input type="hidden" name="tbl" value="<?php echo 'tbl_' . $uri3; ?>">
              <input type="hidden" name="retpath" value="<?php echo $this->uri->uri_string(); ?>">
              <div class="row">
                <div class="form-group col-md-3">
                  <label class="form-label sr-onl" for="u_id">University</label>
                  <select class="form-control select2 mb-2 mr-sm-2" data-toggle="select2" id="u_id" name="u_id" required>
                    <option value="">Select University..</option>
                    <?php
                    $oc = 'name';
                    $ov = 'ASC';
                    $tbl = 'tbl_universities';
                    $groupby = 'name';
                    $univrsity = $this->mm->getDataByGroup3($oc, $ov, $tbl, $groupby);
                    foreach ($univrsity as $row) {
                    ?>
                      <option value="<?php echo $row->id; ?>" <?php echo $row->name == $rec->u_id ? 'Selected' : ''; ?>><?php echo $row->name; ?></option>
                    <?php } ?>
                  </select>
                </div>
              </div>
              <div class="field_wrapper">
                <div class="row">
                  <div class="form-group col-md-3 col-sm-12">
                    <label class="form-label sr-onl">Enter Name</label>
                    <input type="text" class="form-control" name="name[]" required="">
                  </div>
                  <div class="form-group col-md-3 col-sm-12">
                    <label class="form-label sr-onl" for="ftype">Enter <?php echo $dtype; ?></label>
                    <input type="number" class="form-control" name="rank[]" min="0" required>
                  </div>
                  <div class="form-group col-md-3 col-sm-12 remarkfield">
                    <label class="form-label sr-onl">Enter Remark</label>
                    <input type="text" class="form-control" name="remark[]">
                  </div>
                  <div class="form-group col-md-3 col-sm-12 amb">
                    <label class="form-label sr-onl" for="ftype">&nbsp;</label>
                    <a data-toggle="tooltip" href="javascript:void()" class="btn btn-outline-success btn-sm add_button" title="add row">Add More</a>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="form-group col-md-4">
                  <button type="submit" class="btn btn-primary mb-2">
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
    </div>
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> <?php echo ucwords($uri3); ?> List</h5>
          </div>
          <div class="card-body">
            <table style="font-size:small" id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Date</th>
                  <th><?php echo $uri3; ?> Detail</th>
                  <?php if ($uri3 == 'cost') { ?>
                    <th>Total</th>
                  <?php } ?>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                $tbl = 'tbl_' . $uri3;
                $whrr = array('id !=' => 0);
                $alluni = $this->mm->getDataByOWG('u_id', 'ASC', $whrr, 'u_id', $tbl);
                foreach ($alluni as $row) {
                  $u_id = $row->u_id;
                  $uni = $this->mm->getAllData3('id', $u_id, 'tbl_universities');
                  $alldata = $this->mm->getAllData7(array('u_id' => $u_id), $tbl);
                ?>
                  <tr id="row<?php echo $row->u_id; ?>">
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td><?php echo $uni->name; ?></td>
                    <td>
                      <table class="table table-striped table-sm">
                        <thead>
                          <tr>
                            <th>Name</th>
                            <th class="text-center">
                              <?php if ($uri3 == 'cost') {
                                echo "Amount";
                              } else {
                                echo "Rank";
                              } ?>
                            </th>
                            <?php if ($uri3 == 'cost') { ?>
                              <th>Remark</th>
                            <?php } ?>
                            <th></th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $ttl = 0;
                          foreach ($alldata as $e) {
                            $ttl = $ttl + $e->rank;
                          ?>
                            <tr id="ur<?php echo $e->id; ?>">
                              <td><?php echo $e->name; ?></td>
                              <td class="text-center"><?php echo $e->rank; ?></td>
                              <?php if ($uri3 == 'cost') { ?>
                                <th><?php echo $e->remark; ?></th>
                              <?php } ?>
                              <td>
                                <a onclick="deleteAjax('<?php echo $e->id; ?>')" href="javascript:void()" data-toggle="tooltip" class="btn  btn-sm" title="Delete"><i class="align-middle" data-feather="x"></i></a>
                              </td>
                            </tr>
                          <?php } ?>
                        </tbody>
                      </table>
                    </td>
                    <?php if ($uri3 == 'cost') { ?>
                      <td class="text-center"><span style="font-size:18px;font-weight:bolder"><?php echo number_format($ttl); ?></span></td>
                    <?php } ?>
                    <td>
                      <a onclick="deleteRow('<?php echo $row->u_id; ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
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
  function deleteAjax(id) {
    //alert(id);
    var tbl = '<?php echo $tbl; ?>';
    //var deleteConfirm = confirm("Are you sure?");
    //if (deleteConfirm == true) {
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Admin/DeleteAjax",
        method: "POST",
        data: {
          id: id,
          tbl: tbl
        },
        success: function(data) {
          $('#ur' + id).remove();
        }
      });
    }
    //}
  }

  function deleteRow(u_id) {
    //alert(id);
    var tbl = '<?php echo $tbl; ?>';
    var deleteConfirm = confirm("Are you sure?");
    if (deleteConfirm == true) {
      if (u_id != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Admin/deleteRow",
          method: "POST",
          data: {
            u_id: u_id,
            tbl: tbl
          },
          success: function(data) {
            $('#row' + u_id).remove();
          }
        });
      }
    }
  }

  $(document).ready(function() {
    var maxField = 10; //Input fields increment limitation
    var addButton = $('.add_button'); //Add button selector
    var wrapper = $('.field_wrapper'); //Input field wrapper
    var fieldHTML = '<div class="row"><div class="form-group col-md-3 col-sm-12"><label class="form-label sr-only"></label><input type="text" class="form-control" name="name[]" required></div><div class="form-group col-md-3 col-sm-12"><label class="form-label sr-only" for="ftype"></label><input type="number" class="form-control" name="rank[]"  min = "0" required></div><div class="form-group col-md-3 col-sm-12 remarkfield"><label class="form-label sr-only"></label><input type="text" class="form-control" name="remark[]"></div><div class="form-group col-md-3 col-sm-12"><a data-toggle="tooltip" href="javascript:void()" class="btn btn-outline-danger btn-sm remove_button" title="Remove">Remove</a></div><div class="row">';
    // New input field html
    var x = 1; //Initial field counter is 1

    //Once add button is clicked
    $(addButton).click(function() {
      //Check maximum number of input fields
      if (x < maxField) {
        x++; //Increment field counter
        $(wrapper).append(fieldHTML); //Add field html
      }
    });

    //Once remove button is clicked
    $(wrapper).on('click', '.remove_button', function(e) {
      e.preventDefault();
      // $(this).parent().parent('div').remove(); //Remove field html
      $(this).closest(".row").remove();
      x--; //Decrement field counter
    });
  });
</script>