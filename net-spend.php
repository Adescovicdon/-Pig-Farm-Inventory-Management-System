<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<?php
$income_query = mysqli_query($con, "SELECT sum(raw_amount) AS raw_amount from income ");
$income_row = mysqli_fetch_assoc($income_query);
$total_income = $income_row['raw_amount'];

$feed_query = mysqli_query($con, "SELECT sum(raw_amount) AS raw_amount from feed ");
$feed_row = mysqli_fetch_assoc($feed_query);
$feed_expenses = $feed_row['raw_amount'];

$vaccine_query = mysqli_query($con, "SELECT sum(raw_amount) AS raw_amount from vaccination");
$vacine_row = mysqli_fetch_assoc($vaccine_query);
$vacine_expenses = $vacine_row['raw_amount'];

$expenses_query = mysqli_query($con, "SELECT sum(raw_amount) AS raw_amount from expenses");
$expences_row = mysqli_fetch_assoc($expenses_query);
$expenses = $expences_row['raw_amount'];

$total_expenses = $feed_expenses + $vacine_expenses + $expenses;

$profitmade = $total_income - $total_expenses;
if ($profitmade > $total_expenses) {
  $profit = $profitmade;
  $loss =  '0';
} else {
  $profit =  '0';
  $loss =  $profitmade;
}
?>
<script type="text/javascript">
  google.charts.load('current', {
    'packages': ['corechart']
  });
  google.charts.setOnLoadCallback(drawChart);


  function drawChart() {
    var data = google.visualization.arrayToDataTable([
      ['Year', 'Income', 'Expenses', 'Profit', 'loss'],
      //Total
      ['', <?php print $total_income; ?>, -<?php print $total_expenses; ?>, <?php print $profit; ?>, <?php print $loss; ?>],
      //list
      ['', 0, 200000, '', ''],
      ['', 0, 400000, '', ''],
      ['', 0, 261500, '', ''],
      ['', '', 20000, '', ''],
      ['', '', 100000, '', ''],
      ['', '', 100000, '', ''],
      ['', '', 120000, '', ''],
      ['', '', 139800, '', ''],
      ['', '', 400000, '', ''],
      ['', '', 720000, '', ''],
      ['', '', 1000, '', ''],
      ['', '', 4000, '', ''],
      ['', '', 3000, '', ''],
      ['', '', 4200, '', ''],
      ['', '', 6000, '', ''],
      ['', '', 6500, '', ''],
      ['', '', 4000, '', ''],
      ['', '', 5800, '', ''],
      ['', '', 6200, '', ''],
      ['', '', 6500, '', '']
    ]);

    var options = {
      title: 'Flodon Farm Chart',
      curveType: 'function',
      legend: {
        position: 'bottom'
      },
      colors: ['blue', 'orange', 'Green', 'red']
    };

    var chart = new google.visualization.LineChart(document.getElementById('curve_chart'));

    chart.draw(data, options);
  }
</script>