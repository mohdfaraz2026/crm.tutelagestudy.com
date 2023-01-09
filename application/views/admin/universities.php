<?php
if (isset($_SESSION['bu_limit_per_page'])) {
	$limit_per_page = $_SESSION['bu_limit_per_page'];
} else {
	$limit_per_page = '10';
}
?>
<main class="content">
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
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header" style="background-color:#fff">
            <h5 style="font-size:20px;color:#cd2122" class="card-title">
              <?php
							echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add';
							?> University
              <div style="display:block;float:right;" class="mb-3">
                <button id="show" data-toggle="tooltip" class="btn btn-outline-danger btn-sm plus" title="Maximize"><i
                    class="align-middle" data-feather="maximize"></i></button>
                <button style="display:none;" id="hide" data-toggle="tooltip"
                  class="btn btn-outline-danger btn-sm minus" title="Minimize"><i class="align-middle"
                    data-feather="minimize"></i></button>
              </div>
            </h5>
          </div>
          <div class="card-body mydiv" style="display:<?php echo $this->uri->segment(3) == 'update' ? '' : 'none'; ?>;">
            <form
              action="<?php echo base_url() ?>/<?php echo $this->uri->segment(3) == 'update' ? 'Admin/updateUniversities/' . $this->uri->segment(5) : 'Admin/addUniversities'; ?>"
              method="post" enctype="multipart/form-data">
              <?php if ($this->uri->segment(3) == 'update') { ?>
              <input type="hidden" name="id" value="<?php echo $this->uri->segment(4); ?>">
              <?php } ?>
              <div class="row">
                <div class="form-group col-md-3">
                  <label class="form-label " for="name">Name</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="name" name="name" placeholder="Enter Name"
                    value="<?php echo $this->uri->segment(3) == 'update' ? $rec->name : ''; ?>" required>
                </div>
                <div class="form-group col-md-3">
                  <label class="form-label sr-onl" for="country">Country</label>
                  <select class="form-control select2 mb-2 mr-sm-2" data-toggle="select2" id="country" name="country">
                    <option value="">Select Country..</option>
                    <?php
										$oc = 'name';
										$ov = 'ASC';
										$tbl = 'tbl_country';
										$groupby = 'name';
										$country = $this->mm->getDataByGroup3($oc, $ov, $tbl, $groupby);
										foreach ($country as $row) {
										?>
                    <option value="<?php echo $row->name; ?>"
                      <?php echo $row->name == $rec->country ? 'Selected' : ''; ?>><?php echo $row->name; ?></option>
                    <?php } ?>
                  </select>
                </div>
                <div class="form-group col-md-3">
                  <label class="form-label sr-onl" for="intake">Intake</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="intake" name="intake"
                    placeholder="Enter Intake"
                    value="<?php echo $this->uri->segment(3) == 'update' ? $rec->intake : ''; ?>" required>
                </div>
                <div class="form-group col-md-3">
                  <label class="form-label" for="files">Upload Logo</label>
                  <input type="file" onChange="validateLogo(this.value)" class="form-control mb-2 mr-sm-2 files"
                    id="files" name="files" value="" multiple
                    <?php echo $this->uri->segment(3) == 'update' ? '' : 'required'; ?>>
                  <span id="logoSizeError" style="color:#000;font-weight:700"></span><span id="logoExtError"
                    style="color:#000;font-weight:700"></span>
                </div>
                <div class="form-group col-md-3">
                  <label class="form-label " for="location">Location</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="location" name="location"
                    placeholder="Enter location"
                    value="<?php echo $this->uri->segment(3) == 'update' ? $rec->location : ''; ?>">
                </div>
                <div class="form-group col-md-3">
                  <label class="form-label " for="founded">Founded</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="founded" name="founded"
                    placeholder="Enter founded"
                    value="<?php echo $this->uri->segment(3) == 'update' ? $rec->founded : ''; ?>">
                </div>
                <div class="form-group col-md-3">
                  <label class="form-label sr-onl" for="rank">Rank</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="rank" name="rank" placeholder="Enter Rank"
                    value="<?php echo $this->uri->segment(3) == 'update' ? $rec->rank : ''; ?>">
                </div>
                <div class="form-group col-md-3">
                  <label class="form-label sr-onl" for="inst_type">Institute type</label>
                  <select class="form-control mb-2 mr-sm-2 select2" id="inst_type" name="inst_type"
                    placeholder="Select Institute Type" required>
                    <option value="">Select University Type..</option>
                    <option <?php echo $rec->inst_type == 'Public University' ? 'Selected' : ''; ?>>Public University
                    </option>
                    <option <?php echo $rec->inst_type == 'Private University' ? 'Selected' : ''; ?>>Private University
                    </option>
                    <option <?php echo $rec->inst_type == 'Foreign University' ? 'Selected' : ''; ?>>Foreign University
                    </option>
                  </select>
                </div>
                <div class="form-group col-md-5">
                  <label class="form-label sr-onl" for="email">Emal</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="email" name="email" placeholder="Enter email"
                    value="<?php echo $this->uri->segment(3) == 'update' ? $rec->email : ''; ?>">
                </div>
                <div class="form-group col-md-7">
                  <label class="form-label sr-onl" for="cc">CC Emal</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="cc" name="cc" placeholder="Enter cc"
                    value="<?php echo $this->uri->segment(3) == 'update' ? $rec->cc : ''; ?>">
                </div>
                <div class="form-group col-md-12">
                  <label class="form-label sr-onl" for="about">About</label>
                  <textarea rows="8" class="form-control mb-2 mr-sm-2" id="about" name="about"
                    placeholder="Enter Paragraph"><?php echo $this->uri->segment(3) == 'update' ? $rec->about : ''; ?></textarea>
                </div>
                <div class="form-group col-md-12">
                  <label class="form-label sr-onl" for="post_graduation_work_permit">Post graduation work permit</label>
                  <textarea rows="8" class="form-control mb-2 mr-sm-2" id="post_graduation_work_permit"
                    name="post_graduation_work_permit"
                    placeholder="Enter Paragraph"><?php echo $this->uri->segment(3) == 'update' ? $rec->post_graduation_work_permit : ''; ?></textarea>
                </div>
                <div class="form-group col-md-12">
                  <label class="form-label sr-onl" for="internship_participation">Internship Participation</label>
                  <textarea rows="8" class="form-control mb-2 mr-sm-2" id="internship_participation"
                    name="internship_participation"
                    placeholder="Enter Paragraph"><?php echo $this->uri->segment(3) == 'update' ? $rec->internship_participation : ''; ?></textarea>
                </div>
                <div class="form-group col-md-12">
                  <label class="form-label sr-onl" for="work_while_studying">work while studying</label>
                  <textarea rows="8" class="form-control mb-2 mr-sm-2" id="work_while_studying"
                    name="work_while_studying"
                    placeholder="Enter Paragraph"><?php echo $this->uri->segment(3) == 'update' ? $rec->work_while_studying : ''; ?></textarea>
                </div>
                <div class="form-group col-md-12">
                  <label class="form-label sr-onl" for="offer_later">Offer latter</label>
                  <textarea rows="8" class="form-control mb-2 mr-sm-2" id="offer_later" name="offer_later"
                    placeholder="Enter Paragraph"><?php echo $this->uri->segment(3) == 'update' ? $rec->offer_later : ''; ?></textarea>
                </div>
                <div class="form-group col-md-12">
                  <label class="form-label sr-onl" for="accommodations">Accommodations</label>
                  <textarea rows="8" class="form-control mb-2 mr-sm-2" id="accommodations" name="accommodations"
                    placeholder="Enter Paragraph"><?php echo $this->uri->segment(3) == 'update' ? $rec->accommodations : ''; ?></textarea>
                </div>
              </div>
              <hr>
              <br>
              <h4>Total Fees (Only for dynamic Landing page)</h4><br>
              <div class="row">
                <div class="form-group col-md-3">
                  <label class="form-label sr-onl" for="type1">Type</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="type1" name="type1" placeholder="Enter Type"
                    value="<?php echo $this->uri->segment(3) == 'update' ? $rec->type1 : ''; ?>">
                </div>
                <div class="form-group col-md-3">
                  <label class="form-label sr-onl" for="amount1">Amount</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="amount1" name="amount1"
                    placeholder="Enter Amount"
                    value="<?php echo $this->uri->segment(3) == 'update' ? $rec->amount1 : ''; ?>">
                </div>
                <div class="form-group col-md-3">
                  <label class="form-label sr-onl" for="type2">Type</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="type2" name="type2" placeholder="Enter Type"
                    value="<?php echo $this->uri->segment(3) == 'update' ? $rec->type2 : ''; ?>">
                </div>
                <div class="form-group col-md-3">
                  <label class="form-label sr-onl" for="amount2">Amount</label>
                  <input type="text" class="form-control mb-2 mr-sm-2" id="amount2" name="amount2"
                    placeholder="Enter Amount"
                    value="<?php echo $this->uri->segment(3) == 'update' ? $rec->amount2 : ''; ?>">
                </div>
              </div>
              <div class="row">
                <div class="form-group col-md-4">
                  <button type="submit" class="btn btn-primary mb-2">
                    <?php
										echo $this->uri->segment(3) == 'update' ? 'Update' : 'Add';
										?>
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
        <div class="card">
          <div class="card-body">
            <form action="<?php echo base_url('Admin/Universities'); ?>" method="get">
              <div class="row">
                <div class="form-group col-md-6 col-sm-12">
                  <label class="form-label sr-only" for="search">Keyword</label>
                  <input placeholder="search by Name , Country" type="text" name="search" id="search"
                    class="form-control" required="">
                </div>
                <div class="form-group col-md-6 col-sm-12">
                  <button type="submit" class="btn btn-primary mb-2">Search</button>
                  <button onclick="window.location.href = '<?php echo base_url($this->uri->uri_string()); ?>';"
                    type="button" class="btn btn-warning mb-2">Reset</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Universities List</h5>
          </div>
          <div class="card-header">
            <label>
              Show
              <select name="limit_per_page" id="limit_per_page" class=" ">
                <option value="10" <?php echo $limit_per_page == '10' ? 'selected' : ''; ?>>10</option>
                <option value="25" <?php echo $limit_per_page == '25' ? 'selected' : ''; ?>>25</option>
                <option value="50" <?php echo $limit_per_page == '50' ? 'selected' : ''; ?>>50</option>
                <option value="100" <?php echo $limit_per_page == '100' ? 'selected' : ''; ?>>100</option>
                <option value="200" <?php echo $limit_per_page == '200' ? 'selected' : ''; ?>>200</option>
                <option value="500" <?php echo $limit_per_page == '500' ? 'selected' : ''; ?>>500</option>
              </select>
              entries
            </label>
            <div style="float:right;" class="mb-0">
              <input onkeyup="myNewF()" type="text" id="myInput" placeholder="Search"
                class="form-control mb-2 mr-sm-2 select2">
            </div>
          </div>
          <form name="actionForm" action="<?php echo base_url('Admin/BulkAction/'); ?>" method="post"
            enctype="multipart/form-data" id="bigForm" />
          <div class="card-body">
            <table id="" class="table table-striped" style="width:100%">
              <thead>
                <tr>
                  <th><input type="checkbox" name="check_all" id="check_all" value="" /></th>
                  <th>S.No.</th>
                  <th>Logo</th>
                  <th>Name</th>
                  <th>Country</th>
                  <th>Intake</th>
                  <th>Total Fees</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
								if (isset($_GET['search'])) {
									$key = $_GET['search'];
									$wd = '(name like"%' . $key . '%" or country like "%' . $key . '%")';
								} else {
									if (isset($_SESSION['uni_website'])) {
										$wd['website'] = $_SESSION['uni_website'];
									}
									$wd['id !='] = 0;
								}
								$tbl = 'tbl_universities';
								$oc = 'id';
								$ov = 'DESC';
								if (isset($_SESSION['bu_page_number'])) {
									$page_number = $_SESSION['bu_page_number'];
								} else {
									$page_number = 1;
								}

								$page = is_numeric($page_number) ? ($page_number - 1) : 0;
								$count = $this->mm->getCount($wd, $tbl);
								//$sl = $this->mm->getAllData9PerPage($limit_per_page, $page*$limit_per_page,$wd,$tbl);
								$sl = $this->mm->getAllData9PerPageByO($limit_per_page, $page * $limit_per_page, $wd, $tbl, $oc, $ov);

								if ($page_number == '') {
									$pn = 1;
								} else {
									$pn =  $page_number;
								}
								$start = ((($pn - 1) * $limit_per_page) + 1);
								$tp = intval(($count / $limit_per_page));
								if ($pn > $tp) {
									$end = $count;
								} else {
									$end = $start + ($limit_per_page - 1);
								}
								$i = $start;
								foreach ($sl as $row) {
									$tbl2d = 'tbl_brochure';
									$where = array('uid' => $row->id);
									$numoflead = $this->mm->getCount($where, $tbl2d);
								?>
                <tr>
                  <td><input type="checkbox" name="selected_id[]" class="checkbox" value="<?php echo $row->id; ?>" />
                  </td>
                  <td><?php echo $i;
												$i++; ?></td>
                  <td>
                    <img src="<?php echo base_url('assets/uploadFiles/study/'); ?><?php echo $row->imgpath; ?>"
                      height="50" width="50">
                  </td>
                  <td>
                    <?php echo $row->name; ?><br>
                    <?php echo $row->email; ?><br>
                    <?php echo $row->cc; ?>
                  </td>
                  <td><?php echo $row->country; ?></td>
                  <td><?php echo $row->intake; ?></td>
                  <td>
                    <?php echo $row->type1; ?> : <?php echo $row->amount1; ?><br>
                    <?php echo $row->type2; ?> : <?php echo $row->amount2; ?>
                  </td>
                  <!-- <td><?php echo $row->views; ?></td>
										<td><?php echo $row->city; ?></td>
										<td><?php echo $row->rank; ?></td>
										<td><img src="<?php echo base_url('assets/uploadFiles/study') ?>/<?php echo $row->imgpath; ?>" height="100" width="100"></td>
										<td>
											<img src="<?php echo base_url('assets/uploadFiles/study') ?>/<?php echo $row->bannerpath; ?>" height="100" width="100">
											
										</td>
										<td><?php echo $row->inst_type; ?></td>
										<td>
											<button type="button" class="btn btn-outline-warning btn-sm" data-toggle="modal" title="Click to view" data-target="#courseOverview<?php echo $row->id; ?>">
					              view
					            </button>
											<div class="modal fade" id="courseOverview<?php echo $row->id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
												<div class="modal-dialog modal-dialog-centered" role="document">
													<div class="modal-content">
														<div class="modal-header">
															<h5 class="modal-title">Short Note</h5>
															<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					                      <span aria-hidden="true">&times;</span>
					                    </button>
														</div>
														<div class="modal-body m-3">
															<p class="mb-0"><?php echo $row->shortnote; ?></p>
														</div>
														<div class="modal-footer">
															<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
															
														</div>
													</div>
												</div>
											</div>
										</td>
										<td>
											<a href="<?php echo base_url("Admin/changeHomeView") ?>/<?php echo $row->id; ?>/<?php echo $row->homeview == '1' ? '0' : '1'; ?>" data-toggle="tooltip" title="Click to Change Status">
											<?php if ($row->homeview == 1) { ?>
											<span class="badge badge-success">On</span>
											<?php } elseif ($row->homeview == 0) { ?>
											<span class="badge badge-danger">Off</span>
											<?php } ?>
											</a>
										</td> -->
                  <td>
                    <a onclick="return confirm('Are you sure?')"
                      href="<?php echo base_url("Admin/DeleteUniversities/") ?><?php echo $row->id; ?>/<?php echo $row->imgpath; ?>"
                      data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle"
                        data-feather="trash"></i></a>
                    <a href="<?php echo base_url("Admin/Universities") ?>/update/<?php echo $row->id; ?>/<?php echo $row->imgpath; ?>"
                      data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle"
                        data-feather="edit"></i></a>
                    <a href="<?php echo base_url("Admin/Brochure/" . $row->id) ?>" data-toggle="tooltip"
                      class="btn btn-outline-faraz btn-sm" title="Upload files."><i class="align-middle"
                        data-feather="plus"></i></a>
                  </td>
                </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
          <div class="card-body">
            <div style="float:left;" class="mb-3">
              <?php echo 'Showing ' . $start . ' to ' . $end . ' of ' . $count . ' entries'; ?>
            </div>
            <div style="float:right;" class="mb-3">
              <?php
							if ($page_number == '') {
								$segment4 = 1;
							} else {
								$segment4 = $page_number;
							}
							$count;
							$tp = intval(($count / $limit_per_page) + 1);

							$b1 = $segment4 - 2;
							$ppage = $b1 - 1;
							$b2 = $segment4 - 1;
							$b3 = $segment4;
							$b4 = $segment4 + 1;
							$b5 = $segment4 + 2;
							$npage = $b5 + 1;
							?>
              <ul class="pagination pagination-md">
                <?php if ($ppage > 0) { ?>
                <li class="page-item"><a class="page-link loaderClass" href="javascript:void()"
                    onclick="setPageNumberForAll(<?php echo $ppage; ?>)"><i class="fas fa-angle-left"></i></a></li>
                <?php } ?>

                <?php if ($b1 > 0) { ?>
                <li class="page-item"><a class="page-link loaderClass" href="javascript:void()"
                    onclick="setPageNumberForAll(<?php echo $b1; ?>)"><?php echo $b1; ?></a></li>
                <?php } ?>
                <?php if ($b2 > 0) { ?>
                <li class="page-item"><a class="page-link loaderClass" href="javascript:void()"
                    onclick="setPageNumberForAll(<?php echo $b2; ?>)"><?php echo $b2; ?></a></li>
                <?php } ?>
                <?php if ($b3 > 0) { ?>
                <li class="page-item active"><a class="page-link loaderClass" href="javascript:void()"
                    onclick="setPageNumberForAll(<?php echo $b3; ?>)"><?php echo $b3; ?></a></li>
                <?php } ?>
                <?php if ($b4 <= $tp) { ?>
                <li class="page-item"><a class="page-link loaderClass" href="javascript:void()"
                    onclick="setPageNumberForAll(<?php echo $b4; ?>)"><?php echo $b4; ?></a></li>
                <?php } ?>
                <?php if ($b5 <= $tp) { ?>
                <li class="page-item"><a class="page-link loaderClass" href="javascript:void()"
                    onclick="setPageNumberForAll(<?php echo $b5; ?>)"><?php echo $b5; ?></a></li>
                <?php } ?>
                <?php if ($npage <= $tp) { ?>
                <li class="page-item"><a class="page-link loaderClass" href="javascript:void()"
                    onclick="setPageNumberForAll(<?php echo $npage; ?>)"><i class="fas fa-angle-right"></i></a></li>
                <?php } ?>
              </ul>
            </div>
          </div>
          <div class="card-body">
            <div style="display:none;float:left;width:100%" class="mb-3" id="submitBtn">
              <a onclick="showAgentBtnDiv()" href="javascript:void()" data-toggle="tooltip"
                class="btn btn-outline-faraz" title="Asign to Agent">Asign to Agent <i class="align-middle"
                  data-feather="move"></i></a>
              <a onclick="showCnslrBtnDiv()" href="javascript:void()" data-toggle="tooltip"
                class="btn btn-outline-faraz" title="Asign to counsellor" value="moveto">Asign to Counsellor <i
                  class="align-middle" data-feather="move"></i></a>
              <a onclick="showFrnchBtnDiv()" href="javascript:void()" data-toggle="tooltip"
                class="btn btn-outline-faraz" title="Asign to Franchise" value="moveto">Asign to Franchise <i
                  class="align-middle" data-feather="move"></i></a>
              <a onclick="showlpBtnDiv()" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-faraz"
                title="Asign to Landing Page" value="moveto">Asign to Landing Page <i class="align-middle"
                  data-feather="move"></i></a>
            </div>
            <div style="display:none;float:left;width:100%" class="mb-3" id="lpBtnDiv">
              <?php
							$cnslr = $this->mm->getAllData7(array('id !=' => '0'), 'tbl_landingpage');
							foreach ($cnslr as $cnslr) {
							?>
              <a onclick="ajaxAsignUni('<?php echo $cnslr->id; ?>')" href="javascript:void()"
                id="<?php echo $cnslr->id; ?>" data-toggle="tooltip" class="btn btn-outline-warning loaderClass">
                <?php echo ucwords($cnslr->name); ?></a>
              <?php } ?>
            </div>
            <div style="display:none;float:left;width:100%" class="mb-3" id="CnslrBtnDiv">
              <?php
							$cnslr = $this->mm->getAllData7(array('role' => 'counsellor'), 'users');
							foreach ($cnslr as $cnslr) {
							?>
              <a onclick="AsignBrochure('<?php echo $cnslr->id; ?>')" href="javascript:void()"
                id="<?php echo $cnslr->id; ?>" data-toggle="tooltip" class="btn btn-outline-warning loaderClass">
                <?php echo ucwords($cnslr->name); ?></a>
              <?php } ?>
            </div>
            <div style="display:none;float:left;width:100%" class="mb-3" id="FrnchBtnDiv">
              <?php
							$cnslr = $this->mm->getAllData7(array('role' => 'franchise'), 'users');
							foreach ($cnslr as $cnslr) {
							?>
              <a onclick="AsignBrochuretoFrnch('<?php echo $cnslr->id; ?>')" href="javascript:void()"
                id="fr<?php echo $cnslr->id; ?>" data-toggle="tooltip" class="btn btn-outline-warning">
                <?php echo ucwords($cnslr->name); ?></a>
              <?php } ?>
            </div>
            <div style="display:none;float:left;width:100%" class="mb-3" id="AgentBtnDiv">
              <?php
							$cnslr = $this->mm->getAllData7(array('id !=' => '0'), 'tbl_agent');
							foreach ($cnslr as $cnslr) {
							?>
              <a onclick="AsignBrochuretoAgent('<?php echo $cnslr->id; ?>')" href="javascript:void()"
                id="ag<?php echo $cnslr->id; ?>" data-toggle="tooltip" class="btn btn-outline-warning">
                <?php echo ucwords($cnslr->name); ?></a>
              <?php } ?>
            </div>
          </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>
<script>
CKEDITOR.replace('about');
CKEDITOR.replace('post_graduation_work_permit');
CKEDITOR.replace('internship_participation');
CKEDITOR.replace('work_while_studying');
CKEDITOR.replace('offer_later');
CKEDITOR.replace('accommodations');

function ajaxAsignUni(clr_id) {
  var users_arr = [];
  $(".checkbox:checked").each(function() {
    var userid = $(this).val();
    //$('#showImgPath').text(userid);
    users_arr.push(userid);
  });
  //alert(users_arr);
  $.ajax({
    url: '<?= base_url() ?>/Admin/ajaxAsignUni',
    type: 'post',
    data: {
      ids: users_arr,
      clr_id: clr_id
    },
    success: function(response) {
      $("#" + clr_id).attr("class", "btn btn-success");
      //location.reload(true);
    }
  });
}

function showlpBtnDiv() {
  $('#lpBtnDiv').toggle();
}

function showAgentBtnDiv() {
  $('#AgentBtnDiv').toggle();
}

function validateLogo(file) {
  var ext = file.split(".");
  ext = ext[ext.length - 1].toLowerCase();
  var arrayExtensions = ["jpg", "jpeg", "png"];

  if (arrayExtensions.lastIndexOf(ext) == -1) {
    //alert("Wrong extension type.");
    $("#logoExtError").html("<p style='color:#FF0000'>Wrong extension type. Only jpg , jpeg and png allowed.</p>");
    $(".files").val("");
  } else {
    $("#logoExtError").html("");
  }
}

function validateBanner(file) {
  var ext = file.split(".");
  ext = ext[ext.length - 1].toLowerCase();
  var arrayExtensions = ["jpg", "jpeg", "png"];

  if (arrayExtensions.lastIndexOf(ext) == -1) {
    //alert("Wrong extension type.");
    $("#bannerExtError").html("<p style='color:#FF0000'>Wrong extension type. Only jpg , jpeg and png allowed.</p>");
    $(".files").val("");
  } else {
    $("#bannerExtError").html("");
  }
}

$(document).ready(function() {
  $("#files").change(function() {
    $("#logoSizeError").html("");
    $(".files").css("border-color", "#F0F0F0");
    var file_size = $('#files')[0].files[0].size;
    if (file_size > 204800) {
      $("#logoSizeError").html("<p style='color:#FF0000'>File should not be more than of 200kb.</p>");
      $(".files").css("border-color", "#FF0000");
      $(".files").val("");
      return false;
    }
    return true;
  });
  $("#files2").change(function() {
    $("#bannerSizeError").html("");
    $(".files2").css("border-color", "#F0F0F0");
    var file_size = $('#files2')[0].files[0].size;
    if (file_size > 512000) {
      $("#bannerSizeError").html("<p style='color:#FF0000'>File should not be more than of 500kb.</p>");
      $(".files2").css("border-color", "#FF0000");
      $(".files2").val("");
      return false;
    }
    return true;
  });
});

$(document).ready(function() {
  $('#agentidlist').change(function() {
    var agentidlist = $('#agentidlist').val();
    if (agentidlist != '') {
      $('#autab').show();
    } else {
      $('#autab').hide();
    }
  });
});

function AsignBrochuretoFrnch(clr_id) {
  //alert(clr_id);
  var users_arr = [];
  $(".checkbox:checked").each(function() {
    var userid = $(this).val();
    //$('#showImgPath').text(userid);
    users_arr.push(userid);
  });
  // alert(users_arr);
  $.ajax({
    url: '<?= base_url() ?>/Admin/AsignBrochuretoFrnch',
    type: 'post',
    data: {
      ids: users_arr,
      clr_id: clr_id
    },
    success: function(response) {
      $("#fr" + clr_id).attr("class", "btn btn-success");
      //location.reload(true);
    }
  });
}

function AsignBrochuretoAgent(clr_id) {
  //alert(clr_id);
  var users_arr = [];
  $(".checkbox:checked").each(function() {
    var userid = $(this).val();
    //$('#showImgPath').text(userid);
    users_arr.push(userid);
  });
  // alert(users_arr);
  $.ajax({
    url: '<?= base_url() ?>/Admin/AsignBrochuretoAgent',
    type: 'post',
    data: {
      ids: users_arr,
      clr_id: clr_id
    },
    success: function(response) {
      $("#ag" + clr_id).attr("class", "btn btn-success");
      //location.reload(true);
    }
  });
}

function AsignBrochure(clr_id) {
  //alert(clr_id);
  var users_arr = [];
  $(".checkbox:checked").each(function() {
    var userid = $(this).val();
    //$('#showImgPath').text(userid);
    users_arr.push(userid);
  });
  // alert(users_arr);
  $.ajax({
    url: '<?= base_url() ?>/Admin/AsignBrochure',
    type: 'post',
    data: {
      ids: users_arr,
      clr_id: clr_id
    },
    success: function(response) {
      $("#" + clr_id).attr("class", "btn btn-success");
      //location.reload(true);
    }
  });
}

function showCnslrBtnDiv() {
  $('#CnslrBtnDiv').toggle();
}

function showFrnchBtnDiv() {
  $('#FrnchBtnDiv').toggle();
}

function setPageNumberForAll(val) {
  var name = 'bu_page_number';
  if (val != '') {
    $.ajax({
      url: "<?php echo base_url(); ?>Admin/setPageNumberForAll",
      method: "POST",
      data: {
        name: name,
        val: val
      },
      success: function(data) {
        location.reload(true);
      }
    });
  }
}
$(document).ready(function() {
  $('#limit_per_page').change(function() {
    var name = 'bu_limit_per_page';
    var pnn = 'bu_page_number';
    var lpp = $('#limit_per_page').val();
    if (lpp != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Admin/setLimitPerPage",
        method: "POST",
        data: {
          lpp: lpp,
          pnn: pnn,
          name: name
        },
        success: function(data) {
          location.reload(true);
        }
      });
    }
  });
});

