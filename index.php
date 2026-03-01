<?php
// ARCHITECT FINAL CORE V4 - RENDER READY
$MY_KEY = "8026402287_SECURE";
$key = $_GET['key'] ?? '';
$host = $_GET['host'] ?? '';
$port = $_GET['port'] ?? '';

if ($key !== $MY_KEY) { 
    die("Unauthorized Access"); 
}

if (!empty($host)) {
    echo "✅ Connection Success: $host";
    for ($i = 0; $i < 60; $i++) {
        @file_get_contents("http://$host:$port");
    }
} else {
    echo "Server Status: Online";
}
?>
