<?php

session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

include "config.php";

$student_id = $_SESSION['student_id'];

$item_id = intval($_POST['item_id'] ?? 0);
$claim_message = trim($_POST['claim_message'] ?? '');

if ($item_id <= 0 || empty($claim_message)) {
    die("Invalid claim request.");
}


/* =========================================
   GET FOUND ITEM + OWNER
========================================= */

$sql = "
    SELECT
        id,
        student_id,
        item_name
    FROM found_items
    WHERE id = ?
";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $item_id);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    $stmt->close();
    die("Found item does not exist.");
}

$item = $result->fetch_assoc();

$stmt->close();

$item_owner_id = $item['student_id'];
$item_name = $item['item_name'];


/* =========================================
   PREVENT DUPLICATE CLAIM
========================================= */

$check = $conn->prepare(
    "SELECT id
     FROM claims
     WHERE item_type = 'Found'
     AND item_id = ?
     AND student_id = ?"
);

$check->bind_param(
    "ii",
    $item_id,
    $student_id
);

$check->execute();

$check_result = $check->get_result();

if ($check_result->num_rows > 0) {

    $check->close();

    header(
        "Location: claim_item.php?id=" .
        $item_id .
        "&already=1"
    );

    exit();
}

$check->close();


/* =========================================
   INSERT CLAIM
========================================= */

$sql = "
    INSERT INTO claims
    (
        item_type,
        item_id,
        student_id,
        claim_message,
        status
    )
    VALUES
    (
        'Found',
        ?,
        ?,
        ?,
        'Pending'
    )
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param(
    "iis",
    $item_id,
    $student_id,
    $claim_message
);

if (!$stmt->execute()) {

    $stmt->close();

    die(
        "Unable to submit claim: " .
        $conn->error
    );
}

$stmt->close();


/* =========================================
   CREATE NOTIFICATION FOR ITEM REPORTER
========================================= */

$notification_title = "New Claim Request";

$notification_message =
    "A student has submitted a claim for your found item: " .
    $item_name .
    ".";

$notification_type = "claim";


$notification = $conn->prepare(
    "INSERT INTO notifications
    (
        student_id,
        title,
        message,
        type,
        is_read
    )
    VALUES (?, ?, ?, ?, 0)"
);

if ($notification) {

    $notification->bind_param(
        "isss",
        $item_owner_id,
        $notification_title,
        $notification_message,
        $notification_type
    );

    $notification->execute();

    $notification->close();
}


/* =========================================
   REDIRECT
========================================= */

header("Location: my_claims.php?success=1");

exit();

?>