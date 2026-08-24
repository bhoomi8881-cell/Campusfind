<?php

session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

include "config.php";

$student_name = $_SESSION['student_name'];
$student_email = $_SESSION['student_email'];

$item_id = intval($_GET['id'] ?? 0);
$item_type = strtolower($_GET['type'] ?? '');

if ($item_id <= 0 || !in_array($item_type, ['lost', 'found'])) {
    die("Invalid item.");
}

$item = null;

if ($item_type === 'lost') {

    $sql = "SELECT * FROM lost_items WHERE id = ?";

} else {

    $sql = "SELECT * FROM found_items WHERE id = ?";
}

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $item_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("Item not found.");
}

$item = $result->fetch_assoc();
$stmt->close();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Item Details | CampusFind</title>

    <link rel="stylesheet" href="style.css">

    <style>

        .details-page {
            padding: 40px 50px;
        }

        .details-card {
            max-width: 850px;
            margin: 0 auto;
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(30, 41, 59, 0.08);
        }

        .details-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 25px;
        }

        .details-icon {
            width: 65px;
            height: 65px;
            border-radius: 16px;
            background: #ede9fe;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
        }

        .details-title h1 {
            color: #172554;
            font-size: 30px;
            margin-bottom: 5px;
        }

        .details-title p {
            color: #64748b;
        }

        .details-status {
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .lost-status {
            background: #ede9fe;
            color: #4f46e5;
        }

        .found-status {
            background: #dcfce7;
            color: #15803d;
        }

        .details-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-top: 25px;
        }

        .info-box {
            background: #f8f9ff;
            padding: 18px;
            border-radius: 12px;
        }

        .info-box small {
            display: block;
            color: #64748b;
            margin-bottom: 5px;
        }

        .info-box strong {
            color: #172554;
        }

        .description-box {
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid #e5e7eb;
        }

        .description-box h3 {
            color: #172554;
            margin-bottom: 10px;
        }

        .description-box p {
            color: #64748b;
            line-height: 1.7;
        }

        .claim-box {
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #e5e7eb;
        }

        .claim-box h2 {
            color: #172554;
            margin-bottom: 8px;
        }

        .claim-box p {
            color: #64748b;
            margin-bottom: 18px;
        }

        .claim-button {
            display: inline-block;
            background: #4f46e5;
            color: white;
            text-decoration: none;
            padding: 13px 22px;
            border-radius: 10px;
            font-weight: 700;
        }

        .claim-button:hover {
            background: #4338ca;
        }

        .back-button {
            display: inline-block;
            margin-top: 20px;
            color: #4f46e5;
            text-decoration: none;
            font-weight: 600;
        }

        @media (max-width: 700px) {

            .details-page {
                padding: 25px 20px;
            }

            .details-card {
                padding: 25px;
            }

            .details-info {
                grid-template-columns: 1fr;
            }

            .details-top {
                flex-direction: column;
            }

        }

    </style>

</head>

<body>

<div class="dashboard">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="sidebar-logo">
            Campus<span>Find</span>
        </div>

        <div class="student-profile">

            <div class="profile-icon">
                👤
            </div>

            <h3>
                <?php echo htmlspecialchars($student_name); ?>
            </h3>

            <p>
                <?php echo htmlspecialchars($student_email); ?>
            </p>

        </div>

        <nav class="menu">

            <a href="dashboard.php">
                🏠
                <span>Dashboard</span>
            </a>

            <a href="report_lost.php">
                🔍
                <span>Report Lost Item</span>
            </a>

            <a href="report_found.php">
                📦
                <span>Report Found Item</span>
            </a>

            <a href="browse_items.php" class="active">
                👀
                <span>Browse Items</span>
            </a>

            <a href="my_reports.php">
                📋
                <span>My Reports</span>
            </a>

            <a href="profile.php">
                👤
                <span>My Profile</span>
            </a>

        </nav>

        <div class="logout">

            <a href="logout.php">
                🚪
                <span>Logout</span>
            </a>

        </div>

    </aside>


    <!-- MAIN -->

    <main class="main-content">

        <header class="topbar">

            <div>

                <h1>
                    Item Details
                </h1>

                <p>
                    View complete information about this item.
                </p>

            </div>

            <div class="notification">
                🔔
            </div>

        </header>


        <section class="details-page">

            <div class="details-card">


                <div class="details-top">

                    <div style="display:flex; gap:18px; align-items:center;">

                        <div class="details-icon">

                            <?php
                            echo ($item_type === 'lost')
                                ? '🔍'
                                : '📦';
                            ?>

                        </div>

                        <div class="details-title">

                            <h1>
                                <?php
                                echo htmlspecialchars(
                                    $item['item_name']
                                );
                                ?>
                            </h1>

                            <p>
                                <?php
                                echo htmlspecialchars(
                                    $item['category']
                                );
                                ?>
                            </p>

                        </div>

                    </div>


                    <span class="details-status
                        <?php echo ($item_type === 'lost')
                            ? 'lost-status'
                            : 'found-status'; ?>">

                        <?php
                        echo ucfirst($item_type);
                        ?>

                    </span>

                </div>


                <div class="details-info">

                    <div class="info-box">

                        <small>
                            Location
                        </small>

                        <strong>

                            📍

                            <?php

                            if ($item_type === 'lost') {

                                echo htmlspecialchars(
                                    $item['lost_location']
                                );

                            } else {

                                echo htmlspecialchars(
                                    $item['found_location']
                                );
                            }

                            ?>

                        </strong>

                    </div>


                    <div class="info-box">

                        <small>
                            Date
                        </small>

                        <strong>

                            📅

                            <?php

                            if ($item_type === 'lost') {

                                echo htmlspecialchars(
                                    $item['lost_date']
                                );

                            } else {

                                echo htmlspecialchars(
                                    $item['found_date']
                                );
                            }

                            ?>

                        </strong>

                    </div>


                    <div class="info-box">

                        <small>
                            Status
                        </small>

                        <strong>

                            <?php
                            echo htmlspecialchars(
                                $item['status']
                            );
                            ?>

                        </strong>

                    </div>


                    <div class="info-box">

                        <small>
                            Reported On
                        </small>

                        <strong>

                            <?php
                            echo htmlspecialchars(
                                $item['created_at']
                            );
                            ?>

                        </strong>

                    </div>

                </div>


                <div class="description-box">

                    <h3>
                        Description
                    </h3>

                    <p>

                        <?php

                        echo nl2br(
                            htmlspecialchars(
                                $item['description']
                            )
                        );

                        ?>

                    </p>

                </div>


                <?php if ($item_type === 'found'): ?>

                    <div class="claim-box">

                        <h2>
                            Is this your item?
                        </h2>

                        <p>
                            Submit a claim request with details
                            that can help verify your ownership.
                        </p>

                        <a
                            href="claim_item.php?id=<?php echo $item['id']; ?>"
                            class="claim-button"
                        >
                            🤝 Claim This Item
                        </a>

                    </div>

                <?php endif; ?>


                <a
                    href="browse_items.php"
                    class="back-button"
                >
                    ← Back to Browse Items
                </a>

            </div>

        </section>

    </main>

</div>

</body>

</html>