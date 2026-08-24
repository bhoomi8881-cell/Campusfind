<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

include "config.php";

$admin_name  = $_SESSION['admin_name'];
$admin_email = $_SESSION['admin_email'];

/* =====================================
   GET CLAIM ACTIVITY
===================================== */

$notifications = [];

/* New claim requests */

$claim_sql = "
    SELECT
        c.id,
        c.status,
        c.created_at,
        f.item_name,
        s.name AS student_name
    FROM claims c
    INNER JOIN found_items f
        ON c.item_id = f.id
    INNER JOIN students s
        ON c.student_id = s.id
    ORDER BY c.created_at DESC
";

$claim_result = $conn->query($claim_sql);

if ($claim_result) {

    while ($row = $claim_result->fetch_assoc()) {

        $notifications[] = [
            'title' =>
                ($row['status'] === 'Pending')
                ? 'New Claim Request'
                : 'Claim Status Updated',

            'message' =>
                $row['student_name'] .
                ' submitted a claim for "' .
                $row['item_name'] .
                '". Status: ' .
                $row['status'],

            'type' => 'claim',

            'created_at' => $row['created_at']
        ];
    }
}

/* Sort newest first */

usort(
    $notifications,
    function ($a, $b) {
        return strtotime($b['created_at'])
             - strtotime($a['created_at']);
    }
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Admin Notifications | CampusFind</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6ff;
            color: #172554;
        }

        /* =====================================
           LAYOUT
        ===================================== */

        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        /* =====================================
           SIDEBAR
        ===================================== */

        .admin-sidebar {
            width: 270px;
            min-height: 100vh;

            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;

            background: linear-gradient(
                180deg,
                #312e81,
                #1e1b4b
            );

            color: white;

            padding: 30px 18px;

            display: flex;
            flex-direction: column;
        }

        .admin-logo {
            text-align: center;

            font-size: 30px;
            font-weight: 800;

            color: white;

            margin-bottom: 35px;
        }

        .admin-logo span {
            color: #a5b4fc;
        }

        /* PROFILE */

        .admin-profile {
            background: rgba(255,255,255,0.10);

            border-radius: 18px;

            padding: 20px 12px;

            text-align: center;

            margin-bottom: 25px;
        }

        .admin-avatar {
            width: 62px;
            height: 62px;

            margin: auto;

            background: #4f46e5;

            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 28px;
        }

        .admin-profile h3 {
            margin-top: 12px;

            font-size: 15px;

            color: white;
        }

        .admin-profile p {
            margin-top: 5px;

            font-size: 12px;

            color: #cbd5e1;

            word-break: break-word;
        }

        /* MENU */

        .admin-menu {
            display: flex;

            flex-direction: column;

            gap: 8px;
        }

        .admin-menu a {
            text-decoration: none;

            color: #e2e8f0;

            padding: 14px 15px;

            border-radius: 11px;

            display: flex;

            align-items: center;

            gap: 13px;

            font-size: 15px;

            font-weight: 600;

            transition: 0.25s;
        }

        .admin-menu a:hover {
            background: rgba(255,255,255,0.12);

            color: white;
        }

        .admin-menu a.active {
            background: #6366f1;

            color: white;

            box-shadow:
                0 8px 20px rgba(0,0,0,0.18);
        }

        .admin-logout {
            margin-top: auto;
        }

        .admin-logout a {
            color: #fecaca;
        }

        /* =====================================
           MAIN
        ===================================== */

        .admin-main {
            margin-left: 270px;

            width: calc(100% - 270px);

            min-height: 100vh;
        }

        /* =====================================
           TOPBAR
        ===================================== */

        .admin-topbar {
            height: 105px;

            background: white;

            border-bottom: 1px solid #e5e7eb;

            padding: 0 45px;

            display: flex;

            align-items: center;

            justify-content: space-between;
        }

        .admin-topbar h1 {
            font-size: 32px;

            color: #172554;

            margin-bottom: 6px;
        }

        .admin-topbar p {
            color: #64748b;

            font-size: 15px;
        }

        .bell {
            width: 50px;
            height: 50px;

            background: #ede9fe;

            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 23px;
        }

        /* =====================================
           PAGE
        ===================================== */

        .page {
            padding: 40px 45px;
        }

        .page-heading {
            margin-bottom: 30px;
        }

        .page-heading h2 {
            font-size: 30px;

            color: #172554;

            margin-bottom: 8px;
        }

        .page-heading p {
            color: #64748b;
        }

        /* =====================================
           NOTIFICATIONS
        ===================================== */

        .notification-list {
            max-width: 1000px;

            display: flex;

            flex-direction: column;

            gap: 16px;
        }

        .notification-card {
            background: white;

            border-radius: 17px;

            padding: 22px;

            display: flex;

            gap: 16px;

            align-items: flex-start;

            border: 1px solid #e8eaf3;

            box-shadow:
                0 8px 22px rgba(30,41,59,0.06);

            transition: 0.2s;
        }

        .notification-card:hover {
            transform: translateY(-2px);

            box-shadow:
                0 12px 28px rgba(30,41,59,0.09);
        }

        .notification-icon {
            width: 52px;
            height: 52px;

            border-radius: 14px;

            background: #ede9fe;

            display: flex;

            align-items: center;
            justify-content: center;

            font-size: 24px;

            flex-shrink: 0;
        }

        .notification-content {
            flex: 1;
        }

        .notification-content h3 {
            color: #172554;

            font-size: 17px;

            margin-bottom: 7px;
        }

        .notification-content p {
            color: #64748b;

            font-size: 14px;

            line-height: 1.6;
        }

        .notification-time {
            margin-top: 8px;

            color: #94a3b8;

            font-size: 12px;
        }

        .notification-badge {
            padding: 6px 10px;

            border-radius: 20px;

            background: #fef3c7;

            color: #92400e;

            font-size: 11px;

            font-weight: 700;
        }

        /* EMPTY */

        .empty {
            max-width: 1000px;

            background: white;

            padding: 75px 30px;

            border-radius: 18px;

            text-align: center;

            box-shadow:
                0 8px 22px rgba(30,41,59,0.05);
        }

        .empty-icon {
            font-size: 55px;

            margin-bottom: 15px;
        }

        .empty h3 {
            color: #172554;

            font-size: 22px;

            margin-bottom: 8px;
        }

        .empty p {
            color: #64748b;
        }

        /* RESPONSIVE */

        @media (max-width: 750px) {

            .admin-sidebar {
                position: relative;

                width: 100%;

                min-height: auto;
            }

            .admin-layout {
                display: block;
            }

            .admin-main {
                margin-left: 0;

                width: 100%;
            }

            .admin-topbar {
                height: auto;

                padding: 25px 20px;
            }

            .page {
                padding: 25px 20px;
            }

            .notification-card {
                flex-direction: column;
            }

        }

    </style>

