<?php
$websiteEntries = [];
if (!isset($websites) || !is_array($websites)) {
  $websites = [];
}
foreach ($websites as $row) {
  if (is_object($row)) {
    $value = $row->website ?? '';
  } elseif (is_array($row)) {
    $value = $row['website'] ?? '';
  } else {
    $value = '';
  }
  $value = trim((string) $value);
  if ($value === '') {
    continue;
  }
  $id = strtolower(preg_replace('/[^a-z0-9]+/', '', $value));
  if ($id === '') {
    $id = 'site' . count($websiteEntries);
  }
  $label = $value;
  if ($label === strtolower($label)) {
    $label = ucwords(str_replace(['-', '_'], ' ', $label));
  }
  $websiteEntries[] = [
    'value' => $value,
    'id' => $id,
    'label' => $label,
    'url' => base_url($userController . '/lead-dashboard/' . rawurlencode($value)),
  ];
}
?>
<style>
  .center {
    text-align: center;
    font-size: 18px !important;
    font-weight: bold !important;
  }

  div.center h1 {
    color: #0066cc;
    text-shadow: #666666 2px 2px 2px;
  }

  div.center span {
    color: #1aaa8d;
    text-shadow: #666666 0px 1px 1px;
  }
</style>
<main class="content">
  <div class="container-fluid p-0">
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xl-12">
        <div class="tab-content">
          <div class="tab-pane fade show active" id="asignlead" role="tabpanel">

            <div class="card">
              <div class="card-body">
                <div class="row">
                  <div class="col-md-3 center">
                    <div class="area">
                      <h1 class="today ">0</h1>
                      <span>Today</span>
                    </div>
                  </div>
                  <div class="col-md-3 center">
                    <h1 class="last-week ">0</h1>
                    <span>Last 10 days</span>
                  </div>
                  <div class="col-md-3 center">
                    <h1 class="last-month ">0</h1>
                    <span>Last 30 days</span>
                  </div>
                  <div class="col-md-3 center">
                    <h1 class="total ">0</h1>
                    <span>Total</span>
                  </div>
                </div>
              </div>
            </div>

            <div class="card">
              <div class="card-body">
                <table class="table table-striped table-sm">
                  <thead>
                    <tr>
                      <th colspan="2">Website</th>
                      <th>Today</th>
                      <th>Last 10 days</th>
                      <th>Last 30 Days</th>
                      <th>Total</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($websiteEntries as $entry) { ?>
                      <tr>
                        <th colspan="2" class="text-primary">
                          <a href="<?php echo $entry['url']; ?>"><?php echo htmlspecialchars($entry['label'], ENT_QUOTES, 'UTF-8'); ?></a>
                        </th>
                        <td id="<?php echo $entry['id']; ?>today"></td>
                        <td id="<?php echo $entry['id']; ?>10"></td>
                        <td id="<?php echo $entry['id']; ?>30"></td>
                        <td id="<?php echo $entry['id']; ?>total"></td>
                      </tr>
                    <?php } ?>
                  </tbody>
                  <thead>
                    <tr>
                      <th colspan="2">Total</th>
                      <th class="text-danger today">Counting...</th>
                      <th class="text-danger last-week">Counting...</th>
                      <th class="text-danger last-month">Counting...</th>
                      <th class="text-danger total">Counting...</th>
                    </tr>
                  </thead>
                </table>
              </div>
            </div>

            <div class="card">
              <div class="card-header">
                <div class="mb-3">
                  <h3 style="float:left;" class="text-danger">Count Lead By Date</h3>
                  <span style="float:right;">
                    <span id="cAsignLeadCount" class="text-success">0</span>
                  </span>
                </div>
              </div>
              <div class="row">
                <div class="col-md-12">
                  <div class="card-body">
                    <form>
                      <div class="row">
                        <div class="form-group col-md-4 col-sm-12">
                          <label class="form-label sr-onl" for="start_date">From</label>
                          <input name="start_date" class="form-control" type="date" id="start_date" max="<?php echo date('Y-m-d'); ?>">
                          <span id="errsd" class="text-danger"></span>
                        </div>
                        <div class="form-group col-md-4 col-sm-12">
                          <label class="form-label sr-onl" for="end_date">To</label>
                          <input name="end_date" class="form-control" type="date" id="end_date" max="<?php echo date('Y-m-d'); ?>">
                          <span id="erred" class="text-danger"></span>
                        </div>
                        <div class="form-group col-md-4 col-sm-12">
                          <button style="margin-top:33px;" onclick="countLeadbyDate()" type="button" class="btn btn-sm btn-info" id="countLeadBtn">Fetch</button>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>

            <div class="card">
              <div class="card-body">
                <div class="row">
                  <?php foreach ($websiteEntries as $entry) { ?>
                    <div class="col-md-3 col-sm-6 center">
                      <h1 class="web-count-<?php echo $entry['id']; ?>">?</h1>
                      <span><?php echo htmlspecialchars($entry['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                  <?php } ?>
                  <div class="col-md-3 col-sm-6 center">
                    <h1 class="total-by-date ">?</h1>
                    <span>Total</span>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<script>
  const leadWebsites = <?php echo json_encode($websiteEntries, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;

  getTodayLeadCount();
  setTimeout(() => {
    getTodayLeadCount();
  }, 30000);

  function getTodayLeadCount() {
    return new Promise(function(resolve, reject) {

      $.ajax({
        url: "<?php echo base_url('LeadDashboardController/getTodayLeadCount'); ?>",
        success: function(data) {
          //alert(data);
          $(".today").text(data);
        }
      }).fail(err => {
        $(".today").text('0');
      });

      $.ajax({
        url: "<?php echo base_url('LeadDashboardController/getLastWeekLeadCount'); ?>",
        success: function(data) {
          //alert(data);
          $(".last-week").text(data);
        }
      }).fail(err => {
        $(".last-week").text('0');
      });

      $.ajax({
        url: "<?php echo base_url('LeadDashboardController/getLastMonthLeadCount'); ?>",
        success: function(data) {
          //alert(data);
          $(".last-month").text(data);
        }
      }).fail(err => {
        $(".last-month").text('0');
      });

      $.ajax({
        url: "<?php echo base_url('LeadDashboardController/getTotalLeadCount'); ?>",
        success: function(data) {
          //alert(data);
          $(".total").text(data);
        }
      }).fail(err => {
        $(".total").text('0');
      });

      var arr = leadWebsites || [];
      $.each(arr, function(index, site) {
        var value = site.value;
        var id = site.id;

        $.ajax({
          url: "<?php echo base_url('LeadDashboardController/getTodayLeadCountByWeb'); ?>",
          method: "POST",
          data: {
            value: value,
          },
          success: function(data) {
            //alert(data);
            $("#" + id + "today").text(data);
          }
        }).fail(err => {
          $(".today").text('0');
        });

        $.ajax({
          url: "<?php echo base_url('LeadDashboardController/getLastWeekLeadCountByWeb'); ?>",
          method: "POST",
          data: {
            value: value,
          },
          success: function(data) {
            //alert(data);
            $("#" + id + "10").text(data);
          }
        }).fail(err => {
          $(".10").text('0');
        });

        $.ajax({
          url: "<?php echo base_url('LeadDashboardController/getLastMonthLeadCountByWeb'); ?>",
          method: "POST",
          data: {
            value: value,
          },
          success: function(data) {
            //alert(data);
            $("#" + id + "30").text(data);
          }
        }).fail(err => {
          $(".30").text('0');
        });

        $.ajax({
          url: "<?php echo base_url('LeadDashboardController/getTotalLeadCountByWeb'); ?>",
          method: "POST",
          data: {
            value: value,
          },
          success: function(data) {
            //alert(data);
            $("#" + id + "total").text(data);
          }
        }).fail(err => {
          $(".total").text('0');
        });

      });

    });
  }

  function countLeadbyDate() {
    var start_date = $("#start_date").val();
    var end_date = $("#end_date").val();
    //alert(`${start_date} ${to}`);
    if (start_date != '' && end_date != '') {
      return new Promise(function(resolve, reject) {
        $('#countLeadBtn').text('Fetching...');
        setTimeout(() => {

          $.ajax({
            url: "<?php echo base_url('LeadDashboardController/countLeadbyDate'); ?>",
            method: "POST",
            data: {
              start_date: start_date,
              end_date: end_date,
            },
            success: function(data) {
              //alert(data);
              $(".total-by-date").text(data);
              $("#cAsignLeadCount").text(data);
            }
          }).fail(err => {
            console('Failed');
          });

          var arr = leadWebsites || [];
          $.each(arr, function(index, site) {
            var value = site.value;
            var id = site.id;
            $.ajax({
              url: "<?php echo base_url('LeadDashboardController/countLeadbyDateWeb'); ?>",
              method: "POST",
              data: {
                start_date: start_date,
                end_date: end_date,
                value: value,
              },
              success: function(data) {
                //alert(data);
                $(".web-count-" + id).text(data);
              }
            }).fail(err => {
              console('Failed');
            });
          });
          $('#countLeadBtn').text('Fetch');
        }, 2000);
      });
    } else {
      if (start_date == '') {
        $("#errsd").text('Please select start date');
      }
      if (end_date == '') {
        $("#erred").text('Please select end date');
      }
    }
  }
</script>
