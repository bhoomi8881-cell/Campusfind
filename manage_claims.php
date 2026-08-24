<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

include "config.php";

$admin_name  = $_SESSION['admin_name'];
$admin_email = $_SESSION['admin_email'];


// =========================================
// GET ALL CLAIMS
// =========================================

$sql = "
    SELECT
        c.id,
        c.item_id,
        c.student_id,
        c.claim_message,
        c.status,
        c.created_at,

        f.item_name,
        f.category,
        f.found_location,
        f.found_date,

        s.name AS claimant_name,
        s.email AS claimant_email,
        s.phone AS claimant_phone

    FROM claims c

    INNER JOIN found_items f
        ON c.item_id = f.id

    INNER JOIN students s
        ON c.student_id = s.id

    ORDER BY
        CASE
            WHEN c.status = 'Pending' THEN 1
            WHEN c.status = 'Approved' THEN 2
            WHEN c.status = 'Rejected' THEN 3
            ELSE 4
        END,
        c.created_at DESC
";

$result = $conn->query($sql);

if (!$result) {
    die("Database error: " . $conn->error);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Manage Claims | CampusFind Admin</title>


    <style>

        /* =====================================
           RESET
        ===================================== */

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
           MAIN LAYOUT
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

            z-index: 1000;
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

            transform: translateX(3px);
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
           MAIN CONTENT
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

            justify-content: space-between;

            align-items: center;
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

            font-size: 16px;
        }


        /* =====================================
           ALERTS
        ===================================== */

        .alert {
            padding: 14px 17px;

            border-radius: 10px;

            margin-bottom: 25px;

            font-weight: 600;
        }


        .alert-success {
            background: #dcfce7;

            color: #166534;

            border: 1px solid #bbf7d0;
        }


        .alert-error {
            background: #fee2e2;

            color: #991b1b;

            border: 1px solid #fecaca;
        }


        /* =====================================
           CLAIM LIST
        ===================================== */

        .claims-container {
            display: flex;

            flex-direction: column;

            gap: 24px;
        }


        .claim-card {
            background: white;

            border-radius: 20px;

            padding: 28px;

            border: 1px solid #e8eaf3;

            box-shadow:
                0 10px 30px rgba(30,41,59,0.07);
        }


        /* CARD HEADER */

        .claim-header {
            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 20px;

            padding-bottom: 20px;

            border-bottom: 1px solid #edf0f7;
        }


        .claim-item {
            display: flex;

            align-items: center;

            gap: 16px;
        }


        .item-icon {
            width: 62px;
            height: 62px;

            border-radius: 16px;

            background: #ede9fe;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 30px;

            flex-shrink: 0;
        }


        .claim-item h3 {
            font-size: 22px;

            color: #172554;

            margin-bottom: 5px;
        }


        .claim-item p {
            color: #64748b;

            font-size: 14px;
        }


        /* STATUS */

        .status {
            padding: 8px 15px;

            border-radius: 20px;

            font-size: 12px;

            font-weight: 800;

            text-transform: uppercase;

            white-space: nowrap;
        }


        .status.pending {
            background: #fef3c7;

            color: #92400e;
        }


        .status.approved {
            background: #dcfce7;

            color: #166534;
        }


        .status.rejected {
            background: #fee2e2;

            color: #991b1b;
        }


        /* =====================================
           DETAILS
        ===================================== */

        .details-grid {
            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 15px;

            margin-top: 22px;
        }


        .detail-box {
            background: #f7f8ff;

            border-radius: 12px;

            padding: 17px;
        }


        .detail-box small {
            display: block;

            color: #64748b;

            font-size: 12px;

            margin-bottom: 7px;
        }


        .detail-box strong {
            display: block;

            color: #172554;

            font-size: 14px;

            word-break: break-word;
        }


        /* =====================================
           OWNERSHIP MESSAGE
        ===================================== */

        .ownership-box {
            margin-top: 20px;

            background: #f7f8ff;

            border-radius: 13px;

            padding: 20px;
        }


        .ownership-box h4 {
            color: #172554;

            margin-bottom: 9px;

            font-size: 15px;
        }


        .ownership-box p {
            color: #64748b;

            font-size: 14px;

            line-height: 1.7;
        }


        /* =====================================
           ACTION AREA
        ===================================== */

        .actions {
            display: flex;

            gap: 12px;

            margin-top: 22px;

            padding-top: 20px;

            border-top: 1px solid #edf0f7;
        }


        .action-form {
            margin: 0;
        }


        .action-button {
            border: none;

            padding: 13px 22px;

            border-radius: 10px;

            color: white;

            font-size: 14px;

            font-weight: 700;

            cursor: pointer;

            min-width: 150px;

            transition: 0.2s;
        }


        .approve {
            background: #16a34a;
        }


        .approve:hover {
            background: #15803d;

            transform: translateY(-1px);
        }


        .reject {
            background: #dc2626;
        }


        .reject:hover {
            background: #b91c1c;

            transform: translateY(-1px);
        }


        .processed {
            background: #e2e8f0;

            color: #64748b;

            cursor: not-allowed;
        }


        /* =====================================
           EMPTY
        ===================================== */

        .empty {
            background: white;

            border-radius: 20px;

            padding: 80px 30px;

            text-align: center;

            box-shadow:
                0 10px 25px rgba(30,41,59,0.06);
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


        /* =====================================
           RESPONSIVE
        ===================================== */

        @media (max-width: 1050px) {

            .details-grid {
                grid-template-columns:
                    repeat(2, 1fr);
            }

        }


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
                padding: 25px 20px;

                height: auto;
            }


            .page {
                padding: 25px 20px;
            }


            .details-grid {
                grid-template-columns: 1fr;
            }


            .claim-header {
                flex-direction: column;

                align-items: flex-start;
            }


            .actions {
                flex-direction: column;
            }


            .action-button {
                width: 100%;
            }

        }

    </style>

