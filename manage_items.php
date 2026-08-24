<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

include "config.php";

$admin_name  = $_SESSION['admin_name'];
$admin_email = $_SESSION['admin_email'];

$items = [];


/* =========================================
   GET LOST ITEMS
========================================= */

$lost_sql = "
    SELECT
        l.id,
        l.item_name,
        l.category,
        l.description,
        l.lost_location AS location,
        l.lost_date AS item_date,
        l.status,
        l.created_at,
        s.name AS student_name,
        s.email AS student_email,
        'Lost' AS item_type
    FROM lost_items l
    INNER JOIN students s
        ON l.student_id = s.id
    ORDER BY l.created_at DESC
";

$lost_result = $conn->query($lost_sql);

if ($lost_result) {

    while ($row = $lost_result->fetch_assoc()) {
        $items[] = $row;
    }

}


/* =========================================
   GET FOUND ITEMS
========================================= */

$found_sql = "
    SELECT
        f.id,
        f.item_name,
        f.category,
        f.description,
        f.found_location AS location,
        f.found_date AS item_date,
        f.status,
        f.created_at,
        s.name AS student_name,
        s.email AS student_email,
        'Found' AS item_type
    FROM found_items f
    INNER JOIN students s
        ON f.student_id = s.id
    ORDER BY f.created_at DESC
";

$found_result = $conn->query($found_sql);

if ($found_result) {

    while ($row = $found_result->fetch_assoc()) {
        $items[] = $row;
    }

}


/* Sort newest first */

