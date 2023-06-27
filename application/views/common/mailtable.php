<?php
$cu = $this->mm->getDataById($this->session->userdata('userid'), 'users');
?>
<main class="content">
  <div class="container-fluid p-0">
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Sent Mail List</h5>
          </div>
          <div class="card-body">
            <table id="datatables-basic" class="table table-striped" style="width:100%">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Sender</th>
                  <th>To</th>
                  <th>Date</th>
                  <th>Subject</th>
                  <th>Message</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                if ($cu->role == 'admin') {
                  $w = array('id !=' => 0,);
                } else {
                  $w = array('id !=' => 0, 'sender' => $cu->id);
                }
                $mails = $this->mm->getAllDataBywhereOrder($w, 'id', 'DESC', 'student_mail_histories');
                foreach ($mails as $row) {
                  $sender = $this->mm->getDataById($row->sender, 'users');
                  if (!is_numeric($row->std_id)) {
                ?>
                    <tr>
                      <td><?php echo $i;
                          $i++; ?></td>
                      <td><?php echo $sender->name; ?></td>
                      <td><?php echo $row->std_id; ?></td>
                      <td><?php echo date('d/m/Y - H:i A', strtotime($row->senddate)) ?></td>
                      <td><?php echo $row->subject; ?></td>
                      <td>
                        <button type="button" class="btn btn-outline-warning btn-sm" data-toggle="modal" title="Click to view" data-target="#courseOverview<?php echo $slr->id; ?>">
                          view
                        </button>
                        <div class="modal fade" id="courseOverview<?php echo $slr->id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                          <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title">Message</h5>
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
                      <td><?php if ($row->seen == 1) { ?><span class="badge badge-success">delivered/seen</span><?php } ?></td>
                    </tr>
                <?php }
                } ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>