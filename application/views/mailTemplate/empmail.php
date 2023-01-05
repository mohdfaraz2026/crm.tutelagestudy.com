<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta name="viewport" content="width=device-width"/>
    </head>
    <body style="width:100%;height:100%;background:#efefef;-webkit-font-smoothing:antialiased;-webkit-text-size-adjust:none;color:#3E3E3E;font-family:Helvetica, Arial, sans-serif;line-height:1.65;margin:0;padding:0;">
        <table border="0" cellpadding="0" cellspacing="0" style="width:100%;background:#efefef;-webkit-font-smoothing:antialiased;-webkit-text-size-adjust:none;color:#3E3E3E;font-family:Helvetica, Arial, sans-serif;line-height:1.65;margin:0;padding:0;">
            <tr>
                <td valign="top" style="display:block;clear:both;margin:0 auto;max-width:580px;">
                    <table border="0" cellpadding="0" cellspacing="0" style="width:100%;border-collapse:collapse;">
                        <tr>
                            <td valign="top" align="center" class="masthead" style="padding:0px 0px;background:#03618c;color:white;">
                                <!-- <h1 style="font-size:32px;margin:0 auto;max-width:90%;line-height:1.25;">
                                  <a href="https://www.educationmalaysia.in/" target="_blank" style="text-decoration:none;color:#ffffff;">Education Malaysia</a>
                                  <p style="margin-bottom:0;line-height:12px;font-weight:normal;margin-top:15px;font-size:18px;">faraz</p>

                                </h1> -->
                                <?php
                                    $col = 'status';
                                    $val = '1';
                                    $tbl = 'tbl_emailheader';
                                    $headimg = $this->mm->getAllData3($col,$val,$tbl);
                                ?>
                                <img src="<?php echo $headimg->imgpath; ?>" height="100" width="100%">
                            </td>
                        </tr>
                        <tr>
                            <td valign="top" class="content" style="background:white;padding:20px 35px 10px 35px;">
                                <h4 style="font-size:20px;margin-bottom:10px;line-height:1.25;" class="greetingField">
                                <span id="peg">Dear &nbsp;</span> <span id="pen"><?php print ucwords($name); ?></span> ,</h4>
                                <div id="preview" class="preview">
                                    Your login id and password are :
                                    <br>
                                    Login Id : <?php print $loginid; ?><br>
                                    Password : <?php print $password; ?><br>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td valign="top" class="content" style="background:white;padding:20px 35px 10px 35px;">
                                <h4 style="font-size:20px;margin-bottom:10px;line-height:1.25;" class="greetingField">
                                    <a href="https://www.tutelagestudy.com/crm/employee-login">CLICK HERE TO LOGIN</a>
                                </h4>
                                
                            </td>
                        </tr>
                        <tr>
                          <td valign="top" style="display:block;clear:both;margin:0 auto;max-width:580px;">
                            <table border="0" cellpadding="0" cellspacing="0" style="width:100%;border-collapse:collapse;">
                                <tr>
                                    <td valign="top" class="content thanksMsg" style="background:white;padding:10px 35px 20px 35px;">
                                        <div style="font-size:14px;font-weight:normal;margin-top:0;margin-bottom:5px;">
                                            <div id="psignDiv" class="psignDiv">
                                                <?php
                                                    $col = 'is_default';
                                                    $val = '1';
                                                    $tbl = 'tbl_signature';
                                                    $sign = $this->mm->getAllData3($col,$val,$tbl);
                                                    echo $sign->signature;
                                                ?>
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