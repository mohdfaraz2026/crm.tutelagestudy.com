<div class="card">
  <div class="card-header">
    <h4>
      Fees Details
      <div style="float:right">
        <button onclick="showCourseAddForm();" data-toggle="tooltip" class="btn btn-outline-faraz btn-sm"
          title="Submit Fees" id="add-course-btn"><i class="align-middle" data-feather="plus"></i> Submit
          Fees</button>
        <button onclick="showCourseTbl();" data-toggle="tooltip" class="btn btn-outline-faraz btn-sm hidden-btn"
          title="View Fees" id="view-course-btn"><i class="align-middle" data-feather="eye"></i> View
          Fees</button>
      </div>
    </h4>
  </div>
  <div class="card-body" id="CourseTbl">
    <table class="table table-striped" id="datatables-basi" width="100%">
      <tr>
        <th>Total Fees</th>
        <td><?= number_format($student->total_fees) ?></td>
        <th>Balance Amount</th>
        <td><?= number_format($student->balance_fees) ?></td>
        <th>Total Deposited Amount</th>
        <td><?= number_format($student->total_deposit_fees) ?></td>
        <th>Next Date to deposit</th>
        <td><?= date('d M, Y', strtotime($student->next_fees_date)) ?></td>
      </tr>
    </table>
    <table class="table table-striped" id="datatables-basi" width="100%">
      <thead>
        <tr>
          <th>S.N.</th>
          <th>Invoice Id</th>
          <th>Info</th>
          <th>Total</th>
          <th>Paid On</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
          $i = 1;
          $slw = array(
            'stdid' => $student->id,
            'status' => 1
          );
          $inv = $this->mm->getDataByOWG('id', 'DESC', array('std_id' => $student->id), 'invoice_no', 'tbl_feespayment');
          foreach ($inv as $row) {
          ?>
        <tr>
          <td><?php echo $i;
                  $i++; ?></td>
          <td><?php echo $row->invoice_no; ?></td>
          <td>
            <?php
                $ttl = 0;
                $finfo = json_decode($row->fees_info);
                foreach ($finfo as $key => $value) {
                  $ttl = $ttl + $value;
                ?>
            <?php echo $key; ?> : <b><?php echo number_format($value); ?></b><br>
            <?php } ?>
          </td>
          <td><?php echo number_format($ttl); ?></td>
          <td><?php echo $row->paid_on; ?></td>
          <td>
            <a href="<?php echo base_url('Common/ViewInvoice/' . $row->invoice_no); ?>"
              class="btn btn-sm btn-outline-warning " target="_blank">View</a>
            <a href="<?php echo base_url('Common/sendInvoice/' . $row->invoice_no . '/' . $this->uri->segment(1)); ?>"
              class="btn btn-sm btn-outline-success ">Send</a>
            <?php if ($logger->role == 'admin') { ?>
            <a href="javascript:void()"
              onclick="deleteInvoice('<?php echo $row->invoice_no; ?>','<?php echo $student->id; ?>')"
              class="btn btn-sm btn-outline-danger "><i class="align-middle" data-feather="trash"></i></a>
            <?php } ?>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
  <div class="card-body hidden-btn" id="CourseForm">
    <form action="<?php echo base_url('Common/submitStudentFees/') ?>" method="post">
      <input type="hidden" name="stdid" value="<?php echo $student->id; ?>">
      <input type="hidden" name="retpath" value="<?php echo $this->uri->uri_string(); ?>">
      <div class="row">
        <div class="form-group col-md-4 col-sm-12">
          <label class="form-label sr-only"></label>
          <input type="text" class="form-control" value="Total Fees" readonly="">
        </div>
        <div class="form-group col-md-4 col-sm-12">
          <label class="form-label sr-only" for="total_fees">Total Fees</label>
          <input type="text" class="form-control" placeholder="Total Fees"
            value="<?php echo number_format($student->total_fees); ?>" required="" readonly>
          <input type="hidden" class="form-control" name="total_fees" id="total_fees" placeholder="Total Fees"
            value="<?php echo $student->total_fees; ?>" required="" readonly>
        </div>
      </div>
      <?php if ($student->total_deposit_fees > 0) { ?>
      <div class="row">
        <div class="form-group col-md-4 col-sm-12">
          <label class="form-label sr-only"></label>
          <input type="text" class="form-control" value="Total Deposit Amount" readonly="">
        </div>
        <div class="form-group col-md-4 col-sm-12">
          <label class="form-label sr-only"></label>
          <input type="number" class="form-control" value="<?php echo $student->total_deposit_fees; ?>"
            readonly="">
        </div>
      </div>
      <?php } ?>
      <div class="field_wrapper">
        <div class="row">
          <div class="form-group col-md-4 col-sm-12">
            <label class="form-label sr-onl">Enter Fees Name</label>
            <input type="text" class="form-control" name="fees_name[]" placeholder="Enter Fees Name"
              required="">
          </div>
          <div class="form-group col-md-4 col-sm-12">
            <label class="form-label sr-onl" for="ftype">Enter Amount</label>
            <input type="number" class="form-control" name="amount[]" placeholder="Enter Amount" min="0"
              required>
          </div>
          <div class="form-group col-md-4 col-sm-12">
            <label class="form-label sr-onl" for="ftype">&nbsp;</label>
            <a data-toggle="tooltip" href="javascript:void()" class="btn btn-outline-success btn-sm add_button"
              title="add row">Add More</a>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="form-group col-md-4 col-sm-12">
          <label class="form-label sr-only"></label>
          <input type="text" class="form-control" value="Balance Amount" readonly="">
        </div>
        <div class="form-group col-md-4 col-sm-12">
          <label class="form-label sr-only" for="balance_fees">Balance Fees</label>
          <input type="number" class="form-control" name="balance_fees" id="balance_fees"
            placeholder="balance fees" value="<?php echo $student->balance_fees; ?>" readonly="">
        </div>
      </div>
      <div class="row">
        <div class="form-group col-md-4 col-sm-12">
          <label class="form-label sr-onl"> Payment Mode</label>
          <select class="form-control select2 mb-2 mr-sm-2" name="payment_mode" id="payment_mode" required="">
            <option value="">Select</option>
            <option value="Cash">Cash</option>
            <option value="Online">Online</option>
          </select>
        </div>
        <div class="form-group col-md-4 col-sm-12">
          <label class="form-label sr-onl" for="paid_on">Paide On</label>
          <input type="date" class="form-control" name="paid_on" id="paid_on" placeholder="Paid on" required="">
        </div>
        <div class="form-group col-md-4 col-sm-12" id="ndd">
          <label class="form-label sr-onl" for="next_deposit">Next Deposit</label>
          <input type="date" class="form-control" name="next_deposit" id="next_deposit"
            placeholder="next deposit" required="">
        </div>
      </div>
      <div class="row">
        <div class="form-group col-md-4 col-sm-12 hidden-btn bd">
          <label class="form-label sr-onl" for="bank_name">Bank Name</label>
          <input type="text" class="form-control" name="bank_name" id="bank_name" placeholder="Bank Name">
        </div>
        <div class="form-group col-md-4 col-sm-12 hidden-btn bd">
          <label class="form-label sr-onl" for="name_on_bank">Name on bank</label>
          <input type="text" class="form-control" name="name_on_bank" id="name_on_bank"
            placeholder="Name on bank">
        </div>
        <div class="form-group col-md-4 col-sm-12 hidden-btn bd">
          <label class="form-label sr-onl" for="account_number">Account No</label>
          <input type="text" class="form-control" name="account_number" id="account_number"
            placeholder="account number">
        </div>
        <div class="form-group col-md-4 col-sm-12 hidden-btn bd">
          <label class="form-label sr-onl" for="relation_to_student">Relation to Student</label>
          <input type="text" class="form-control" name="relation_to_student" id="relation_to_student"
            placeholder="Relation to Student">
        </div>
        <div class="form-group col-md-4 col-sm-12 hidden-btn bd">
          <label class="form-label sr-onl" for="refrence_no">Transaction Refrence No</label>
          <input type="text" class="form-control" name="refrence_no" id="refrence_no"
            placeholder="Transaction Refrence No">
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
<script>
  $(document).ready(function() {
    $('#d_amount').change(function() {
      var d_amount = $('#d_amount').val();
      var t_amount = '<?php echo $student->total_fees; ?>';
      var td_amount = '<?php echo $student->total_deposit_fees; ?>';
      var b_amount = t_amount - td_amount - d_amount;
      alert(d_amount + ',' + t_amount + ',' + td_amount + ',' + b_amount);
      $('#balance_fees').val(b_amount);
      if (b_amount == 0) {
        $('#ndd').hide();
      } else {
        $('#ndd').show();
      }
    });
  });
  $(document).ready(function() {
    $('#payment_mode').change(function() {
      var mode = $('#payment_mode').val();
      //alert(mode);
      if (mode == 'Cash') {
        $('.bd').hide();
      }
      if (mode == 'Online') {
        $('.bd').show();
      }
    });
  });

  function showCourseAddForm() {
    $('#add-course-btn').hide();
    $('#view-course-btn').show();
    $('#CourseTbl').hide();
    $('#CourseForm').show();
  }

  function showCourseTbl() {
    $('#add-course-btn').show();
    $('#view-course-btn').hide();
    $('#CourseTbl').show();
    $('#CourseForm').hide();
  }
  $(document).ready(function() {
    var maxField = 10; //Input fields increment limitation
    var addButton = $('.add_button'); //Add button selector
    var wrapper = $('.field_wrapper'); //Input field wrapper
    var fieldHTML =
      '<div class="row"><div class="form-group col-md-4 col-sm-12"><label class="form-label sr-only"></label><input type="text" class="form-control" name="fees_name[]" placeholder="Enter Fees Name" required></div><div class="form-group col-md-4 col-sm-12"><label class="form-label sr-only" for="ftype"></label><input type="number" class="form-control" name="amount[]" placeholder="Enter Amount" min = "0" required></div><div class="form-group col-md-4 col-sm-12"><a data-toggle="tooltip" href="javascript:void()" class="btn btn-outline-danger btn-sm remove_button" title="Remove">Remove</a></div><div class="row">';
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