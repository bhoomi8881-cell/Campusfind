<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

include "config.php";

$admin_name = $_SESSION['admin_name'];
$admin_email = $_SESSION['admin_email'];


// =========================================
// TOTAL STUDENTS
// =========================================

$total_students = 0;

$result = $conn->query(
    "SELECT COUNT(*) AS total FROM students"
);

if ($result) {
    $row = $result->fetch_assoc();
    $total_students = $row['total'];
}


// =========================================
// TOTAL LOST ITEMS
// =========================================

$total_lost = 0;

$result = $conn->query(
    "SELECT COUNT(*) AS total FROM lost_items"
);

if ($result) {
    $row = $result->fetch_assoc();
    $total_lost = $row['total'];
}


// =========================================
// TOTAL FOUND ITEMS
// =========================================

$total_found = 0;

$result = $conn->query(
    "SELECT COUNT(*) AS total FROM found_items"
);

if ($result) {
    $row = $result->fetch_assoc();
    $total_found = $row['total'];
}


// =========================================
// TOTAL CLAIMS
// =========================================

$total_claims = 0;

$result = $conn->query(
    "SELECT COUNT(*) AS total FROM claims"
);

if ($result) {
    $row = $result->fetch_assoc();
    $total_claims = $row['total'];
}


// =========================================
// PENDING CLAIMS
// =========================================

$pending_claims = 0;

$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM claims
     WHERE status = 'Pending'"
);

if ($result) {
    $row = $result->fetch_assoc();
    $pending_claims = $row['total'];
}


// =========================================
// APPROVED CLAIMS
// =========================================

$approved_claims = 0;

$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM claims
     WHERE status = 'Approved'"
);

