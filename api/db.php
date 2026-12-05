<?php
$host = "127.0.0.1";
$user = "root";
$pass = "Root1234";
$dbname = "pixel_mural_db";
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) { http_response_code(500); die(json_encode(["error" => $conn->connect_error])); }
$conn->set_charset("utf8mb4");
