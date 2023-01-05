<?php
$invoicenumber = $this->uri->segment(3);
$allfees = $this->mm->getAllData7(array('invoice_no' => $invoicenumber), 'tbl_feespayment');
$singdet = $this->mm->getAllData10(array('invoice_no' => $invoicenumber), 'tbl_feespayment');
$std_id = $singdet->std_id;
$std = $this->mm->getAllData10(array('id' => $std_id), 'tbl_users');
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>Payment invoice - Britannica Overseas</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body {
      padding: 40px;
      margin: 0px;
      font-family: Arial;
      color: #484b51;
    }

    .cntnr {
      width: 100%;
    }

    .hdr {
      width: 100%;
      display: flex;
    }

    .hdr-lft {
      width: 50%;
      float: left;
      font-size: 22px;
      color: #484b51;
      padding: 7px 0px
    }

    .hdr-lft span {
      color: #888a8d
    }

    .hdr-ryt {
      font-size: 15px;
      width: 50%;
      text-align: right;
      float: right;
    }

    .btun-white {
      padding: 10px 20px;
      color: #757984;
      background-color: #fff;
      border: 1px solid #dddfe4;
      border-radius: 4px;
      text-decoration: none;
      display: inline-block;
    }

    .btun-white:hover {
      color: #fff;
      background-color: #12b8d2;
      border: 1px solid #f7f7f7;
    }

    .hdr-logo {
      width: 100%;
      text-align: center;
      border-top: 1px solid #e2e2e2;
      border-bottom: 1px solid #e2e2e2;
      padding-top: 20px;
      padding-bottom: 20px;
      margin-top: 20px;
      margin-bottom: 20px;
    }

    .nm-add {
      width: 100%;
      display: flex;
      margin: 30px 0px
    }

    .nm-add .name {
      width: 70%;
      float: left;
      color: #888a8d;
    }

    .nm-add .name div {
      margin-bottom: 10px
    }

    .nm-add .name span {
      color: #12b8d2;
      font-weight: 600
    }

    .nm-add .name b {
      color: #707070
    }

    .nm-add .add {
      width: 30%;
      float: right;
      color: #888a8d;
    }

    .nm-add .add div {
      margin-bottom: 14px
    }

    .nm-add .add b {
      color: #707070
    }

    .nm-add .add i {
      display: inline-block;
      align-self: flex-start !important;
      background: #12b8d2;
      width: 14px;
      height: 14px;
      border-radius: 20px;
      margin-right: 8px;
      text-rendering: auto;
      -webkit-font-smoothing: antialiased;
    }

    .nm-add .add span {
      font-size: 13px;
      color: #212529;
      font-weight: 600;
      background-color: #ffc107;
      padding: 3px 8px;
      border-radius: 20px;
    }

    .td-head {
      background: #12b8d2;
      font-weight: 600;
      color: #fff
    }

    .td-light {
      background: #f3f8fa;
    }

    .total {
      font-size: 22px;
      color: #212529;
    }

    .pay-now {
      width: 100%;
      display: flex;
      border-top: 1px solid #e2e2e2;
      padding-top: 20px;
      padding-bottom: 20px;
      margin-top: 20px;
      margin-bottom: 20px;
    }

    .pay-lft {
      width: 50%;
      float: left;
      color: #888a8d;
      padding: 7px 0px
    }

    .pay-ryt {
      font-size: 15px;
      width: 50%;
      text-align: right;
      float: right;
    }

    .btun-blu {
      padding: 12px 25px;
      color: #fff;
      background-color: #12b8d2;
      border-radius: 4px;
      text-decoration: none;
      display: inline-block;
    }

    .btun-blu:hover {
      background-color: #00acc7;
    }
  </style>
