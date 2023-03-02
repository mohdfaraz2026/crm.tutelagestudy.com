<?php
//$_GET = array_filter($_GET);
$get = '';
foreach ($_GET as $key => $value) {
  $get .= $key . '=' . $value . '&';
}
//echo $get;
if (isset($_SESSION['sa_lpp'])) {
  $limit_per_page = $_SESSION['sa_lpp'];
} else {
  $limit_per_page = '50';
}
if (isset($_SESSION['lead_oc'])) {
  $lead_oc = $_SESSION['lead_oc'];
} else {
  $lead_oc = 'id';
}
if (isset($_SESSION['lead_ov'])) {
  $lead_ov = $_SESSION['lead_ov'];
} else {
  $lead_ov = 'ASC';
}
if (isset($_GET['pn'])) {
  $page_number = $_GET['pn'];
} else {
  $page_number = 1;
}
?>
<div class="row">
  <div class="col-md-12 col-sm-12 col-lg-12">
    <div class="card">
      <?php if (!empty($_SESSION['lsss'])) { ?>
        <div class="card-header">
          <div style="float:left;" class="mb-3">
            <a href="<?php echo base_url("Common/Clear/" . $key . '/' . $this->uri->segment(3) . '/' . $this->uri->segment(1)); ?>" data-toggle="tooltip" class="btn btn-sm btn-outline-ahmed">tag<i class="align-middle" data-feather="x"></i></a>
          </div>
          <div style="float:right;" class="mb-3">
            <?php if (!empty($_SESSION['ls'])) { ?>
              <a href="<?php echo base_url("Common/ClearAll/" . $this->uri->segment(3) . '/' . $this->uri->segment(1)); ?>" data-toggle="tooltip" class="btn btn-sm btn-outline-success loaderClass"> Clear All <i class="align-middle" data-feather="x"></i></a>
            <?php } ?>
          </div>
        </div>
      <?php } ?>
      <div class="card-body">
        <form action="" method="get">
          <div class="row">
            <div class="form-group col-md-2 col-sm-12">
              <label class="form-label" for="website">Country</label>
              <select class="form-control mb-2 mr-sm-2 select2" name="country" id="website" required="">
                <option value="">Select Country</option>
                <?php
                $tbl = 'tbl_website';
                $program = $this->mm->getWebCountry();
                foreach ($program as $row) {
                ?>
                  <option value="<?php echo $row->website; ?>" <?php echo $_GET['country'] == $row->website ? 'Selected' : ''; ?>><?php echo $row->name; ?></option>
                <?php } ?>
              </select>
            </div>
            <div class="form-group col-md-4 col-sm-12">
              <label class="form-label" for="university">Select University</label>
              <select class="form-control select2" data-toggle="select2" id="university" name="university">
                <option value="">Select...</option>
                <?php
                $univ = $this->mm->getUniversityByWebsite($_GET['country']);
                foreach ($univ as $row) {
                ?>
                  <option value="<?php echo $row->uname; ?>" <?php echo $_GET['university'] == $row->uname ? 'Selected' : ''; ?>><?php echo $row->name; ?></option>
                <?php } ?>
              </select>
            </div>
            <div class="form-group col-md-3 col-sm-12">
              <label class="form-label" for="level">Level</label>
              <select class="form-control select2" data-toggle="select2" id="level" name="level" required="">
                <option value="">Select..</option>
                <?php
                $whr1[] = '';
                if (isset($_GET['university']) && !empty($_GET['university'])) {
                  $whr1['uname'] = $_GET['university'];
                }
                if (isset($_GET['country']) && !empty($_GET['country'])) {
                  $whr1['website'] = $_GET['country'];
                }
                $univ = $this->mm->getLevelByUni($whr1);
                foreach ($univ as $row) {
                ?>
                  <option value="<?php echo $row->level; ?>" <?php echo $_GET['level'] == $row->level ? 'Selected' : ''; ?>><?php echo $row->level; ?></option>
                <?php } ?>
              </select>
            </div>
            <div class="form-group col-md-3 col-sm-12">
              <label class="form-label" for="cate">Course Category</label>
              <select class="form-control select2" data-toggle="select2" id="cate" name="cate">
                <option value="">Select..</option>
                <?php
                $where[] = '';
                if (isset($_GET['university']) && !empty($_GET['university'])) {
                  $where['uname'] = $_GET['university'];
                }
                if (isset($_GET['level']) && !empty($_GET['level'])) {
                  $where['level'] = $_GET['level'];
                }
                $sg = $this->mm->getCate($where);
                foreach ($sg as $row) {
                ?>
                  <option value="<?php echo $row->sg_slug; ?>" <?php echo $_GET['cate'] == $row->sg_slug ? 'Selected' : ''; ?>><?php echo $row->sg; ?></option>
                <?php } ?>
              </select>
            </div>
            <div class="form-group col-md-3 col-sm-12">
              <label class="form-label" for="sub_cate">Specialization</label>
              <select class="form-control select2" data-toggle="select2" id="sub_cate" name="sub_cate">
                <option value="">Select..</option>
                <?php
                $whr[] = '';
                if (isset($_GET['university']) && !empty($_GET['university'])) {
                  $whr['uname'] = $_GET['university'];
                }
                if (isset($_GET['level']) && !empty($_GET['level'])) {
                  $whr['level'] = $_GET['level'];
                }
                if (isset($_GET['cate']) && !empty($_GET['cate'])) {
                  $whr['sg_slug'] = $_GET['cate'];
                }
                $sub = $this->mm->getSubCate($whr);
                foreach ($sub as $row) {
                ?>
                  <option value="<?php echo $row->sub_slug; ?>" <?php echo $_GET['sub_cate'] == $row->sub_slug ? 'Selected' : ''; ?>><?php echo $row->subject; ?></option>
                <?php } ?>
              </select>
            </div>
            <div class="form-group col-md-3 col-sm-12">
              <button type="submit" class="btn btn-primary btn-mrg">Apply Filter</button>
              <a style="float:right;" href="<?php echo base_url($this->uri->uri_string()); ?>" class="btn btn-danger btn-mrg">Clear filter</a>
            </div>
          </div>
        </form>
      </div>
    </div>
    <div class="card">
      <?php
      if (!empty($_GET['country']) || !empty($_GET['university']) || !empty($_GET['level']) || !empty($_GET['cate']) || !empty($_GET['sub_cate'])) {
        if (!empty($_GET['country'])) {
          $wd['website'] = $_GET['country'];
        }
        if (!empty($_GET['university'])) {
          $wd['uname'] = $_GET['university'];
        }
        if (!empty($_GET['level'])) {
          $wd['level'] = $_GET['level'];
        }
        if (!empty($_GET['cate'])) {
          $wd['sg_slug'] = $_GET['cate'];
        }
        if (!empty($_GET['sub_cate'])) {
          $wd['sub_slug'] = $_GET['sub_cate'];
        }
        //$wd['id !='] = 0;
        $tbl = 'tbl_ucourses';
        $oc = $lead_oc;
        $ov = $lead_ov;
        $page = is_numeric($page_number) ? ($page_number - 1) : 0;

        $count = $this->mm->getCount($wd, $tbl);
        $sl = $this->mm->getAllData9PerPageByO($limit_per_page, $page * $limit_per_page, $wd, $tbl, $oc, $ov);

        $pn =  $page_number;
        $start = ((($pn - 1) * $limit_per_page) + 1);
        $tp = intval(($count / $limit_per_page));
        if ($pn > $tp) {
          $end = $count;
        } else {
          $end = $start + ($limit_per_page - 1);
        }
      ?>
        <div class="card-header">
          <label>
            Show
            <select name="limit_per_page" id="limit_per_page" class="">
              <option value="10" <?php echo $limit_per_page == '10' ? 'selected' : ''; ?>>10</option>
              <option value="25" <?php echo $limit_per_page == '25' ? 'selected' : ''; ?>>25</option>
              <option value="50" <?php echo $limit_per_page == '50' ? 'selected' : ''; ?>>50</option>
              <option value="100" <?php echo $limit_per_page == '100' ? 'selected' : ''; ?>>100</option>
            </select>
            entries
          </label>
          <div style="float:right;" class="mb-0 hidden-bt">
            <p>Found
              <span><b><?php echo $count; ?></b></span> program.
            </p>
            <!-- <input class="form-control" onkeyup="myNewF()" type="text" id="myInput" placeholder="Search"> -->
          </div>
        </div>
        <div class="card-body">
          <?php
          $i = $start;
          foreach ($sl as $row) {
            $sch = $this->mm->getDataById($row->u_id, 'tbl_universities');
            $alrapp = $this->mm->getCount(['prog_id' => $row->id, 'stdid' => $student->id, 'status' => 1], 'tbl_shortlist');
            if ($alrapp == 0) {
              $cls = 'primary';
              $bval = 'Apply';
            } else {
              $cls = 'success';
              $bval = 'Applied';
            }
          ?>
            <div class="row">
              <div class="col-md-4">
                <h5><a href="javascript:void()"><?php echo $row->course_name; ?></a></h5>
                <p><?php echo $sch->name; ?></p>
                <?php echo $row->level; ?><br>
                <?php echo $row->sg; ?><br>
                <?php echo $row->subject; ?>
              </div>
              <div class="col-md-6">
                <div class="row">
                  <div class="col-md-4">
                    <b>Intake : </b><?php echo $row->intake; ?>
                  </div>
                  <div class="col-md-4">
                    <b>Mode : </b><?php echo $row->study_mode; ?>
                  </div>
                  <div class="col-md-4">
                    <b>Duration : </b><?php echo $row->duration; ?>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <h5>Application Fees</h5>
                    <b><?php echo number_format($row->application_fee); ?></b>
                  </div>
                  <div class="col-md-6">
                    <h5>Tution Fees</h5>
                    <b><?php echo number_format($row->tutions_fee); ?></b>
                  </div>
                </div>
              </div>
              <div class="col-md-2">
                <button id="applyCrsBtn<?php echo $row->id; ?>" onclick="applyCourse('<?php echo $row->website; ?>','<?php echo $row->id; ?>')" class="btn btn-sm btn-<?php echo $cls; ?>"><?php echo $bval; ?></button>
              </div>
            </div>
            <hr>
          <?php } ?>

        </div>
        <?php if ($count > 0) { ?>
          <div class="card-body">
            <div style="float:left;" class="mb-3">
              <?php echo 'Showing ' . $start . ' to ' . $end . ' of ' . $count . ' entries'; ?>
            </div>
            <div style="float:right;" class="mb-3">
              <?php
              $segment4 = $page_number;
              $tp = ceil($count / $limit_per_page);
              $ppage = $segment4 - 1;
              $npage = $segment4 + 1;
              $b1 = $segment4 - 2;
              $b2 = $segment4 - 1;
              $b3 = $segment4;
              $b4 = $segment4 + 1;
              $b5 = $segment4 + 2;
              ?>
              <ul class="pagination pagination-md">
                <?php if ($ppage > 0) { ?>
                  <li class="page-item"><a class="page-link " href="javascript:void()" onclick="myfunction(<?php echo $ppage; ?>)"><i class="fas fa-angle-left"></i></a></li>
                <?php } ?>

                <?php if ($b1 > 0) { ?>
                  <li class="page-item"><a class="page-link " href="javascript:void()" onclick="myfunction(<?php echo $b1; ?>)"><?php echo $b1; ?></a></li>
                <?php } ?>
                <?php if ($b2 > 0) { ?>
                  <li class="page-item"><a class="page-link " href="javascript:void()" onclick="myfunction(<?php echo $b2; ?>)"><?php echo $b2; ?></a></li>
                <?php } ?>
                <?php if ($b3 > 0) { ?>
                  <li class="page-item active"><a class="page-link " href="javascript:void()" onclick="myfunction(<?php echo $b3; ?>)"><?php echo $b3; ?></a></li>
                <?php } ?>
                <?php if ($b4 <= $tp) { ?>
                  <li class="page-item"><a class="page-link " href="javascript:void()" onclick="myfunction(<?php echo $b4; ?>)"><?php echo $b4; ?></a></li>
                <?php } ?>
                <?php if ($b5 <= $tp) { ?>
                  <li class="page-item"><a class="page-link " href="javascript:void()" onclick="myfunction(<?php echo $b5; ?>)"><?php echo $b5; ?></a></li>
                <?php } ?>
                <?php if ($npage <= $tp) { ?>
                  <li class="page-item"><a class="page-link " href="javascript:void()" onclick="myfunction(<?php echo $npage; ?>)"><i class="fas fa-angle-right"></i></a></li>
                <?php } ?>
                <select name="c_pagenum" id="c_pagenum" onchange="myfunction(this.value)">
                  <?php for ($i = 1; $i <= $tp; $i++) { ?>
                    <option value="<?php echo $i; ?>" <?php echo $i == $page_number ? 'selected' : ''; ?>><?php echo $i; ?></option>
                  <?php } ?>
                </select>
              </ul>
            </div>
          </div>
        <?php } ?>
      <?php } else { ?>
        <div class="card-body">
          <center>
            <h2>Apply filter to get data.</h2>
          </center>
        </div>
      <?php } ?>
    </div>
  </div>
