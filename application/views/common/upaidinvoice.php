<?php
$std_id = $this->uri->segment(3);
$singdet = $this->mm->getUserDetails3(array('std_id' => $std_id), 'tbl_invoicelist');
$std = $this->mm->getUserDetails3(array('id' => $std_id), 'tbl_users');
$invfd = $this->mm->getAllData7(['std_id' => $std_id], 'tbl_invoicelist');
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Payment Receipt - Tutelage Study</title>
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
        <div class="col-sm-5 col-5 text-end"><strong>Registration No.:</strong> 16835<br>
          <strong>Email:</strong> info@tutelagestudy.com<br>
          <strong>Mob.:</strong> +91 9342914452, 9818560331
        </div>
      </div>
    </header>
    <main>
      <div class="row">
        <div class="col-sm-6 col-6"><strong>Date:</strong> <?php echo date('M d, Y', strtotime($singdet->created_on)); ?></div>
        <div class="col-sm-6 col-6 text-end"><strong>Invoice No:</strong> <?php echo $singdet->std_id; ?></div>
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
        <div class="col-sm-6 col-6 text-end"> <strong>Pay To:</strong>
          <address>
            <?php echo $singdet->pay_to; ?>
          </address>
        </div>
      </div>
      <div class="card">
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table mb-0">
              <thead class="card-header">
                <tr>
                  <td class="col-8"><strong>Description/ Enrolled Programme</strong></td>
                  <td class="col-1"><strong>Duration </strong></td>
                  <td class="col-1 text-center"><strong>Date</strong></td>
                  <td class="col-1 text-center"><strong>Amount</strong></td>
                  <td class="col-1 text-end"><strong>Total</strong></td>
                </tr>
              </thead>
              <tbody>
                <?php
                $subt = 0;
                foreach ($invfd as $fd) {
                  $subt = $subt + $fd->amount;
                ?>
                  <tr>
                    <td><?php echo $fd->description; ?></td>
                    <td class="text-1"><?php echo $fd->duration; ?></td>
                    <td class="text-center"><?php echo getFormattedDate($fd->fees_date, 'd/m/Y'); ?></td>
                    <td class="text-center"><?php echo $fd->amount; ?></td>
                    <td class="text-end"><?php echo $fd->amount; ?></td>
                  </tr>
                <?php } ?>
              </tbody>
              <tfoot class="card-footer">
                <tr>
                  <td></td>
                  <td colspan="3" class="text-end"><strong>Sub Total:</strong></td>
                  <td class="text-end"><?php echo number_format($subt); ?></td>
                </tr>
                <?php if ($singdet->discount > 0) { ?>
                  <tr>
                    <td colspan="4" class="text-end"><strong>Discount:</strong></td>
                    <td class="text-end">- <?php echo $singdet->discount; ?></td>
                  </tr>
                <?php } ?>
                <!-- <tr>
                  <td colspan="4" class="text-end"><strong>Tax Rate:</strong></td>
                  <td class="text-end">10%</td>
                </tr> -->
                <tr>
                  <td colspan="4" class="text-end border-bottom-0"><strong>Total:</strong></td>
                  <td class="text-end border-bottom-0"><?php $total = $subt - $singdet->discount;
                                                        echo number_format($total); ?></td>
                </tr>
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
          <strong>GST:</strong> AAEC18128E1ZS<br>
          <strong>Website:</strong> www.tutelagestudy.com</address>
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