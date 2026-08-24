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


// Get lost reports
$lost_sql = "SELECT * FROM lost_items
             WHERE student_id = ?
             ORDER BY created_at DESC";

$lost_stmt = $conn->prepare($lost_sql);
$lost_stmt->bind_param("i", $student_id);
$lost_stmt->execute();
$lost_result = $lost_stmt->get_result();


// Get found reports
$found_sql = "SELECT * FROM found_items
              WHERE student_id = ?
              ORDER BY created_at DESC";

$found_stmt = $conn->prepare($found_sql);
$found_stmt->bind_param("i", $student_id);
$found_stmt->execute();
$found_result = $found_stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>My Reports | CampusFind</title>

    <link rel="stylesheet" href="style.css">

    <style>

        .reports-page {
            padding: 35px 50px;
        }

        .reports-title {
            margin-bottom: 30px;
        }

        .reports-title h1 {
            font-size: 32px;
            color: #172554;
            margin-bottom: 6px;
        }

        .reports-title p {
            color: #64748b;
        }

        .success-alert {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
            padding: 14px 16px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-weight: 600;
        }

        .report-section {
            margin-bottom: 45px;
        }

        .report-section-title {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .report-section-title h2 {
            color: #172554;
            font-size: 25px;
        }

        .section-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .lost-badge {
            background: #ede9fe;
            color: #4f46e5;
        }

        .found-badge {
            background: #dcfce7;
            color: #15803d;
        }

        .reports-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .report-card {
            background: white;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(30, 41, 59, 0.08);
            border: 1px solid #edf0f7;
        }

        .lost-card {
            border-left: 5px solid #4f46e5;
        }

        .found-card {
            border-left: 5px solid #16a34a;
        }

        .report-card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 18px;
        }

        .report-card h3 {
            color: #172554;
            font-size: 21px;
            margin-bottom: 5px;
        }

        .category {
            color: #64748b;
            font-size: 13px;
        }

        .status {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .lost-status {
            background: #ede9fe;
            color: #4f46e5;
        }

        .found-status {
            background: #dcfce7;
            color: #15803d;
        }

        .report-info {
            display: grid;
            gap: 12px;
        }

        .report-info-row {
            display: flex;
            gap: 10px;
            color: #475569;
            font-size: 14px;
        }

        .report-info-row strong {
            color: #172554;
        }

        .description {
            margin-top: 18px;
            padding-top: 18px;
            border-top: 1px solid #e5e7eb;
            color: #64748b;
            line-height: 1.6;
            font-size: 14px;
        }

        .empty-section {
            background: white;
            padding: 40px 25px;
            text-align: center;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(30, 41, 59, 0.05);
        }

        .empty-section .empty-icon {
            font-size: 45px;
            margin-bottom: 10px;
        }

        .empty-section h3 {
            color: #172554;
            margin-bottom: 8px;
        }

        .empty-section p {
            color: #64748b;
        }

        .report-button {
            display: inline-block;
            margin-top: 18px;
            background: #4f46e5;
            color: white;
            padding: 11px 18px;
            border-radius: 9px;
            text-decoration: none;
            font-weight: 600;
        }

        .found-button {
            background: #16a34a;
        }

        @media (max-width: 900px) {

            .reports-grid {
                grid-template-columns: 1fr;
            }

        }

        @media (max-width: 700px) {

            .reports-page {
                padding: 25px 20px;
            }

            .report-card-header {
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

            <a href="browse_items.php">
                👀
                <span>Browse Items</span>
            </a>

            <a href="my_reports.php" class="active">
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
                    My Reports
                </h1>

                <p>
                    View all your lost and found reports.
                </p>

            </div>

            <div class="notification">
                🔔
            </div>

        </header>


        <section class="reports-page">


            <?php if (isset($_GET['success'])): ?>

                <div class="success-alert">

                    <?php if ($_GET['success'] == 'lost'): ?>

                        ✅ Lost item reported successfully!

                    <?php elseif ($_GET['success'] == 'found'): ?>

                        ✅ Found item reported successfully!

                    <?php endif; ?>

                </div>

            <?php endif; ?>


            <div class="reports-title">

                <h1>
                    My Reports
                </h1>

                <p>
                    All the items you have reported on CampusFind.
                </p>

            </div>


            <!-- ================= LOST REPORTS ================= -->

            <section class="report-section">


                <div class="report-section-title">

                    <h2>
                        🔍 Lost Items
                    </h2>

                    <span class="section-badge lost-badge">

                        <?php echo $lost_result->num_rows; ?>

                    </span>

                </div>


                <?php if ($lost_result->num_rows > 0): ?>


                    <div class="reports-grid">


                        <?php while ($row = $lost_result->fetch_assoc()): ?>


                            <div class="report-card lost-card">


                                <div class="report-card-header">

                                    <div>

                                        <h3>
                                            <?php
                                            echo htmlspecialchars(
                                                $row['item_name']
                                            );
                                            ?>
                                        </h3>

                                        <div class="category">

                                            <?php
                                            echo htmlspecialchars(
                                                $row['category']
                                            );
                                            ?>

                                        </div>

                                    </div>


                                    <span class="status lost-status">

                                        <?php
                                        echo htmlspecialchars(
                                            $row['status']
                                        );
                                        ?>

                                    </span>

                                </div>


                                <div class="report-info">


                                    <div class="report-info-row">

                                        📍

                                        <span>

                                            <strong>
                                                Location:
                                            </strong>

                                            <?php
                                            echo htmlspecialchars(
                                                $row['lost_location']
                                            );
                                            ?>

                                        </span>

                                    </div>


                                    <div class="report-info-row">

                                        📅

                                        <span>

                                            <strong>
                                                Date Lost:
                                            </strong>

                                            <?php
                                            echo htmlspecialchars(
                                                $row['lost_date']
                                            );
                                            ?>

                                        </span>

                                    </div>


                                    <div class="report-info-row">

                                        🕒

                                        <span>

                                            <strong>
                                                Reported:
                                            </strong>

                                            <?php
                                            echo htmlspecialchars(
                                                $row['created_at']
                                            );
                                            ?>

                                        </span>

                                    </div>


                                </div>


                                <div class="description">

                                    <strong>
                                        Description:
                                    </strong>

                                    <br>

                                    <?php

                                    echo nl2br(
                                        htmlspecialchars(
                                            $row['description']
                                        )
                                    );

                                    ?>

                                </div>


                            </div>


                        <?php endwhile; ?>


                    </div>


                <?php else: ?>


                    <div class="empty-section">

                        <div class="empty-icon">
                            🔍
                        </div>

                        <h3>
                            No Lost Items
                        </h3>

                        <p>
                            You haven't reported any lost items yet.
                        </p>

                        <a
                            href="report_lost.php"
                            class="report-button"
                        >
                            Report Lost Item
                        </a>

                    </div>


                <?php endif; ?>


            </section>



            <!-- ================= FOUND REPORTS ================= -->

            <section class="report-section">


                <div class="report-section-title">

                    <h2>
                        📦 Found Items
                    </h2>

                    <span class="section-badge found-badge">

                        <?php echo $found_result->num_rows; ?>

                    </span>

                </div>


                <?php if ($found_result->num_rows > 0): ?>


                    <div class="reports-grid">


                        <?php while ($row = $found_result->fetch_assoc()): ?>


                            <div class="report-card found-card">


                                <div class="report-card-header">

                                    <div>

                                        <h3>
                                            <?php
                                            echo htmlspecialchars(
                                                $row['item_name']
                                            );
                                            ?>
                                        </h3>

                                        <div class="category">

                                            <?php
                                            echo htmlspecialchars(
                                                $row['category']
                                            );
                                            ?>

                                        </div>

                                    </div>


                                    <span class="status found-status">

                                        <?php
                                        echo htmlspecialchars(
                                            $row['status']
                                        );
                                        ?>

                                    </span>

                                </div>


                                <div class="report-info">


                                    <div class="report-info-row">

                                        📍

                                        <span>

                                            <strong>
                                                Location:
                                            </strong>

                                            <?php
                                            echo htmlspecialchars(
                                                $row['found_location']
                                            );
                                            ?>

                                        </span>

                                    </div>


                                    <div class="report-info-row">

                                        📅

                                        <span>

                                            <strong>
                                                Date Found:
                                            </strong>

                                            <?php
                                            echo htmlspecialchars(
                                                $row['found_date']
                                            );
                                            ?>

                                        </span>

                                    </div>


                                    <div class="report-info-row">

                                        🕒

                                        <span>

                                            <strong>
                                                Reported:
                                            </strong>

                                            <?php
                                            echo htmlspecialchars(
                                                $row['created_at']
                                            );
                                            ?>

                                        </span>

                                    </div>


                                </div>


                                <div class="description">

                                    <strong>
                                        Description:
                                    </strong>

                                    <br>

                                    <?php

                                    echo nl2br(
                                        htmlspecialchars(
                                            $row['description']
                                        )
                                    );

                                    ?>

                                </div>


                            </div>


                        <?php endwhile; ?>


                    </div>


                <?php else: ?>


                    <div class="empty-section">

                        <div class="empty-icon">
                            📦
                        </div>

                        <h3>
                            No Found Items
                        </h3>

                        <p>
                            You haven't reported any found items yet.
                        </p>

                        <a
                            href="report_found.php"
                            class="report-button found-button"
                        >
                            Report Found Item
                        </a>

                    </div>


                <?php endif; ?>


            </section>


        </section>


    </main>

</div>


</body>

</html>

<?php

$lost_stmt->close();
$found_stmt->close();
$conn->close();

?>