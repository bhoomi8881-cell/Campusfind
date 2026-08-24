<?php

session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_name = $_SESSION['student_name'];
$student_email = $_SESSION['student_email'];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Report Lost Item | CampusFind</title>

    <link rel="stylesheet" href="style.css">

    <style>

        /* =========================================
           REPORT LOST PAGE
        ========================================= */

        .report-page {
            padding: 40px 50px;
        }

        .report-header {
            margin-bottom: 30px;
        }

        .report-header h1 {
            font-size: 34px;
            color: #172554;
            margin-bottom: 8px;
        }

        .report-header p {
            color: #64748b;
            font-size: 17px;
        }

        .report-card {
            background: white;
            max-width: 900px;
            padding: 35px;
            border-radius: 20px;

            box-shadow:
                0 8px 25px rgba(30, 41, 59, 0.08);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;

            font-size: 15px;
            font-weight: 600;

            color: #172554;

            margin-bottom: 8px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {

            width: 100%;

            padding: 13px 15px;

            border: 1px solid #d8dbe8;

            border-radius: 10px;

            font-size: 15px;

            outline: none;

            background: white;

            transition: 0.3s;

            font-family: inherit;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {

            border-color: #4f46e5;

            box-shadow:
                0 0 0 3px rgba(79, 70, 229, 0.10);
        }

        .form-group textarea {

            min-height: 120px;

            resize: vertical;
        }

        .submit-button {

            width: 100%;

            border: none;

            background: #4f46e5;

            color: white;

            padding: 14px;

            border-radius: 10px;

            font-size: 16px;

            font-weight: 600;

            cursor: pointer;

            transition: 0.3s;
        }

        .submit-button:hover {

            background: #4338ca;

            transform: translateY(-1px);
        }

        .cancel-button {

            display: block;

            text-align: center;

            margin-top: 15px;

            text-decoration: none;

            color: #64748b;

            font-size: 15px;
        }

        .cancel-button:hover {

            color: #4f46e5;
        }

        .required {

            color: #dc2626;
        }

        @media (max-width: 700px) {

            .report-page {

                padding: 25px 20px;

            }

            .form-row {

                grid-template-columns: 1fr;

                gap: 0;

            }

            .report-card {

                padding: 25px;

            }

        }

    </style>

</head>


<body>


<div class="dashboard">


    <!-- =========================
         SIDEBAR
         ========================= -->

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

            <a href="dashboard.php">

                🏠

                <span>
                    Dashboard
                </span>

            </a>


            <!-- REPORT LOST -->

            <a href="report_lost.php"
               class="active">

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


            <!-- MY PROFILE -->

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



    <!-- =========================
         MAIN CONTENT
         ========================= -->

    <main class="main-content">


        <!-- TOP BAR -->

        <header class="topbar">

            <div>

                <h1>
                    Report Lost Item
                </h1>

                <p>
                    Tell us about something you lost on campus.
                </p>

            </div>


            <div class="notification">
                🔔
            </div>

        </header>



        <!-- REPORT FORM -->

        <section class="report-page">


            <div class="report-header">

                <h1>
                    🔍 Report a Lost Item
                </h1>

                <p>
                    Provide the details below so other students
                    can help you find your item.
                </p>

            </div>



            <div class="report-card">


                <form action="save_lost_item.php"
                      method="POST">


                    <!-- ITEM NAME + CATEGORY -->

                    <div class="form-row">


                        <div class="form-group">

                            <label>

                                Item Name

                                <span class="required">
                                    *
                                </span>

                            </label>

                            <input
                                type="text"
                                name="item_name"
                                placeholder="Example: Black Wallet"
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label>

                                Category

                                <span class="required">
                                    *
                                </span>

                            </label>

                            <select
                                name="category"
                                required
                            >

                                <option value="">
                                    Select Category
                                </option>

                                <option value="Electronics">
                                    Electronics
                                </option>

                                <option value="Documents">
                                    Documents
                                </option>

                                <option value="Books">
                                    Books
                                </option>

                                <option value="Wallet">
                                    Wallet
                                </option>

                                <option value="Keys">
                                    Keys
                                </option>

                                <option value="Clothing">
                                    Clothing
                                </option>

                                <option value="Accessories">
                                    Accessories
                                </option>

                                <option value="Other">
                                    Other
                                </option>

                            </select>

                        </div>

                    </div>



                    <!-- DATE + LOCATION -->

                    <div class="form-row">


                        <div class="form-group">

                            <label>

                                Date Lost

                                <span class="required">
                                    *
                                </span>

                            </label>

                            <input
                                type="date"
                                name="lost_date"
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label>

                                Location Lost

                                <span class="required">
                                    *
                                </span>

                            </label>

                            <input
                                type="text"
                                name="location"
                                placeholder="Example: Library, Block A"
                                required
                            >

                        </div>

                    </div>



                    <!-- DESCRIPTION -->

                    <div class="form-group">

                        <label>

                            Description

                            <span class="required">
                                *
                            </span>

                        </label>

                        <textarea
                            name="description"
                            placeholder="Describe your item, its color, brand, identifying marks, etc."
                            required
                        ></textarea>

                    </div>



                    <!-- CONTACT -->

                    <div class="form-group">

                        <label>
                            Contact Information
                        </label>

                        <input
                            type="text"
                            name="contact"
                            placeholder="Phone number or email"
                        >

                    </div>



                    <!-- SUBMIT -->

                    <button
                        type="submit"
                        class="submit-button"
                    >

                        🔍 Report Lost Item

                    </button>



                    <!-- BACK -->

                    <a
                        href="dashboard.php"
                        class="cancel-button"
                    >

                        ← Back to Dashboard

                    </a>


                </form>


            </div>


        </section>


    </main>


</div>


</body>

</html>