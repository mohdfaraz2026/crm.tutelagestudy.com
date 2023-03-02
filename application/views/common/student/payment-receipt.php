<?php
$invoicenumber = $this->uri->segment(3);
$invcDet = $this->mm->getUserDetails3(['id' => $invoicenumber], 'tbl_feespayment');
$items = $this->mm->getAllData7(['invoice_no' => $invoicenumber], 'tbl_feespaymentitem');
$std_id = $invcDet->std_id;
$std = $this->mm->getUserDetails3(['id' => $std_id], 'tbl_users');
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Payment Receipt - Britannica Overseas</title>
  <link rel='stylesheet' href='https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900' type='text/css'>
  <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/invoice/'); ?>css/bootstrap.min.css" />
  <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/invoice/'); ?>css/stylesheet.css" />
</head>

<body>
  <div class="container-fluid invoice-container">
    <header>
      <div class="row d-flex align-items-center">
        <div class="col-sm-7 col-7 align-items-center">
          <img id="logo" src="<?php echo base_url('assets/invoice/'); ?>images/logo.png" />
        </div>
        <div class="col-sm-5 col-5 text-end">
          <!-- <strong>Registration No.:</strong> 16835<br> -->
          <strong>Email:</strong> info@britannicaoverseas.com<br>
          <strong>Mob.:</strong> +91 9342914452, 9818560331
        </div>
      </div>
    </header>
    <main>
      <div class="row">
        <div class="col-sm-6 col-6"><strong>Date:</strong> <?php echo date('M d, Y', strtotime($invcDet->created_on)); ?></div>
        <div class="col-sm-6 col-6 text-end"><strong>Invoice # :</strong> <?php echo $invcDet->id; ?></div>
      </div>
      <hr>
      <div class="row">
        <div class="col-sm-6 col-6 text-start"> <strong>To:</strong>
          <address>
            <?php echo $std->name; ?><br>
            <?php echo $std->home_address == '' ? '' : $std->home_address . '<br>'; ?>
            <?php echo $std->city == '' ? '' : $std->city . '<br>'; ?>
            <?php echo $std->state == '' ? '' : $std->state . ' , '; ?><?php echo $std->nationality == '' ? '' : $std->nationality; ?>
          </address>
        </div>
        <div class="col-sm-6 col-6 text-end"> <strong></strong>
          <!-- <address>
            Koice Inc<br />
            2705 N. Enterprise St<br />
            Orange, CA 92865<br />
            contact@koiceinc.com
          </address> -->
        </div>
      </div>
      <div class="card">
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table mb-0">
              <thead class="card-header">
                <tr>
                  <td class="col-8"><strong>Description</strong></td>
                  <td class="col-1"><strong> </strong></td>
                  <td class="col-2 text-center"><strong>Date</strong></td>
                  <td class="col-1 text-center"><strong>Amount</strong></td>
                  <td class="col-1 text-end"><strong>Total</strong></td>
                </tr>
              </thead>
              <tbody>
                <?php
                $sub_total = 0;
                foreach ($items as $item) {
                  $sub_total = $sub_total + $item->amount;
                ?>
                  <tr>
                    <td><?php echo $item->fee_name; ?></td>
                    <td class="text-1"></td>
                    <td class="text-center"><?php echo getFormattedDate($invcDet->paid_on, 'd/m/y'); ?></td>
                    <td class="text-center"><?php echo number_format($item->amount); ?></td>
                    <td class="text-end"><?php echo number_format($item->amount); ?></td>
                  </tr>
                <?php } ?>
                <tr>
                  <td></td>
                  <td class="text-1"></td>
                  <td class="text-center"></td>
                  <td class="text-center"></td>
                  <td class="text-end"></td>
                </tr>
              </tbody>
              <tfoot class="card-footer">
                <tr>
                  <td>Payment Mode: <?php echo $invcDet->payment_mode; ?></td>
                  <td colspan="3" class="text-end"><strong>Sub Total:</strong></td>
                  <td class="text-end"><?php echo number_format($sub_total); ?></td>
                </tr>
                <!-- <tr>
                  <td colspan="4" class="text-end"><strong>Discount:</strong></td>
                  <td class="text-end">3000</td>
                </tr> -->
                <!-- <tr>
                  <td colspan="4" class="text-end"><strong>Tax Rate:</strong></td>
                  <td class="text-end">10%</td>
                </tr> -->
                <tr>
                  <td colspan="4" class="text-end"><strong>Tax:</strong></td>
                  <td class="text-end">0.0</td>
                </tr>
                <tr>
                  <td colspan="4" class="text-end border-bottom-0"><strong>Total Amount:</strong></td>
                  <td class="text-end border-bottom-0"><?php echo number_format($sub_total); ?></td>
                </tr>
                <?php if ($std->balance_fees > 0) { ?>
                  <tr>
                    <td colspan="4" class="text-end"><strong>Balance Due:</strong></td>
                    <td class="text-end"><?php echo number_format($std->balance_fees); ?></td>
                  </tr>
                <?php } ?>
              </tfoot>
            </table>
          </div>
        </div>
      </div>
    </main>
    <footer class="text-center mt-4">
      <p class="text-1"><strong>NOTE :</strong> This is computer generated receipt and does not require physical signature.</p>
      <div class="btn-group btn-group-sm d-print-none"> <a href="javascript:window.print()" class="btn btn-light border text-black-50 shadow-none"><img src="<?php echo base_url('assets/invoice/'); ?>images/print.png" height="12" border="0"> Print</a> </div>

      <hr style="height:2px; opacity: 0.30;">

      <div class="row text-1">
        <div class="col-sm-4 col-4 text-start"><strong>Head Office:</strong>
          <address><img src="<?php echo base_url('assets/invoice/'); ?>images/location.png" height="12" border="0"> B-16 Ground Floor, Mayfield Garden, Sector 50, Gurugram, Haryana-122002<br>
            <img src="<?php echo base_url('assets/invoice/'); ?>images/mobile.png" height="12" border="0"> +91-9818560331, 9870406867
          </address>
        </div>
        <div class="col-sm-4 col-4 text-start"><strong>Branch Office:</strong>
          <address><img src="<?php echo base_url('assets/invoice/'); ?>images/location.png" height="12" border="0"> #1 H, Ist Floor, Vantage Plaza, L.B.Road and MG Road Junction, Thiruvanmiyur, Chennai-600041<br>
            <img src="<?php echo base_url('assets/invoice/'); ?>images/mobile.png" height="12" border="0"> +91-9818560331, 9870406867
          </address>
        </div>
        <div class="col-sm-4 col-4 text-start"><br>
          <strong>CIN:</strong> U74999N2011PTC<br>
          <strong>PAN:</strong> AAEC18128E<br>
          <strong>GST:</strong> 06AGBPA4886H1ZI<br>
          <strong>Website:</strong> www.britannicaoverseas.com</address>
        </div>
      </div>

    </footer>
    <div style=" width:100%; height:10px; background:#195db0"></div>
  </div>
  <script>
    window.print();
  </script>
</body>

</html>