<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

include "config.php";

$claim_id = intval($_POST['claim_id'] ?? 0);
$action = $_POST['action'] ?? '';

if ($claim_id <= 0) {
    header("Location: manage_claims.php?error=1");
    exit();
}

if ($action === "approve") {

    $new_status = "Approved";

} elseif ($action === "reject") {

    $new_status = "Rejected";

} else {

    header("Location: manage_claims.php?error=1");
    exit();
}


/* =========================================
   GET CLAIM DETAILS
========================================= */

$sql = "
    SELECT
        c.student_id,
        c.item_id,
        c.status,
        f.item_name
    FROM claims c
    INNER JOIN found_items f
        ON c.item_id = f.id
    WHERE c.id = ?
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param("i", $claim_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {

    $stmt->close();

    header("Location: manage_claims.php?error=1");
    exit();
}

$claim = $result->fetch_assoc();

$stmt->close();


/* =========================================
   UPDATE CLAIM
========================================= */

$update = $conn->prepare(
    "UPDATE claims
     SET status = ?
     WHERE id = ?"
);

if (!$update) {
    die("Database error: " . $conn->error);
}

$update->bind_param(
    "si",
    $new_status,
    $claim_id
);

if (!$update->execute()) {

    $update->close();

    header("Location: manage_claims.php?error=1");
    exit();
}

$update->close();


/* =========================================
   UPDATE FOUND ITEM
========================================= */

if ($new_status === "Approved") {

    $item_status = "Claimed";

    $item_update = $conn->prepare(
        "UPDATE found_items
         SET status = ?
         WHERE id = ?"
    );

    if ($item_update) {

        $item_update->bind_param(
            "si",
            $item_status,
            $claim['item_id']
        );

        $item_update->execute();

        $item_update->close();
    }
}


/* =========================================
   CREATE STUDENT NOTIFICATION
========================================= */

if ($new_status === "Approved") {

    $title = "Claim Approved ✅";

    $message =
        "Your claim for '" .
        $claim['item_name'] .
        "' has been approved. "
        . "Please follow the college procedure to collect the item.";

} else {

    $title = "Claim Rejected ❌";

    $message =
        "Your claim for '" .
        $claim['item_name'] .
        "' has been rejected. "
        . "Please contact the college lost & found administrator if you need clarification.";
}

$type = "claim_status";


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
        $claim['student_id'],
        $title,
        $message,
        $type
    );

    $notification->execute();

    $notification->close();
}


header("Location: manage_claims.php?success=1");

exit();

?>