<?php

session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

include "config.php";

$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['student_name'];
$student_email = $_SESSION['student_email'];


// ======================================
// COUNT LOST REPORTS
// ======================================

$lost_count = 0;

$stmt = $conn->prepare(
    "SELECT COUNT(*) AS total
     FROM lost_items
     WHERE student_id = ?"
);

$stmt->bind_param("i", $student_id);
$stmt->execute();

$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $lost_count = $row['total'];
}

$stmt->close();


// ======================================
// COUNT FOUND REPORTS
// ======================================

$found_count = 0;

$stmt = $conn->prepare(
    "SELECT COUNT(*) AS total
     FROM found_items
     WHERE student_id = ?"
);

$stmt->bind_param("i", $student_id);
$stmt->execute();

$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $found_count = $row['total'];
}

$stmt->close();


// ======================================
// COUNT CLAIMS
// ======================================

$claim_count = 0;

$stmt = $conn->prepare(
    "SELECT COUNT(*) AS total
     FROM claims
     WHERE student_id = ?"
);

$stmt->bind_param("i", $student_id);
$stmt->execute();

$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $claim_count = $row['total'];
}

$stmt->close();


// ======================================
// COUNT APPROVED / RETURNED
// ======================================

$returned_count = 0;

$stmt = $conn->prepare(
    "SELECT COUNT(*) AS total
     FROM claims
     WHERE student_id = ?
     AND status = 'Approved'"
);

$stmt->bind_param("i", $student_id);
$stmt->execute();

$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $returned_count = $row['total'];
}

$stmt->close();


// ======================================
// GET RECENT LOST ITEMS
// ======================================

$recent_items = [];

$lost_sql = "
    SELECT
        id,
        item_name,
        category,
        description,
        lost_location AS location,
        lost_date AS item_date,
        status,
        created_at,
        'Lost' AS item_type
    FROM lost_items
    ORDER BY created_at DESC
    LIMIT 5
";

$lost_result = $conn->query($lost_sql);

if ($lost_result) {

    while ($row = $lost_result->fetch_assoc()) {
        $recent_items[] = $row;
    }
}


// ======================================
// GET RECENT FOUND ITEMS
// ======================================

$found_sql = "
    SELECT
        id,
        item_name,
        category,
        description,
        found_location AS location,
        found_date AS item_date,
        status,
        created_at,
        'Found' AS item_type
    FROM found_items
    ORDER BY created_at DESC
    LIMIT 5
";

$found_result = $conn->query($found_sql);

if ($found_result) {

    while ($row = $found_result->fetch_assoc()) {
        $recent_items[] = $row;
    }
}


// ======================================
// SORT NEWEST FIRST
// ======================================

usort(
    $recent_items,
    function ($a, $b) {
        return strtotime($b['created_at']) - strtotime($a['created_at']);
    }
);

$recent_items = array_slice($recent_items, 0, 6);


// ======================================
// COUNT UNREAD NOTIFICATIONS
// ======================================

$unread_notifications = 0;

$stmt = $conn->prepare(
    "SELECT COUNT(*) AS total
     FROM notifications
     WHERE student_id = ?
     AND is_read = 0"
);

