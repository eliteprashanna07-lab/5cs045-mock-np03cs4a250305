<?php
$servername = "localhost";
$username = "np03cs4a250305";
$password = "AXkvG3Fr6yNW8Z";
$dbname = "np03cs4a250305";

try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  echo "Connected successfully";
} catch(PDOException $e) {
  echo "Connection failed: " . $e->getMessage();
}
?>