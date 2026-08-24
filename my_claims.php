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


/* Get student's claims */

$sql = "
    SELECT
        c.id,
        c.item_id,
        c.claim_message,
        c.status,
        c.created_at,
        f.item_name,
        f.category,
        f.found_location,
        f.found_date
    FROM claims c
    INNER JOIN found_items f
        ON c.item_id = f.id
    WHERE c.student_id = ?
      AND c.item_type = 'Found'
    ORDER BY c.created_at DESC
";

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

    <title>My Claims | CampusFind</title>

    <link rel="stylesheet" href="style.css">

    <style>

        .claims-page {
            padding: 40px 50px;
        }

        .claims-title {
            margin-bottom: 30px;
        }

        .claims-title h1 {
            font-size: 32px;
            color: #172554;
            margin-bottom: 6px;
        }

        .claims-title p {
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

        .claims-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .claim-card {
            background: white;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(30, 41, 59, 0.08);
            border: 1px solid #edf0f7;
        }

        .claim-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 18px;
        }

        .claim-header h2 {
            color: #172554;
            font-size: 21px;
            margin-bottom: 5px;
        }

        .claim-category {
            color: #64748b;
            font-size: 13px;
        }

        .claim-status {
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-approved {
            background: #dcfce7;
            color: #15803d;
        }

        .status-rejected {
            background: #fee2e2;
            color: #b91c1c;
        }

        .claim-info {
            display: grid;
            gap: 12px;
        }

        .claim-info-row {
            display: flex;
            gap: 10px;
            color: #475569;
            font-size: 14px;
        }

        .claim-info-row strong {
            color: #172554;
        }

        .claim-message {
            margin-top: 18px;
            padding-top: 18px;
            border-top: 1px solid #e5e7eb;
            color: #64748b;
            line-height: 1.6;
            font-size: 14px;
        }

        .empty-claims {
            background: white;
            padding: 70px 30px;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(30, 41, 59, 0.05);
        }

        .empty-claims .empty-icon {
            font-size: 55px;
            margin-bottom: 15px;
        }

        .empty-claims h2 {
            color: #172554;
            margin-bottom: 8px;
        }

        .empty-claims p {
            color: #64748b;
            margin-bottom: 22px;
        }

        .browse-button {
            display: inline-block;
            background: #4f46e5;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 9px;
            font-weight: 600;
        }

        .browse-button:hover {
            background: #4338ca;
        }

        @media (max-width: 900px) {

            .claims-grid {
                grid-template-columns: 1fr;
            }

        }

        @media (max-width: 700px) {

            .claims-page {
                padding: 25px 20px;
            }

            .claim-header {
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

            <a href="my_reports.php">
                📋
                <span>My Reports</span>
            </a>

            <a href="my_claims.php" class="active">
                🤝
                <span>My Claims</span>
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
                    My Claims
                </h1>

                <p>
                    Track the claims you have submitted.
                </p>

            </div>

            <div class="notification">
                🔔
            </div>

        </header>


        <section class="claims-page">


            <?php if (isset($_GET['success'])): ?>

                <div class="success-alert">

                    ✅ Your claim request was submitted successfully!

                </div>

            <?php endif; ?>


            <div class="claims-title">

                <h1>
                    🤝 My Claim Requests
                </h1>

                <p>
                    View the status of your submitted claims.
                </p>

            </div>


            <?php if ($result->num_rows > 0): ?>


                <div class="claims-grid">


                    <?php while ($claim = $result->fetch_assoc()): ?>


                        <?php

                        $status = strtolower($claim['status']);

                        ?>


                        <div class="claim-card">


                            <div class="claim-header">

                                <div>

                                    <h2>

                                        <?php

                                        echo htmlspecialchars(
                                            $claim['item_name']
                                        );

                                        ?>

                                    </h2>

                                    <div class="claim-category">

                                        <?php

                                        echo htmlspecialchars(
                                            $claim['category']
                                        );

                                        ?>

                                    </div>

                                </div>


                                <span
                                    class="claim-status
                                    <?php

                                    if ($status === 'approved') {

                                        echo 'status-approved';

                                    } elseif ($status === 'rejected') {

                                        echo 'status-rejected';

                                    } else {

                                        echo 'status-pending';

                                    }

                                    ?>"
                                >

                                    <?php

                                    echo htmlspecialchars(
                                        $claim['status']
                                    );

                                    ?>

                                </span>

                            </div>


                            <div class="claim-info">


                                <div class="claim-info-row">

                                    📍

                                    <span>

                                        <strong>
                                            Location Found:
                                        </strong>

                                        <?php

                                        echo htmlspecialchars(
                                            $claim['found_location']
                                        );

                                        ?>

                                    </span>

                                </div>


                                <div class="claim-info-row">

                                    📅

                                    <span>

                                        <strong>
                                            Date Found:
                                        </strong>

                                        <?php

                                        echo htmlspecialchars(
                                            $claim['found_date']
                                        );

                                        ?>

                                    </span>

                                </div>


                                <div class="claim-info-row">

                                    🕒

                                    <span>

                                        <strong>
                                            Claim Submitted:
                                        </strong>

                                        <?php

                                        echo htmlspecialchars(
                                            $claim['created_at']
                                        );

                                        ?>

                                    </span>

                                </div>


                            </div>


                            <div class="claim-message">

                                <strong>
                                    Your Claim:
                                </strong>

                                <br><br>

                                <?php

                                echo nl2br(
                                    htmlspecialchars(
                                        $claim['claim_message']
                                    )
                                );

                                ?>

                            </div>


                        </div>


                    <?php endwhile; ?>


                </div>


            <?php else: ?>


                <div class="empty-claims">

                    <div class="empty-icon">
                        🤝
                    </div>

                    <h2>
                        No Claims Yet
                    </h2>

                    <p>
                        You haven't submitted any item claims.
                    </p>

                    <a
                        href="browse_items.php"
                        class="browse-button"
                    >
                        👀 Browse Found Items
                    </a>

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