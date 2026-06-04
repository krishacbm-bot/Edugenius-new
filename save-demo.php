<?php

$conn = new mysqli("localhost", "root", "", "edugenius");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$product_interest  = isset($_POST['product_interest'])  ? $_POST['product_interest']  : '';
$school_name       = isset($_POST['school_name'])        ? $_POST['school_name']        : '';
$person_name       = isset($_POST['person_name'])        ? $_POST['person_name']        : '';
$phone             = isset($_POST['phone'])              ? $_POST['phone']              : '';
$city              = isset($_POST['city_state'])         ? $_POST['city_state']         : '';
$classrooms        = isset($_POST['classrooms'])         ? $_POST['classrooms']         : '';
$board             = isset($_POST['board'])              ? $_POST['board']              : '';
$infrastructure    = isset($_POST['infrastructure'])     ? $_POST['infrastructure']     : '';
$solution_interest = isset($_POST['solution_interest'])  ? $_POST['solution_interest']  : '';
$room_availability = isset($_POST['room_availability'])  ? $_POST['room_availability']  : '';
$message           = isset($_POST['message'])            ? $_POST['message']            : '';

$sql = "INSERT INTO demo_requests
    (product_interest, school_name, person_name, phone, city,
     classrooms, board, room_availability, infrastructure,
     solution_interest, message)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param(
    "sssssssssss",
    $product_interest, $school_name, $person_name, $phone, $city,
    $classrooms, $board, $room_availability, $infrastructure,
    $solution_interest, $message
);

if ($stmt->execute()) {

    // ✅ Redirect back to the page with success flag
    header("Location: index.html?submitted=1");
    exit;

} else {

    // ❌ Redirect back with error flag
    header("Location: index.html?submitted=error");
    exit;

}

$stmt->close();
$conn->close();
?>