</div>
<script>
  $(document).ready(function() {
    $('#website').change(function() {
      var website = $('#website').val();
      //alert(website);
      if (website != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/getUniversityByWebsite",
          method: "POST",
          data: {
            website: website
          },
          success: function(data) {
            //alert(data);
            $('#university').html(data);
          }
        });
      }
    });
    $('#university,#website').change(function() {
      var uname = $('#university').val();
      var website = $('#website').val();
      //if (uname != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/getLevelByUni",
        method: "POST",
        data: {
          uname: uname,
          website: website,
        },
        success: function(data) {
          $('#level').html(data);
        }
      });
      //}
    });
    $('#level,#university').change(function() {
      var level = $('#level').val();
      var uname = $('#university').val();
      if (level != '' || uname != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/getCate",
          method: "POST",
          data: {
            level: level,
            uname: uname,
          },
          success: function(data) {
            $('#cate').html(data);
          }
        });
      }
    });
    $('#cate,#level,#university').change(function() {
      var level = $('#level').val();
      var uname = $('#university').val();
      var sg_slug = $('#cate').val();
      $.ajax({
        url: "<?php echo base_url(); ?>Common/getSubCate",
        method: "POST",
        data: {
          level: level,
          uname: uname,
          sg_slug: sg_slug,
        },
        success: function(data) {
          $('#sub_cate').html(data);
        }
      });
    });

    $('#limit_per_page').change(function() {
      var sv = $('#limit_per_page').val();
      var sn = 'sa_lpp';
      if (sv != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/setSession",
          method: "POST",
          data: {
            sv: sv,
            sn: sn,
          },
          success: function(data) {
            location.reload(true);
          }
        });
      }
    });
    $('#lead_oc').change(function() {
      var sv = $('#lead_oc').val();
      var sn = 'lead_oc';
      if (sv != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/setSession",
          method: "POST",
          data: {
            sn: sn,
            sv: sv,
          },
          success: function(data) {
            location.reload(true);
          }
        });
      }
    });
    $('#lead_ov').change(function() {
      var sv = $('#lead_ov').val();
      var sn = 'lead_ov';
      if (sv != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/setSession",
          method: "POST",
          data: {
            sn: sn,
            sv: sv,
          },
          success: function(data) {
            location.reload(true);
          }
        });
      }
    });
  });

  function myfunction(pn) {
    if (pn != '') {
      window.open('<?php echo base_url($this->uri->uri_string() . '/?' . $get . 'pn='); ?>' + pn, '_SELF');
    }
  }

  function applyCourse(website, prog_id) {
    $('#applyCrsBtn' + prog_id).removeClass('btn btn-sm btn-primary').addClass('btn btn-sm btn-info');
    $('#applyCrsBtn' + prog_id).text('applying...');
    var stdid = '<?php echo $student->id; ?>';
    var std_name = '<?php echo $student->name; ?>';
    //alert(website + ' , ' + prog_id + ' , ' + program + ' , ' + university + ' , ' + stdid);
    $.ajax({
      url: "<?php echo base_url(); ?>Common/applyCourse",
      method: "POST",
      data: {
        website: website,
        prog_id: prog_id,
        stdid: stdid,
        std_name: std_name,
      },
      success: function(data) {
        $('#applyCrsBtn' + prog_id).removeClass('btn btn-sm btn-info').addClass('btn btn-sm btn-success');
        $('#applyCrsBtn' + prog_id).text('Applied');
        //alert(data);
        if (data == 'success') {
          var msg = 'Applied successfully.';
          var ty = 'success';
        }
        if (data == 'failed') {
          var msg = 'Request Failed.';
          var ty = 'error';
        }
        if (data == 'applied') {
          var msg = 'Already applied.';
          var ty = 'warning';
        }
        showToast(msg, ty);
      }
    });
  }

  function showToast(msg, ty) {
    var message = msg;
    var title = '';
    var type = ty;
    toastr[type](message, title, {
      positionClass: 'toast-top-center',
      closeButton: 'checked',
      progressBar: 'checked',
      newestOnTop: 'checked',
      rtl: $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl',
      timeOut: '5000'
    });
  }
</script>