usort(
    $items,
    function ($a, $b) {
        return strtotime($b['created_at']) -
               strtotime($a['created_at']);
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

    <title>Manage Items | CampusFind Admin</title>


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


        /* =================================
           LAYOUT
        ================================= */

        .admin-layout {
            display: flex;
            min-height: 100vh;
        }


        /* =================================
           SIDEBAR
        ================================= */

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


        /* =================================
           PROFILE
        ================================= */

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


        /* =================================
           MENU
        ================================= */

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


        /* =================================
           MAIN
        ================================= */

        .admin-main {
            margin-left: 270px;

            width: calc(100% - 270px);

            min-height: 100vh;
        }


        /* =================================
           TOPBAR
        ================================= */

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


        /* =================================
           PAGE
        ================================= */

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


        /* =================================
           FILTER BAR
        ================================= */

        .filter-bar {
            background: white;

            padding: 20px;

            border-radius: 15px;

            display: flex;

            gap: 12px;

            margin-bottom: 25px;

            box-shadow:
                0 6px 18px rgba(30,41,59,0.05);
        }

        .filter-button {
            padding: 10px 18px;

            border-radius: 9px;

            text-decoration: none;

            background: #f1f5f9;

            color: #475569;

            font-weight: 700;

            font-size: 13px;
        }

        .filter-button.active {
            background: #4f46e5;

            color: white;
        }


        /* =================================
           ITEMS GRID
        ================================= */

        .items-grid {
            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 22px;
        }

        .item-card {
            background: white;

            border-radius: 18px;

            padding: 22px;

            border: 1px solid #e8eaf3;

            box-shadow:
                0 8px 22px rgba(30,41,59,0.06);

            transition: 0.25s;
        }

        .item-card:hover {
            transform: translateY(-4px);

            box-shadow:
                0 14px 30px rgba(30,41,59,0.10);
        }


        /* =================================
           CARD TOP
        ================================= */

        .item-top {
            display: flex;

            justify-content: space-between;

            align-items: flex-start;

            margin-bottom: 18px;
        }

        .item-icon {
            width: 55px;
            height: 55px;

            border-radius: 14px;

            background: #ede9fe;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 27px;
        }

        .type-badge {
            padding: 6px 10px;

            border-radius: 20px;

            font-size: 11px;

            font-weight: 800;
        }

        .type-lost {
            background: #ede9fe;
            color: #4f46e5;
        }

        .type-found {
            background: #dcfce7;
            color: #15803d;
        }


        /* =================================
           ITEM CONTENT
        ================================= */

        .item-card h3 {
            color: #172554;

            font-size: 20px;

            margin-bottom: 5px;
        }

        .category {
            color: #64748b;

            font-size: 13px;

            margin-bottom: 15px;
        }

        .detail {
            color: #475569;

            font-size: 13px;

            margin-bottom: 9px;
        }

        .description {
            margin-top: 15px;

            padding-top: 15px;

            border-top: 1px solid #e5e7eb;

            color: #64748b;

            font-size: 13px;

            line-height: 1.5;

            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;

            overflow: hidden;
        }


        /* =================================
           REPORTER
        ================================= */

        .reporter {
            margin-top: 15px;

            padding-top: 15px;

            border-top: 1px solid #e5e7eb;
        }

        .reporter small {
            display: block;

            color: #64748b;

            margin-bottom: 4px;
        }

        .reporter strong {
            color: #172554;

            font-size: 13px;
        }


        /* =================================
           STATUS
        ================================= */

        .status {
            display: inline-block;

            margin-top: 14px;

            padding: 6px 10px;

            border-radius: 20px;

            font-size: 11px;

            font-weight: 800;

            background: #e2e8f0;

            color: #475569;
        }


        /* =================================
           EMPTY
        ================================= */

        .empty {
            background: white;

            padding: 70px 25px;

            border-radius: 18px;

            text-align: center;
        }

        .empty-icon {
            font-size: 55px;

            margin-bottom: 15px;
        }

        .empty h3 {
            color: #172554;

            margin-bottom: 8px;
        }

        .empty p {
            color: #64748b;
        }


        /* =================================
           RESPONSIVE
        ================================= */

        @media (max-width: 1100px) {

            .items-grid {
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

            .page {
                padding: 25px 20px;
            }

            .items-grid {
                grid-template-columns: 1fr;
            }

            .filter-bar {
                flex-wrap: wrap;
            }

        }

    </style>

</head>


<body>


<div class="admin-layout">


    <!-- =================================
         SIDEBAR
    ================================= -->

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


            <a
                href="manage_items.php"
                class="active"
            >
                📦
                <span>Manage Items</span>
            </a>


            <a href="manage_claims.php">
                🤝
                <span>Manage Claims</span>
            </a>


            <a href="admin_notifications.php">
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


    <!-- =================================
         MAIN
    ================================= -->

    <main class="admin-main">


        <header class="admin-topbar">

            <div>

                <h1>
                    Manage Items
                </h1>

                <p>
                    View all lost and found reports.
                </p>

            </div>


            <div class="bell">
                🔔
            </div>

        </header>


        <section class="page">


            <div class="page-heading">

                <h2>
                    📦 All Campus Items
                </h2>

                <p>
                    Review items reported by students.
                </p>

            </div>


            <!-- FILTER -->

            <div class="filter-bar">

                <a
                    href="manage_items.php"
                    class="filter-button active"
                >
                    All Items
                </a>

                <a
                    href="manage_items.php?type=lost"
                    class="filter-button"
                >
                    🔍 Lost Items
                </a>

                <a
                    href="manage_items.php?type=found"
                    class="filter-button"
                >
                    📦 Found Items
                </a>

            </div>


            <?php if (count($items) > 0): ?>


                <div class="items-grid">


                    <?php foreach ($items as $item): ?>


                        <div class="item-card">


                            <div class="item-top">


                                <div class="item-icon">

                                    <?php

                                    echo (
                                        $item['item_type'] === 'Lost'
                                    )
                                    ? '🔍'
                                    : '📦';

                                    ?>

                                </div>


                                <span
                                    class="type-badge
                                    <?php
                                    echo (
                                        $item['item_type'] === 'Lost'
                                    )
                                    ? 'type-lost'
                                    : 'type-found';
                                    ?>"
                                >

                                    <?php
                                    echo $item['item_type'];
                                    ?>

                                </span>


                            </div>


                            <h3>

                                <?php

                                echo htmlspecialchars(
                                    $item['item_name']
                                );

                                ?>

                            </h3>


                            <div class="category">

                                <?php

                                echo htmlspecialchars(
                                    $item['category']
                                );

                                ?>

                            </div>


                            <div class="detail">

                                📍

                                <?php

                                echo htmlspecialchars(
                                    $item['location']
                                );

                                ?>

                            </div>


                            <div class="detail">

                                📅

                                <?php

                                echo htmlspecialchars(
                                    $item['item_date']
                                );

                                ?>

                            </div>


                            <div class="description">

                                <?php

                                echo nl2br(
                                    htmlspecialchars(
                                        $item['description']
                                    )
                                );

                                ?>

                            </div>


                            <div class="reporter">

                                <small>
                                    Reported By
                                </small>

                                <strong>

                                    <?php

                                    echo htmlspecialchars(
                                        $item['student_name']
                                    );

                                    ?>

                                    <br>

                                    <?php

                                    echo htmlspecialchars(
                                        $item['student_email']
                                    );

                                    ?>

                                </strong>

                            </div>


                            <span class="status">

                                Status:

                                <?php

                                echo htmlspecialchars(
                                    $item['status']
                                );

                                ?>

                            </span>


                        </div>


                    <?php endforeach; ?>


                </div>


            <?php else: ?>


                <div class="empty">

                    <div class="empty-icon">
                        📦
                    </div>

                    <h3>
                        No Items Reported
                    </h3>

                    <p>
                        There are currently no lost or found items.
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