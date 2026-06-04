<?php

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "edugenius"
);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>