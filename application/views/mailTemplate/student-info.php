<html xmlns="http://www.w3.org/1999/xhtml">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <meta name="viewport" content="width=device-width" />
  <style>
    table td {
      padding: 8px 10px
    }
  </style>
</head>

<body style="width:100%;height:100%;background:#efefef;-webkit-font-smoothing:antialiased;-webkit-text-size-adjust:none;color:#3E3E3E;font-family:Helvetica, Arial, sans-serif;margin:0;padding:0;font-size:15px!important; color:#505151;">

  <table border="0" cellpadding="0" cellspacing="0" style="width:100%;background:#efefef;-webkit-font-smoothing:antialiased;-webkit-text-size-adjust:none;color:#3E3E3E;font-family:Helvetica, Arial, sans-serif;margin:0;padding:0;">
    <tr>
      <td valign="top" style="display:block;clear:both;margin:0 auto;max-width:580px;">
        <table border="0" cellpadding="0" cellspacing="0" style="width:100%;border-collapse:collapse;">
          <tr>
            <td valign="top" align="center" class="masthead" style="padding:0px 0px;background:#03618c;color:white;">
              Tutelage Study
            </td>
          </tr>
          <tr>
            <td valign="top" class="content" style="background:white;padding:20px 35px 10px 35px;">
              <h4 style="font-size:20px;margin-bottom:0px;" class="greetingField">
                <span id="peg"><?php echo $bsc['egreeting']; ?>&nbsp;</span> <span id="pen"><?php echo $bsc['greetname']; ?></span> ,
              </h4>
              <div id="preview" class="preview">
                <?php echo $bsc['p']; ?><p></p>
              </div>
            </td>
          </tr>
          <tr>
            <td valign="top" class="content" style="background:white;padding:20px 35px 10px 35px;">
              <h3 style=" padding:10px 17px; background: #03618c; color: white; margin-bottom:0px">Program</h3>
              <table border="1" bordercolor="#d0d6e5" cellpadding="0" cellspacing="0" style="width:100%;-webkit-font-smoothing:antialiased;-webkit-text-size-adjust:none;color:#3E3E3E;font-family:Helvetica, Arial, sans-serif;margin:0;padding:0;">
                <tr>
                  <td width="45%" style="background:#eef2fd; color:#000; font-weight:bold">Program</td>
                  <td colspan="2"><?php echo $student->intrested_course; ?></td>
                </tr>
                
              </table>
              <h3 style=" padding:10px 17px; background: #03618c; color: white; margin-bottom:0px">Personal Info</h3>
              <table border="1" bordercolor="#d0d6e5" cellpadding="0" cellspacing="0" style="width:100%;-webkit-font-smoothing:antialiased;-webkit-text-size-adjust:none;color:#3E3E3E;font-family:Helvetica, Arial, sans-serif;margin:0;padding:0;">
                <tr>
                  <td width="45%" style="background:#eef2fd; color:#000; font-weight:bold">Student Name</td>
                  <td colspan="2"><?php echo $student->name; ?></td>
                </tr>
                <tr>
                  <td style="background:#eef2fd; color:#000; font-weight:bold">Father Name</td>
                  <td colspan="2"><?php echo $student->father; ?></td>
                </tr>
                <tr>
                  <td style="background:#eef2fd; color:#000; font-weight:bold">Mother Name</td>
                  <td colspan="2"><?php echo $student->mother; ?></td>
                </tr>
                <tr>
                  <td style="background:#eef2fd; color:#000; font-weight:bold">Country of Citizenship</td>
                  <td colspan="2"><?php echo $student->nationality; ?></td>
                </tr>
                <tr>
                  <td style="background:#eef2fd; color:#000; font-weight:bold">Gender</td>
                  <td colspan="2"><?php echo $student->gender; ?></td>
                </tr>
                <tr>
                  <td style="background:#eef2fd; color:#000; font-weight:bold">D.O.B</td>
                  <td colspan="2"><?php echo $student->dob; ?></td>
                </tr>
                
                
                <tr>
                  <td style="background:#eef2fd; color:#000; font-weight:bold">Passport Number</td>
                  <td colspan="2"><?php echo $student->passport_number; ?></td>
                </tr>
                <!-- <tr>
                  <td style="background:#eef2fd; color:#000; font-weight:bold">Passport Expiry</td>
                  <td colspan="2"><?php echo $student->passport_expiry; ?></td>
                </tr> -->
              </table>
              <h3 style=" padding:10px 17px; background: #03618c; color: white; margin-bottom:0px">Address Details</h3>
              <table border="1" bordercolor="#d0d6e5" cellpadding="0" cellspacing="0" style="width:100%;-webkit-font-smoothing:antialiased;-webkit-text-size-adjust:none;color:#3E3E3E;font-family:Helvetica, Arial, sans-serif;margin:0;padding:0;">
                <tr>
                  <td width="45%" style="background:#eef2fd; color:#000; font-weight:bold">Address</td>
                  <td colspan="2"><?php echo $student->home_address; ?></td>
                </tr>
                <tr>
                  <td style="background:#eef2fd; color:#000; font-weight:bold">City</td>
                  <td colspan="2"><?php echo $student->city; ?></td>
                </tr>
                <tr>
                  <td style="background:#eef2fd; color:#000; font-weight:bold">State/Province</td>
                  <td colspan="2"><?php echo $student->state; ?></td>
                </tr>
                <tr>
                  <td style="background:#eef2fd; color:#000; font-weight:bold">Country</td>
                  <td colspan="2"><?php echo $student->country; ?></td>
                </tr>
                <tr>
                  <td style="background:#eef2fd; color:#000; font-weight:bold">Postal/Zipcode</td>
                  <td colspan="2"><?php echo $student->pincode; ?></td>
                </tr>
              </table>
              <h3 style=" padding:10px 17px; background: #03618c; color: white; margin-bottom:0px">Education Summary</h3>
              <table border="1" bordercolor="#d0d6e5" cellpadding="0" cellspacing="0" style="width:100%;-webkit-font-smoothing:antialiased;-webkit-text-size-adjust:none;color:#3E3E3E;font-family:Helvetica, Arial, sans-serif;margin:0;padding:0;">
                
                <tr>
                  <td style="background:#eef2fd; color:#000; font-weight:bold">Neet Result</td>
                  <td colspan="2"><?php echo $student->neet_result; ?></td>
                </tr>
                <tr>
                  <td style="background:#eef2fd; color:#000; font-weight:bold">Neet Passing Year</td>
                  <td colspan="2"><?php echo $student->neet_passing_year; ?></td>
                </tr>
              </table>
							<hr>
              <table border="1" bordercolor="#d0d6e5" cellpadding="0" cellspacing="0" style="width:100%;-webkit-font-smoothing:antialiased;-webkit-text-size-adjust:none;color:#3E3E3E;font-family:Helvetica, Arial, sans-serif;margin:0;padding:0;">
                <tr>
                  <td style="background:#eef2fd; color:#000; font-weight:bold">Class</td>
                  <td style="background:#eef2fd; color:#000; font-weight:bold">School</td>
                  <td style="background:#eef2fd; color:#000; font-weight:bold">Passing Year</td>
                  <td style="background:#eef2fd; color:#000; font-weight:bold">Result</td>
                </tr>
								<tr>
                  <td><?php echo $student->hs; ?></td>
                  <td><?php echo $student->hs_school_name; ?></td>
                  <td><?php echo $student->hs_passing_year; ?></td>
                  <td><?php echo $student->hs_result; ?></td>
                </tr>
								<tr>
                  <td><?php echo $student->intr; ?></td>
                  <td><?php echo $student->intr_school_name; ?></td>
                  <td><?php echo $student->intr_passing_year; ?></td>
                  <td><?php echo $student->intr_result; ?></td>
                </tr>
              </table>
            </td>
          </tr>
          <tr>
            <td valign="top" style="display:block;clear:both;margin:0 auto;max-width:580px;">
              <table border="0" cellpadding="0" cellspacing="0" style="width:100%;border-collapse:collapse;">
                <tr>
                  <td valign="top" class="content thanksMsg" style="background:white;padding:10px 35px 20px 35px;">
                    <div style="font-size:14px;font-weight:normal;margin-top:0;margin-bottom:5px;">
                      <div id="psignDiv" class="psignDiv">
                        <?php echo $bsc['postsignature']; ?>
                      </div>
                    </div>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>

</body>

</html>
