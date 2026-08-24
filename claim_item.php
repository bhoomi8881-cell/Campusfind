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

$item_id = intval($_GET['id'] ?? 0);

if ($item_id <= 0) {
    die("Invalid item.");
}


/* Get found item */

$sql = "SELECT * FROM found_items WHERE id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $item_id);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows != 1) {
    die("Found item not found.");
}

$item = $result->fetch_assoc();

$stmt->close();


/* Check whether already claimed */

$check_sql = "SELECT id, status
              FROM claims
              WHERE item_type = 'Found'
              AND item_id = ?
              AND student_id = ?";

$check_stmt = $conn->prepare($check_sql);

$check_stmt->bind_param(
    "ii",
    $item_id,
    $student_id
);

$check_stmt->execute();

$check_result = $check_stmt->get_result();

$already_claimed = ($check_result->num_rows > 0);

$check_stmt->close();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Claim Item | CampusFind</title>

    <link rel="stylesheet" href="style.css">

    <style>

        .claim-page {
            padding: 40px 50px;
        }

        .claim-card {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(30, 41, 59, 0.08);
        }

        .claim-header {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 30px;
        }

        .claim-icon {
            width: 65px;
            height: 65px;
            background: #ede9fe;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
        }

        .claim-header h1 {
            color: #172554;
            font-size: 30px;
            margin-bottom: 5px;
        }

        .claim-header p {
            color: #64748b;
        }

        .item-summary {
            background: #f8f9ff;
            padding: 22px;
            border-radius: 14px;
            margin-bottom: 28px;
        }

        .item-summary h2 {
            color: #172554;
            font-size: 21px;
            margin-bottom: 8px;
        }

        .item-summary p {
            color: #64748b;
            margin-bottom: 6px;
        }

        .claim-info {
            background: #eff6ff;
            color: #1d4ed8;
            padding: 14px 16px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-size: 14px;
            line-height: 1.5;
        }

        .claim-group {
            margin-bottom: 22px;
        }

        .claim-group label {
            display: block;
            font-weight: 700;
            color: #172554;
            margin-bottom: 8px;
        }

        .claim-group textarea {
            width: 100%;
            min-height: 160px;
            padding: 14px 16px;
            border: 1px solid #d8dbe8;
            border-radius: 10px;
            font-size: 15px;
            font-family: inherit;
            resize: vertical;
            outline: none;
        }

        .claim-group textarea:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .claim-submit {
            width: 100%;
            padding: 14px;
            background: #4f46e5;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
        }

        .claim-submit:hover {
            background: #4338ca;
        }

        .already-claimed {
            background: #fef3c7;
            color: #92400e;
            padding: 18px;
            border-radius: 10px;
            margin-top: 20px;
            line-height: 1.5;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #4f46e5;
            text-decoration: none;
            font-weight: 600;
        }

        @media (max-width: 700px) {

            .claim-page {
                padding: 25px 20px;
            }

            .claim-card {
                padding: 25px;
            }

            .claim-header {
                align-items: flex-start;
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
                    Claim Item
                </h1>

                <p>
                    Submit ownership information for this item.
                </p>

            </div>

            <div class="notification">
                🔔
            </div>

        </header>


        <section class="claim-page">

            <div class="claim-card">


                <div class="claim-header">

                    <div class="claim-icon">
                        🤝
                    </div>

                    <div>

                        <h1>
                            Claim This Item
                        </h1>

                        <p>
                            Tell us why you believe this item belongs to you.
                        </p>

                    </div>

                </div>


                <!-- ITEM SUMMARY -->

                <div class="item-summary">

                    <h2>
                        <?php
                        echo htmlspecialchars($item['item_name']);
                        ?>
                    </h2>

                    <p>
                        <strong>Category:</strong>
                        <?php
                        echo htmlspecialchars($item['category']);
                        ?>
                    </p>

                    <p>
                        <strong>Location Found:</strong>
                        <?php
                        echo htmlspecialchars($item['found_location']);
                        ?>
                    </p>

                    <p>
                        <strong>Date Found:</strong>
                        <?php
                        echo htmlspecialchars($item['found_date']);
                        ?>
                    </p>

                </div>


                <?php if ($already_claimed): ?>

                    <div class="already-claimed">

                        ✅ You have already submitted a claim
                        for this item.

                        Please wait for verification.

                    </div>

                <?php else: ?>


                    <div class="claim-info">

                        🔐 <strong>Important:</strong>
                        Provide details that can help verify
                        that you are the genuine owner.
                        For example, mention unique marks,
                        contents, serial numbers, or other
                        identifying information.

                    </div>


                    <form
                        method="POST"
                        action="save_claim.php"
                    >

                        <input
                            type="hidden"
                            name="item_id"
                            value="<?php echo $item_id; ?>"
                        >


                        <div class="claim-group">

                            <label>
                                Why is this item yours?
                            </label>

                            <textarea
                                name="claim_message"
                                placeholder="Example: The wallet has my college ID inside and a small scratch on the back..."
                                required
                            ></textarea>

                        </div>


                        <button
                            type="submit"
                            class="claim-submit"
                        >
                            🤝 Submit Claim Request
                        </button>

                    </form>

                <?php endif; ?>


                <a
                    href="item_details.php?id=<?php echo $item_id; ?>&type=found"
                    class="back-link"
                >
                    ← Back to Item Details
                </a>


            </div>

        </section>


    </main>

</div>

</body>

</html>