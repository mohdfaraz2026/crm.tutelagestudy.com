<div class="card">
  <?php
  $wcmnt = array('std_id' => $this->uri->segment(3));
  $oc = 'userid';
  $ov = 'ASC';
  $gbycmnt = 'userid';
  $allCommenor = $this->mm->getDataByGroupOrder($wcmnt, $oc, $ov, 'lead_followups', $gbycmnt);
  foreach ($allCommenor as $allCommenor) {
    $usrid = $allCommenor->userid;
    $cnsl = $this->mm->getDataById($usrid, 'users');
  ?>
    <div class="card-header">
      <h5 class="card-title mb-0">Comments by <?php echo $cnsl->name; ?></h5>
    </div>
    <div class="card-body">
      <ul class="timeline">
        <?php
        $wl = ['std_id' => $this->uri->segment(3), 'userid' => $allCommenor->userid];
        $tbl = 'lead_followups';
        $sl = $this->mm->getAllData7($wl, $tbl);
        foreach ($sl as $row) {
        ?>
          <li class="timeline-item">
            <strong><?php echo date('d M , Y', strtotime($row->created_on)); ?></strong>
            <p><?php echo $row->comment; ?></p>
          </li>
        <?php } ?>
      </ul>
    </div>
  <?php } ?>
</div>