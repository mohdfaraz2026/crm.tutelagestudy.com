<div class="card mb-3">
  <div class="card-header">
    <h3 class="card-title mb-1">Send Docs
      <div style="float:right">
        <a href="javascript:void()" onclick="sendDocToUni('<?php echo $student->id; ?>')" data-toggle="modal" data-target="#sendDocToUniModel" id="sendMailBtn<?php echo $row->id; ?>"
          class="btn btn-sm btn-outline-success">Send Doc</a>
      </div>
    </h3>
  </div>
  <div class="card-body">
    <div class="row tblDiv" style="display:block;">
      <div class="col-12 col-lg-12 col-xl-12 col-sm-12">
        <table id="datatables-basic" class="table table-striped" style="width:100%">
          <tbody>
            <tr>
              <th>Date</th>
              <th>University</th>
              <th>Subject</th>
              <th>Message</th>
              <th>Status</th>
            </tr>
            <?php
              $whered = ['std_id' => $student->id ];
              $tbld = 'tbl_send_doc_to_university';
              $stdDoc = $this->mm->getAllData7($whered, $tbld);
              foreach ($stdDoc as $row) {
                $uni = $this->mm->getDataById($row->university_id, 'tbl_universities');
              ?>
            <tr>
              <td><?php echo date('d/m/Y - H:i A', strtotime($row->senddate)) ?></td>
              <td>
                <?php echo $uni->name; ?><br>
                <b>To : </b><?php echo $row->email; ?><br>
                <b>CC : </b><?php echo $row->cc; ?><br>
              </td>
              <td><?php echo $row->subject; ?></td>
              <td>
                <button type="button" class="btn btn-outline-warning btn-sm" data-toggle="modal"
                  title="Click to view" data-target="#courseOverview<?php echo $row->id; ?>">
                  view
                </button>
                <div class="modal fade" id="courseOverview<?php echo $row->id; ?>" tabindex="-1" role="dialog"
                  aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title">Description</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="modal-body m-3">
                        <p class="mb-0"><?php echo $row->message; ?></p>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

                      </div>
                    </div>
                  </div>
                </div>
              </td>
              <td><?php if ($row->seen == 1) { ?><span
                  class="badge badge-success">delivered/seen</span><?php } ?></td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php
  $this->load->view('common/send_doc_to_uni');
?>
<script>
  function sendDocToUni(std_id) {
    $('#std_id').val(std_id);
    $.ajax({
      url: "<?php echo base_url(); ?>Common/getStdDoc",
      method: "POST",
      data: {
        std_id: std_id
      },
      success: function(data) {
        $('#docsListDiv').html(data);
      }
    });
  }
</script>