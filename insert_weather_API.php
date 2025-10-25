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
    die(json_encode(["status" => "error", "message" => "Database connection failed"]));
}

// Handle API request (POST method)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get input values
    $data = json_decode(file_get_contents("php://input"), true);

    if (!$data){
        echo json_encode(["status" => "error", "message" => "Invalid JSON Format"]);
        exit;
    }

    $temperature = $data['temperature'] ?? '';
    $humidity = $data['humidity'] ?? '';
    $rainfall = $data['rainfall'] ?? '';
    $wind_speed = $data['wind_speed'] ?? '';
    $wind_direction = $data['wind_direction'] ?? '';
    $pressure = $data['pressure'] ?? '';

    // Validate data (Ensure no empty values)
    if ($temperature == "" || $humidity =="" || $rainfall == ""  || $wind_speed == "" || $wind_direction == "" || $pressure == "") {
        echo json_encode(["status" => "error", "message" => "All fields are required"]);
        exit;
    }

    // Insert data into the database
    $sql = "INSERT INTO weather_data (temperature, humidity, rainfall, wind_speed, wind_direction, pressure, recorded_at) 
            VALUES ('$temperature', '$humidity', '$rainfall', '$wind_speed', '$wind_direction', '$pressure', NOW())";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["status" => "success", "message" => "Weather data inserted successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error inserting data: " . $conn->error]);
    }
}

// Close connection
$conn->close();
?>
