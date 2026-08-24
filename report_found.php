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

    <title>Report Found Item | CampusFind</title>

    <link rel="stylesheet" href="style.css">

    <style>

        .found-page {
            padding: 40px 50px;
        }

        .found-title {
            margin-bottom: 30px;
        }

        .found-title h1 {
            font-size: 34px;
            color: #172554;
            margin-bottom: 8px;
        }

        .found-title p {
            color: #64748b;
            font-size: 17px;
        }

        .found-card {
            max-width: 900px;
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(30, 41, 59, 0.08);
        }

        .found-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
        }

        .found-group {
            margin-bottom: 22px;
        }

        .found-group label {
            display: block;
            font-size: 15px;
            font-weight: 600;
            color: #172554;
            margin-bottom: 8px;
        }

        .found-group input,
        .found-group select,
        .found-group textarea {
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

        .found-group input:focus,
        .found-group select:focus,
        .found-group textarea:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.10);
        }

        .found-group textarea {
            min-height: 120px;
            resize: vertical;
        }

        .found-submit {
            width: 100%;
            border: none;
            background: #16a34a;
            color: white;
            padding: 14px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }

        .found-submit:hover {
            background: #15803d;
        }

        .found-back {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #64748b;
        }

        .found-back:hover {
            color: #4f46e5;
        }

        .required {
            color: #dc2626;
        }

        @media (max-width: 700px) {

            .found-page {
                padding: 25px 20px;
            }

            .found-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .found-card {
                padding: 25px;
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

            <a href="report_found.php" class="active">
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


    <!-- MAIN CONTENT -->

    <main class="main-content">

        <header class="topbar">

            <div>

                <h1>
                    Report Found Item
                </h1>

                <p>
                    Help a fellow student get their item back.
                </p>

            </div>

            <div class="notification">
                🔔
            </div>

        </header>


        <section class="found-page">

            <div class="found-title">

                <h1>
                    📦 Report a Found Item
                </h1>

                <p>
                    Provide the details below so the owner can
                    identify and recover their item.
                </p>

            </div>


            <div class="found-card">

                <form action="save_found_item.php" method="POST">

                    <div class="found-row">

                        <div class="found-group">

                            <label>
                                Item Name
                                <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                name="item_name"
                                placeholder="Example: Black Backpack"
                                required
                            >

                        </div>


                        <div class="found-group">

                            <label>
                                Category
                                <span class="required">*</span>
                            </label>

                            <select name="category" required>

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


                    <div class="found-row">

                        <div class="found-group">

                            <label>
                                Date Found
                                <span class="required">*</span>
                            </label>

                            <input
                                type="date"
                                name="found_date"
                                required
                            >

                        </div>


                        <div class="found-group">

                            <label>
                                Found Location
                                <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                name="found_location"
                                placeholder="Example: Library, Block B"
                                required
                            >

                        </div>

                    </div>


                    <div class="found-group">

                        <label>
                            Description
                            <span class="required">*</span>
                        </label>

                        <textarea
                            name="description"
                            placeholder="Describe the item, color, brand, identifying marks, etc."
                            required
                        ></textarea>

                    </div>


                    <div class="found-group">

                        <label>
                            Your Contact Information
                        </label>

                        <input
                            type="text"
                            name="contact"
                            placeholder="Phone number or email"
                        >

                    </div>


                    <button
                        type="submit"
                        class="found-submit"
                    >
                        📦 Submit Found Item
                    </button>


                    <a
                        href="dashboard.php"
                        class="found-back"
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