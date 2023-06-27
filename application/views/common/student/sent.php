<div class="card">
  <div class="card-body" id="CourseTbl">
    <table class="table table-striped">
      <thead>
        <th>Date</th>
        <th>Subject</th>
        <th>Message</th>
        <th>Status</th>
      </thead>
      <tbody>
        <?php
        $slw = ['std_id' => $student->id];
        $sl = $this->mm->getAllData7($slw, 'student_mail_histories');
        foreach ($sl as $slr) {
        ?>
          <tr>
            <td><?php echo date('d/m/Y - H:i A', strtotime($slr->senddate)) ?></td>
            <td><?php echo $slr->subject; ?></td>
            <td>
              <button type="button" class="btn btn-outline-warning btn-sm" data-toggle="modal" title="Click to view" data-target="#courseOverview<?php echo $slr->id; ?>">
                view
              </button>
              <div class="modal fade" id="courseOverview<?php echo $slr->id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title">Description</h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <div class="modal-body m-3">
                      <p class="mb-0"><?php echo $slr->message; ?></p>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

                    </div>
                  </div>
                </div>
              </div>
            </td>
            <td><?php if ($slr->seen == 1) { ?><span class="badge badge-success">delivered/seen</span><?php } ?>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>