if ($result) {
    $row = $result->fetch_assoc();
    $approved_claims = $row['total'];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | CampusFind</title>

    <link rel="stylesheet" href="style.css">

    <style>

        /* =====================================
           ADMIN PAGE
        ===================================== */

        .admin-dashboard {
            min-height: 100vh;
            display: flex;
            background: #f5f7ff;
        }


        /* =====================================
           ADMIN SIDEBAR
        ===================================== */

        .admin-sidebar {
            width: 270px;
            min-height: 100vh;

            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;

            background: #172554;
            color: white;

            padding: 30px 20px;

            display: flex;
            flex-direction: column;

            z-index: 100;
        }


        .admin-logo {
            font-size: 29px;
            font-weight: 800;

            color: white;

            text-align: center;

            margin-bottom: 35px;
        }


        .admin-logo span {
            color: #a5b4fc;
        }


        /* =====================================
           ADMIN PROFILE
        ===================================== */

        .admin-profile {
            background: rgba(255,255,255,0.10);

            border-radius: 16px;

            padding: 20px 12px;

            text-align: center;

            margin-bottom: 25px;
        }


        .admin-profile-icon {
            width: 58px;
            height: 58px;

            border-radius: 50%;

            background: #4f46e5;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 28px;

            margin: auto;
        }


        .admin-profile h3 {
            margin-top: 10px;

            font-size: 15px;

            color: white;
        }


        .admin-profile p {
            margin-top: 5px;

            font-size: 12px;

            color: #cbd5e1;

            word-break: break-word;
        }


        /* =====================================
           ADMIN MENU
        ===================================== */

        .admin-menu {
            display: flex;
            flex-direction: column;

            gap: 7px;
        }


        .admin-menu a {
            display: flex;
            align-items: center;

            gap: 13px;

            padding: 13px 15px;

            border-radius: 10px;

            text-decoration: none;

            color: #e2e8f0;

            font-size: 14px;

            font-weight: 600;

            transition: 0.3s;
        }


        .admin-menu a:hover {
            background: rgba(255,255,255,0.12);

            color: white;
        }


        .admin-menu a.active {
            background: #4f46e5;

            color: white;

            box-shadow:
                0 8px 20px rgba(0,0,0,0.15);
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
            background: white;

            padding: 28px 45px;

            border-bottom: 1px solid #e5e7eb;

            display: flex;

            justify-content: space-between;

            align-items: center;
        }


        .admin-topbar h1 {
            font-size: 32px;

            color: #172554;

            margin-bottom: 7px;
        }


        .admin-topbar p {
            color: #64748b;
        }


        .admin-bell {
            width: 48px;
            height: 48px;

            background: #ede9fe;

            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 22px;
        }


        /* =====================================
           CONTENT
        ===================================== */

        .admin-content {
            padding: 40px 45px;
        }


        .admin-welcome {
            background:
                linear-gradient(
                    135deg,
                    #4f46e5,
                    #6366f1
                );

            border-radius: 18px;

            padding: 30px;

            color: white;

            margin-bottom: 30px;
        }


        .admin-welcome h2 {
            font-size: 27px;

            margin-bottom: 8px;
        }


        .admin-welcome p {
            opacity: 0.9;
        }


        /* =====================================
           STATISTICS
        ===================================== */

        .admin-stats {
            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 20px;

            margin-bottom: 35px;
        }


        .admin-stat {
            background: white;

            border-radius: 17px;

            padding: 24px;

            box-shadow:
                0 8px 22px rgba(30,41,59,0.06);

            display: flex;

            align-items: center;

            gap: 16px;
        }


        .admin-stat-icon {
            width: 55px;
            height: 55px;

            border-radius: 14px;

            display: flex;

            align-items: center;
            justify-content: center;

            font-size: 25px;
        }


        .admin-purple {
            background: #ede9fe;
        }


        .admin-green {
            background: #dcfce7;
        }


        .admin-orange {
            background: #ffedd5;
        }


        .admin-blue {
            background: #dbeafe;
        }


        .admin-stat h3 {
            color: #172554;

            font-size: 27px;

            margin-bottom: 4px;
        }


        .admin-stat p {
            color: #64748b;

            font-size: 13px;
        }


        /* =====================================
           CLAIM SUMMARY
        ===================================== */

        .admin-section-title {
            margin-bottom: 18px;
        }


        .admin-section-title h2 {
            color: #172554;

            font-size: 25px;

            margin-bottom: 5px;
        }


        .admin-section-title p {
            color: #64748b;
        }


        .claim-summary-grid {
            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 20px;

            margin-bottom: 35px;
        }


        .claim-summary-card {
            background: white;

            border-radius: 16px;

            padding: 25px;

            box-shadow:
                0 8px 22px rgba(30,41,59,0.06);
        }


        .claim-summary-card h3 {
            font-size: 25px;

            color: #172554;

            margin-bottom: 5px;
        }


        .claim-summary-card p {
            color: #64748b;

            font-size: 14px;
        }


        .pending {
            border-left: 5px solid #f59e0b;
        }


        .approved {
            border-left: 5px solid #16a34a;
        }


        .all-claims {
            border-left: 5px solid #4f46e5;
        }


        /* =====================================
           QUICK ACTIONS
        ===================================== */

        .admin-actions {
            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 22px;
        }


        .admin-action-card {
            background: white;

            padding: 28px;

            border-radius: 18px;

            text-decoration: none;

            box-shadow:
                0 8px 22px rgba(30,41,59,0.06);

            transition: 0.3s;
        }


        .admin-action-card:hover {
            transform: translateY(-4px);

            box-shadow:
                0 14px 30px rgba(30,41,59,0.11);
        }


        .admin-action-icon {
            width: 55px;
            height: 55px;

            background: #ede9fe;

            border-radius: 14px;

            display: flex;

            align-items: center;
            justify-content: center;

            font-size: 26px;

            margin-bottom: 15px;
        }


        .admin-action-card h3 {
            color: #4f46e5;

            font-size: 20px;

            margin-bottom: 7px;
        }


        .admin-action-card p {
            color: #64748b;

            font-size: 14px;

            line-height: 1.5;
        }


        /* =====================================
           RESPONSIVE
        ===================================== */

        @media (max-width: 1000px) {

            .admin-stats {
                grid-template-columns:
                    repeat(2, 1fr);
            }

            .admin-actions {
                grid-template-columns:
                    repeat(2, 1fr);
            }

            .claim-summary-grid {
                grid-template-columns:
                    1fr;
            }

        }


        @media (max-width: 700px) {

            .admin-sidebar {
                position: relative;

                width: 100%;

                min-height: auto;
            }

            .admin-dashboard {
                display: block;
            }

            .admin-main {
                margin-left: 0;

                width: 100%;
            }

            .admin-content {
                padding: 25px 20px;
            }

            .admin-topbar {
                padding: 25px 20px;
            }

            .admin-stats,
            .admin-actions {
                grid-template-columns:
                    1fr;
            }

            .admin-logout {
                margin-top: 15px;
            }

        }

    </style>

</head>


<body>

<div class="admin-dashboard">


    <!-- =====================================
         SIDEBAR
    ===================================== -->

    <aside class="admin-sidebar">


        <div class="admin-logo">

            Campus<span>Find</span>

        </div>


        <div class="admin-profile">

            <div class="admin-profile-icon">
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


            <a
                href="admin_dashboard.php"
                class="active"
            >

                🏠

                <span>
                    Dashboard
                </span>

            </a>


            <a href="manage_students.php">

                👥

                <span>
                    Students
                </span>

            </a>


            <a href="manage_items.php">

                📦

                <span>
                    Manage Items
                </span>

            </a>


            <a href="manage_claims.php">

                🤝

                <span>
                    Manage Claims
                </span>

            </a>


            <a href="admin_notifications.php">

                🔔

                <span>
                    Notifications
                </span>

            </a>


        </nav>


        <div class="admin-logout">

            <div class="admin-menu">

                <a href="admin_logout.php">

                    🚪

                    <span>
                        Logout
                    </span>

                </a>

            </div>

        </div>


    </aside>



    <!-- =====================================
         MAIN CONTENT
    ===================================== -->

    <main class="admin-main">


        <!-- TOPBAR -->

        <header class="admin-topbar">


            <div>

                <h1>
                    Admin Dashboard
                </h1>

                <p>
                    Manage your CampusFind platform.
                </p>

            </div>


            <div class="admin-bell">
                🔔
            </div>


        </header>



        <!-- CONTENT -->

        <section class="admin-content">


            <!-- WELCOME -->

            <div class="admin-welcome">

                <h2>

                    Welcome, <?php
                    echo htmlspecialchars($admin_name);
                    ?>
                    👋

                </h2>

                <p>
                    Here's an overview of your CampusFind system.
                </p>

            </div>



            <!-- STATISTICS -->

            <div class="admin-stats">


                <div class="admin-stat">

                    <div class="admin-stat-icon admin-purple">
                        👥
                    </div>

                    <div>

                        <h3>
                            <?php
                            echo $total_students;
                            ?>
                        </h3>

                        <p>
                            Total Students
                        </p>

                    </div>

                </div>


                <div class="admin-stat">

                    <div class="admin-stat-icon admin-purple">
                        🔍
                    </div>

                    <div>

                        <h3>
                            <?php
                            echo $total_lost;
                            ?>
                        </h3>

                        <p>
                            Lost Items
                        </p>

                    </div>

                </div>


                <div class="admin-stat">

                    <div class="admin-stat-icon admin-green">
                        📦
                    </div>

                    <div>

                        <h3>
                            <?php
                            echo $total_found;
                            ?>
                        </h3>

                        <p>
                            Found Items
                        </p>

                    </div>

                </div>


                <div class="admin-stat">

                    <div class="admin-stat-icon admin-orange">
                        🤝
                    </div>

                    <div>

                        <h3>
                            <?php
                            echo $total_claims;
                            ?>
                        </h3>

                        <p>
                            Total Claims
                        </p>

                    </div>

                </div>


            </div>



            <!-- CLAIM STATUS -->

            <div class="admin-section-title">

                <h2>
                    Claim Overview
                </h2>

                <p>
                    Current status of student claims.
                </p>

            </div>


            <div class="claim-summary-grid">


                <div class="claim-summary-card pending">

                    <h3>
                        <?php
                        echo $pending_claims;
                        ?>
                    </h3>

                    <p>
                        Pending Claims
                    </p>

                </div>


                <div class="claim-summary-card approved">

                    <h3>
                        <?php
                        echo $approved_claims;
                        ?>
                    </h3>

                    <p>
                        Approved Claims
                    </p>

                </div>


                <div class="claim-summary-card all-claims">

                    <h3>
                        <?php
                        echo $total_claims;
                        ?>
                    </h3>

                    <p>
                        All Claims
                    </p>

                </div>


            </div>



            <!-- QUICK ACTIONS -->

            <div class="admin-section-title">

                <h2>
                    Quick Actions
                </h2>

                <p>
                    Manage your CampusFind system.
                </p>

            </div>


            <div class="admin-actions">


                <a
                    href="manage_students.php"
                    class="admin-action-card"
                >

                    <div class="admin-action-icon">
                        👥
                    </div>

                    <h3>
                        Manage Students
                    </h3>

                    <p>
                        View registered student accounts.
                    </p>

                </a>


                <a
                    href="manage_items.php"
                    class="admin-action-card"
                >

                    <div class="admin-action-icon">
                        📦
                    </div>

                    <h3>
                        Manage Items
                    </h3>

                    <p>
                        Review lost and found reports.
                    </p>

                </a>


                <a
                    href="manage_claims.php"
                    class="admin-action-card"
                >

                    <div class="admin-action-icon">
                        🤝
                    </div>

                    <h3>
                        Manage Claims
                    </h3>

                    <p>
                        Review and process student claims.
                    </p>

                </a>


            </div>


        </section>


    </main>

</div>


</body>

</html>

<?php

$conn->close();

?>