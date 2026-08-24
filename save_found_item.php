<?php

session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

include "config.php";

$student_id = $_SESSION['student_id'];

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: report_found.php");
    exit();
}

$item_name = trim($_POST['item_name'] ?? '');
$category = trim($_POST['category'] ?? '');
$found_date = trim($_POST['found_date'] ?? '');
$found_location = trim($_POST['found_location'] ?? '');
$description = trim($_POST['description'] ?? '');
$contact = trim($_POST['contact'] ?? '');

if (
    empty($item_name) ||
    empty($category) ||
    empty($found_date) ||
    empty($found_location) ||
    empty($description)
) {
    die("Please fill in all required fields.");
}

$sql = "INSERT INTO found_items
        (student_id, item_name, category, description,
         found_location, found_date, contact, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, 'Found')";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param(
    "issssss",
    $student_id,
    $item_name,
    $category,
    $description,
    $found_location,
    $found_date,
    $contact
);

if ($stmt->execute()) {

    header("Location: my_reports.php?success=found");
    exit();

} else {

    die("Unable to save found item: " . $stmt->error);
}

$stmt->close();
$conn->close();

?>