<?php
if ($this->uri->segment(4)) {
  $emp_page_tab = $this->uri->segment(4);
} else {
  $emp_page_tab = 'info';
}
?>
<main class="content">
  <div class="container-fluid p-0">
    <?php if ($this->session->flashdata('smsg')) { ?>
      <div class="alert alert-success alert-outline-coloured alert-dismissible" role="alert">
        <div class="alert-icon"><i class="far fa-fw fa-bell"></i></div>
        <div class="alert-message">
          <strong><?php echo $this->session->flashdata('smsg'); ?></strong>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
    <?php } ?>
    <!-- MENU HEADER -->
    <div class="row" id="btnsDiv">
      <div class="col-lg-12 col-xl-12 col-sm-12 order-1 order-lg-1">
        <div class="card">
          <div class="card-header">
            <div style="float:left">
              <span style="color:#000;font-weight:bold"><?php echo $student->name; ?></span> | <?php echo $student->email; ?> | <?php echo $student->id; ?>
            </div>
            <div style="float:right">
              <a href="<?php echo base_url($this->uri->segment(1)); ?>">Dashboard</a> / <a href="<?php echo base_url($this->uri->segment(1) . '/StudentLeads/new'); ?>">Students</a> / <?php echo ucwords(str_replace('-', ' ', $emp_page_tab)); ?>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <div style="float:left;">
              <a data-toggle="tooltip" onclick="updEmpTab('info')" href="javascript:void()" class="btn <?php echo $emp_page_tab == 'info' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm" title="View Details" id="info"><i class="align-middle" data-feather="user"></i> Info</a>

              <a data-toggle="tooltip" onclick="updEmpTab('docs')" href="javascript:void()" class="btn <?php echo $emp_page_tab == 'docs' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm" title="View Details" id="docs"><i class="align-middle" data-feather="file"></i> Docs</a>

              <a data-toggle="tooltip" onclick="updEmpTab('applications')" href="javascript:void()" class="btn <?php echo $emp_page_tab == 'applications' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm" title="View Details" id="applications">Applications</a>

              <a data-toggle="tooltip" onclick="updEmpTab('comments')" href="javascript:void()" class="hidden-bt btn <?php echo $emp_page_tab == 'comments' ? 'btn-success' : 'btn-outline-faraz'; ?> btn-sm" title="View Details" id="comments"> Comments</a>

              <a data-toggle="tooltip" onclick="updEmpTab('compose')" href="javascript:void()" class="btn <?php echo $emp_page_tab == 'compose' ? 'btn-success' : 'btn-outline-nazia'; ?> btn-sm" title="Send email to student" id="compose"><i class="align-middle" data-feather="mail"></i> Compose Mail</a>

              <a data-toggle="tooltip" onclick="updEmpTab('sent')" href="javascript:void()" class="btn <?php echo $emp_page_tab == 'sent' ? 'btn-success' : 'btn-outline-nazia'; ?> btn-sm" title="Send email to student" id="sent"><i class="align-middle" data-feather="mail"></i> Sent</a>

              <?php if ($student->enrolled == 1) { ?>
                <a data-toggle="tooltip" onclick="updEmpTab('fees')" href="javascript:void()"
                class="btn <?php echo $emp_page_tab == 'Fees' ? 'btn-success' : 'btn-outline-ahmed'; ?> btn-sm"  title="View Fees" id="Fees"><i class="align-middle" data-feather="user"></i>  Fees</a>
              <?php } ?>

              <a data-toggle="tooltip" onclick="updEmpTab('invoice')" href="javascript:void()"
                class="btn <?php echo $emp_page_tab == 'Invoice' ? 'btn-success' : 'btn-outline-ahmed'; ?> btn-sm" title="View Invoice" id="Invoice">Invoice</a>
            </div>
            <div style="float:right;">
              <?php if ($student->enrolled == 1) { ?>
              <span data-toggle="tooltip" title="Enroll Student">
                <button class="btn btn-sm btn-success">Enrolled <i class="align-middle"
                    data-feather="check"></i></button>
              </span>
              <?php } else { ?>
              <span data-toggle="tooltip" title="Enroll Student">
                <a onclick="reminderModelFunc('<?php echo $this->uri->segment(3); ?>')" href="javascript:void()"
                  data-toggle="modal" data-target="#enrollStudentModel"
                  class="dropdown-ite btn btn-sm btn-outline-umair"><i class="align-middle" data-feather="user"></i>
                  Enroll </a>
              </span>
              <?php } ?>
              <!-- <span data-toggle="tooltip" title="Add Reminder">
                <a onclick="reminderModelFunc('<?php echo $this->uri->segment(3); ?>')" href="javascript:void()"
                  data-toggle="modal" data-target="#sizedModalMd" class="dropdown-ite btn btn-sm btn-outline-nazia"
                  title="Add Reminder"><i class="align-middle" data-feather="bell"></i></a>
              </span>
              <span data-toggle="tooltip" title="Add Comment">
                <a onclick="commentModelFunc('<?php echo $this->uri->segment(3); ?>')" href="javascript:void()"
                  data-toggle="modal" data-target="#commentModel" class="dropdown-ite btn btn-sm btn-outline-nazia"
                  title="Add Comment"><i class="align-middle" data-feather="message-circle"></i></a>
              </span>
              <span data-toggle="tooltip" title="Add Follow-up">
                <a onclick="followupModelFunc('<?php echo $this->uri->segment(3); ?>')" href="javascript:void()"
                  data-toggle="modal" data-target="#followUpModel" class="dropdown-ite btn btn-sm btn-outline-nazia"
                  title="Add Folow-up"><i class="align-middle" data-feather="trending-up"></i></a>
              </span> -->
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- MENU HEADER END -->
    <?php $this->load->view('common/student/' . $emp_page_tab); ?>
  </div>
</main>

<?php
$this->load->view('common/addcommentmodel');
$this->load->view('common/addremindermodel');
$this->load->view('common/addfollowupmodel');
$this->load->view('common/enrollstudent');
?>
<script>
  function wait() {
    $('#sbtBtnDu').hide();
    $('#wtnBtnDu').show();
  }

  function followupModelFunc(id) {
    $('#followupId').val(id);
  }

  function commentModelFunc(id) {
    $('#commentId').val(id);
  }

  function reminderModelFunc(id) {
    $('#reminderId').val(id);
  }

  function updEmpTabOld(val) {
    //alert(val);
    if (val != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/updUserTab",
        method: "POST",
        data: {
          val: val
        },
        success: function(data) {
          location.reload(true);
        }
      });
    }
  }

  function updEmpTab(val) {
    //alert(val);
    window.open('<?php echo base_url($this->uri->segment(1) . '/' . $this->uri->segment(2) . '/' . $this->uri->segment(3) . '/'); ?>' + val, '_self');
  }
</script>