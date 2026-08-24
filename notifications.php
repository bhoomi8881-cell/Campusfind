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

$sql = "SELECT *
        FROM notifications
        WHERE student_id = ?
        ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Notifications | CampusFind</title>

    <link rel="stylesheet" href="style.css">

    <style>

        .notifications-page {
            padding: 40px 50px;
        }

        .notifications-title {
            margin-bottom: 30px;
        }

        .notifications-title h1 {
            color: #172554;
            font-size: 32px;
            margin-bottom: 6px;
        }

        .notifications-title p {
            color: #64748b;
        }

        .notification-list {
            max-width: 900px;
        }

        .notification-card {
            background: white;
            padding: 20px 22px;
            border-radius: 15px;
            margin-bottom: 15px;
            display: flex;
            gap: 15px;
            align-items: flex-start;
            border: 1px solid #edf0f7;
            box-shadow: 0 6px 18px rgba(30, 41, 59, 0.05);
        }

        .notification-card.unread {
            border-left: 4px solid #4f46e5;
            background: #fafaff;
        }

        .notification-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #ede9fe;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .notification-content {
            flex: 1;
        }

        .notification-content h3 {
            color: #172554;
            margin-bottom: 5px;
            font-size: 17px;
        }

        .notification-content p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.5;
        }

        .notification-time {
            color: #94a3b8;
            font-size: 12px;
            margin-top: 7px;
        }

        .empty-notifications {
            max-width: 900px;
            background: white;
            padding: 65px 25px;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 8px 22px rgba(30, 41, 59, 0.05);
        }

        .empty-notifications .icon {
            font-size: 50px;
            margin-bottom: 12px;
        }

        .empty-notifications h2 {
            color: #172554;
            margin-bottom: 8px;
        }

        .empty-notifications p {
            color: #64748b;
        }

        @media (max-width: 700px) {
            .notifications-page {
                padding: 25px 20px;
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

            <a href="browse_items.php">
                👀
                <span>Browse Items</span>
            </a>

            <a href="my_reports.php">
                📋
                <span>My Reports</span>
            </a>

            <a href="my_claims.php">
                🤝
                <span>My Claims</span>
            </a>

            <a href="notifications.php" class="active">
                🔔
                <span>Notifications</span>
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
                    Notifications
                </h1>

                <p>
                    Stay updated about your CampusFind activity.
                </p>

            </div>

            <div class="notification">
                🔔
            </div>

        </header>


        <section class="notifications-page">

            <div class="notifications-title">

                <h1>
                    🔔 Your Notifications
                </h1>

                <p>
                    Updates about claims and reports.
                </p>

            </div>


            <?php if ($result->num_rows > 0): ?>

                <div class="notification-list">

                    <?php while ($notification = $result->fetch_assoc()): ?>

                        <div class="notification-card
                            <?php
                            echo ($notification['is_read'] == 0)
                                ? 'unread'
                                : '';
                            ?>">

                            <div class="notification-icon">
                                🔔
                            </div>

                            <div class="notification-content">

                                <h3>
                                    <?php
                                    echo htmlspecialchars(
                                        $notification['title']
                                    );
                                    ?>
                                </h3>

                                <p>
                                    <?php
                                    echo nl2br(
                                        htmlspecialchars(
                                            $notification['message']
                                        )
                                    );
                                    ?>
                                </p>

                                <div class="notification-time">

                                    <?php
                                    echo htmlspecialchars(
                                        $notification['created_at']
                                    );
                                    ?>

                                </div>

                            </div>

                        </div>

                    <?php endwhile; ?>

                </div>

            <?php else: ?>

                <div class="empty-notifications">

                    <div class="icon">
                        🔔
                    </div>

                    <h2>
                        No Notifications
                    </h2>

                    <p>
                        You're all caught up!
                    </p>

                </div>

            <?php endif; ?>

        </section>

    </main>

</div>

</body>

</html>

<?php

$stmt->close();
$conn->close();

?>