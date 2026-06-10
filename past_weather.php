<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Past Weather Data</title>
   <link rel="stylesheet" href="./Subham_Shrestha_2408832.css">
   <style>
      
      .past-data-table {
         margin-top: 20px;
         background-color: rgba(154, 140, 153, 0.5);
         color: #fff;
         width: 95%;
         border-radius: 12px;
         padding: 20px;
         text-align: center;
         border-collapse: collapse; 
         border: 2px solid #000; 
      }
      .past-data-table th,
      .past-data-table td {
         padding: 10px; 
      }
      .past-data-table tr:first-child {
         color: #000; 
         font-weight: bold; 
      }
   </style>
</head>
<body>
   <div class="container">
      <h1>Past Weather Data</h1>
      <table class="past-data-table">
         <tr>
            <th>Day</th>
            <th>Time</th>
            <th>Temperature</th>
            <th>City</th>
            <th>Wind Speed</th>
            <th>Humidity</th>
         </tr>
         <?php
         date_default_timezone_set('Asia/Kathmandu');
         // Function to fetch weather data from OpenWeatherMap API
         function fetchWeatherData() {
            $apiKey = "24ed31316d514b9fa921c301901a1e01";
            $city = "Guwahati";
            $url = "http://api.openweathermap.org/data/2.5/weather?q=$city&appid=$apiKey&units=metric";
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_URL, $url);
            $data = curl_exec($ch);
            curl_close($ch);
            return json_decode($data, true);
         }

         // Database connection parameters
         $servername = "localhost";
         $username = "root"; 
         $password = ""; 
         $dbname = "subham"; 

         // Create connection
         $conn = new mysqli($servername, $username, $password, $dbname);

         // Check connection
         if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
         }

         // Fetch weather data from OpenWeatherMap API
         $weatherData = fetchWeatherData();

        //insert weather data into the database
$sql = "INSERT INTO weather_table (DAY, TIME, TEMPERATURE, CITY, WIND_SPEED, HUMIDITY) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

// Check if the prepare statement was successful
if ($stmt === false) {
    echo "Error: " . $conn->error;
} else {
    // Extract specific elements from the $weatherData array
    $day = date('l');
    $time = date('H:i:s');
    $temperature = $weatherData['main']['temp']; 
    $city = $weatherData['name']; 
    $wind_speed = $weatherData['wind']['speed']; 
    $humidity = $weatherData['main']['humidity'] . '%'; 

    // Bind parameters and execute statement
    $stmt->bind_param("ssssss", $day, $time, $temperature, $city, $wind_speed, $humidity);
    $stmt->execute();
    $stmt->close();
}
         // Fetch and display past 7 days weather data for the city "Guwahati"
         $sql = "SELECT * FROM weather_table WHERE CITY = 'Guwahati' ORDER BY TIMESTAMP DESC LIMIT 7";
         $result = $conn->query($sql);

         //Display fetched data in table rows
         if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
               echo "<tr>";
               echo "<td>" . $row["DAY"] . "</td>";
               echo "<td>" . $row["TIME"] . "</td>";
               echo "<td>" . $row["TEMPERATURE"] . "</td>";
               echo "<td>" . $row["CITY"] . "</td>";
               echo "<td>" . $row["WIND_SPEED"] . "</td>";
               echo "<td>" . $row["HUMIDITY"] . "</td>";
               echo "</tr>";
            }
         } else {
            echo "<tr><td colspan='6'>No data available</td></tr>";
         }
         $conn->close();
         ?>
         
      </table>
   </div>

   <footer>​​Copyright © 2024 Subham Shrestha 2408832. All rights reserved</footer>
</body>
</html>
