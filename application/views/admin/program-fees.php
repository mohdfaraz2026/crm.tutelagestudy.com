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
              <?php echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add'; ?> Fees
              <div style="display:block;float:right;" class="mb-3">
                <button id="show" data-toggle="tooltip" class="btn btn-outline-danger btn-sm plus" title="Maximize"><i class="align-middle" data-feather="maximize"></i></button>
                <button style="display:none;" id="hide" data-toggle="tooltip" class="btn btn-outline-danger btn-sm minus" title="Minimize"><i class="align-middle" data-feather="minimize"></i></button>
              </div>
            </h5>
          </div>
          <div class="card-body mydiv">
            <form action="<?php echo base_url('Admin/'); ?><?php echo $this->uri->segment(3) == 'update' ? 'updateProgramfees' : 'AddProgramfees'; ?>" method="post" enctype="multipart/form-data">
              <input type="hidden" name="retpath" value="<?php echo $this->uri->segment(1) . '/' . $this->uri->segment(2); ?>">
              <?php if ($this->uri->segment(3) == 'update') { ?>
                <input type="hidden" name="id" value="<?php echo $this->uri->segment(4); ?>">
              <?php } ?>
              <div class="row">
                <div class="form-group col-md-3">
                  <label class="form-label sr-onl" for="u_id">University</label>
                  <select class="form-control select2 mb-2 mr-sm-2" data-toggle="select2" id="u_id" name="u_id" required>
                    <option value="">Select University..</option>
                    <?php
                    $oc = 'name';
                    $ov = 'ASC';
                    $tbl = 'tbl_universities';
                    $univrsity = $this->mm->getAllDataByWO($oc, $ov, ['id !=' => ''], $tbl);
                    foreach ($univrsity as $row) {
                    ?>
                      <option value="<?php echo $row->id; ?>" <?php echo $this->uri->segment(3) == 'update' && $row->id == $rec->u_id ? 'Selected' : ''; ?>><?php echo $row->name; ?></option>
                    <?php } ?>
                  </select>
                </div>
                <div class="form-group col-md-3">
                  <label class="form-label sr-onl" for="program">Program</label>
                  <input list="programs" type="text" class="form-control" name="program" value="<?php echo $rec->program; ?>" required="">
                  <datalist id="programs">
                    <?php
                    $program = $this->mm->getDataByOWG('program', 'ASC', ['id!=' => 0], 'program', 'tbl_program_fees');
                    foreach ($program as $prog) {
                    ?>
                      <option value="<?php echo $prog->program; ?>">
                      <?php } ?>
                  </datalist>
                </div>
              </div>
              <?php if ($this->uri->segment(3) == 'update') { ?>
                <div class="field_wrapper">
                  <div class="row">
                    <div class="form-group col-md-3 col-sm-12">
                      <label class="form-label sr-onl">Enter Fees Name</label>
                      <input list="rank_names" type="text" class="form-control" name="fees_name" value="<?php echo $rec->fees_name; ?>" required="">
                      <datalist id="rank_names">
                        <?php
                        $rankname = $this->mm->getDataByOWG('fees_name', 'ASC', ['id!=' => 0], 'fees_name', 'tbl_program_fees');
                        foreach ($rankname as $rn) {
                        ?>
                          <option value="<?php echo $rn->fees_name; ?>">
                          <?php } ?>
                      </datalist>
                    </div>
                    <div class="form-group col-md-3 col-sm-12">
                      <label class="form-label sr-onl">Enter Amount</label>
                      <input type="number" class="form-control" name="amount" value="<?php echo $rec->amount; ?>" min="0" required>
                    </div>
                  </div>
                </div>
              <?php } else { ?>
                <div class="field_wrapper">
                  <div class="row">
                    <div class="form-group col-md-3 col-sm-12">
                      <label class="form-label sr-onl">Enter Fees Name</label>
                      <input list="rank_names" type="text" class="form-control" name="fees_name[]" required="">
                      <datalist id="rank_names">
                        <?php
                        $rankname = $this->mm->getDataByOWG('fees_name', 'ASC', ['id!=' => 0], 'fees_name', 'tbl_program_fees');
                        foreach ($rankname as $rn) {
                        ?>
                          <option value="<?php echo $rn->fees_name; ?>">
                          <?php } ?>
                      </datalist>
                    </div>
                    <div class="form-group col-md-3 col-sm-12">
                      <label class="form-label sr-onl" for="ftype">Enter Amount</label>
                      <input type="number" class="form-control" name="amount[]" min="0" required>
                    </div>
                    <div class="form-group col-md-3 col-sm-12 amb">
                      <label class="form-label sr-onl" for="ftype">&nbsp;</label>
                      <a data-toggle="tooltip" href="javascript:void()" class="btn btn-outline-success btn-sm add_button" title="add row">Add More</a>
                    </div>
                  </div>
                </div>
              <?php } ?>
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
        <div class="card">
          <div class="card-header">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> <?php echo ucwords($uri3); ?> List</h5>
          </div>
          <div class="card-body">
            <table style="font-size:small" id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>University</th>
                  <th>Rank Detail</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                $tbl = 'tbl_program_fees';
                foreach ($alluni as $row) {
                  $u_id = $row->u_id;
                  $uni = $this->mm->getAllData3('id', $u_id, 'tbl_universities');
                  $alldata = $this->mm->getAllData7(['u_id' => $u_id, 'program' => $row->program], $tbl);
                ?>
                  <tr id="row<?php echo $row->u_id; ?><?php echo str_replace(' ', '_', $row->program); ?>">
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td>
                      <b>University : </b><?php echo $uni->name; ?><br>
                      <b>Program : </b><?php echo $row->program; ?>
                    </td>
                    <td>
                      <table class="table table-striped table-sm">
                        <thead>
                          <tr>
                            <th>Name</th>
                            <th class="text-center">Rank</th>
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
                              <td><?php echo $e->fees_name; ?></td>
                              <td class="text-center"><?php echo $e->amount; ?></td>
                              <td>
                                <a onclick="deleteAjax('<?php echo $e->id; ?>')" href="javascript:void()" data-toggle="tooltip" class="btn  btn-sm" title="Delete"><i class="align-middle" data-feather="x"></i></a>
                                <a href="<?php echo base_url('Admin/program_fees/update/' . $e->id); ?>" data-toggle="tooltip" class="btn  btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
                              </td>
                            </tr>
                          <?php } ?>
                        </tbody>
                      </table>
                    </td>
                    <td>
                      <a onclick="deleteRow('<?php echo $row->u_id; ?>','<?php echo $row->program; ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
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

  function deleteRow(u_id, program) {
    //alert(id);
    var tbl = 'tbl_program_fees';
    var deleteConfirm = confirm("Are you sure?");
    if (deleteConfirm == true) {
      if (u_id != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Admin/deleteFees",
          method: "POST",
          data: {
            u_id: u_id,
            program: program,
            tbl: tbl
          },
          success: function(data) {
            $('#row' + u_id + program.replace(/ /g, "")).remove();
          }
        });
      }
    }
  }

  $(document).ready(function() {
    var maxField = 10; //Input fields increment limitation
    var addButton = $('.add_button'); //Add button selector
    var wrapper = $('.field_wrapper'); //Input field wrapper
    var fieldHTML = '<div class="row"><div class="form-group col-md-3 col-sm-12"><label class="form-label sr-only"></label><input list="rank_names" type="text" class="form-control" name="fees_name[]" required>';
    fieldHTML += '<datalist id = "rank_names">';
    <?php
    $rankname = $this->mm->getDataByOWG('fees_name', 'ASC', ['id!=' => 0], 'fees_name', 'tbl_program_fees');
    foreach ($rankname as $rn) {
    ?>
      fieldHTML += '<option value = "<?php echo $rn->fees_name; ?>" >';
    <?php } ?>
    fieldHTML += '</datalist>';
    fieldHTML += '</div><div class="form-group col-md-3 col-sm-12"><label class="form-label sr-only" for="ftype"></label><input type="number" class="form-control" name="amount[]"  min = "0" required></div><div class="form-group col-md-3 col-sm-12"><a data-toggle="tooltip" href="javascript:void()" class="btn btn-outline-danger btn-sm remove_button" title="Remove">Remove</a></div><div class="row">';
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