
  <div class="row">
    <div class="col-lg-12 col-xl-12 col-sm-12">
      <div class="card">
        <!-- GENRAL INFORMATION START -->
        <div>
          <div class="card-header">
            <h4>
              Personal Information
              <button style="float:right;" onclick="toggleFormAttr(this.value)" type="button" id="pitbtn" value="remove" class="btn btn-sm btn-outline-faraz">Edit</button>
            </h4>
          </div>
          <div class="card-body">
            <form id="piform" method="post">
              <input type="hidden" name="id" value="<?php echo $emp->id; ?>">
              <div class="row">
                <div class="form-group col-md-3 col-sm-12">
                  <label class="form-label sr-onl" for="name">Full Name</label>
                  <input type="text" class="form-control pif" name="name" id="name" placeholder="Enter Full Name"
                    value="<?php echo $emp->name; ?>" readonly>
                </div>
                <div class="form-group col-md-3 col-sm-12">
                  <label class="form-label sr-onl" for="email">Email</label>
                  <input type="email" class="form-control pif" name="email" id="email" placeholder="Enter email"
                    value="<?php echo $emp->email; ?>" readonly>
                </div>
                <div class="form-group col-md-3 col-sm-12">
                  <label class="form-label sr-onl" for="mobile">Phone Number</label>
                  <input type="text" class="form-control pif" name="mobile" id="mobile" placeholder="Enter Phone Number"
                    value="<?php echo $emp->mobile; ?>" readonly>
                </div>
               
                <div class="form-group col-md-3 col-sm-12">
                  <label class="form-label sr-onl" for="gender">Gender</label>
                  <select id="gender" name="gender" class="form-control pif select2" readonly disabled="">
                    <option value="" <?php echo $emp->gender == '' ? "Selected" : ''; ?>>Select</option>
                    <option value="male" <?php echo $emp->gender == 'male' ? "Selected" : ''; ?>>Male</option>
                    <option value="female" <?php echo $emp->gender == 'female' ? "Selected" : ''; ?>>Female</option>
                    <option value="other" <?php echo $emp->gender == 'other' ? "Selected" : ''; ?>>Other</option>
                  </select>
                </div>
                <div class="form-group col-md-3 col-sm-12">
                  <label class="form-label sr-onl" for="dob">D.O.B</label>
                  <input type="date" class="form-control pif" name="dob" id="dob" placeholder="Enter date of birth"
                    value="<?php echo $emp->dob; ?>" readonly>
                </div>
                
                <div class="form-group col-md-3 col-sm-12">
                  <label class="form-label sr-onl" for="marital_status">Marital Status</label>
                  <select name="marital_status" id="marital_status" class="form-control pif select2" readonly disabled="">
                    <option value="" <?php echo $emp->marital_status == '' ? "Selected" : ''; ?>>Select</option>
                    <option value="Single" <?php echo $emp->marital_status == 'Single' ? "Selected" : ''; ?>>Single
                    </option>
                    <option value="Married" <?php echo $emp->marital_status == 'Married' ? "Selected" : ''; ?>>Married
                    </option>
                  </select>
                </div>
                
                <div class="form-group col-md-3 col-sm-12">
                  <label class="form-label sr-onl" for="designation">Designation</label>
                  <input type="text" class="form-control pif" name="designation" id="designation"
                    placeholder="Enter Designation" value="<?php echo $emp->designation; ?>" readonly>
                </div>

                <div class="form-group col-md-3 col-sm-12">
                  <label class="form-label sr-onl" for="kids">Kids</label>
                  <input type="number" class="form-control pif" name="kids" id="kids"
                    placeholder="Enter Kids" value="<?php echo $emp->kids; ?>" readonly>
                </div>

                <div class="form-group col-md-3 col-sm-12">
                  <label class="form-label sr-onl" for="joining_date">Joining Date</label>
                  <input type="date" class="form-control pif" name="joining_date" id="joining_date" placeholder="Enter Joining Date"
                    value="<?php echo $emp->joining_date; ?>" readonly>
                </div>

                <div class="form-group col-md-3 col-sm-12">
                  <label class="form-label sr-onl" for="salary">Salary</label>
                  <input type="number" class="form-control pif" name="salary" id="salary" placeholder="Enter Salary"
                    value="<?php echo $emp->salary; ?>" readonly>
                </div>
                <div class="form-group col-md-3 col-sm-12">
                  <label class="form-label sr-onl" for="revised_salary">Revised Salary</label>
                  <input type="number" class="form-control pif" name="revised_salary" id="revised_salary" placeholder="Enter Revised Salary"
                    value="<?php echo $emp->revised_salary; ?>" readonly>
                </div>
                <div class="form-group col-md-3 col-sm-12">
                  <label class="form-label sr-onl" for="incentive">Incentive</label>
                  <input type="number" class="form-control pif" name="incentive" id="incentive" placeholder="Enter Incentive"
                    value="<?php echo $emp->incentive; ?>" readonly>
                </div>
                <div class="form-group col-md-3 col-sm-12">
                  <label class="form-label sr-onl" for="parents_occupation">Parents Occupation</label>
                  <input type="number" class="form-control pif" name="parents_occupation" id="parents_occupation" placeholder="Enter Parents Occupation"
                    value="<?php echo $emp->parents_occupation; ?>" readonly>
                </div>
              </div>
              <hr>
              <h4>Address Detail</h4>
              <hr>
              <div class="row">
                <div class="form-group col-md-2 col-sm-12">
                  <label class="form-label sr-onl" for="house_no">House/Building No</label>
                  <input type="text" class="form-control pif" name="house_no" id="house_no"
                    placeholder="Enter address" value="<?php echo $emp->house_no; ?>" readonly>
                </div>
                <div class="form-group col-md-6 col-sm-12">
                  <label class="form-label sr-onl" for="address">Address</label>
                  <input type="text" class="form-control pif" name="address" id="address"
                    placeholder="Enter address" value="<?php echo $emp->address; ?>" readonly>
                </div>
                <div class="form-group col-md-4 col-sm-12">
                  <label class="form-label sr-onl" for="landmark">Landmak</label>
                  <input type="text" class="form-control pif" name="landmark" id="landmark"
                    placeholder="Enter Landmak" value="<?php echo $emp->landmark; ?>" readonly>
                </div>
                <div class="form-group col-md-3 col-sm-12">
                  <label class="form-label sr-onl" for="city">City</label>
                  <input type="text" class="form-control pif" name="city" id="city" placeholder="Enter City"
                    value="<?php echo $emp->city; ?>" readonly>
                </div>
                <div class="form-group col-md-3 col-sm-12">
                  <label class="form-label sr-onl" for="state">State</label>
                  <input type="text" class="form-control pif" name="state" id="state" placeholder="Enter state"
                    value="<?php echo $emp->state; ?>" readonly>
                </div>
                <!-- <div class="form-group col-md-3 col-sm-12">
                  <label class="form-label sr-onl" for="state">State/Province</label>
                  <select name="state" id="state" class="form-control select2 pif" readonly disabled="">
                    <option value="" <?php echo $emp->state == '' ? "Selected" : ''; ?>>Select</option>
                    <?php
                    $state = $this->mm->getAllData('tbl_state');
                    foreach ($state as $row) {
                    ?>
                    <option value="<?php echo $row->statename; ?>"
                      <?php echo $emp->state == $row->statename ? "Selected" : ''; ?>><?php echo $row->statename; ?>
                    </option>
                    <?php } ?>
                  </select>
                </div> -->
                <div class="form-group col-md-3 col-sm-12">
                  <label class="form-label sr-onl" for="country">Country</label>
                  <select name="country" id="country" class="form-control pif select2" readonly disabled="">
                    <option value="" <?php echo $emp->country == '' ? "Selected" : ''; ?>>Select</option>
                    <?php
                    $countrys = $this->mm->getDataByOW('name', 'ASC', ['id !=' => '0'], 'tbl_country');
                    foreach ($countrys as $c) {
                    ?>
                    <option value="<?php echo $c->name; ?>"
                      <?php echo $emp->country == $c->name ? "Selected" : ''; ?>><?php echo $c->name; ?></option>
                    <?php } ?>
                  </select>
                </div>
                <div class="form-group col-md-3 col-sm-12">
                  <label class="form-label sr-onl" for="pincode">Postal/Zipcode</label>
                  <input type="text" class="form-control pif" name="pincode" id="pincode"
                    placeholder="Enter Postal/Zipcode" value="<?php echo $emp->pincode; ?>" readonly>
                </div>
                <div class="form-group col-md-3 col-sm-12">
                  <label class="form-label sr-onl" for="home_contact_number">Home Contact Number</label>
                  <input type="number" class="form-control pif" name="home_contact_number" id="home_contact_number"
                    placeholder="Enter home contact number" value="<?php echo $emp->home_contact_number; ?>" readonly>
                </div>
              </div>
              
              <div class="row">
                <div class="form-group col-md-12 col-sm-12">
                  <button style="float:right;" type="submit"
                    class="btn btn-sm btn-primary piubtn hidden-btn">Update</button>
                </div>
              </div>
            </form>

            <form id="bankDetailForm" method="post">
              <input type="hidden" name="id" value="<?php echo $emp->id; ?>">
              <hr>
              <h4>Bank Details</h4>
              <hr>
              <div class="row">
                <div class="form-group col-md-4 col-sm-12 allfh">
                  <label class="form-label sr-onl" for="bank_name">Bank Name</label>
                  <input type="text" class="form-control pif" name="bank_name" id="bank_name"
                    placeholder="Enter Bank Name" value="<?php echo $emp->bank_name; ?>">
                </div>
                <div class="form-group col-md-8 col-sm-12 allfh">
                  <label class="form-label sr-onl" for="ac_no">A/C No</label>
                  <input type="number" class="form-control pif" name="ac_no" id="ac_no"
                    placeholder="Enter A/C No" value="<?php echo $emp->ac_no; ?>">
                </div>
                <div class="form-group col-md-4 col-sm-12 allfh">
                  <label class="form-label sr-onl" for="ifsc_code">IFSC Code</label>
                  <input type="text" class="form-control pif" name="ifsc_code" id="ifsc_code"
                    placeholder="Enter IFSC Code" value="<?php echo $emp->ifsc_code; ?>">
                </div>
                <div class="form-group col-md-4 col-sm-12 allfh">
                  <label class="form-label sr-onl" for="branch_name">Branch Name</label>
                  <input type="text" class="form-control pif" name="branch_name" id="branch_name"
                    placeholder="Enter Branch Name" value="<?php echo $emp->branch_name; ?>">
                </div>

                
              </div>
              <div class="row">
                <div class="form-group col-md-12 col-sm-12">
                  <button style="float:right;" type="submit" class="btn btn-sm btn-primary tsubtn">Update</button>
                </div>
              </div>
            </form>
          </div>
        </div>
        <!-- GENRAL INFORMATION END -->
        <hr>
        <!-- FAMILY BACKGROUND START -->
        <div>
          <div class="card-header">
            <h4>
              Family Backgraound
              <button style="float:right;" onclick="toggleSChForm()" type="button" class="btn btn-sm btn-outline-info">Add More <i data-feather="plus"></i></button>
            </h4>
          </div>
          <div class="card-body">
            <div id="familyBakgroundFrom" class="hidden-btn">
              <form id="addFBForm" method="post">
                <input type="hidden" name="user_id" value="<?php echo $emp->id; ?>">
                <div class="row">
                  <div class="form-group col-md-3 col-sm-12">
                    <label class="form-label sr-onl" for="relation">Relation<span class="rqr">*</span></label>
                    <select name="relation" id="relation" class="form-control select2"
                      required>
                      <option value="">Select</option>
                      <?php
                        $relations = ['Father','Mother','Brother','Sister','Spouse'];
                        foreach ($relations as $c) {
                      ?>
                      <option value="<?php echo $c; ?>"><?php echo $c; ?></option>
                      <?php } ?>
                    </select>
                  </div>
                  <div class="form-group col-md-3 col-sm-12">
                    <label class="form-label sr-onl" for="name">Name <span class="rqr">*</span></label>
                    <input type="text" class="form-control" name="name"
                      id="name" placeholder="Enter Name" required>
                  </div>
                  <div class="form-group col-md-3 col-sm-12">
                    <label class="form-label sr-onl" for="email">Email</label>
                    <input type="email" class="form-control" name="email"
                      id="email" placeholder="Enter Email" >
                  </div>
                  <div class="form-group col-md-3 col-sm-12">
                    <label class="form-label sr-onl" for="mobile">Mobile</label>
                    <input type="number" class="form-control" name="mobile"
                      id="mobile" placeholder="Enter Mobile" required>
                  </div>
                  <div class="form-group col-md-6 col-sm-12">
                    <label class="form-label sr-onl" for="address">Address</label>
                    <input type="text" class="form-control" name="address"
                      id="address" placeholder="Enter Address" >
                  </div>
                </div>
                <div class="row">
                  <div class="form-group col-md-12 col-sm-12">
                    <button style="float:right;" type="submit" class="btn btn-primary">Save</button>
                  </div>
                </div>
              </form>
            </div>
            <div id="familyBakgroundEditForm" class="hidden-btn">
              <form id="updFBForm" method="post">
                <input type="hidden" name="id" id="fbg_id">
                <div class="row" id="fbupdinfofield">
                </div>
                <div class="row">
                  <div class="form-group col-md-12 col-sm-12">
                    <button style="float:right;" type="submit" class="btn btn-primary">Save</button>
                  </div>
                </div>
              </form>
            </div>
            <div id="schoolattendedtbl">
              <?php
                $fb = $this->mm->getAllData7(['user_id' => $emp->id], 'user_family_backgrounds');
                if($fb != false) {
              ?>
              <div class="row" id="schitem<?php echo $row->id; ?>">
                <div class="col-md-12">
                  <table class="table table-sm table-striped">
                    <thead>
                      <tr>
                        <th>Relation</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Address</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                    <?php
                      $fb = $this->mm->getAllData7(['user_id' => $emp->id], 'user_family_backgrounds');
                      foreach ($fb as $row) {
                    ?>
                      <tr id="fb<?php echo $row->id; ?>">
                        <td><?php echo $row->relation; ?></td>
                        <td><?php echo $row->name; ?></td>
                        <td><?php echo $row->email; ?></td>
                        <td><?php echo $row->mobile; ?></td>
                        <td><?php echo $row->address; ?></td>
                        <td>
                          <a onclick="deleteFB('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>

                          <a onclick="updFBInfoFunc('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
                        </td>
                      </tr>
                      <?php } ?>
                    </tbody>
                  </table>
                </div>
              </div>
              <?php } ?>
            </div>
          </div>
        </div>
        <!-- FAMILY BACKGROUND END -->
        <hr>
        <!-- PREVIOUS EMPLOYER START -->
        <div>
          <div class="card-header">
            <h4>
              Previous Employer
              <!-- <button style="float:right;" onclick="toggleFormAttr(this.value)" type="button" id="pitbtn" value="remove" class="btn btn-sm btn-outline-faraz">Edit</button> -->
            </h4>
          </div>
          <div class="card-body">
            <form id="employerForm" method="post">
              <input type="hidden" name="id" value="<?php echo $emp->id; ?>">
              <div class="row">
                <div class="form-group col-md-4 col-sm-12 allfh">
                  <label class="form-label sr-onl" for="employer_name">Employer Name</label>
                  <input type="text" class="form-control pif" name="employer_name" id="employer_name"
                    placeholder="Enter Employer Name" value="<?php echo $emp->employer_name; ?>">
                </div>
                <div class="form-group col-md-4 col-sm-12 allfh">
                  <label class="form-label sr-onl" for="employer_email">Employer Email</label>
                  <input type="email" class="form-control pif" name="employer_email" id="employer_email"
                    placeholder="Enter Employer Email" value="<?php echo $emp->employer_email; ?>">
                </div>
                <div class="form-group col-md-4 col-sm-12 allfh">
                  <label class="form-label sr-onl" for="employer_mobile">Employer Mobile</label>
                  <input type="text" class="form-control pif" name="employer_mobile" id="employer_mobile"
                    placeholder="Enter Employer Mobile" value="<?php echo $emp->employer_mobile; ?>">
                </div>
                <div class="form-group col-md-4 col-sm-12 allfh">
                  <label class="form-label sr-onl" for="employer_designation">Designation</label>
                  <input type="text" class="form-control pif" name="employer_designation" id="employer_designation"
                    placeholder="Enter Designation" value="<?php echo $emp->employer_designation; ?>">
                </div>
                <div class="form-group col-md-4 col-sm-12 allfh">
                  <label class="form-label sr-onl" for="employer_company_name">Company Name</label>
                  <input type="text" class="form-control pif" name="employer_company_name" id="employer_company_name"
                    placeholder="Enter Company Name" value="<?php echo $emp->employer_company_name; ?>">
                </div>

                
              </div>
              <div class="row">
                <div class="form-group col-md-12 col-sm-12">
                  <button style="float:right;" type="submit" class="btn btn-sm btn-primary tsubtn">Update</button>
                </div>
              </div>
            </form>
          </div>
        </div>
        <!-- PREVIOUS EMPLOYER END -->
        <hr>
        <!-- FAMILY BACKGROUND START -->
        <div class="hiddeb-btn">
          <div class="card-header">
            <h4>
              Documents
              <button style="float:right;" onclick="toggleDocumentForm()" type="button" class="btn btn-sm btn-outline-info">Add More <i data-feather="plus"></i></button>
            </h4>
          </div>
          <div class="card-body">
            <div id="docForm" class="hidden-btn">
              <form action="<?php echo base_url('Common/AddEmpDoc'); ?>" method="post" enctype="multipart/form-data">
                <input type="hidden" name="user_id" value="<?php echo $emp->id; ?>">
                <input type="hidden" name="retpath" value="<?php echo $this->uri->uri_string(); ?>">
                <div class="row">
                  <div class="form-group col-md-3 col-sm-12">
                    <label class="form-label sr-onl" for="document_name">Document Name <span class="rqr">*</span></label>
                    <input type="text" class="form-control" name="document_name"
                      id="document_name" placeholder="Enter Document Name" required>
                  </div>
                  <div class="form-group col-md-3 col-sm-12">
                    <label class="form-label sr-onl" for="files">File</label>
                    <input type="file" class="form-control" name="files"
                      id="files" required>
                  </div>
                </div>
                <div class="row">
                  <div class="form-group col-md-12 col-sm-12">
                    <button style="float:right;" type="submit" class="btn btn-primary">Save</button>
                  </div>
                </div>
              </form>
            </div>
            <div id="updateDocForm" class="hidden-btn">
              <form id="updDocForm" method="post">
                <input type="hidden" name="id" id="fbg_id">
                <div class="row" id="fbupdinfofield">
                </div>
                <div class="row">
                  <div class="form-group col-md-12 col-sm-12">
                    <button style="float:right;" type="submit" class="btn btn-primary">Save</button>
                  </div>
                </div>
              </form>
            </div>
            <div id="doctbl">
              <?php
                $docs = $this->mm->getAllData7(['user_id' => $emp->id], 'employee_documents');
                if($docs != false) {
              ?>
              <div class="row" id="schitem<?php echo $row->id; ?>">
                <div class="col-md-12">
                  <table class="table table-sm table-striped">
                    <thead>
                      <tr>
                        <th>Name</th>
                        <th>File</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                    <?php
                      foreach ($docs as $row) {
                    ?>
                      <tr id="doc<?php echo $row->id; ?>">
                        <td><?php echo $row->document_name; ?></td>
                        <td>
                          <small>
                            <a href="<?php echo $row->file_path; ?>" class="badge badge-info">View</a> | <a href="<?php echo $row->file_path; ?>" class="badge badge-primary" download>Download</a>
                          </small>
                        </td>
                        <td>
                          <a onclick="deleteDoc('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>

                          <a onclick="updFBInfoFunc('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
                        </td>
                      </tr>
                      <?php } ?>
                    </tbody>
                  </table>
                </div>
              </div>
              <?php } ?>
            </div>
          </div>
        </div>
        <!-- FAMILY BACKGROUND END -->
       <br>
       <br>
       <br>
      </div>
    </div>
  </div>
  <script>
    function toggleDocumentForm() {
      $("#docForm").toggle();
    }


    function updFBInfoFunc(id) {
      $('#familyBakgroundEditForm').show();
      $('#familyBakgroundFrom').hide();
      $('#updFBForm')[0].reset();
      //$('#editInfoForm').reset();
      $('#fbg_id').val(id);
      //alert(id);
      $.ajax({
        url: "<?php echo base_url('Common/getFBUpdInfo'); ?>",
        method: "POST",
        data: {
          id: id
        },
        success: function(result) {
          //alert(result);
          $('#fbupdinfofield').html(result);
        }
      })
    }
    

    function toggleFormEDUQUL(val) {
      //alert(val);
      if (val == 'add') {
        $('#eduqualBtn').val('remove');
        $('.std-ed-info').attr('readonly', true);
        $('.std-ed-info').attr('disabled', true);
      } else {
        $('#eduqualBtn').val('add');
        $('.std-ed-info').attr('readonly', false);
        $('.std-ed-info').attr('disabled', false);
      }
      $('#sbmtBtntr2').toggle();
    }


    function schItemTgl(id) {
      $("#schitem" + id).toggle();
      $("#schitemeditform" + id).toggle();
    }

    function deleteFB(id) {
      var tbl = 'user_family_backgrounds';
      var deleteConfirm = confirm("Are you sure?");
      if (deleteConfirm == true) {
        if (id != '') {
          $.ajax({
            url: "<?php echo base_url('Common/DeleteAjax'); ?>",
            method: "POST",
            data: {
              id: id,
              tbl: tbl
            },
            success: function(data) {
              $("#fb" + id).remove();
              var msg = 'Record has been deleted successfully.';
              var ty = 'success';
              showToast(msg, ty);
            }
          });
        }
      }
    }
    function deleteDoc(id) {
      var tbl = 'employee_documents';
      var deleteConfirm = confirm("Are you sure?");
      if (deleteConfirm == true) {
        if (id != '') {
          $.ajax({
            url: "<?php echo base_url('Common/DeleteAjax'); ?>",
            method: "POST",
            data: {
              id: id,
              tbl: tbl
            },
            success: function(data) {
              $("#doc" + id).remove();
              var msg = 'Record has been deleted successfully.';
              var ty = 'success';
              showToast(msg, ty);
            }
          });
        }
      }
    }

    function toggleSChForm() {
      $("#familyBakgroundFrom").toggle();
    }


    $(document).ready(function() {
      $('#student_type').on('change', function(event) {
        neetScoreFunction();
      });
      $('#piform').on('submit', function(event) {
        event.preventDefault();
        $.ajax({
          url: "<?php echo base_url('Common/updateEmpDetail'); ?>",
          method: "POST",
          data: new FormData(this),
          contentType: false,
          cache: false,
          processData: false,
          success: function(result) {
            location.reload(true);
          }
        })
      });
      $('#bankDetailForm,#employerForm').on('submit', function(event) {
        event.preventDefault();
        $.ajax({
          url: "<?php echo base_url('Common/updateEmpDetail'); ?>",
          method: "POST",
          data: new FormData(this),
          contentType: false,
          cache: false,
          processData: false,
          success: function(result) {
            location.reload(true);
          }
        })
      });
      $('#addFBForm').on('submit', function(event) {
        event.preventDefault();
        $.ajax({
          url: "<?php echo base_url('Common/addFB'); ?>",
          method: "POST",
          data: new FormData(this),
          contentType: false,
          cache: false,
          processData: false,
          success: function(result) {
            location.reload(true);
          }
        })
      });
      $('#updFBForm').on('submit', function(event) {
        event.preventDefault();
        $.ajax({
          url: "<?php echo base_url('Common/updFB'); ?>",
          method: "POST",
          data: new FormData(this),
          contentType: false,
          cache: false,
          processData: false,
          success: function(result) {
            location.reload(true);
          }
        })
      });
    });


    function toggleFormAttr(val) {
      //alert(val);
      if (val == 'add') {
        $('#pitbtn').val('remove');
        $('.pif').attr('readonly', true);
        $('.pif').attr('disabled', true);
      } else {
        $('#pitbtn').val('add');
        $('.pif').attr('readonly', false);
        $('.pif').attr('disabled', false);
      }
      $('.piubtn').toggle();
    }

    function editInfo(val) {
      if (val == 'add') {
        $('#infobtn').val('remove');
        $('.std-bsk-info').attr('readonly', true);
        $('.std-bsk-info').attr('disabled', true);
      } else {
        $('#infobtn').val('add');
        $('.std-bsk-info').attr('readonly', false);
        $('.std-bsk-info').attr('disabled', false);
      }
      
      $('#sbmtBtntr').toggle();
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