if ($stmt) {

    $stmt->bind_param("i", $student_id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $unread_notifications = $row['total'];
    }

    $stmt->close();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>CampusFind - Dashboard</title>

    <link rel="stylesheet" href="style.css">

    <style>

        /* =========================================
           RECENT ITEMS
        ========================================= */

        .recent-items-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .recent-item-card {
            background: white;
            border-radius: 18px;
            padding: 22px;
            border: 1px solid #edf0f7;
            box-shadow: 0 8px 22px rgba(30, 41, 59, 0.06);
            transition: 0.3s;
        }

        .recent-item-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 30px rgba(30, 41, 59, 0.10);
        }

        .recent-item-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .recent-item-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: #ede9fe;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
        }

        .recent-item-type {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .recent-item-type.lost {
            background: #ede9fe;
            color: #4f46e5;
        }

        .recent-item-type.found {
            background: #dcfce7;
            color: #15803d;
        }

        .recent-item-card h3 {
            font-size: 19px;
            color: #172554;
            margin-bottom: 5px;
        }

        .recent-category {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 14px;
        }

        .recent-detail {
            font-size: 13px;
            color: #475569;
            margin-bottom: 8px;
        }

        .recent-description {
            border-top: 1px solid #e5e7eb;
            margin-top: 15px;
            padding-top: 14px;
            font-size: 13px;
            line-height: 1.5;
            color: #64748b;

            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .recent-view {
            display: block;
            margin-top: 15px;
            padding: 10px;
            background: #4f46e5;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
        }

        .recent-view:hover {
            background: #4338ca;
        }

        .no-recent {
            background: white;
            border-radius: 18px;
            padding: 50px 20px;
            text-align: center;
            box-shadow: 0 8px 22px rgba(30, 41, 59, 0.05);
        }

        .no-recent-icon {
            font-size: 50px;
            margin-bottom: 12px;
        }

        .no-recent h3 {
            color: #172554;
            margin-bottom: 7px;
        }

        .no-recent p {
            color: #64748b;
            margin-bottom: 20px;
        }

        .browse-all-button {
            display: inline-block;
            padding: 11px 20px;
            background: #4f46e5;
            color: white;
            text-decoration: none;
            border-radius: 9px;
            font-weight: 600;
        }

        /* =========================================
           NOTIFICATION BADGE
        ========================================= */

        .notification-menu-link {
            position: relative;
        }

        .notification-badge {
            position: absolute;
            top: 5px;
            right: 8px;

            min-width: 20px;
            height: 20px;

            padding: 0 5px;

            border-radius: 10px;

            background: #ef4444;
            color: white;

            font-size: 10px;
            font-weight: 700;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .notification-badge.zero {
            display: none;
        }

        @media (max-width: 1000px) {

            .recent-items-grid {
                grid-template-columns: repeat(2, 1fr);
            }

        }

        @media (max-width: 650px) {

            .recent-items-grid {
                grid-template-columns: 1fr;
            }

        }

    </style>

</head>


<body>

<div class="dashboard">


    <!-- ================= SIDEBAR ================= -->

    <aside class="sidebar">


        <!-- LOGO -->

        <div class="sidebar-logo">

            Campus<span>Find</span>

        </div>


        <!-- STUDENT PROFILE -->

        <div class="student-profile">

            <div class="profile-icon">
                👤
            </div>

            <h3>

                <?php

                echo htmlspecialchars(
                    $student_name
                );

                ?>

            </h3>

            <p>

                <?php

                echo htmlspecialchars(
                    $student_email
                );

                ?>

            </p>

        </div>


        <!-- NAVIGATION -->

        <nav class="menu">


            <!-- DASHBOARD -->

            <a
                href="dashboard.php"
                class="active"
            >

                🏠

                <span>
                    Dashboard
                </span>

            </a>


            <!-- REPORT LOST -->

            <a href="report_lost.php">

                🔍

                <span>
                    Report Lost Item
                </span>

            </a>


            <!-- REPORT FOUND -->

            <a href="report_found.php">

                📦

                <span>
                    Report Found Item
                </span>

            </a>


            <!-- BROWSE -->

            <a href="browse_items.php">

                👀

                <span>
                    Browse Items
                </span>

            </a>


            <!-- MY REPORTS -->

            <a href="my_reports.php">

                📋

                <span>
                    My Reports
                </span>

            </a>


            <!-- MY CLAIMS -->

            <a href="my_claims.php">

                🤝

                <span>
                    My Claims
                </span>

            </a>


            <!-- NOTIFICATIONS -->

            <a
                href="notifications.php"
                class="notification-menu-link"
            >

                🔔

                <span>
                    Notifications
                </span>

                <span
                    class="notification-badge
                    <?php
                    echo ($unread_notifications == 0)
                        ? 'zero'
                        : '';
                    ?>"
                >

                    <?php
                    echo $unread_notifications;
                    ?>

                </span>

            </a>


            <!-- PROFILE -->

            <a href="profile.php">

                👤

                <span>
                    My Profile
                </span>

            </a>


        </nav>


        <!-- LOGOUT -->

        <div class="logout">

            <a href="logout.php">

                🚪

                <span>
                    Logout
                </span>

            </a>

        </div>


    </aside>



    <!-- ================= MAIN CONTENT ================= -->

    <main class="main-content">


        <!-- TOP BAR -->

        <header class="topbar">


            <div>

                <h1>
                    Student Dashboard
                </h1>

                <p>
                    Welcome back 👋
                </p>

            </div>


            <a
                href="notifications.php"
                style="text-decoration:none;"
            >

                <div class="notification">

                    🔔

                </div>

            </a>


        </header>



        <!-- ================= WELCOME BANNER ================= -->

        <section class="welcome-banner">


            <div>

                <h2>
                    Lost something on campus?
                </h2>

                <p>
                    Don't worry! Report it here and let your
                    college community help you find it.
                </p>

            </div>


            <div class="banner-icon">

                🔎

            </div>


        </section>



        <!-- ================= QUICK ACTIONS ================= -->

        <section class="section">


            <div class="section-title">

                <h2>
                    Quick Actions
                </h2>

                <p>
                    What would you like to do?
                </p>

            </div>


            <div class="action-grid">


                <a
                    href="report_lost.php"
                    class="action-card"
                >

                    <div class="action-icon">
                        🔍
                    </div>

                    <h3>
                        Report Lost Item
                    </h3>

                    <p>
                        Tell us about something you lost
                        on campus.
                    </p>

                    <span class="arrow">
                        →
                    </span>

                </a>


                <a
                    href="report_found.php"
                    class="action-card"
                >

                    <div class="action-icon">
                        📦
                    </div>

                    <h3>
                        Report Found Item
                    </h3>

                    <p>
                        Help someone by reporting an
                        item you found.
                    </p>

                    <span class="arrow">
                        →
                    </span>

                </a>


                <a
                    href="browse_items.php"
                    class="action-card"
                >

                    <div class="action-icon">
                        👀
                    </div>

                    <h3>
                        Browse Items
                    </h3>

                    <p>
                        Search through lost and found
                        items.
                    </p>

                    <span class="arrow">
                        →
                    </span>

                </a>


            </div>

        </section>



        <!-- ================= STATISTICS ================= -->

        <section class="section">


            <div class="section-title">

                <h2>
                    CampusFind Overview
                </h2>

                <p>
                    Your lost & found activity
                </p>

            </div>


            <div class="stats-grid">


                <!-- LOST -->

                <div class="stat-card">

                    <div class="stat-icon purple">
                        🔍
                    </div>

                    <div>

                        <h3>
                            <?php
                            echo $lost_count;
                            ?>
                        </h3>

                        <p>
                            My Lost Reports
                        </p>

                    </div>

                </div>


                <!-- FOUND -->

                <div class="stat-card">

                    <div class="stat-icon green">
                        📦
                    </div>

                    <div>

                        <h3>
                            <?php
                            echo $found_count;
                            ?>
                        </h3>

                        <p>
                            My Found Reports
                        </p>

                    </div>

                </div>


                <!-- CLAIMS -->

                <div class="stat-card">

                    <div class="stat-icon orange">
                        🤝
                    </div>

                    <div>

                        <h3>
                            <?php
                            echo $claim_count;
                            ?>
                        </h3>

                        <p>
                            Items Claimed
                        </p>

                    </div>

                </div>


                <!-- RETURNED -->

                <div class="stat-card">

                    <div class="stat-icon blue">
                        ❤️
                    </div>

                    <div>

                        <h3>
                            <?php
                            echo $returned_count;
                            ?>
                        </h3>

                        <p>
                            Items Returned
                        </p>

                    </div>

                </div>


            </div>

        </section>



        <!-- ================= RECENT ITEMS ================= -->

        <section class="section">


            <div class="section-heading">


                <div>

                    <h2>
                        Recent Lost & Found Items
                    </h2>

                    <p>
                        Latest reports from your campus community
                    </p>

                </div>


                <a href="browse_items.php">
                    View All →
                </a>


            </div>



            <?php if (count($recent_items) > 0): ?>


                <div class="recent-items-grid">


                    <?php foreach ($recent_items as $item): ?>


                        <div class="recent-item-card">


                            <div class="recent-item-top">


                                <div class="recent-item-icon">

                                    <?php

                                    echo (
                                        $item['item_type'] === 'Lost'
                                    )
                                    ? '🔍'
                                    : '📦';

                                    ?>

                                </div>


                                <span
                                    class="recent-item-type
                                    <?php

                                    echo strtolower(
                                        $item['item_type']
                                    );

                                    ?>"
                                >

                                    <?php

                                    echo htmlspecialchars(
                                        $item['item_type']
                                    );

                                    ?>

                                </span>


                            </div>


                            <h3>

                                <?php

                                echo htmlspecialchars(
                                    $item['item_name']
                                );

                                ?>

                            </h3>


                            <div class="recent-category">

                                <?php

                                echo htmlspecialchars(
                                    $item['category']
                                );

                                ?>

                            </div>


                            <div class="recent-detail">

                                📍

                                <?php

                                echo htmlspecialchars(
                                    $item['location']
                                );

                                ?>

                            </div>


                            <div class="recent-detail">

                                📅

                                <?php

                                echo htmlspecialchars(
                                    $item['item_date']
                                );

                                ?>

                            </div>


                            <div class="recent-description">

                                <?php

                                echo nl2br(
                                    htmlspecialchars(
                                        $item['description']
                                    )
                                );

                                ?>

                            </div>


                            <a
                                href="item_details.php?id=<?php echo $item['id']; ?>&type=<?php echo strtolower($item['item_type']); ?>"
                                class="recent-view"
                            >

                                View Details →

                            </a>


                        </div>


                    <?php endforeach; ?>


                </div>


            <?php else: ?>


                <div class="no-recent">


                    <div class="no-recent-icon">
                        📦
                    </div>


                    <h3>
                        No items reported yet
                    </h3>


                    <p>
                        Be the first student to report
                        a lost or found item.
                    </p>


                    <a
                        href="browse_items.php"
                        class="browse-all-button"
                    >

                        👀 Browse Items

                    </a>


                </div>


            <?php endif; ?>


        </section>


    </main>


</div>


</body>

</html>

<?php

$conn->close();

?>