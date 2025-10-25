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

// Default to "Last Week" if no selection is made
$period = isset($_GET['period']) ? $_GET['period'] : "1w";
$customFilter = false;

if (isset($_GET['start_date']) && isset($_GET['end_date']) && !empty($_GET['start_date']) && !empty($_GET['end_date'])) {
    $start_date = $_GET['start_date'];
    $end_date = $_GET['end_date'];

    $start_time = isset($_GET['start_time']) && !empty($_GET['start_time']) ? $_GET['start_time'] : "00:00:00";
    $end_time = isset($_GET['end_time']) && !empty($_GET['end_time']) ? $_GET['end_time'] : "23:59:59";

    $customFilter = true;
}

// Build SQL query
if ($customFilter) {
    $sql = "SELECT recorded_at, temperature, rainfall, wind_speed, pressure 
            FROM weather_data 
            WHERE recorded_at BETWEEN '$start_date $start_time' AND '$end_date $end_time' 
            ORDER BY recorded_at ASC";
} else {
    switch ($period) {
        case "8m": $interval = "8 MONTH"; break;
        case "4m": $interval = "4 MONTH"; break;
        case "1m": $interval = "1 MONTH"; break;
        case "1w": default: $interval = "1 WEEK";
    }

    $sql = "SELECT recorded_at, temperature, rainfall, wind_speed, pressure 
            FROM weather_data 
            WHERE recorded_at >= NOW() - INTERVAL $interval 
            ORDER BY recorded_at ASC";
}

// Fetch data
$result = $conn->query($sql);
$weather_data = [];
while ($row = $result->fetch_assoc()) {
    $weather_data[] = $row;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Weather Graphs</title>
    <script src="https://www.gstatic.com/charts/loader.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin: 20px;
        }
        .filter-options, .date-range {
            margin: 20px 0;
        }
        .chart-container {
            width: 95%;
            max-width: 1200px;
            margin: 20px auto;
        }
        .chart-box {
            margin: 40px 0;
        }
    </style>
</head>
<body>

    <h2>Weather Charts, (Respectively)</h2>

    <!-- Radio Buttons -->
    <div class="filter-options">
        <label><input type="radio" name="period" value="8m" <?php echo ($period == "8m") ? "checked" : ""; ?> onclick="updateGraph(this.value)"> Last 8 Months</label>
        <label><input type="radio" name="period" value="4m" <?php echo ($period == "4m") ? "checked" : ""; ?> onclick="updateGraph(this.value)"> Last 4 Months</label>
        <label><input type="radio" name="period" value="1m" <?php echo ($period == "1m") ? "checked" : ""; ?> onclick="updateGraph(this.value)"> Last Month</label>
        <label><input type="radio" name="period" value="1w" <?php echo ($period == "1w") ? "checked" : ""; ?> onclick="updateGraph(this.value)"> Last Week</label>
    </div>

    <!-- Date Range Form -->
    <div class="date-range">
        <form action="weather_chart1by1.php" method="GET">
            <label>Start Date: <input type="date" name="start_date" required></label>
            <label>Start Time: <input type="time" name="start_time"></label><br><br>
            <label>End Date: <input type="date" name="end_date" required></label>
            <label>End Time: <input type="time" name="end_time"></label><br><br>
            <button type="submit">Apply Custom Range</button>
        </form>
    </div>

    <!-- Chart Containers -->
    <div class="chart-container">
        <div id="temp_chart" class="chart-box" style="height: 400px;"></div>
        <div id="rain_chart" class="chart-box" style="height: 400px;"></div>
        <div id="wind_chart" class="chart-box" style="height: 400px;"></div>
        <div id="pressure_chart" class="chart-box" style="height: 400px;"></div>
    </div>

    <script>
        google.charts.load('current', { packages: ['corechart'] });
        google.charts.setOnLoadCallback(drawCharts);

        function drawCharts() {
            const rawData = [
                <?php foreach ($weather_data as $row) {
                    echo "['" . date('Y-m-d H:i', strtotime($row['recorded_at'])) . "', " .
                        floatval($row['temperature']) . ", " .
                        floatval($row['rainfall']) . ", " .
                        floatval($row['wind_speed']) . ", " .
                        floatval($row['pressure']) . "],";
                } ?>
            ];

            function createData(metricIndex, label) {
                const data = [['Date', label]];
                rawData.forEach(row => {
                    data.push([row[0], row[metricIndex]]);
                });
                return google.visualization.arrayToDataTable(data);
            }

            function draw(id, metricIndex, label, color) {
                const options = {
                    title: label + ' vs Date( & Time)',
                    titleTextStyle: { fontSize: 18, bold: true },
                    backgroundColor: 'white',
                    legend: { position: 'none' },
                    curveType: 'function',
                    hAxis: {
                        title: 'Date( & Time)',
                        slantedText: true,
                        slantedTextAngle: 45
                    },
                    vAxis: {
                        title: label,
                        viewWindow: { min: 0 }
                    },
                    colors: [color]
                };
                const chart = new google.visualization.LineChart(document.getElementById(id));
                chart.draw(createData(metricIndex, label), options);
            }

            draw('temp_chart', 1, 'Temperature (°C)', 'red');
            draw('rain_chart', 2, 'Rainfall (mm)', 'blue');
            draw('wind_chart', 3, 'Wind Speed (m/s)', 'green');
            draw('pressure_chart', 4, 'Pressure (hPa)', 'orange');
        }

        function updateGraph(period) {
            window.location.href = "weather_chart1by1.php?period=" + period;
        }
    </script>

</body>
</html>
