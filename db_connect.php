<?php

$db_host = "codd.cs.gsu.edu";
$db_user = "dnagarajan1";
$db_pass = "dnagarajan1";
$db_name = "dnagarajan1";
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    // Fail loudly during development; in production you would log instead.
    die("Connection failed: " . htmlspecialchars($conn->connect_error));
}

$conn->set_charset("utf8mb4");
?>
