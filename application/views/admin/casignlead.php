<?php
$col1 = 'loginid';
$val1 = $this->uri->segment(3);
$tbl1 = 'users';
$counsellor = $this->mm->getAllData3($col1, $val1, $tbl1);
$lc = $this->mm->getCount(['clr_id' => $counsellor->id], 'asigned_leads');

if (isset($_SESSION['limit_per_page'])) {
	$limit_per_page = $_SESSION['limit_per_page'];
} else {
	$limit_per_page = '10';
}

if (isset($_SESSION['cl_leadtype'])) {
	$cl_leadtype = $_SESSION['cl_leadtype'];
} else {
	$cl_leadtype = 'new';
}
?>
<div class="tab-pane fade show active" id="asignlead" role="tabpanel">
  <div class="card">
    <div class="card-header">
      <div class="mb-3">
        <h3 style="float:left;" class="text-danger">
          Manage Leads</h3>
        <span style="float:right;">
          Total Asign Lead : <span id="cAsignLeadCount" class="badge badge-info">0</span>
        </span>
      </div>
    </div>
    <div class="card-body">
      <div class="row">
        <div class="col-md-12">
          <?php if ($lc > 0) { ?>
            <div style="float:left;" class="mb-3">
              <a onclick="deleteAllLead()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-danger" value="delete" title="Click to delete" id="unAsignBtn"><i class="align-middle" data-feather="trash-2"></i> Un Asign All Lead</a>

              <a onclick="showEmpList()" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-danger" value="delete" title="Asign all leads to other counsellor" id="AsignBtn">
                Asign
              </a>

            </div>

            <div class="hidden-btn w100 float-left sbmtBtndiv" id="allEmpList">
              <hr>
              <h3 class="text-info">Counsellor</h3>
              <?php
              $cnslr = $this->mm->getAllData7(['role' => 'counsellor', 'status' => 1, 'id !=' => $counsellor->id], 'users');
              foreach ($cnslr as $cnslr) {
              ?>
                <a onclick="AsignLeads('<?php echo $cnslr->id; ?>')" href="javascript:void()" id="empBtn<?php echo $cnslr->id; ?>" data-toggle="tooltip" class="btn btn-sm btn-outline-info"> <?php echo ucwords($cnslr->name); ?></a>
              <?php } ?>

              <hr>
              <h3 class="text-info">Franchisor</h3>
              <?php
              $frnchs = $this->mm->getAllData7(['role' => 'franchise', 'status' => 1, 'id !=' => $counsellor->id], 'users');
              foreach ($frnchs as $frnchs) {
              ?>
                <a onclick="AsignLeads('<?php echo $frnchs->id; ?>')" href="javascript:void()" id="empBtn<?php echo $frnchs->id; ?>" data-toggle="tooltip" class="btn btn-sm btn-outline-info"> <?php echo ucwords($frnchs->name); ?></a>
              <?php } ?>
            </div>
          <?php } ?>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
  function showEmpList() {
    $("#allEmpList").toggle();
  }

  function AsignLeads(to) {
    var from = '<?php echo $counsellor->id; ?>';
    //alert(`${from} ${to}`);
    var deleteConfirm = confirm("Are you sure? All leads will be assigned.");
    if (deleteConfirm == true) {
      return new Promise(function(resolve, reject) {
        $("#AsignBtn").text('Asigning...');
        setTimeout(() => {
          $.ajax({
            url: "<?php echo base_url('Admin/AsignAllLead'); ?>",
            method: "POST",
            data: {
              from: from,
              to: to,
            },
            success: function(data) {
              $("#empBtn" + to).attr('class', 'btn btn-sm btn-success');
              var txt = $("#empBtn" + to).text();
              $("#empBtn" + to).text(txt + ' ' + data);
              $("#AsignBtn").text('Asign');
            }
          }).fail(err => {

          });
        }, 2000);
      });
    }
  }

  function deleteAllLead() {
    var clr_id = '<?php echo $counsellor->id; ?>';
    var deleteConfirm = confirm("Are you sure? All lead will un-asign.");
    if (deleteConfirm == true) {
      return new Promise(function(resolve, reject) {
        $("#unAsignBtn").text('Deleting...');
        setTimeout(() => {
          $.ajax({
            url: "<?php echo base_url('Admin/DeleteAllAsignLead'); ?>",
            method: "POST",
            data: {
              clr_id: clr_id,
            },
            success: function(data) {
              $("#unAsignBtn").attr('class', 'btn btn-sm btn-success');
              $("#unAsignBtn").text('Un-Asigned');
              getLeadCount();
            }
          }).fail(err => {
            $("#unAsignBtn").attr('class', 'btn btn-sm btn-danger');
            $("#unAsignBtn").text('Operation Failed');
          });
        }, 2000);
      });
    }
  }

  function getLeadCount() {
    var clr_id = '<?php echo $counsellor->id; ?>';
    return new Promise(function(resolve, reject) {
      $.ajax({
        url: "<?php echo base_url('Admin/cAsignLeadCount'); ?>",
        method: "POST",
        data: {
          clr_id: clr_id,
        },
        success: function(data) {
          $("#cAsignLeadCount").text(data);
        }
      }).fail(err => {
        $("#cAsignLeadCount").text('0');
      });
    });

  }
  getLeadCount();

</script>
