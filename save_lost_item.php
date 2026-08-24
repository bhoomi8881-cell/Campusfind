<?php

session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

include "config.php";

$student_id = $_SESSION['student_id'];

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: report_lost.php");
    exit();
}


/* Get form data */

$item_name = trim($_POST['item_name'] ?? '');
$category = trim($_POST['category'] ?? '');
$lost_date = trim($_POST['lost_date'] ?? '');
$location = trim($_POST['location'] ?? '');
$description = trim($_POST['description'] ?? '');


/* Validate */

if (
    empty($item_name) ||
    empty($category) ||
    empty($lost_date) ||
    empty($location) ||
    empty($description)
) {
    die("Please fill in all required fields.");
}


/*
   IMPORTANT:
   Your table uses lost_location,
   not location.
*/

$sql = "INSERT INTO lost_items
        (student_id, item_name, category, description, lost_location, lost_date, status)
        VALUES (?, ?, ?, ?, ?, ?, 'Lost')";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param(
    "isssss",
    $student_id,
    $item_name,
    $category,
    $description,
    $location,
    $lost_date
);


if ($stmt->execute()) {

    header("Location: my_reports.php?success=lost");
    exit();

} else {

    die("Unable to save lost item: " . $stmt->error);
}


$stmt->close();
$conn->close();

?>