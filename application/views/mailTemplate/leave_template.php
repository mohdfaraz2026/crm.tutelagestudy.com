<html xmlns="http://www.w3.org/1999/xhtml">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <meta name="viewport" content="width=device-width" />
  <style>
    .user-table {
      border: 1px solid;
    }
  </style>
</head>

<body style="width:100%;height:100%;background:#efefef;-webkit-font-smoothing:antialiased;-webkit-text-size-adjust:none;color:#3E3E3E;font-family:Helvetica, Arial, sans-serif;line-height:1.65;margin:0;padding:0;">
  <table border="0" cellpadding="0" cellspacing="0" style="width:100%;background:#efefef;-webkit-font-smoothing:antialiased;-webkit-text-size-adjust:none;color:#3E3E3E;font-family:Helvetica, Arial, sans-serif;line-height:1.65;margin:0;padding:0;">
    <tr>
      <td valign="top" style="display:block;clear:both;margin:0 auto;max-width:580px;">
        <table border="0" cellpadding="0" cellspacing="0" style="width:100%;border-collapse:collapse;">
          <tr>
            <td valign="top" align="center" class="masthead" style="padding:0px 0px;background:#03618c;color:white;">
              <br>
              <h1 style="font-size:32px;margin:0 auto;max-width:90%;line-height:1.25;">
                <a href="https://www.tutelagestudy.com/" target="_blank" style="text-decoration:none;color:#ffffff;">Tutelage Study</a><br><br>
              </h1>
            </td>
          </tr>
          <tr>
            <td valign="top" class="content" style="background:white;padding:20px 35px 10px 35px;">
              <h4 style="font-size:20px;margin-bottom:10px;line-height:1.25;" class="greetingField">
                <span id="peg">New Leave request.</span> <span id="pen">
              </h4>
              <div id="preview" class="preview">
                <table>
                  <tr>
                    <th>Name</th>
                    <td><?php echo $name; ?></td>
                  </tr>
                  <tr>
                    <th>Leave type</th>
                    <td><?php echo $leave_type; ?></td>
                  </tr>
                  <tr>
                    <th>Description</th>
                    <td><?php echo $description; ?></td>
                  </tr>
                  <tr>
                    <th>Date</th>
                    <td>from <?php echo date('d , M Y', strtotime($start_date)); ?> to <?php echo date('d , M Y', strtotime($end_date)); ?></td>
                  </tr>
                </table>
              </div>
              <br><br>
            </td>
          </tr>
          <tr>
            <td valign="top" align="center" class="masthead" style="padding:0px 0px;background:#03618c;color:white;">
              <h1 style="font-size:32px;margin:0 auto;max-width:90%;line-height:1.25;">
                <a href="https://www.tutelagestudy.com/" target="_blank" style="text-decoration:none;color:#ffffff;">&nbsp;</a>
              </h1>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>

</html>