</head>

<body>

<div class="admin-layout">

    <!-- SIDEBAR -->

    <aside class="admin-sidebar">

        <div class="admin-logo">
            Campus<span>Find</span>
        </div>

        <div class="admin-profile">

            <div class="admin-avatar">
                👨‍💼
            </div>

            <h3>
                <?php
                echo htmlspecialchars($admin_name);
                ?>
            </h3>

            <p>
                <?php
                echo htmlspecialchars($admin_email);
                ?>
            </p>

        </div>

        <nav class="admin-menu">

            <a href="admin_dashboard.php">

                🏠
                <span>Dashboard</span>

            </a>

            <a href="manage_students.php">

                👥
                <span>Students</span>

            </a>

            <a href="manage_items.php">

                📦
                <span>Manage Items</span>

            </a>

            <a href="manage_claims.php">

                🤝
                <span>Manage Claims</span>

            </a>

            <a
                href="admin_notifications.php"
                class="active"
            >

                🔔
                <span>Notifications</span>

            </a>

        </nav>

        <div class="admin-logout">

            <nav class="admin-menu">

                <a href="admin_logout.php">

                    🚪
                    <span>Logout</span>

                </a>

            </nav>

        </div>

    </aside>


    <!-- MAIN -->

    <main class="admin-main">

        <header class="admin-topbar">

            <div>

                <h1>
                    Admin Notifications
                </h1>

                <p>
                    Stay updated about CampusFind activity.
                </p>

            </div>

            <div class="bell">
                🔔
            </div>

        </header>


        <section class="page">

            <div class="page-heading">

                <h2>
                    🔔 Activity Notifications
                </h2>

                <p>
                    Recent claim activity from students.
                </p>

            </div>


            <?php if (count($notifications) > 0): ?>

                <div class="notification-list">

                    <?php foreach ($notifications as $notification): ?>

                        <div class="notification-card">

                            <div class="notification-icon">
                                🤝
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
                                    echo htmlspecialchars(
                                        $notification['message']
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

                            <div class="notification-badge">

                                Claim

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="empty">

                    <div class="empty-icon">
                        🔔
                    </div>

                    <h3>
                        No Notifications
                    </h3>

                    <p>
                        There is no recent claim activity.
                    </p>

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