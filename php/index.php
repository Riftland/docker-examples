<?php
$servername = "db";
$username = "user";
$password = "password";
$database = "my_db";

try {
  $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  echo "<h1>Connection succesful ✅</h1>";
} catch(PDOException $e) {
  echo "<h1>Something went wrong ❌: " . $e->getMessage() . "</h1>";
}
?>
