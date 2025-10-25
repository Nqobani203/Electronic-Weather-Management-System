<?php
// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "ewms";

// Connect to MySQL
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch weather data
$sql = "SELECT recorded_at, temperature, rainfall, wind_speed, pressure FROM weather_data ORDER BY recorded_at ASC";
$result = $conn->query($sql);

// Store data for visualization
$weather_data = [];
while ($row = $result->fetch_assoc()) {
    $weather_data[] = $row;
}

// Close database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather Data Line Graph</title>
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin: 20px;
        }
        .chart {
            width: 100vh;
            height: 600px;
            margin: auto;
        }
    </style>
</head>
<body>

    <h2>Weather Data Line Graph</h2>

    <div class="chart">
        <script type="text/javascript">
            google.charts.load('current', {'packages':['corechart']});
            google.charts.setOnLoadCallback(drawChart);

            function drawChart() {
                var data = google.visualization.arrayToDataTable([
                    ['Date', 'Temperature (°C)', 'Rainfall (mm)', 'Wind Speed (m/s)', 'Pressure (hPa)'],
                    <?php 
                    foreach ($weather_data as $row) {
                        echo "['" . $row['recorded_at'] . "', " . 
                             $row['temperature'] . ", " . 
                             $row['rainfall'] . ", " . 
                             $row['wind_speed'] . ", " . 
                             $row['pressure'] . "],";
                    }
                    ?>
                ]);

                var options = {
                    backgroundColor: 'white',
                    title: 'Weather Data Trends',
                    titleTextStyle: {
                        fontSize: 25,
                        fontName: 'Source Sans Pro',
                        bold: true,
                        textAlign: 'center',
                        color: '#4F4F4F'
                    },
                    curveType: 'function',
                    legend: { position: 'bottom' },
                    vAxis: {
                        title: 'Weather Metrics',
                        titleTextStyle: {
                            fontSize: 20,
                            italic: false,
                            bold: true
                        },
                        viewWindow: { min: 0 }
                    }
                };

                var chart = new google.visualization.LineChart(document.getElementById('curve_chart'));
                chart.draw(data, options);
            }
        </script>

        <div id="curve_chart" class="chart"></div>
    </div>

</body>
</html>