function myNewF() {
  var input, filter, table, tr, td, i, txtValue;
  input = document.getElementById("myInput");
  filter = input.value.toUpperCase();
  table = document.getElementById("myTable");
  tr = table.getElementsByTagName("tr");
  for (i = 0; i < tr.length; i++) {
    td = tr[i].getElementsByTagName("td")[3];
    if (td) {
      txtValue = td.textContent || td.innerText;
      if (txtValue.toUpperCase().indexOf(filter) > -1) {
        tr[i].style.display = "";
      } else {
        tr[i].style.display = "none";
      }
    }
  }
}
$(document).ready(function() {
  $('#check_all').on('click', function() {
    if (this.checked) {
      $('.checkbox').each(function() {
        this.checked = true;
      });
    } else {
      $('.checkbox').each(function() {
        this.checked = false;
      });
    }
  });
  $('.checkbox').on('click', function() {
    if ($('.checkbox:checked').length == $('.checkbox').length) {
      $('#check_all').prop('checked', true);
    } else {
      $('#check_all').prop('checked', false);
    }
  });
  $('.checkbox').on('click', function() {
    if ($('.checkbox:checked').length > 0) {
      $('#submitBtn').show();
    } else {
      $('#submitBtn').hide();
      $('#CnslrBtnDiv').hide();
    }
  });
  $('#check_all').on('click', function() {
    if ($('.checkbox:checked').length > 0) {
      $('#submitBtn').show();
    } else {
      $('#submitBtn').hide();
      $('#CnslrBtnDiv').hide();
    }
  });
});
</script>