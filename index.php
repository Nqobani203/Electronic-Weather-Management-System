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

// Fetch weather data for graph purpose
$sql = "SELECT recorded_at, temperature, rainfall, wind_speed, pressure FROM weather_data ORDER BY recorded_at ASC";
$result = $conn->query($sql);

// Store data for visualization
$weather_data = [];
while ($row = $result->fetch_assoc()) {
    $weather_data[] = $row;
}

// Fetch the latest weather data to be diplayed on the dashboard
$sql = "SELECT * FROM weather_data ORDER BY recorded_at DESC LIMIT 1";
$result = $conn->query($sql);
$weather = $result->fetch_assoc();

// Close database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Electonic Weather Service</title>
    <link rel="stylesheet" href="style.css">
    <script>
        setInterval(function() {
            location.reload();
        }, 60000);
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>
    <div class="container">
        <div class="weather-input">
            <!--div class="input-group">
                <input type="text" name="" id="userLocation" placeholder="Search for places...">
                <select class="converter" id="converter">
                    <option value="">°C</option>
                    <option value="">°F</option>
                </select>
                <i class="fa fa-search" onclick="findUserLocation()"></i>
                <h1>Weather<br><span>Display</span></h1>
            </div>
            <hr />-->
            <div class="nav"> <!--Navigation starts-->
                <ul>
                    <li>
                        <a href="#">
                            <div class="input-group">
                                <h1>Weather<br><span>Display</span></h1>
                            </div>
                        </a>
                        <hr />
                        <hr />
                        <hr />
                    </li>
                    <li>
                        <a href="index.php">
                            <span class="icon"><ion-icon name="home-outline"></ion-icon></span>
                            <span class="title">Dashboard</span>
                        </a>
                    </li>

                    <li>
                        <a href="history.php">
                            <span class="icon"><ion-icon name="reader-outline"></ion-icon></span>
                            <span class="title">History</span>
                        </a>
                    </li>

                    <li>
                        <a href="weather_chart1by1.php">
                            <span class="icon"><ion-icon name="bar-chart-outline"></ion-icon></span>
                            <span class="title">Virtual adjustment</span>
                        </a>
                    </li>



                </ul>
            </div> <!--Navigation ends-->

        </div>
        <div class="weather-output">
            <div class="topbar">
                <div class="toggle">
                    <ion-icon name="grid-outline"></ion-icon>
                </div>
                <h2 class="heading">Today's Highlights</h2>
            </div>

            <!--Humidy-->
            <div class="Highlights">
                <div class="humidity">
                    Humidity
                    <br><i class="fa-solid fa-water"></i>
                    <h1 id="HValue"><?php echo $weather['humidity']; ?> %</h1>
                </div>
                <!--WindSpeed-->
                <div class="wind-speed">
                    Wind Speed
                    <i class="fa-solid fa-wind"></i>
                    <h1 id="WValue"><?php echo $weather['wind_speed']; ?> km/h</h1>
                </div>

                <!--Rainfall-->
                <div class="rainfall">
                    Rainfall
                    <i class="fa fa-tint" aria-hidden="true"></i>
                    <h1 id="RValue"><?php echo $weather['rainfall']; ?> mm</h1>
                </div>
                <!--Temperature-->
                <div class="temperature">
                    Temperature
                    <i class="fa fa-thermometer-empty" aria-hidden="true"></i>
                    <h1 id="TValue"><?php echo $weather['temperature']; ?> °C</h1>
                </div>
                <!--Wind Direction-->
                <div class="wind-direction">
                    Wind Direction
                    <i class="fa fa-arrows" aria-hidden="true"></i>
                    <h1 id="WDValue"><?php echo $weather['wind_direction']; ?> </h1>
                </div>
                <!--Pressure-->
                <div class="pressure">
                    Pressure
                    <i class="fa-solid fa-volcano"></i>
                    <h1 id="PValue"><?php echo $weather['pressure']; ?> hPa</h1>
                </div>
            </div>
            <br />
            <!--Chart-->
            <!-- Chart -->
            <div class="analyst">
                <div class="graph">
                    <div class="line_graph">
                        <h2>This Week Graphs</h2>
                        <div class="chart">
                            <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
                            <script type="text/javascript">
                                google.charts.load('current', {
                                    'packages': ['corechart']
                                });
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
                                        legend: {
                                            position: 'bottom'
                                        },
                                        hAxis: {
                                            title: 'Date & Time',
                                            titleTextStyle: {
                                                fontSize: 14,
                                                bold: true
                                            }
                                        },
                                        vAxis: {
                                            title: 'Weather Metrics',
                                            titleTextStyle: {
                                                fontSize: 14,
                                                bold: true
                                            },
                                            viewWindow: {
                                                min: 0
                                            }
                                        }
                                    };

                                    var chart = new google.visualization.LineChart(document.getElementById('curve_chart'));
                                    chart.draw(data, options);
                                }
                            </script>
                            <div id="curve_chart" style="width: 100%; height: 500px;"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <script>
        // menu toggle
        let toggle = document.querySelector(".toggle");
        let navigation = document.querySelector(".nav");
        let main = document.querySelector(".weather-output");

        toggle.onclick = function() {
            navigation.classList.toggle("active");
            main.classList.toggle("active");
        }
        // add hovered class in seleted list item
        let list = document.querySelectorAll(".nav li");

        function activelink() {
            list.forEach((item) =>
                item.classList.remove("hovered"));
            item.classList.add("hovered");
        }
        list.forEach((item) =>
            item.addEventListener("mouseover", activelink));
    </script>
    <script src="script.js"></script>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>


</html>