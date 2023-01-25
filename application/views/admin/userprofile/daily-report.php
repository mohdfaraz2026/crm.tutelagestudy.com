<div class="card">
            <div class="card-header">
              <h3 style="color:#cd2122" class="card-title">Daily Report</h3>
            </div>
            <div class="card-body">
              <div class="row tblDiv" style="display:block;">
                <div class="col-md-12 col-lg-12 col-xl-12">
                  <table id="datatables-basic-dailyreport" class="table table-striped">
                    <thead>
                      <tr>
                        <th>S.No.</th>
                        <th>Title.</th>
                        <th>Report</th>
                        <th>File</th>
                        <th>Date</th>
                        <th>Created on</th>
                        <!-- <th>Action</th> -->
                      </tr>
                    </thead>
                    <tbody>
                      <?php
											$i = 1;
											$where = array('empid' => $emp->loginid);
											$list = $this->mm->getAllData7($where, 'tbl_dailyreport');
											foreach ($list as $row) {
											?>
                      <tr id="row<?php echo $row->id; ?>">
                        <td><?php echo $i;
															$i++; ?></td>
                        <td><?php echo $row->title; ?></td>
                        <td><?php echo $row->task; ?></td>
                        <td>
                          <?php if ($row->imgpath == '' || empty($row->imgpath)) { ?>
                          No File Attach
                          <?php } else { ?>
                          <a href="<?php echo $row->imgpath; ?>" target="_blank">view</a> | <a
                            href="<?php echo $row->imgpath; ?>" download>download</a>
                          <?php } ?>
                        </td>
                        <td><?php echo date('d M Y', strtotime($row->task_date)); ?></td>
                        <td><?php echo date('d M Y, h:i A', strtotime($row->created_on)); ?></td>
                      </tr>
                      <?php } ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>