</head>


<body>


<div class="admin-layout">


    <!-- =====================================
         SIDEBAR
    ===================================== -->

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


            <a
                href="manage_claims.php"
                class="active"
            >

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

            <nav class="admin-menu">

                <a href="admin_logout.php">

                    🚪

                    <span>
                        Logout
                    </span>

                </a>

            </nav>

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
                    Manage Claims
                </h1>

                <p>
                    Review and process student claim requests.
                </p>

            </div>


            <div class="bell">
                🔔
            </div>


        </header>


        <!-- PAGE -->

        <section class="page">


            <?php if (isset($_GET['success'])): ?>

                <div class="alert alert-success">

                    ✅ Claim status updated successfully.

                </div>

            <?php endif; ?>


            <?php if (isset($_GET['error'])): ?>

                <div class="alert alert-error">

                    ❌ Unable to update the claim.

                </div>

            <?php endif; ?>


            <div class="page-heading">

                <h2>
                    🤝 Claim Requests
                </h2>

                <p>
                    Verify ownership details before approving a claim.
                </p>

            </div>


            <?php if ($result->num_rows > 0): ?>


                <div class="claims-container">


                    <?php while ($claim = $result->fetch_assoc()): ?>


                        <?php

                        $status = strtolower(
                            $claim['status']
                        );

                        ?>


                        <div class="claim-card">


                            <!-- HEADER -->

                            <div class="claim-header">


                                <div class="claim-item">


                                    <div class="item-icon">
                                        📦
                                    </div>


                                    <div>

                                        <h3>

                                            <?php
                                            echo htmlspecialchars(
                                                $claim['item_name']
                                            );
                                            ?>

                                        </h3>


                                        <p>

                                            <?php
                                            echo htmlspecialchars(
                                                $claim['category']
                                            );
                                            ?>

                                        </p>

                                    </div>


                                </div>


                                <div class="status
                                    <?php
                                    echo $status;
                                    ?>"
                                >

                                    <?php
                                    echo htmlspecialchars(
                                        $claim['status']
                                    );
                                    ?>

                                </div>


                            </div>


                            <!-- DETAILS -->

                            <div class="details-grid">


                                <div class="detail-box">

                                    <small>
                                        👤 Claimant
                                    </small>

                                    <strong>

                                        <?php
                                        echo htmlspecialchars(
                                            $claim['claimant_name']
                                        );
                                        ?>

                                    </strong>

                                </div>


                                <div class="detail-box">

                                    <small>
                                        📧 Email
                                    </small>

                                    <strong>

                                        <?php
                                        echo htmlspecialchars(
                                            $claim['claimant_email']
                                        );
                                        ?>

                                    </strong>

                                </div>


                                <div class="detail-box">

                                    <small>
                                        📱 Phone
                                    </small>

                                    <strong>

                                        <?php
                                        echo htmlspecialchars(
                                            $claim['claimant_phone']
                                        );
                                        ?>

                                    </strong>

                                </div>


                                <div class="detail-box">

                                    <small>
                                        📍 Found Location
                                    </small>

                                    <strong>

                                        <?php
                                        echo htmlspecialchars(
                                            $claim['found_location']
                                        );
                                        ?>

                                    </strong>

                                </div>


                                <div class="detail-box">

                                    <small>
                                        📅 Found Date
                                    </small>

                                    <strong>

                                        <?php
                                        echo htmlspecialchars(
                                            $claim['found_date']
                                        );
                                        ?>

                                    </strong>

                                </div>


                                <div class="detail-box">

                                    <small>
                                        🕒 Submitted
                                    </small>

                                    <strong>

                                        <?php
                                        echo htmlspecialchars(
                                            $claim['created_at']
                                        );
                                        ?>

                                    </strong>

                                </div>


                            </div>


                            <!-- OWNERSHIP -->

                            <div class="ownership-box">

                                <h4>
                                    Ownership Explanation
                                </h4>


                                <p>

                                    <?php

                                    echo nl2br(
                                        htmlspecialchars(
                                            $claim['claim_message']
                                        )
                                    );

                                    ?>

                                </p>

                            </div>


                            <!-- BUTTONS -->

                            <div class="actions">


                                <?php if ($status === 'pending'): ?>


                                    <form
                                        class="action-form"
                                        method="POST"
                                        action="update_claim.php"
                                    >

                                        <input
                                            type="hidden"
                                            name="claim_id"
                                            value="<?php
                                            echo $claim['id'];
                                            ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="action"
                                            value="approve"
                                        >

                                        <button
                                            type="submit"
                                            class="action-button approve"
                                        >

                                            ✅ Approve Claim

                                        </button>

                                    </form>


                                    <form
                                        class="action-form"
                                        method="POST"
                                        action="update_claim.php"
                                    >

                                        <input
                                            type="hidden"
                                            name="claim_id"
                                            value="<?php
                                            echo $claim['id'];
                                            ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="action"
                                            value="reject"
                                        >

                                        <button
                                            type="submit"
                                            class="action-button reject"
                                        >

                                            ❌ Reject Claim

                                        </button>

                                    </form>


                                <?php else: ?>


                                    <button
                                        type="button"
                                        class="action-button processed"
                                        disabled
                                    >

                                        ✔ Already Processed

                                    </button>


                                <?php endif; ?>


                            </div>


                        </div>


                    <?php endwhile; ?>


                </div>


            <?php else: ?>


                <div class="empty">

                    <div class="empty-icon">
                        🤝
                    </div>


                    <h3>
                        No Claim Requests
                    </h3>


                    <p>
                        There are currently no claims waiting for review.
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