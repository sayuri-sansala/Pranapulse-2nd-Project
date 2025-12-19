<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "pranapulse"; // your database name

$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// echo "✅ Connected successfully<br>";
?>
