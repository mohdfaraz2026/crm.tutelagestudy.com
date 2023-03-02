<div class="row">
  <div class="col-lg-12 col-xl-12 col-sm-12 order-3 order-lg-1">
    <div class="card">
      <div class="card-header">
        <h4>Shortlist</h4>
      </div>
      <div class="card-body h-100">
        <table class="table table-striped">
          <thead>
            <tr>
              <th>S.N.</th>
              <th>Course Name</th>
              <th>University</th>
              <th>More</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $i = 1;
            $slw = array(
              'stdid' => $student->id,
              'status' => 0
            );
            $sl = $this->mm->getAllData7($slw, 'tbl_shortlist');
            foreach ($sl as $slr) {
              $crsdet = $this->mm->getAllData3('id', $slr->prog_id, 'tbl_ucourses');
              $unidet = $this->mm->getAllData3('id', $crsdet->u_id, 'tbl_universities');
            ?>
              <tr>
                <td><?php echo $i;
                    $i++; ?></td>
                <td><?php echo $crsdet->course_name; ?></td>
                <td><?php echo $unidet->name; ?></td>
                <td>
                  <b>Level : </b><?php echo $crsdet->level; ?><br>
                  <b>Duration : </b><?php echo $crsdet->duration; ?><br>
                  <b>Spcl : </b><?php echo $crsdet->subject; ?><br>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>