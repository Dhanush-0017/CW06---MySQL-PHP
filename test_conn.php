<?php

require_once "db_connect.php";

echo "Connection successful | Server: " . htmlspecialchars($conn->server_info);

$conn->close();
?>
