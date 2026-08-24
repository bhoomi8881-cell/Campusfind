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


// Get complete student details
$sql = "SELECT id, name, student_id, email, phone, department, year
        FROM students
        WHERE id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $student_id);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows != 1) {
    die("Student details not found.");
}

$student = $result->fetch_assoc();

$stmt->close();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>My Profile | CampusFind</title>

    <link rel="stylesheet" href="style.css">

    <style>

        /* =========================================
           PROFILE PAGE
        ========================================= */

        .profile-page {
            padding: 40px 50px;
        }

        .profile-title {
            margin-bottom: 30px;
        }

        .profile-title h1 {
            font-size: 34px;
            color: #172554;
            margin-bottom: 7px;
        }

        .profile-title p {
            color: #64748b;
            font-size: 16px;
        }


        /* MAIN PROFILE CARD */

        .profile-container {
            max-width: 900px;
            margin: 0 auto;
        }


        .profile-card {
            background: white;
            border-radius: 20px;
            padding: 35px;

            box-shadow:
                0 8px 25px rgba(30, 41, 59, 0.08);

            border: 1px solid #edf0f7;
        }


        /* PROFILE HEADER */

        .profile-card-header {
            display: flex;
            align-items: center;
            gap: 22px;

            padding-bottom: 28px;
            margin-bottom: 28px;

            border-bottom: 1px solid #e5e7eb;
        }


        .large-profile-icon {
            width: 85px;
            height: 85px;

            background: #ede9fe;

            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 40px;

            flex-shrink: 0;
        }


        .profile-card-header h2 {
            color: #172554;
            font-size: 26px;
            margin-bottom: 5px;
        }


        .profile-card-header p {
            color: #64748b;
            font-size: 14px;
        }


        /* PROFILE DETAILS */

        .profile-details {
            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 20px;
        }


        .profile-detail {
            background: #f8f9ff;

            padding: 18px;

            border-radius: 12px;
        }


        .profile-detail-label {
            color: #64748b;
            font-size: 12px;

            margin-bottom: 6px;
        }


        .profile-detail-value {
            color: #172554;
            font-size: 16px;
            font-weight: 600;

            word-break: break-word;
        }


        /* ACTION BUTTONS */

        .profile-actions {

            display: flex;

            gap: 12px;

            margin-top: 30px;

            padding-top: 25px;

            border-top: 1px solid #e5e7eb;
        }


        .profile-action-button {

            display: inline-block;

            padding: 12px 20px;

            border-radius: 9px;

            text-decoration: none;

            font-size: 14px;

            font-weight: 600;
        }


        .edit-profile {

            background: #4f46e5;

            color: white;
        }


        .edit-profile:hover {

            background: #4338ca;
        }


        .back-dashboard {

            background: #f1f5f9;

            color: #475569;
        }


        .back-dashboard:hover {

            background: #e2e8f0;
        }


        @media (max-width: 700px) {

            .profile-page {
                padding: 25px 20px;
            }

            .profile-card {
                padding: 25px;
            }

            .profile-card-header {
                align-items: flex-start;
            }

            .profile-details {
                grid-template-columns: 1fr;
            }

            .profile-actions {
                flex-direction: column;
            }

            .profile-action-button {
                text-align: center;
            }

        }

    </style>

</head>


<body>

