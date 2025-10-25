<?php
// Database connection details
$host = "localhost"; // XAMPP default host
$user = "root"; // XAMPP default username
$pass = ""; // No password by default in XAMPP
$dbname = "ewms"; // Your database name

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch weather data
$sql = "SELECT * FROM weather_data ORDER BY recorded_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather Data History</title>
    <link rel="stylesheet" href="history.css">
    <script>
        setInterval(function () {
            location.reload();
        }, 60000);
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>
    <div class="container">
        <div class="weather-input">
 
        </div>
        <div class="weather-output">
           
        <main class="table">
        <section class="table__header">
            <h1>History Data Table</h1>
           

        </section>
        <section class="table__body">
        <table class="table">
  <thead>
    <tr>
  
      <th scope="col">Weather_ID </th>
      <th scope="col">Temperature_(C°) </th>
      <th scope="col">Rainfall (mm) </th>
      <th scope="col">Wind_Speed </th>
      <th scope="col">Wind_Direction </th>
      <th scope="col">Pressure </th>
      <th scope="col">Recorded_at </th>

    </tr>
  </thead>
  <tbody>
    <?php
   if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['temperature']}</td>
        <td>{$row['rainfall']}</td>
        <td>{$row['wind_speed']}</td>
        <td>{$row['wind_direction']}</td>
        <td>{$row['pressure']}</td>
        <td>{$row['recorded_at']}</td>
      </tr>";
    }
}else {
    echo "<tr><td colspan='7'>No data available</td></tr>";
}
?>
  </tbody>
</table>
        </section>



        </div>
    </div>
    <script>
        // menu toggle
        let toggle = document.querySelector(".toggle");
        let navigation = document.querySelector(".nav");
        let main = document.querySelector(".weather-output");

        toggle.onclick = function () {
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