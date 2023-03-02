<?php
$ivc_c = $this->mm->getCount(['std_id' => $this->uri->segment(3)], 'tbl_invoicelist');
$invc_sd = $this->mm->getAllData3('std_id', $this->uri->segment(3), 'tbl_invoicelist');
?>
<div class="row">
  <div class="col-lg-12 col-xl-12 col-sm-12">
    <div class="card">
      <div class="card-header">
        <h4>
          Invoice
          <div style="float:right">
            <button onclick="incfun();" data-toggle="tooltip" class="btn btn-outline-faraz btn-sm" title="Submit Fees" id="add-inv-btn">Create Inoice</button>
            <button onclick="incfun();" data-toggle="tooltip" class="btn btn-outline-faraz btn-sm hidden-btn" title="View Fees" id="view-inv-btn">View Inoice</button>
          </div>
        </h4>
      </div>
      <div class="card-body" id="invtbl">
        <?php if ($ivc_c > 0) { ?>
          <form action="<?php echo base_url('Common/updInvoice/') ?>" method="post">
            <input type="hidden" name="std_id" value="<?php echo $student->id; ?>">
            <input type="hidden" name="retpath" value="<?php echo $this->uri->uri_string(); ?>">
            <div class="row">
              <div class="form-group col-md-4 col-sm-12">
                <label class="form-label sr-onl" for="pay_to">Pay To</label>
                <input type="text" class="form-control" name="pay_to" id="pay_to" value="<?php echo $invc_sd->pay_to; ?>" placeholder="Pay To">
              </div>
              <div class="form-group col-md-4 col-sm-12">
                <label class="form-label sr-onl" for="discount">Discount</label>
                <input type="number" class="form-control" name="discount" id="discount" value="<?php echo $invc_sd->discount; ?>" placeholder="Discount">
              </div>
              <div class="form-group col-md-4 col-sm-12">
                <button style="margin-top:28px;" type="submit" class="btn btn-primary mb-2">Update</button>
              </div>
            </div>
          </form>
          <?php
          $allfd = $this->mm->getAllData7(['std_id' => $this->uri->segment(3)], 'tbl_invoicelist');
          foreach ($allfd as $fd) {
          ?>
            <form action="<?php echo base_url('Common/updInvoice2/') ?>" method="post" id="itemform<?php echo $fd->id; ?>">
              <input type="hidden" name="std_id" value="<?php echo $student->id; ?>">
              <input type="hidden" name="retpath" value="<?php echo $this->uri->uri_string(); ?>">
              <input type="hidden" name="id" value="<?php echo $fd->id; ?>">
              <div class="row">
                <div class="form-group col-md-3 col-sm-12">
                  <label class="form-label sr-onl" for="description">Description</label>
                  <input type="text" class="form-control" name="description" id="description" value="<?php echo $fd->description; ?>">
                </div>
                <div class="form-group col-md-3 col-sm-12">
                  <label class="form-label sr-onl" for="duration">Duration</label>
                  <input type="text" class="form-control" name="duration" id="duration" value="<?php echo $fd->duration; ?>">
                </div>
                <div class="form-group col-md-2 col-sm-12">
                  <label class="form-label sr-onl" for="fees_date">Date</label>
                  <input type="date" class="form-control" name="fees_date" id="fees_date" value="<?php echo $fd->fees_date; ?>">
                </div>
                <div class="form-group col-md-2 col-sm-12">
                  <label class="form-label sr-onl" for="amount">Amount</label>
                  <input type="number" class="form-control" name="amount" id="amount" value="<?php echo $fd->amount; ?>">
                </div>
                <div class="form-group col-md-2 col-sm-12">
                  <button type="submit" class="btn btn-sm btn-primary mb-2">Update</button>
                  <button onclick="dltInvItem('<?php echo $fd->id; ?>')" type="button" class="btn btn-sm btn-outline-danger"><i class="align-middle" data-feather="trash"></i></button>
                </div>
              </div>
            </form>
          <?php } ?>
          <a target="_blank" href="<?php echo base_url('Common/Invoice/' . $this->uri->segment(3)); ?>" style="float:right;" class="btn btn-success">Print</a>
        <?php } else { ?>
          <table>
            <thead>
              <tr>
                <td01>No data found</td01>
              </tr>
            </thead>
          </table>
        <?php } ?>
      </div>
      <div class="card-body hidden-btn" id="invform">
        <form action="<?php echo base_url('Common/createInvoice/') ?>" method="post">
          <input type="hidden" name="stdid" value="<?php echo $student->id; ?>">
          <input type="hidden" name="retpath" value="<?php echo $this->uri->uri_string(); ?>">
          <div class="row">
            <div class="form-group col-md-4 col-sm-12">
              <label class="form-label sr-onl">Invoice To</label>
              <textarea rows="3" class="form-control"><?php echo $student->name; ?></textarea>
            </div>
            <div class="form-group col-md-4 col-sm-12">
              <label class="form-label sr-onl" for="pay_to">Pay To</label>
              <textarea name="pay_to" id="pay_to" rows="3" class="form-control"></textarea>
            </div>
          </div>
          <div class="field_wrapper2">
            <div class="row">
              <div class="form-group col-md-3 col-sm-12">
                <label class="form-label sr-onl" for="description">Description</label>
                <input type="text" class="form-control" name="description[]" id="description">
              </div>
              <div class="form-group col-md-3 col-sm-12">
                <label class="form-label sr-onl" for="duration">Duration</label>
                <input type="text" class="form-control" name="duration[]" id="duration">
              </div>
              <div class="form-group col-md-2 col-sm-12">
                <label class="form-label sr-onl" for="fees_date">Date</label>
                <input type="date" class="form-control" name="fees_date[]" id="fees_date">
              </div>
              <div class="form-group col-md-2 col-sm-12">
                <label class="form-label sr-onl" for="amount">Amount</label>
                <input type="number" class="form-control" name="amount[]" id="amount">
              </div>
              <div class="form-group col-md-2 col-sm-12">
                <label class="form-label sr-onl"></label>
                <a data-toggle="tooltip" href="javascript:void()" class="btn btn-outline-success btn-sm add_button2" title="add row">Add More</a>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="form-group col-md-4 col-sm-12">
              <label class="form-label sr-only" for="discount">Discount</label>
              <input type="number" class="form-control" name="discount" id="discount" placeholder="Discount">
            </div>
          </div>
          <div class="row">
            <div class="form-group col-md-4 mb-2 mr-sm-2">
              <button type="submit" class="btn btn-primary mb-2">Add</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<script>
  

  $(document).ready(function() {
    var maxField = 10; //Input fields increment limitation
    var addButton = $('.add_button2'); //Add button selector
    var wrapper = $('.field_wrapper2'); //Input field wrapper
    var fieldHTML = '<div class="row"><div class="form-group col-md-3 col-sm-12"><label class="form-label sr-onl" for="description">Description</label><input type="text" class="form-control" name="description[]" id="description"></div><div class="form-group col-md-3 col-sm-12"><label class="form-label sr-onl" for="duration">Duration</label><input type="text" class="form-control" name="duration[]" id="duration"></div><div class="form-group col-md-2 col-sm-12"><label class="form-label sr-onl" for="fees_date">Date</label><input type="date" class="form-control" name="fees_date[]" id="fees_date"></div><div class="form-group col-md-2 col-sm-12"><label class="form-label sr-onl" for="amount">Amount</label><input type="number" class="form-control" name="amount[]" id="amount"></div><div class="form-group col-md-2 col-sm-12"><a data-toggle="tooltip" href="javascript:void()" class="btn btn-outline-danger btn-sm remove_button2" title="Remove">Remove</a></div><div class="row">';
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
    $(wrapper).on('click', '.remove_button2', function(e) {
      e.preventDefault();
      // $(this).parent().parent('div').remove(); //Remove field html
      $(this).closest(".row").remove();
      x--; //Decrement field counter
    });
  });

  function dltInvItem(id) {
    var tbl = 'tbl_invoicelist';
    var deleteConfirm = confirm("Are you sure?");
    if (deleteConfirm == true) {
      if (id != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/DeleteAjax",
          method: "POST",
          data: {
            id: id,
            tbl: tbl
          },
          success: function(data) {
            //location.reload(true);
            $('#itemform' + id).remove();
          }
        });
      }
    }
  }

  function incfun() {
    $('#add-inv-btn').toggle();
    $('#view-inv-btn').toggle();
    $('#invtbl').toggle();
    $('#invform').toggle();
  }
</script>