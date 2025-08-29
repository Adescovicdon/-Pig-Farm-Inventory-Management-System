<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>RedCock Farm</title>
    <link rel="icon" type="image/x-icon" href="assets/img/companyimages/favicon.png">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">



</head>

<body>

    <div class="container-scroller">


        <div class="container-fluid page-body-wrapper">


            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6 stretch-card grid-margin">
                                    <div class="card bg-gradient-info card-img-holder text-white" style="height: 150px;">
                                        <div class="card-body">

                                            <div id="piechart" style="width: 100%; height: 500px;"></div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>



                </div>

            </div>

        </div>
        <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
        <script type="text/javascript">
            google.charts.load('current', {
                'packages': ['corechart']
            });
            google.charts.setOnLoadCallback(drawChart);

            function drawChart() {

                var data = google.visualization.arrayToDataTable([
                    ['Task', 'Hours per Day'],
                    ['Chik', 11],
                    ['Birds', 2],
                    ['Meat', 2],
                    ['Egg', 1]
                ]);

                var options = {
                    title: 'Farm Store'
                };

                var chart = new google.visualization.PieChart(document.getElementById('piechart'));

                chart.draw(data, options);
            }
        </script>
</body>

</html>