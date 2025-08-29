<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
    google.charts.load('current', {
        'packages': ['corechart']
    });
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {

        var data = google.visualization.arrayToDataTable([
            ['Task', 'Hours per Day'],
            <?php
            $query3 = mysqli_query($con, "SELECT sum(no_male) AS male_pig from pigs");
            $row = mysqli_fetch_assoc($query3);
            $male_pig = $row['male_pig'];
            ?>['Male Pigs', <?php print $male_pig; ?>],
            <?php
             $query3 = mysqli_query($con, "SELECT sum(no_female) AS female_pig from pigs");
                                            $row = mysqli_fetch_assoc($query3);
                                            $female_pig = $row['female_pig'];
            ?>['Female Pigs', <?php print $female_pig; ?>],
            <?php
            $query3 = mysqli_query($con, "SELECT sum(quantity) AS pregnant_pig from gestation ");
            $row = mysqli_fetch_assoc($query3);
            $pregnant_pig = $row['pregnant_pig'];
            ?>['Pregnant Pigs', <?php print $pregnant_pig; ?>],
        ]);

        var options = {
            title: 'Pig Farm Data'
        };

        var chart = new google.visualization.PieChart(document.getElementById('piechart'));

        chart.draw(data, options);
    }
</script>