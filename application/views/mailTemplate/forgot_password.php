<html xmlns="http://www.w3.org/1999/xhtml">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <meta name="viewport" content="width=device-width" />
</head>

<body
  style="width:100%;height:100%;background:#efefef;-webkit-font-smoothing:antialiased;-webkit-text-size-adjust:none;color:#3E3E3E;font-family:Helvetica, Arial, sans-serif;line-height:1.65;margin:0;padding:0;">
  <table border="0" cellpadding="0" cellspacing="0"
    style="width:100%;background:#efefef;-webkit-font-smoothing:antialiased;-webkit-text-size-adjust:none;color:#3E3E3E;font-family:Helvetica, Arial, sans-serif;line-height:1.65;margin:0;padding:0;">
    <tr>
      <td valign="top" style="display:block;clear:both;margin:0 auto;max-width:580px;">
        <table border="0" cellpadding="0" cellspacing="0" style="width:100%;border-collapse:collapse;">
          <tr>
            <td valign="top" class="content" style="background:white;padding:20px 35px 10px 35px;">
              <h4 style="font-size:20px;margin-bottom:10px;line-height:1.25;" class="greetingField">
                <span id="peg">Hello </span> <span
                  id="pen"><?php echo htmlspecialchars($name ?? '', ENT_QUOTES, 'UTF-8'); ?></span>,
              </h4>
              <div id="preview" class="preview">
                <p>You requested a password reset for your
                  <?php echo htmlspecialchars($dashboardType ?? '', ENT_QUOTES, 'UTF-8'); ?> Dashboard account.</p>
                <p>Click the link below to reset your password:</p>
                <p><a
                    href="<?php echo htmlspecialchars($resetLink ?? '', ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($resetLink ?? '', ENT_QUOTES, 'UTF-8'); ?></a>
                </p>
                <p>This link will expire in 1 hour.</p>
                <p>If you didn't request this, please ignore this email.</p>
                <p>Thank you,<br>Tutelage CRM Team</p>
              </div>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>

</html>