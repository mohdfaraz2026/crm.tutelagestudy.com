<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Education Malaysia</title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="generator" content="eSolr System – Content Management System – esolr.com" />
    <meta name="viewport" content="width=device-width, minimum-scale=1.0, maximum-scale=1.0, initial-scale=1.0, user-scalable=no" />
    <meta name="description" content="" />
    <link rel="home" href="#">
    <link rel="canonical" href="#">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <link href='<?php echo base_url('assets/agent/') ?>css1/screen.css' media="screen, projection" rel="stylesheet" type="text/css"/>
    <link href='<?php echo base_url('assets/agent/') ?>css1/print.css' media="print" rel="stylesheet" type="text/css"/>
    <!-- <link href='http://agent.ibs-b.hu/static/default/css/ie.css' rel="stylesheet" type="text/css"/> -->
    <link rel="stylesheet" href='<?php echo base_url('assets/agent/') ?>css1/jquery.fancybox.css' type="text/css" media="screen" />
    <link rel="stylesheet" href='<?php echo base_url('assets/agent/') ?>css1/jquery.fancybox-buttons.css' type="text/css" media="screen" />
    <link rel="stylesheet" href='<?php echo base_url('assets/agent/') ?>css1/jquery.fancybox-thumbs.css' type="text/css" media="screen" />
    <meta name="application-name" content="#"/>
    <meta name="msapplication-TileColor" content="#ffffff"/>
    <meta name="msapplication-square70x70logo" content="#"/>
    <meta name="msapplication-square150x150logo" content="#"/>
    <meta name="msapplication-wide310x150logo" content="#"/>
    <meta name="msapplication-square310x310logo" content="#"/>
    <script src="<?php echo base_url('assets/agent/') ?>css1/js/jquery.min.js"></script>
    <!--[if lte IE 9]>
    <script> document.location.href = "/static/fallback.html" </script>
    <![endif]-->
    <script src="<?php echo base_url('assets/agent/') ?>css1/js/modernizr.js"></script>
  </head>
  <body class="en" data-design-mode="false" data-design-xray="false" data-baseline-shift="3pt">
    <header role="banner" class="main-header margin-bottom type-bebasneue">
      <div class="header-utility bgb">
        <div class="row">
           <div class="col-xs-12 link-9">
              <div class="site-title site-title-md-down float-left h5 no-margin-bottom">
                 <a href="/" title="IBS Agent Portal">
                    <div class="sprite-logo"></div>
                    <div class="site-title-text hide-sm-down">Agent Portal</div>
                 </a>
              </div>
              <div class="nav-lang float-left hide-sm-down"></div>
              <div class="nav-util float-right margin-right hide-sm-down">
                 <nav id="menu-1" class="">
                    <ul>
                       <li class=" "><a href="javascript:void()" ><span class="menu-bg"></span><span class="menu-text">Contact us!</span></a>
                       </li>
                    </ul>
                 </nav>
                 <ul class="list-inline no-vmargin">
                    <li><a href="<?php echo base_url('agent-login'); ?>"><span>Login</span></a></li>
                 </ul>
              </div>
              <div class="nav-mobile-toggle float-right hide-md-up margin-right-third--"><a href="#"><span class="icon icon-menu"></span></a></div>
           </div>
        </div>
      </div>
    </header>
    <div class="main-wrapper" role="main">
      <div class="main-content">
        <article class="row bgw padding-top-dbl">
           <div class="row">
              <div class="col-xs-12">
              </div>
           </div>
           <div class="main-article
              col-md-12 col-lg-11 margin-bottom">
              <div class="entry-header">
                 <h2 class="entry-title">Welcome to Overseas World!</h2>
              </div>
              <div class="entry-content">
                 <div class="entry-lead lead richtext">
                    <p>We would be happy to welcome you among our international representatives. Please provide the details below and your application will be evaluated by our staff. The given data will be used in all your documents so please make sure to provide correct details.</p>
                    <p>Please fill out all fields to create your account with Education Malaysia!</p>
                 </div>
                 <section class="entry-body richtext margin-top">
                    <form action="<?php echo base_url('register'); ?>" method="post" id="application_form" enctype="multipart/form-data" class="full-width" accept-charset="utf-8">
                       <fieldset class="fieldset-general" id="fieldset-general">
                          <legend>Representative details</legend>
                          <div class="form-row">
                            <div class="label">Name of representative:</div>
                              <div>
                                <input id="id_first_name" maxlength="100" name="name" placeholder="First name" type="text" required="" />
                              </div><!-- 
                             <div><input id="id_last_name" maxlength="100" name="last_name" placeholder="Surname" type="text" /></div> -->
                          </div>
                          <div class="form-row">
                             <div class="label">Email:</div>
                             <div><input id="id_email" maxlength="200" name="email" placeholder="E-mail address" type="email" required="" /></div>
                          </div>
                          <div class="form-row">
                             <div class="label">Telephone number:</div>
                             <div><input id="id_phone_number" maxlength="40" name="mobile" placeholder="Telephone number" type="text" required="" /></div>
                             <sub><strong>Preferably mobile number with country code and no space!</strong></sub>
                          </div>
                          <div class="form-row">
                             <div class="label">Picture of representative:</div>
                             <div><input id="id_picture" name="picture" placeholder="Picture of represenative" type="file" required="" /></div>
                             <sub>Allowed image formats: .jpg, .png, .gif, max 2MB.</sub>
                          </div>
                       </fieldset>
                       <fieldset class="fieldset-company_info" id="fieldset-company_info">
                          <legend>Company information</legend>
                          <div class="form-row">
                             <div class="label">Company name to appear in Agent Agreement:</div>
                             <div><input id="id_agreement_name" maxlength="255" name="company_name" placeholder="Company name to appear in agreement" type="text" /></div>
                             <sub style="margin-left: 162px; line-height: 20px;"><strong>This name should be the same as the name of the bank account holder and the issuer of invoices!</strong>&nbsp; This will appear on our website and in your Certificate of Representation.</sub>
                          </div>
                          <div class="form-row">
                             <div class="label">Company contact information:</div>
                             <div><input id="id_company_email" maxlength="200" name="company_email" placeholder="Company e-mail" type="email" required="" /></div>
                             <div><input id="id_company_phone" maxlength="40" name="company_phone" placeholder="Company telephone number" type="text" /></div>
                          </div>
                          <div class="form-row">
                             <div class="label">Company website URL:</div>
                             <div><input id="id_company_url" maxlength="200" name="company_url" placeholder="Company website link" type="url" style="background-color: #f5f5f5"; /></div>
                          </div>
                          <div class="form-row">
                             <div class="label">Company logo:</div>
                             <div><input id="id_company_logo" name="company_logo" placeholder="Company logo" type="file" /></div>
                             <sub>Allowed image formats: .jpg, .png, .gif, max 2MB.</sub>
                          </div>
                          <div class="form-row territory-holder">
                             <div class="label">Territories of recruitment:</div>
                             <div>
                                <select id="id_territory" name="territory" placeholder="Territory">
                                  <?php
                                    $oc = 'name';
                                    $ov = 'ASC';
                                    $tbl = 'tbl_country';
                                    $groupby = 'name';
                                    $country = $this->mm->getDataByGroup3($oc,$ov,$tbl,$groupby);
                                    foreach ($country as $country) {
                                  ?>
                                  <option value="<?php echo $country->iso; ?>"><?php echo $country->name; ?></option>
                                  <?php } ?>
                                </select>
                             </div>
                             <div class="add-territory">+</div>
                             <div class="remove-territory">-</div>
                             <sub>Select at least 1, up to 5!</sub>
                          </div>
                          <div class="form-row territory-holder territory-2" style="display: none;">
                             <div class="label"></div>
                             <div>
                                <select id="id_territory_a" name="territory2" placeholder="Territory">
                                  <option value="" selected="selected">---------</option>
                                  <?php
                                    $oc = 'name';
                                    $ov = 'ASC';
                                    $tbl = 'tbl_country';
                                    $groupby = 'name';
                                    $country = $this->mm->getDataByGroup3($oc,$ov,$tbl,$groupby);
                                    foreach ($country as $country) {
                                  ?>
                                  <option value="<?php echo $country->iso; ?>"><?php echo $country->name; ?></option>
                                  <?php } ?>
                                </select>
                             </div>
                          </div>
                          <div class="form-row territory-holder territory-3" style="display: none;">
                             <div class="label"></div>
                             <div>
                                <select id="id_territory_b" name="territory3" placeholder="Territory">
                                   <option value="" selected="selected">---------</option>
                                   <?php
                                    $oc = 'name';
                                    $ov = 'ASC';
                                    $tbl = 'tbl_country';
                                    $groupby = 'name';
                                    $country = $this->mm->getDataByGroup3($oc,$ov,$tbl,$groupby);
                                    foreach ($country as $country) {
                                  ?>
                                  <option value="<?php echo $country->iso; ?>"><?php echo $country->name; ?></option>
                                  <?php } ?>
                                </select>
                             </div>
                          </div>
                          <div class="form-row territory-holder territory-4" style="display: none;">
                             <div class="label"></div>
                             <div>
                                <select id="id_territory_c" name="territory4" placeholder="Territory">
                                  <option value="" selected="selected">---------</option>
                                  <?php
                                    $oc = 'name';
                                    $ov = 'ASC';
                                    $tbl = 'tbl_country';
                                    $groupby = 'name';
                                    $country = $this->mm->getDataByGroup3($oc,$ov,$tbl,$groupby);
                                    foreach ($country as $country) {
                                  ?>
                                  <option value="<?php echo $country->iso; ?>"><?php echo $country->name; ?></option>
                                  <?php } ?>
                                </select>
                             </div>
                          </div>
                          <div class="form-row territory-holder territory-5" style="display: none;">
                             <div class="label"></div>
                             <div>
                                <select id="id_territory_d" name="territory5" placeholder="Territory">
                                  <option value="" selected="selected">---------</option>
                                  <?php
                                    $oc = 'name';
                                    $ov = 'ASC';
                                    $tbl = 'tbl_country';
                                    $groupby = 'name';
                                    $country = $this->mm->getDataByGroup3($oc,$ov,$tbl,$groupby);
                                    foreach ($country as $country) {
                                  ?>
                                  <option value="<?php echo $country->iso; ?>"><?php echo $country->name; ?></option>
                                  <?php } ?>
                                </select>
                             </div>
                          </div>
                       </fieldset>
                       <fieldset class="fieldset-local_address" id="fieldset-local_address">
                          <legend>Company address to appear in Agent agreement</legend>
                          <div class="form-row">
                             <div class="label">Name:</div>
                             <div><input id="id_address_local_name" maxlength="100" name="address_local_name" placeholder="Name" type="text" /></div>
                          </div>
                          <div class="form-row">
                             <div class="label">Country:</div>
                             <div>
                                <select id="id_address_local_country" name="address_local_country" placeholder="Country">
                                   <option value="" selected="selected">Select Country</option>
                                   <?php
                                    $oc = 'name';
                                    $ov = 'ASC';
                                    $tbl = 'tbl_country';
                                    $groupby = 'name';
                                    $country = $this->mm->getDataByGroup3($oc,$ov,$tbl,$groupby);
                                    foreach ($country as $country) {
                                  ?>
                                  <option value="<?php echo $country->iso; ?>"><?php echo $country->name; ?></option>
                                  <?php } ?>
                                </select>
                             </div>
                          </div>
                          <div class="form-row">
                             <div class="label">Address:</div>
                             <div><input id="id_address_local_city" maxlength="100" name="address_local_city" placeholder="City" type="text" /></div>
                             <div><input id="id_address_local_street" maxlength="100" name="address_local_street" placeholder="Street and number" type="text" /></div>
                          </div>
                          <div class="form-row">
                             <div class="label"></div>
                             <div><input id="id_address_local_postal" maxlength="20" name="address_local_postal" placeholder="Postal code" type="text" /></div>
                          </div>
                          <div class="form-row">
                             <div class="label"></div>
                             <div><input id="id_office_is_same" name="office_is_same" type="checkbox" /><label for="id_office_is_same">Local office address is the same</label></div>
                          </div>
                          <div class="form-row">
                             <div class="label"></div>
                             <div><input id="id_courier_is_same" name="courier_is_same" type="checkbox" /><label for="id_courier_is_same">Mailing address for express courier is the same</label></div>
                          </div>
                       </fieldset>
                       <fieldset class="fieldset-office_address" id="fieldset-office_address">
                          <legend>Local office address</legend>
                          <div class="form-row">
                             <div class="label">Name:</div>
                             <div><input id="id_address_office_name" maxlength="100" name="address_office_name" placeholder="Name" type="text" /></div>
                          </div>
                          <div class="form-row">
                             <div class="label">Country:</div>
                             <div>
                                <select id="id_address_office_country" name="address_office_country" placeholder="Country">
                                  <option value="" selected="selected">Select Country</option>
                                  <?php
                                    $oc = 'name';
                                    $ov = 'ASC';
                                    $tbl = 'tbl_country';
                                    $groupby = 'name';
                                    $country = $this->mm->getDataByGroup3($oc,$ov,$tbl,$groupby);
                                    foreach ($country as $country) {
                                  ?>
                                  <option value="<?php echo $country->iso; ?>"><?php echo $country->name; ?></option>
                                  <?php } ?>
                                </select>
                             </div>
                          </div>
                          <div class="form-row">
                             <div class="label">Address:</div>
                             <div><input id="id_address_office_city" maxlength="100" name="address_office_city" placeholder="City" type="text" /></div>
                             <div><input id="id_address_office_street" maxlength="100" name="address_office_street" placeholder="Street and number" type="text" /></div>
                          </div>
                          <div class="form-row">
                             <div class="label"></div>
                             <div><input id="id_address_office_postal" maxlength="20" name="address_office_postal" placeholder="Postal code" type="text" /></div>
                          </div>
                       </fieldset>
                       <fieldset class="fieldset-courier_address" id="fieldset-courier_address">
                          <legend>Mailing address for express courier</legend>
                          <div class="form-row">
                             <div class="label">Company name:</div>
                             <div><input id="id_address_courier_name" maxlength="100" name="address_courier_name" placeholder="Name" type="text" /></div>
                          </div>
                          <div class="form-row">
                             <div class="label">Country:</div>
                             <div>
                                <select id="id_address_courier_country" name="address_courier_country" placeholder="Country">
                                  <option value="" selected="selected">---------</option>
                                  <?php
                                    $oc = 'name';
                                    $ov = 'ASC';
                                    $tbl = 'tbl_country';
                                    $groupby = 'name';
                                    $country = $this->mm->getDataByGroup3($oc,$ov,$tbl,$groupby);
                                    foreach ($country as $country) {
                                  ?>
                                  <option value="<?php echo $country->iso; ?>"><?php echo $country->name; ?></option>
                                  <?php } ?>
                                </select>
                             </div>
                          </div>
                          <div class="form-row">
                             <div class="label">Address:</div>
                             <div><input id="id_address_courier_city" maxlength="100" name="address_courier_city" placeholder="City" type="text" /></div>
                             <div><input id="id_address_courier_street" maxlength="100" name="address_courier_street" placeholder="Street and number" type="text" /></div>
                          </div>
                          <div class="form-row">
                             <div class="label"></div>
                             <div><input id="id_address_courier_postal" maxlength="20" name="address_courier_postal" placeholder="Postal code" type="text" /></div>
                          </div>
                       </fieldset>
                       <fieldset class="fieldset-bank_details" id="fieldset-bank_details">
                          <legend>Bank details</legend>
                          <div class="form-row">
                             <div class="label">Bank account holder's name:</div>
                             <div><input id="id_bank_holder_name" maxlength="100" name="bank_holder_name" placeholder="Bank account holder&#39;s name" type="text" /></div>
                             <sub>Must be the same as in agent agreement!</sub>
                          </div>
                          <div class="form-row">
                             <div class="label">Bank account details:</div>
                             <div><input id="id_bank_account_number" maxlength="200" name="bank_account_number" placeholder="Bank account number (IBAN format)" type="text" /></div>
                             <div><input id="id_bank_beneficiary_name" maxlength="200" name="bank_beneficiary_name" placeholder="Name of bank" type="text" /></div>
                          </div>
                          <div class="form-row">
                             <div class="label"></div>
                             <div><input id="id_bank_beneficiary_address" maxlength="200" name="bank_beneficiary_address" placeholder="Beneficiary bank&#39;s address" type="text" /></div>
                          </div>
                          <div class="form-row">
                             <div class="label">Bank swift code:</div>
                             <div><input id="id_bank_swift_code" maxlength="100" name="bank_swift_code" placeholder="SWIFT (BIC) code" type="text" /></div>
                          </div>
                       </fieldset>
                       <fieldset class="align-center margin-top">
                          <button type="submit" class="btn-condensed lg green">Send application</button>
                       </fieldset>
                    </form>
                 </section>
              </div>
           </div>
        </article>
      </div>
    </div>
    <div class="portlet-bottom portlet-area portlet-area-wide">
    </div>
    <footer class="main-footer bg-text">
      <!-- <div class="row vpadding hide-sm-down">
        <div class="col-xs-3 hide-md-down"><a href="/" title="IBS Agent Portal"><span class="sprite-logo"></span></a></div>
      </div> -->
      <div class="bgb">
        <div class="row vpadding">
           <div class="col-xs-12 col-md-6 type-bebasneue">
              <p class="color-bgw--50 no-margin-bottom">© 2020 Education Malaysia. All Rights Reserved.</p>
              <div class="nav-footer-util color-bgw--50">
                 <nav id="menu-3" class="">
                    <ul>
                    </ul>
                 </nav>
              </div>
           </div>
           <div class="col-xs-12 col-md-6">
           </div>
        </div>
      </div>
      <!-- <div class="row">
        <div class="portlet-area col-md-4">
        </div>
        <div class="portlet-area col-md-4">
        </div>
        <div class="portlet-area col-md-4">
        </div>
      </div> -->
    </footer>
   <!--  <script src="/static/default/lib/responsive-elements/responsive-elements.js"></script> -->
    <script src="http://agent.ibs-b.hu/static/default/lib/greenbox/js/greenbox.js"></script>
    <script src="<?php echo base_url('assets/agent/') ?>css1/js/script.min.js"></script>
    <script>
       $(document).ready(function() {
       var territories_opened = 1;
       var MAX_TERRITORIES_OPENED = 5;
       $('.add-territory').click(function() {
       if (territories_opened < MAX_TERRITORIES_OPENED) {
       territories_opened++;
       $('.territory-' + territories_opened).fadeIn();
       }
       });
       $('.remove-territory').click(function() {
       if (territories_opened > 1) {
       $('.territory-' + territories_opened).find('select').prop('selectedIndex', 0).change();
       $('.territory-' + territories_opened).fadeOut();
       territories_opened--;
       }
       });
       $('.territory-holder select').change(function() {
       var select_inputs = $('.territory-holder select');
       var disabled_ids = [];
       $.each(select_inputs, function(index, value) {
       disabled_ids[index] = $(value).val();
       $(value).find('option').removeAttr('disabled');
       });
       console.log(disabled_ids);
       $.each(select_inputs, function(index, value) {
       for (var i = 0; i < disabled_ids.length; i++) {
       console.log($(value).val());
       if ($(value).val() != disabled_ids[i]) {
       $(value).find('option[value="' + disabled_ids[i] + '"]').attr('disabled', '');
       }
       }
       });
       });
       $('.territory-holder select').change();
       
       function officeIsSame(item) {
       if (item.prop("checked")) {
       $('#fieldset-office_address').fadeOut();
       } else {
       $('#fieldset-office_address').fadeIn();
       }
       }
       $("#id_office_is_same").change(function () {
       officeIsSame($(this));
       });
       officeIsSame($("#id_office_is_same"));
       
       function courierIsSame(item) {
       if (item.prop("checked")) {
       $('#fieldset-courier_address').fadeOut();
       } else {
       $('#fieldset-courier_address').fadeIn();
       }
       }
       $("#id_courier_is_same").change(function () {
       courierIsSame($(this));
       });
       courierIsSame($("#id_courier_is_same"));
       
       
       // copy agreement name
       $('input#id_agreement_name').change(function() {
       $('input#id_bank_holder_name').val($(this).val());
       });
       $('input#id_agreement_name').keyup(function() {
       $('input#id_bank_holder_name').val($(this).val());
       });
       });
       
    </script>
  </body>
</html>