<div class="dashboard">


    <!-- ================= SIDEBAR ================= -->

    <aside class="sidebar">


        <div class="sidebar-logo">

            Campus<span>Find</span>

        </div>


        <div class="student-profile">

            <div class="profile-icon">
                👤
            </div>

            <h3>
                <?php
                echo htmlspecialchars(
                    $student['name']
                );
                ?>
            </h3>

            <p>
                <?php
                echo htmlspecialchars(
                    $student['email']
                );
                ?>
            </p>

        </div>


        <nav class="menu">


            <a href="dashboard.php">

                🏠

                <span>
                    Dashboard
                </span>

            </a>


            <a href="report_lost.php">

                🔍

                <span>
                    Report Lost Item
                </span>

            </a>


            <a href="report_found.php">

                📦

                <span>
                    Report Found Item
                </span>

            </a>


            <a href="browse_items.php">

                👀

                <span>
                    Browse Items
                </span>

            </a>


            <a href="my_reports.php">

                📋

                <span>
                    My Reports
                </span>

            </a>


            <a href="my_claims.php">

                🤝

                <span>
                    My Claims
                </span>

            </a>


            <a href="profile.php"
               class="active">

                👤

                <span>
                    My Profile
                </span>

            </a>


        </nav>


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


        <!-- TOPBAR -->

        <header class="topbar">

            <div>

                <h1>
                    My Profile
                </h1>

                <p>
                    View your CampusFind student information.
                </p>

            </div>


            <div class="notification">

                🔔

            </div>

        </header>



        <!-- PROFILE -->

        <section class="profile-page">


            <div class="profile-title">

                <h1>
                    👤 Student Profile
                </h1>

                <p>
                    Your registered college account details.
                </p>

            </div>


            <div class="profile-container">


                <div class="profile-card">


                    <!-- PROFILE HEADER -->

                    <div class="profile-card-header">


                        <div class="large-profile-icon">

                            👤

                        </div>


                        <div>

                            <h2>

                                <?php

                                echo htmlspecialchars(
                                    $student['name']
                                );

                                ?>

                            </h2>


                            <p>

                                <?php

                                echo htmlspecialchars(
                                    $student['email']
                                );

                                ?>

                            </p>

                        </div>


                    </div>



                    <!-- DETAILS -->

                    <div class="profile-details">


                        <!-- NAME -->

                        <div class="profile-detail">

                            <div class="profile-detail-label">
                                Full Name
                            </div>

                            <div class="profile-detail-value">

                                <?php

                                echo htmlspecialchars(
                                    $student['name']
                                );

                                ?>

                            </div>

                        </div>



                        <!-- STUDENT ID -->

                        <div class="profile-detail">

                            <div class="profile-detail-label">
                                Student ID
                            </div>

                            <div class="profile-detail-value">

                                <?php

                                echo htmlspecialchars(
                                    $student['student_id']
                                );

                                ?>

                            </div>

                        </div>



                        <!-- EMAIL -->

                        <div class="profile-detail">

                            <div class="profile-detail-label">
                                Email Address
                            </div>

                            <div class="profile-detail-value">

                                <?php

                                echo htmlspecialchars(
                                    $student['email']
                                );

                                ?>

                            </div>

                        </div>



                        <!-- PHONE -->

                        <div class="profile-detail">

                            <div class="profile-detail-label">
                                Phone Number
                            </div>

                            <div class="profile-detail-value">

                                <?php

                                echo htmlspecialchars(
                                    $student['phone']
                                );

                                ?>

                            </div>

                        </div>



                        <!-- DEPARTMENT -->

                        <div class="profile-detail">

                            <div class="profile-detail-label">
                                Department
                            </div>

                            <div class="profile-detail-value">

                                <?php

                                echo htmlspecialchars(
                                    $student['department']
                                );

                                ?>

                            </div>

                        </div>



                        <!-- YEAR -->

                        <div class="profile-detail">

                            <div class="profile-detail-label">
                                Year
                            </div>

                            <div class="profile-detail-value">

                                <?php

                                echo htmlspecialchars(
                                    $student['year']
                                );

                                ?>

                            </div>

                        </div>


                    </div>



                    <!-- ACTIONS -->

                    <div class="profile-actions">


                        <a
                            href="edit_profile.php"
                            class="profile-action-button edit-profile"
                        >

                            ✏️ Edit Profile

                        </a>


                        <a
                            href="dashboard.php"
                            class="profile-action-button back-dashboard"
                        >

                            ← Back to Dashboard

                        </a>


                    </div>


                </div>


            </div>


        </section>


    </main>


</div>

</body>

</html>

<?php

$conn->close();

?>