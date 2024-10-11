<style>
  .center {
    text-align: center;
    font-size: 18px !important;
    font-weight: bold !important;
  }

  div.center h1,
  h3 {
    color: #0066cc;
    text-shadow: #666666 1px 1px 1px;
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
              <div class="card-body center">
                <center>
                  <h1><?php echo $website->name; ?></h1>
                </center>
              </div>
            </div>

            <div class="card">
              <div class="card-body">
                <div class="row">
                  <div class="col-md-2 center">
                    <h3 class="totalThisWeek ">0</h3>
                    <span>This Week</span>
                  </div>
                  <div class="col-md-2 center">
                    <h3 class="totalLastWeek ">0</h3>
                    <span>Last Week</span>
                  </div>
                  <div class="col-md-2 center">
                    <h3 class="totalThisMonth ">0</h3>
                    <span>This Month</span>
                  </div>
                  <div class="col-md-2 center">
                    <h3 class="totalLastMonth ">0</h3>
                    <span>Last Month</span>
                  </div>
                  <div class="col-md-2 center">
                    <h3 class="totalThisYear ">0</h3>
                    <span>This Year</span>
                  </div>
                  <div class="col-md-2 center">
                    <h3 class="totalLastYear ">0</h3>
                    <span>Last Year</span>
                  </div>

                </div>
                <hr>
                <div class="row">
                  <div class="col-md-6 center">
                    <h3 class="totalToday ">0</h3>
                    <span>Today</span>
                  </div>
                  <div class="col-md-6 center">
                    <h3 class="totalLeads ">0</h3>
                    <span>Total</span>
                  </div>
                </div>
              </div>
            </div>

            <div class="card">
              <div class="card-header">
                <button id="exportBtn" class="btn btn-primary" style="float: right;">Export Now</button>
              </div>
              <div class="card-body">
                <table class="table table-striped table-sm">
                  <thead>
                    <tr>
                      <th>Sr. No.</th>
                      <th>Sources</th>
                      <th>Today</th>
                      <th>This Week</th>
                      <th>Last Week</th>
                      <th>This Month</th>
                      <th>Last Month</th>
                      <th>This Year</th>
                      <th>Last Year</th>
                      <th>Total Leads</th> <!-- New column -->
                    </tr>
                  </thead>
                  <tbody>
                    <?php $i = 1; ?>
                    <?php foreach ($sources as $row) { ?>
                      <tr>
                        <th><?php echo $i; ?></th>
                        <th><?php echo $row->event; ?></th>
                        <td class="today-<?php echo $i; ?>"></td>
                        <td class="thisWeek-<?php echo $i; ?>"></td>
                        <td class="lastWeek-<?php echo $i; ?>"></td>
                        <td class="thisMonth-<?php echo $i; ?>"></td>
                        <td class="lastMonth-<?php echo $i; ?>"></td>
                        <td class="thisYear-<?php echo $i; ?>"></td>
                        <td class="lastYear-<?php echo $i; ?>"></td>
                        <td class="totalLeads-<?php echo $i; ?>"></td> <!-- New cell -->
                      </tr>
                      <?php $i++; ?>
                    <?php } ?>
                  </tbody>
                  <thead>
                    <tr>
                      <th></th>
                      <th>Total</th>
                      <th class="totalToday">0</th>
                      <th class="totalThisWeek">0</th>
                      <th class="totalLastWeek">0</th>
                      <th class="totalThisMonth">0</th>
                      <th class="totalLastMonth">0</th>
                      <th class="totalThisYear">0</th>
                      <th class="totalLastYear">0</th>
                      <th class="totalLeads">0</th> <!-- New column for the total leads -->
                    </tr>
                  </thead>
                </table>
              </div>
            </div>

            <div class="card">
              <div class="card-body">
                <h4>Leads Trend Over Time</h4>
                <canvas id="leadsTrendChart"></canvas>
              </div>
            </div>

            <div class="card">
              <div class="card-body">
                <h4>Leads by Source</h4>
                <canvas id="leadsBySourceChart"></canvas>
              </div>
            </div>

            <div class="card">
              <div class="card-body">
                <h4>Leads Comparison</h4>
                <div class="row">
                  <div class="col-md-6">
                    <!-- Month-based comparison -->
                    <h5>This Month vs. Last Month</h5>
                    <p>This Month: <span class="thisMonthLeads">0</span> Leads</p>
                    <p>Last Month: <span class="lastMonthLeads">0</span> Leads</p>
                    <p>Percentage Change: <span class="percentageChangeMonth">0%</span></p>
                  </div>
                  <div class="col-md-6">
                    <!-- Year-based comparison -->
                    <h5>This Year vs. Last Year</h5>
                    <p>This Year: <span class="thisYearLeads">0</span> Leads</p>
                    <p>Last Year: <span class="lastYearLeads">0</span> Leads</p>
                    <p>Percentage Change: <span class="percentageChangeYear">0%</span></p>
                  </div>
                </div>
              </div>
            </div>

            <div class="card">
              <div class="card-body">
                <h4>Month-Wise Lead Data for <?php echo date('Y'); ?></h4>
                <table class="table table-sm table-striped">
                  <thead>
                    <tr>
                      <th>Month</th>
                      <th>Leads</th>
                      <th>Percentage Change</th>
                    </tr>
                  </thead>
                  <tbody id="month-wise-leads"></tbody>
                </table>
              </div>
            </div>

            <div class="card">
              <div class="card-header">
                <button id="yearWiseExportBtn" class="btn btn-primary" style="float: right;">Export Now</button>
              </div>
              <div class="card-body">
                <h4>Year-Wise Lead Data by Source</h4>
                <table class="yearWiseLeadData table table-sm table-striped">
                  <thead>
                    <tr>
                      <th>Sr. No.</th> <!-- Added Sr. No. column -->
                      <th>Source</th>
                      <th><?php echo date('Y'); ?></th>
                      <th><?php echo date('Y') - 1; ?></th>
                      <th><?php echo date('Y') - 2; ?></th>
                      <th><?php echo date('Y') - 3; ?></th>
                    </tr>
                  </thead>
                  <tbody id="year-wise-leads"></tbody>
                </table>
              </div>
            </div>




            <script>
              $(document).ready(function() {
                // Initialize total variables outside the loop
                var totalToday = 0;
                var totalThisWeek = 0;
                var totalLastWeek = 0;
                var totalThisMonth = 0;
                var totalLastMonth = 0;
                var totalThisYear = 0;
                var totalLastYear = 0;
                var totalLeads = 0; // Variable to accumulate total leads

                var ajaxCalls = []; // To keep track of all AJAX requests

                <?php $i = 1; ?>
                <?php foreach ($sources as $row) { ?>
                  // Create an AJAX call for each event
                  var ajaxCall = $.ajax({
                    url: "<?php echo base_url('LeadDashboardController/getLeadCountBySource'); ?>",
                    method: "POST",
                    data: {
                      event: "<?php echo $row->event; ?>",
                      website: "<?php echo $website->website; ?>",
                    },
                    success: function(data) {
                      var result = JSON.parse(data);

                      // Update individual row
                      $('.today-<?php echo $i; ?>').text(result.today);
                      $('.thisWeek-<?php echo $i; ?>').text(result.thisWeek);
                      $('.lastWeek-<?php echo $i; ?>').text(result.lastWeek);
                      $('.thisMonth-<?php echo $i; ?>').text(result.thisMonth);
                      $('.lastMonth-<?php echo $i; ?>').text(result.lastMonth);
                      $('.thisYear-<?php echo $i; ?>').text(result.thisYear);
                      $('.lastYear-<?php echo $i; ?>').text(result.lastYear);
                      $('.totalLeads-<?php echo $i; ?>').text(result.totalSourceLeads);

                      // New: update Total Leads for the current event
                      var totalForSource = result.totalSourceLeads; // Update total for this event

                      // Accumulate totals
                      totalToday += parseInt(result.today);
                      totalThisWeek += parseInt(result.thisWeek);
                      totalLastWeek += parseInt(result.lastWeek);
                      totalThisMonth += parseInt(result.thisMonth);
                      totalLastMonth += parseInt(result.lastMonth);
                      totalThisYear += parseInt(result.thisYear);
                      totalLastYear += parseInt(result.lastYear);
                      totalLeads += totalForSource; // Accumulate total leads
                    }
                  });

                  // Add this call to the list of AJAX requests
                  ajaxCalls.push(ajaxCall);

                  <?php $i++; ?>
                <?php } ?>

                // Once all AJAX requests are done, update the total row
                $.when.apply($, ajaxCalls).done(function() {
                  $('.totalToday').text(totalToday);
                  $('.totalThisWeek').text(totalThisWeek);
                  $('.totalLastWeek').text(totalLastWeek);
                  $('.totalThisMonth').text(totalThisMonth);
                  $('.totalLastMonth').text(totalLastMonth);
                  $('.totalThisYear').text(totalThisYear);
                  $('.totalLastYear').text(totalLastYear);
                  $('.totalLeads').text(totalLeads); // Update the total leads for all sources
                });
              });
            </script>

            <script>
              $(document).ready(function() {
                // AJAX call to fetch leads trend data
                $.ajax({
                  url: "<?php echo base_url('LeadDashboardController/getLeadsTrendData'); ?>",
                  method: "POST",
                  data: {
                    website: "<?php echo $website->website; ?>",
                    startDate: "2024-01-01", // Replace with your actual date range
                    endDate: "2024-10-01"
                  },
                  success: function(response) {
                    var data = JSON.parse(response);
                    var ctx = document.getElementById('leadsTrendChart').getContext('2d');

                    // Create a Line Chart
                    var chart = new Chart(ctx, {
                      type: 'line',
                      data: {
                        labels: data.dates, // X-axis labels (dates)
                        datasets: [{
                          label: 'Number of Leads',
                          data: data.leads, // Y-axis data (number of leads)
                          borderColor: 'rgba(75, 192, 192, 1)',
                          backgroundColor: 'rgba(75, 192, 192, 0.2)',
                          borderWidth: 1
                        }]
                      },
                      options: {
                        responsive: true,
                        scales: {
                          x: {
                            title: {
                              display: true,
                              text: 'Date'
                            }
                          },
                          y: {
                            beginAtZero: true,
                            title: {
                              display: true,
                              text: 'Leads'
                            }
                          }
                        }
                      }
                    });
                  },
                  error: function() {
                    console.log('Failed to fetch data');
                  }
                });
              });
            </script>

            <script>
              $(document).ready(function() {
                // AJAX call to fetch leads by event data
                $.ajax({
                  url: "<?php echo base_url('LeadDashboardController/getLeadsBySourceData'); ?>",
                  method: "POST",
                  data: {
                    website: "<?php echo $website->website; ?>",
                  },
                  success: function(response) {
                    var data = JSON.parse(response);

                    // Generate random colors for each event
                    var backgroundColors = [];
                    for (var i = 0; i < data.sources.length; i++) {
                      var color = 'rgba(' + Math.floor(Math.random() * 255) + ', ' + Math.floor(Math.random() * 255) + ', ' + Math.floor(Math.random() * 255) + ', 0.6)';
                      backgroundColors.push(color);
                    }

                    var ctx = document.getElementById('leadsBySourceChart').getContext('2d');

                    // Create a Pie Chart
                    var chart = new Chart(ctx, {
                      type: 'pie',
                      data: {
                        labels: data.sources, // Labels (lead sources)
                        datasets: [{
                          label: 'Leads by Source',
                          data: data.leads, // Data (number of leads per event)
                          backgroundColor: backgroundColors, // Background color for each slice
                          borderColor: 'rgba(255, 255, 255, 1)', // Border color
                          borderWidth: 1
                        }]
                      },
                      options: {
                        responsive: true,
                        plugins: {
                          legend: {
                            position: 'top',
                          },
                          tooltip: {
                            callbacks: {
                              label: function(tooltipItem) {
                                var label = tooltipItem.label || '';
                                var value = tooltipItem.raw || 0;
                                return label + ': ' + value + ' leads';
                              }
                            }
                          }
                        }
                      }
                    });
                  },
                  error: function() {
                    console.log('Failed to fetch data');
                  }
                });
              });
            </script>

            <script>
              $(document).ready(function() {
                // AJAX call to fetch lead comparison data
                $.ajax({
                  url: "<?php echo base_url('LeadDashboardController/getLeadComparisonData'); ?>",
                  method: "POST",
                  data: {
                    website: "<?php echo $website->website; ?>" // Pass the current website
                  },
                  success: function(response) {
                    var result = JSON.parse(response);

                    // Update the UI with the month-based comparison data
                    $('.thisMonthLeads').text(result.thisMonthLeads);
                    $('.lastMonthLeads').text(result.lastMonthLeads);

                    // Format and update the percentage change for months
                    var formattedPercentageMonth = result.percentageChangeMonth.toFixed(2) + '%';
                    if (result.percentageChangeMonth >= 0) {
                      $('.percentageChangeMonth').text('+' + formattedPercentageMonth).css('color', 'green');
                    } else {
                      $('.percentageChangeMonth').text(formattedPercentageMonth).css('color', 'red');
                    }

                    // Update the UI with the year-based comparison data
                    $('.thisYearLeads').text(result.thisYearLeads);
                    $('.lastYearLeads').text(result.lastYearLeads);

                    // Format and update the percentage change for years
                    var formattedPercentageYear = result.percentageChangeYear.toFixed(2) + '%';
                    if (result.percentageChangeYear >= 0) {
                      $('.percentageChangeYear').text('+' + formattedPercentageYear).css('color', 'green');
                    } else {
                      $('.percentageChangeYear').text(formattedPercentageYear).css('color', 'red');
                    }
                  },
                  error: function() {
                    console.log('Failed to fetch data');
                  }
                });
              });
            </script>

            <script>
              $(document).ready(function() {
                // AJAX call to fetch month-wise lead data
                $.ajax({
                  url: "<?php echo base_url('LeadDashboardController/getMonthWiseLeadData'); ?>",
                  method: "POST",
                  data: {
                    website: "<?php echo $website->website; ?>" // Pass the current website
                  },
                  success: function(response) {
                    var result = JSON.parse(response);

                    // Clear any previous data in the table
                    $('#month-wise-leads').empty();

                    // Loop through the result and add rows to the table
                    result.forEach(function(monthData) {
                      var formattedPercentage = monthData.percentageChange.toFixed(2) + '%';
                      var percentageChangeClass = monthData.percentageChange >= 0 ? 'green' : 'red';

                      $('#month-wise-leads').append(
                        `<tr>
                        <td>${monthData.month}</td>
                        <td>${monthData.leads}</td>
                        <td class="${percentageChangeClass}">${formattedPercentage}</td>
                    </tr>`
                      );
                    });
                  },
                  error: function() {
                    console.log('Failed to fetch month-wise data');
                  }
                });
              });
            </script>

            <script>
              $(document).ready(function() {
                // Initialize variables to accumulate total leads for each year
                var currentYear = new Date().getFullYear(); // Get current year dynamically
                var year1 = currentYear;
                var year2 = currentYear - 1;
                var year3 = currentYear - 2;
                var year4 = currentYear - 3;

                var totalYear1 = 0;
                var totalYear2 = 0;
                var totalYear3 = 0;
                var totalYear4 = 0;

                var ajaxCalls = []; // To track AJAX requests

                // Fetch sources and website from PHP dynamically
                var sourcesArray = <?php echo json_encode($sources); ?>; // Dynamic sources from PHP
                var websiteString = "<?php echo $website->website; ?>"; // Website from PHP

                // Function to calculate percentage change
                function calculatePercentageChange(current, previous) {
                  return previous > 0 ? ((current - previous) / previous) * 100 : 0;
                }

                // Function to add the color class based on percentage
                function getPercentageClass(percentage) {
                  return percentage >= 0 ? 'text-success' : 'text-danger'; // Green for positive, red for negative
                }

                // Loop through each event to fetch year-wise data
                sourcesArray.forEach(function(event, index) {
                  // Create a new table row for each event with Sr. No.
                  var srNo = index + 1; // Increment Sr. No. for each event
                  var row = `
                          <tr>
                            <td>${srNo}</td> <!-- Sr. No. column -->
                            <td class="event-${index}">${event.event}</td>
                            <td class="leads-${year1}-${index}"></td>
                            <td class="leads-${year2}-${index}"></td>
                            <td class="leads-${year3}-${index}"></td>
                            <td class="leads-${year4}-${index}"></td>
                          </tr>
                        `;
                  $('#year-wise-leads').append(row);

                  // Make AJAX request for year-wise lead data by event
                  var ajaxCall = $.ajax({
                    url: "<?php echo base_url('LeadDashboardController/getYearWiseLeadDataBySource'); ?>",
                    method: "POST",
                    data: {
                      sources: [event.event], // Send the current event as an array
                      website: websiteString
                    },
                    success: function(data) {
                      var result = JSON.parse(data);

                      if (result && result.length > 0) {
                        var sourceData = result[0]; // We are processing one event at a time

                        // Get leads for each dynamic year
                        var leadsCurrent = sourceData[year1] ? sourceData[year1].leads : 0;
                        var leadsPrevious1 = sourceData[year2] ? sourceData[year2].leads : 0;
                        var leadsPrevious2 = sourceData[year3] ? sourceData[year3].leads : 0;
                        var leadsPrevious3 = sourceData[year4] ? sourceData[year4].leads : 0;

                        // Calculate percentage change
                        var percentCurrent = calculatePercentageChange(leadsCurrent, leadsPrevious1);
                        var percentPrevious1 = calculatePercentageChange(leadsPrevious1, leadsPrevious2);
                        var percentPrevious2 = calculatePercentageChange(leadsPrevious2, leadsPrevious3);

                        // Update the table with leads and percentage changes
                        $(`.leads-${year1}-${index}`).html(leadsCurrent + ' <span class="' + getPercentageClass(percentCurrent) + '">(' + percentCurrent.toFixed(2) + '%)</span>');
                        $(`.leads-${year2}-${index}`).html(leadsPrevious1 + ' <span class="' + getPercentageClass(percentPrevious1) + '">(' + percentPrevious1.toFixed(2) + '%)</span>');
                        $(`.leads-${year3}-${index}`).html(leadsPrevious2 + ' <span class="' + getPercentageClass(percentPrevious2) + '">(' + percentPrevious2.toFixed(2) + '%)</span>');
                        $(`.leads-${year4}-${index}`).text(leadsPrevious3);

                        // Accumulate totals
                        totalYear1 += leadsCurrent;
                        totalYear2 += leadsPrevious1;
                        totalYear3 += leadsPrevious2;
                        totalYear4 += leadsPrevious3;
                      }
                    },
                    error: function(xhr, status, error) {
                      console.log("AJAX Error: ", error);
                    }
                  });

                  // Add the AJAX request to the list
                  ajaxCalls.push(ajaxCall);
                });

                // After all AJAX requests are done, calculate and append the totals row
                $.when.apply($, ajaxCalls).done(function() {
                  // Calculate percentage changes for the total row
                  var totalPercentCurrent = calculatePercentageChange(totalYear1, totalYear2);
                  var totalPercentPrevious1 = calculatePercentageChange(totalYear2, totalYear3);
                  var totalPercentPrevious2 = calculatePercentageChange(totalYear3, totalYear4);

                  // Append total row with percentage changes
                  var totalRow = `
                          <tr>
                            <td></td>
                            <td><strong>Total</strong></td>
                            <td class="total-${year1}">${totalYear1} <span class="${getPercentageClass(totalPercentCurrent)}">(${totalPercentCurrent.toFixed(2)}%)</span></td>
                            <td class="total-${year2}">${totalYear2} <span class="${getPercentageClass(totalPercentPrevious1)}">(${totalPercentPrevious1.toFixed(2)}%)</span></td>
                            <td class="total-${year3}">${totalYear3} <span class="${getPercentageClass(totalPercentPrevious2)}">(${totalPercentPrevious2.toFixed(2)}%)</span></td>
                            <td class="total-${year4}">${totalYear4}</td>
                          </tr>
                      `;
                  $('#year-wise-leads').append(totalRow);
                });
              });
            </script>





          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<script>
  document.getElementById('exportBtn').addEventListener('click', function() {
    // Create a workbook and worksheet
    var wb = XLSX.utils.book_new();
    var ws = XLSX.utils.table_to_sheet(document.querySelector('.table')); // Get the table element

    // Add the worksheet to the workbook
    XLSX.utils.book_append_sheet(wb, ws, 'Leads Data');

    // Export the Excel file
    XLSX.writeFile(wb, 'Leads_Data.xlsx');
  });

  document.getElementById('yearWiseExportBtn').addEventListener('click', function() {
    // Create a workbook and worksheet
    var wb = XLSX.utils.book_new();
    var ws = XLSX.utils.table_to_sheet(document.querySelector('.yearWiseLeadData')); // Get the table element

    // Add the worksheet to the workbook
    XLSX.utils.book_append_sheet(wb, ws, 'Leads Data');

    // Export the Excel file
    XLSX.writeFile(wb, 'Leads_Data.xlsx');
  });
</script>