</head>
<body>
  <style>
    @media print {
      body * {
        visibility: hidden;
      }

      .cntnr,
      .cntnr * {
        visibility: visible;
      }

      .cntnr {
        position: absolute;
        left: 0px;
        top: 0px;
      }

      body {
        padding: 40px;
        margin: 0px;
        font-family: Arial;
        color: #484b51;
      }

      .cntnr {
        width: 100%;
      }

      .hdr {
        width: 100%;
        display: flex;
      }

      .hdr-lft {
        width: 50%;
        float: left;
        font-size: 22px;
        color: #484b51;
        padding: 7px 0px
      }

      .hdr-lft span {
        color: #888a8d
      }

      .hdr-ryt {
        font-size: 15px;
        width: 50%;
        text-align: right;
        float: right;
      }

      .btun-white {
        padding: 10px 20px;
        color: #757984;
        background-color: #fff;
        border: 1px solid #dddfe4;
        border-radius: 4px;
        text-decoration: none;
        display: inline-block;
      }

      .btun-white:hover {
        color: #fff;
        background-color: #12b8d2;
        border: 1px solid #f7f7f7;
      }

      .hdr-logo {
        width: 100%;
        text-align: center;
        border-top: 1px solid #e2e2e2;
        border-bottom: 1px solid #e2e2e2;
        padding-top: 20px;
        padding-bottom: 20px;
        margin-top: 20px;
        margin-bottom: 20px;
      }

      .nm-add {
        width: 100%;
        display: flex;
        margin: 30px 0px
      }

      .nm-add .name {
        width: 70%;
        float: left;
        color: #888a8d;
      }

      .nm-add .name div {
        margin-bottom: 10px
      }

      .nm-add .name span {
        color: #12b8d2;
        font-weight: 600
      }

      .nm-add .name b {
        color: #707070
      }

      .nm-add .add {
        width: 30%;
        float: right;
        color: #888a8d;
      }

      .nm-add .add div {
        margin-bottom: 14px
      }

      .nm-add .add b {
        color: #707070
      }

      .nm-add .add i {
        display: inline-block;
        align-self: flex-start !important;
        background: #12b8d2;
        width: 14px;
        height: 14px;
        border-radius: 20px;
        margin-right: 8px;
        text-rendering: auto;
        -webkit-font-smoothing: antialiased;
      }

      .nm-add .add span {
        font-size: 13px;
        color: #212529;
        font-weight: 600;
        background-color: #ffc107;
        padding: 3px 8px;
        border-radius: 20px;
      }

      .td-head {
        background: #12b8d2;
        font-weight: 600;
        color: #fff
      }

      .td-light {
        background: #f3f8fa;
      }

      .total {
        font-size: 22px;
        color: #212529;
      }

      .pay-now {
        width: 100%;
        display: flex;
        border-top: 1px solid #e2e2e2;
        padding-top: 20px;
        padding-bottom: 20px;
        margin-top: 20px;
        margin-bottom: 20px;
      }

      .pay-lft {
        width: 50%;
        float: left;
        color: #888a8d;
        padding: 7px 0px
      }

      .pay-ryt {
        font-size: 15px;
        width: 50%;
        text-align: right;
        float: right;
      }

      .btun-blu {
        padding: 12px 25px;
        color: #fff;
        background-color: #12b8d2;
        border-radius: 4px;
        text-decoration: none;
        display: inline-block;
      }

      .btun-blu:hover {
        background-color: #00acc7;
      }
    }
  </style>
  <div class="cntnr">
    <div class="hdr" id="btnDiv">
      <div class="hdr-lft"><span>Invoice >></span> ID: #<?php echo $singdet->invoice_no; ?></div>
      <div class="hdr-ryt">
        <a onclick="display()" href="javascript:void()" class="btun-white" href="#" data-title="Print">Print</a>
        <!-- <a target="_blank" href="<?php echo base_url('Common/GetInvoicePdf/' . $invoicenumber); ?>" class="btun-white" href="#" data-title="PDF">Export</a>
        <a href="<?php echo base_url('Common/EditInvoice/' . $invoicenumber); ?>" class="btun-white" href="#" data-title="PDF">Edit</a> -->
      </div>
    </div>
    <div class="hdr-logo"><img src="https://www.files.germanyadmission.com/assets/uploadFiles/data/file_20210916_165334_0.png" width="250"></div>
    <div class="nm-add">
      <div class="name">
        <div>To: <span><?php echo $std->name; ?></span></div>
        <div><?php echo $std->home_address; ?>, <?php echo $std->city; ?></div>
        <div><?php echo $std->state; ?>, <?php echo $std->nationality; ?></div>
        <div><b><?php echo $std->mobile; ?></b></div>
      </div>
      <div class="add">
        <div><b>Invoice</b><br></div>
        <div><i></i><b>ID:</b> #<?php echo $singdet->invoice_no; ?></div>
        <div><i></i><b>Issue Date:</b> <?php echo date('M d, Y', strtotime($singdet->created_on)); ?></div>
        <div><i></i><b>Status:</b> <span>Paid</span></div>
      </div>
    </div>
    <table width="100%" border="0" cellspacing="0" cellpadding="15">
      <tr class="td-head">
        <td>#</td>
        <td>Description</td>
        <td></td>
        <td></td>
        <td>Amount</td>
      </tr>
      <?php
      $i = 1;
      $subtotal = 0;
      foreach ($allfees as $row) {
        $subtotal = $subtotal + $row->amount;
        if ($i % 2 == 0) {
          $cls = "td-light";
        } else {
          $cls = "";
        }
      ?>
        <tr class="<?php echo $cls; ?>">
          <td><?php echo $i;
              $i++; ?></td>
          <td><?php echo $row->fee_name; ?></td>
          <td></td>
          <td></td>
          <td>₹ <?php echo number_format($row->amount); ?></td>
        </tr>
      <?php } ?>
      <?php for ($k = 0; $k < 3; $k++) { ?>
        <tr class="<?php echo $cls; ?>">
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
        </tr>
      <?php } ?>
      <tr>
        <td colspan="2">Extra note such as company or payment information...</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td colspan="2">&nbsp;</td>
        <td>&nbsp;</td>
        <td align="right">SubTotal</td>
        <td>₹ <?php echo number_format($subtotal); ?></td>
      </tr>
      <tr>
        <td colspan="2">&nbsp;</td>
        <td>&nbsp;</td>
        <td align="right">Discount</td>
        <td>₹ <?php echo number_format($singdet->discount); ?></td>
      </tr>
      <?php
      $total = $subtotal - $singdet->discount;
      ?>
      <tr>
        <td colspan="2">&nbsp;</td>
        <td>&nbsp;</td>
        <td align="right">Total Amount</td>
        <td class="total">₹ <?php echo number_format($total); ?></td>
      </tr>
    </table>
    <div class="pay-now">
      <div class="pay-lft">Thank you for your business</div>
    </div>
  </div>
  <script src="<?php echo base_url('assets/admin/invoice/'); ?>jquery-1.10.2.min.js"></script>
  <script type="text/javascript">
    function display() {
      //alert('sdsds');
      $('#btnDiv').hide();
      window.print();
      $('#btnDiv').show();
    }
  </script>
</body>

</html>