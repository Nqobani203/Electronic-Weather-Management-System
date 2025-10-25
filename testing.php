<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dummy Weather Data Insertion</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin: 20px;
        }
        form {
            width: 50%;
            margin: auto;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            background: #fff;
        }
        input, select, button {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            font-size: 16px;
        }
        button {
            background: #28a745;
            color: white;
            cursor: pointer;
            border: none;
        }
        button:hover {
            background: #218838;
        }
        #response {
            margin-top: 20px;
            font-size: 18px;
        }
    </style>
</head>
<body>

    <h2>Insert Weather Data</h2>

    <form id="weatherForm">
        <label>Temperature (°C):</label>
        <input type="number" step="0.1" name="temperature" required>

        <label>Humidity (%):</label>
        <input type="number" step="0.1" name="humidity" required>

        <label>Rainfall (mm):</label>
        <input type="number" step="0.1" name="rainfall" required>

        <label>Wind Speed (km/s):</label>
        <input type="number" step="0.1" name="wind_speed" required>

        <label>Wind Direction:</label>
        <select name="wind_direction" required>
            <option value="N">North</option>
            <option value="NE">North-East</option>
            <option value="E">East</option>
            <option value="SE">South-East</option>
            <option value="S">South</option>
            <option value="SW">South-West</option>
            <option value="W">West</option>
            <option value="NW">North-West</option>
        </select>

        <label>Pressure (hPa):</label>
        <input type="number" step="0.1" name="pressure" required>

        <button type="submit">Insert Data</button>
    </form>

    <div id="response"></div>

    <script>
        document.getElementById("weatherForm").addEventListener("submit", function(event) {
            event.preventDefault(); // Prevent form from refreshing the page

            let formData = new FormData(this);

            fetch("insert_weather_API.php", {
                method: "POST",
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById("response").innerHTML = `<strong>${data.message}</strong>`;
                if (data.status === "success") {
                    document.getElementById("weatherForm").reset(); // Clear form after successful insert
                }
            })
            .catch(error => console.error("Error:", error));
        });
    </script>

</body>
</html>
