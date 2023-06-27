<?php
// $emails = array();
// $leadtype = array();
$emails = '';
$leadtype = '';
$ids = '';
//$ids = array();
foreach ($alllead as $row1) {
  $emails .= $row1->email . ',';
  $leadtype .= $row1->lead_type . ',';
  $ids .= $row1->id . ',';
}
//print_r($ids);
// print_r($emails);
// echo "<br>";
// print_r($leadtype);
?>
<style>
  div.card {
    background-color: #fff;
    border: 1px solid orange;
  }

  div.signBox {
    border: 1px solid #cc3300 !important;
  }

  div.ex3 {
    height: 555px;
    overflow: auto;
  }
</style>
<main class="content" onload="showButton()">
  <div class="container-fluid p-0">
    <?php
    if ($this->session->flashdata('smsg')) {
    ?>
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
    <?php
    if ($this->session->flashdata('emsg')) {
    ?>
      <div class="alert alert-danger alert-outline-coloured alert-dismissible" role="alert">
        <div class="alert-icon">
          <i class="far fa-fw fa-bell"></i>
        </div>
        <div class="alert-message">
          <strong>
            <?php echo $this->session->flashdata('emsg'); ?>
          </strong>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    <?php } ?>

    <div class="row">
      <div class="col-md-4 col-sm-12">
        <div class="card ex3">
          <div class="card-header">
            Send Email to
          </div>
          <?php
          foreach ($alllead as $row) {
          ?>
            <div class="list-group" style="font-weight:bold;color:#fff!important">
              <a href="javascript:void()" class="list-group-item" style="background-color:<?php echo $this->uri->segment(3) == $row->id ? '#ffff66' : ''; ?>;">
                <div class="row no-gutters align-items-center">
                  <div class="col-12">
                    <div class="text-dark"><?php echo ucwords($row->name); ?></div>
                  </div>
                </div>
              </a>
            </div>
          <?php } ?>
        </div>
      </div>
      <div class="col-lg-8 col-xl-8 col-sm-12 order-2 order-lg-1">
        <div class="card">
          <form action="<?php echo base_url('Counsellor/SendBulkEmail/' . $this->uri->segment(3)); ?>" method="post">
            <input id="ids" name="ids" type="hidden" class="form-control" value="<?php echo $ids; ?>">
            <div class="card-body h-100">
              <div class="form-group col-md-12 col-sm-12">
                <label class="form-label sr-only" for="sg">Select Template</label>
                <select class="form-control mb-2 mr-sm-2 select2" data-toggle="select2" id="sg" name="sg">
                  <option value="">Select Template..</option>
                  <?php
                  $mailTemplate = $this->mm->getAllData('tbl_template');
                  foreach ($mailTemplate as $row) {
                  ?>
                    <option value="<?php echo $row->program; ?>"><?php echo $row->program; ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="form-group col-md-12 col-sm-12 grtDiv2" id="grtDiv2" style="display:block">
                <div class="input-group mb-1">
                  <input id="egreeting" name="egreeting" type="text" class="form-control" placeholder="Greeting" value="Dear">
                </div>
              </div>

              <div class="form-group col-md-12 col-sm-12">
                <label class="form-label sr-only" for="p">Paragraph</label>
                <div id="edttxrp1">
                  <textarea rows="8" class="form-control mb-2 mr-sm-2 p" id="p" name="p" placeholder="Enter Paragraph" required></textarea>
                </div>
                <div id="txrp1" style="display:none">
                  <!-- <textarea rows="8" class="form-control mb-2 mr-sm-2 p" id="" name="p" placeholder="Enter Paragraph"><?php echo $this->uri->segment(5) == 'update' ? $rec->p : ''; ?></textarea> -->
                </div>
              </div>
              <div class="form-group col-md-12 col-sm-12" id="signVDiv">
                <!-- dont remove this div -->
                <div class="border p-2 mt-1 signBox" id="signdatadiv">
                  <?php
                  $col = 'is_default';
                  $val = '1';
                  $ttbl = 'tbl_signature';
                  $signData = $this->mm->getAllData3($col, $val, $ttbl);
                  ?>
                  <?php echo $signData->signature; ?>
                </div>
              </div>

              <!-- <input id="postsignature" name="postsignature" type="hidden" class="form-control" value="<?php echo $signData->signature; ?>"> -->
              <textarea hidden="hidden" name="postsignature" id="postsignature"><?php echo $signData->signature; ?></textarea>
              <div class="form-group col-md-12 col-sm-12">
                <label class="form-label sr-only" for="senderemail">Select Sender Email</label>
                <select class="form-control mb-2 mr-sm-2 select2" data-toggle="select2" id="senderemail" name="senderemail">
                  <option value="">Select Email..</option>
                  <?php
                  $mailTemplate = $this->mm->getAllData('tbl_senderemail');
                  foreach ($mailTemplate as $row) {
                  ?>
                    <option value="<?php echo $row->email; ?>" <?php if ($row->is_default == '1') {
                                                                echo 'Selected';
                                                              } ?>><?php echo $row->email; ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="form-group col-md-12" id="PreviewBtn" style="display:block">
                <button style="float:left;" type="button" class="btn btn-outline-warning" data-toggle="modal" data-target="#sizedModalLg" onclick="CopyData()">
                  <i class="align-middle" data-feather="eye" data-toggle="tooltip" title="Preview"></i>&nbsp;Preview
                </button>
              </div>

              <div class="form-group col-md-12">
                <button type="submit" class="btn btn-primary mb-2" style="float:right;">
                  <i class="align-middle" data-feather="send"></i>&nbsp;Send
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

  </div>
</main>


<!-- BEGIN  modal -->
<script>
  function CopyData() {
    var signature = CKEDITOR.instances['p'].getData();
    $(".preview").html(signature);
    var gt = $("#egreeting").val();
    $("#peg").text(gt);
    var pen = $("#egreetingName1").text();
    $("#pen").text(pen);
    var psigndata = $("#signdatadiv").html();
    $("#psignDiv").html(psigndata);
    //$("#greetname").val(psigndata);
  }
</script>
<div class="modal fade" id="sizedModalLg" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Large modal</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body m-3">
        <div style="width:100%;height:100%;background:#efefef;-webkit-font-smoothing:antialiased;-webkit-text-size-adjust:none;color:#3E3E3E;font-family:Helvetica, Arial, sans-serif;line-height:1.65;margin:0;padding:0;">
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
                      $tbl = 'email_headers';
                      $headimg = $this->mm->getAllData3($col, $val, $tbl);
                      ?>
                      <img src="<?php echo $headimg->imgpath; ?>" height="100" width="100%">
                    </td>
                  </tr>
                  <tr>
                    <td valign="top" class="content" style="background:white;padding:20px 35px 10px 35px;">
                      <h4 style="font-size:20px;margin-bottom:10px;line-height:1.25;" class="greetingField">
                        <span id="peg"></span> <span id="pen"></span> ,
                      </h4>
                      <div id="preview" class="preview">

                      </div>
                    </td>
                  </tr>
                  <tr>
                    <td valign="top" style="display:block;clear:both;margin:0 auto;max-width:580px;">
                      <table border="0" cellpadding="0" cellspacing="0" style="width:100%;border-collapse:collapse;">
                        <tr>
                          <td valign="top" class="content thanksMsg" style="background:white;padding:10px 35px 20px 35px;">
                            <div style="font-size:14px;font-weight:normal;margin-top:0;margin-bottom:5px;">
                              <div id="psignDiv" class="psignDiv">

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
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<!-- END  modal -->
<script>
  function par1f1() {
    $('.edtp1').hide();
    $('.rmvp1').show();
    $('#edttxrp1').show();
    $('#txrp1').hide();
  }

  function par1f2() {
    $('.rmvp1').hide();
    $('.edtp1').show();
    $('#txrp1').show();
    $('#txrp1').html('<textarea rows="8" class="form-control mb-2 mr-sm-2 p" id="" name="p" placeholder="Enter Paragraph" required><?php echo $this->uri->segment(5) == 'update' ? $rec->p : ''; ?></textarea>');
    $('#edttxrp1').hide();
  }

  // Replace the <textarea> with a CKEditor
  CKEDITOR.replace('p');

  $(document).ready(function() {
    $('#sg').change(function() {
      var sgid = $('#sg').val();
      if (sgid != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Counsellor/fetch_template",
          method: "POST",
          data: {
            sgid: sgid
          },
          success: function(data) {
            //alert(data);
            $('#edttxrp1').html(data);
          }
        });
      } else {
        $('#edttxrp1').html('<textarea rows="8" class="form-control mb-2 mr-sm-2 p" id="p" name="p" placeholder="Enter Paragraph" required></textarea>');
        CKEDITOR.replace("p");
      }
    });
  });

  $(document).ready(function() {
    $('#sg').change(function() {
      var sgid = $('#sg').val();
      if (sgid != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Counsellor/fetch_template2",
          method: "POST",
          data: {
            sgid: sgid
          },
          success: function(data) {
            //alert(data);
            $('#grtDiv2').show();
            //$('#grtDiv').html(data);
            if (data == 'first_name') {
              $('#egreetingName1').html('<?php $myvalue = $student->name;
                                          $arr = explode(" ", trim($myvalue));
                                          echo $arr[0]; ?>');
              $("#greetname").val('<?php $myvalue = $student->name;
                                    $arr = explode(" ", trim($myvalue));
                                    echo $arr[0]; ?>');
              //$('#egreetingName2').hide();
            } else if (data == 'full_name') {
              $('#egreetingName1').html('<?php echo $student->name; ?>');
              $("#greetname").val('<?php echo $student->name; ?>');
              //$('#egreetingName1').hide();
            }
          }
        });
      } else {
        //$('#grtDiv2').hide();
      }
    });
  });

  $(document).ready(function() {
    $('#sg').change(function() {
      var sgid = $('#sg').val();
      if (sgid != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Counsellor/fetch_template3",
          method: "POST",
          data: {
            sgid: sgid
          },
          success: function(data) {
            //alert(data);
            //$('#grtDiv').show();
            $('#signVDiv').show();
            $('#signVDiv').html(data);
            $('#PreviewBtn').show();
            $('#postsignature').val(data);
          }
        });
      } else {
        //$('#signVDiv').hide();
        //$('#PreviewBtn').hide();
      }
    });
  });
</script>