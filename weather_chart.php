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
$customFilter = false; // Flag to check if custom date range is used

// Check if custom date range is applied
if (isset($_GET['start_date']) && isset($_GET['end_date']) && !empty($_GET['start_date']) && !empty($_GET['end_date'])) {
    $start_date = $_GET['start_date'];
    $end_date = $_GET['end_date'];

    // If time is provided, use it; otherwise, set default full-day range
    $start_time = isset($_GET['start_time']) && !empty($_GET['start_time']) ? $_GET['start_time'] : "00:00:00";
    $end_time = isset($_GET['end_time']) && !empty($_GET['end_time']) ? $_GET['end_time'] : "23:59:59";

    $customFilter = true;
}

// Determine SQL query based on selection
if ($customFilter) {
    $sql = "SELECT recorded_at, temperature, rainfall, wind_speed, pressure 
            FROM weather_data 
            WHERE recorded_at BETWEEN '$start_date $start_time' AND '$end_date $end_time' 
            ORDER BY recorded_at ASC";
} else {
    switch ($period) {
        case "8m":
            $interval = "8 MONTH";
            break;
        case "4m":
            $interval = "4 MONTH";
            break;
        case "1m":
            $interval = "1 MONTH";
            break;
        case "1w":
        default:
            $interval = "1 WEEK"; // Default selection
    }

    $sql = "SELECT recorded_at, temperature, rainfall, wind_speed, pressure 
            FROM weather_data 
            WHERE recorded_at >= NOW() - INTERVAL $interval 
            ORDER BY recorded_at ASC";
}

// Fetch weather data based on selected period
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
        .chart-container {
            width: 90%;
            max-width: 1000px;
            margin: auto;
        }
        .filter-options, .date-range {
            margin: 20px 0;
        }
        .filter-options label, .date-range label {
            margin-right: 15px;
            font-size: 16px;
            cursor: pointer;
        }
        .filter-options input, .date-range input {
            cursor: pointer;
        }
    </style>
</head>
<body>

    <h2>Weather Data Line Graph</h2>

    <!-- Filter options for selecting period -->
    <div class="filter-options">
        <label><input type="radio" name="period" value="8m" <?php echo ($period == "8m") ? "checked" : ""; ?> onclick="updateGraph(this.value)"> Last 8 Months</label>
        <label><input type="radio" name="period" value="4m" <?php echo ($period == "4m") ? "checked" : ""; ?> onclick="updateGraph(this.value)"> Last 4 Months</label>
        <label><input type="radio" name="period" value="1m" <?php echo ($period == "1m") ? "checked" : ""; ?> onclick="updateGraph(this.value)"> Last Month</label>
        <label><input type="radio" name="period" value="1w" <?php echo ($period == "1w") ? "checked" : ""; ?> onclick="updateGraph(this.value)"> Last Week</label>
    </div>

    <!-- Custom Date Range Selection -->
    <div class="date-range">
        <form action="weather_chart.php" method="GET">
            <label>Start Date: <input type="date" name="start_date" required></label>
            <label>Start Time: <input type="time" name="start_time"></label>
            <br><br>
            <label>End Date: <input type="date" name="end_date" required></label>
            <label>End Time: <input type="time" name="end_time"></label>
            <br><br>
            <button type="submit">Apply Custom Range</button>
        </form>
    </div>

    <div class="chart-container">
        <div id="curve_chart" style="width: 100%; height: 500px;"></div>
    </div>

    <script type="text/javascript">
        google.charts.load('current', {'packages':['corechart']});
        google.charts.setOnLoadCallback(drawChart);

        function drawChart() {
            var data = google.visualization.arrayToDataTable([
                ['Date', 'Temperature (°C)', 'Rainfall (mm)', 'Wind Speed (m/s)', 'Pressure (hPa)'],
                <?php
                foreach ($weather_data as $row) {
                    echo "['" . date('Y-m-d H:i', strtotime($row['recorded_at'])) . "', " .
                        floatval($row['temperature']) . ", " .
                        floatval($row['rainfall']) . ", " .
                        floatval($row['wind_speed']) . ", " .
                        floatval($row['pressure']) . "],";
                }
                ?>
            ]);

            var options = {
                backgroundColor: 'white',
                title: 'Weather Data Trends',
                titleTextStyle: {
                    fontSize: 20,
                    fontName: 'Arial',
                    bold: true,
                    textAlign: 'center',
                    color: '#4F4F4F'
                },
                curveType: 'function',
                legend: { position: 'bottom' },
                hAxis: {
                    title: 'Date & Time',
                    titleTextStyle: { fontSize: 14, bold: true }
                },
                vAxis: {
                    title: 'Weather Metrics',
                    titleTextStyle: { fontSize: 14, bold: true },
                    viewWindow: { min: 0 }
                }
            };

            var chart = new google.visualization.LineChart(document.getElementById('curve_chart'));
            chart.draw(data, options);
        }

        function updateGraph(period) {
            window.location.href = "weather_chart.php?period=" + period;
        }
    </script>

</body>
</html>
