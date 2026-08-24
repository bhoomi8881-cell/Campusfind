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
// GET ALL STUDENTS
// =========================================

$sql = "
    SELECT
        id,
        name,
        student_id,
        email,
        phone,
        department,
        year
    FROM students
    ORDER BY id DESC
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

    <title>Manage Students | CampusFind Admin</title>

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


        /* =====================================
           ADMIN PROFILE
        ===================================== */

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


        /* =====================================
           MENU
        ===================================== */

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
            margin-bottom: 28px;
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
           STUDENT COUNT
        ===================================== */

        .student-count {
            display: inline-block;

            background: #ede9fe;

            color: #4f46e5;

            padding: 8px 13px;

            border-radius: 20px;

            font-size: 13px;

            font-weight: 700;

            margin-top: 12px;
        }


        /* =====================================
           SEARCH
        ===================================== */

        .search-card {
            background: white;

            padding: 20px;

            border-radius: 15px;

            box-shadow:
                0 6px 18px rgba(30,41,59,0.05);

            margin-bottom: 25px;
        }

        .search-form {
            display: flex;

            gap: 10px;
        }

        .search-input {
            flex: 1;

            height: 48px;

            padding: 0 15px;

            border: 1px solid #d1d5db;

            border-radius: 9px;

            outline: none;

            font-size: 14px;
        }

        .search-input:focus {
            border-color: #4f46e5;

            box-shadow:
                0 0 0 3px rgba(79,70,229,0.10);
        }

        .search-button {
            border: none;

            background: #4f46e5;

            color: white;

            padding: 0 22px;

            border-radius: 9px;

            font-weight: 700;

            cursor: pointer;
        }

        .search-button:hover {
            background: #4338ca;
        }


        /* =====================================
           STUDENTS TABLE
        ===================================== */

        .students-card {
            background: white;

            border-radius: 18px;

            overflow: hidden;

            box-shadow:
                0 8px 25px rgba(30,41,59,0.06);

            border: 1px solid #e8eaf3;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;

            border-collapse: collapse;

            min-width: 900px;
        }

        th {
            background: #f5f3ff;

            color: #312e81;

            text-align: left;

            padding: 16px 18px;

            font-size: 13px;

            white-space: nowrap;
        }

        td {
            padding: 16px 18px;

            border-top: 1px solid #edf0f7;

            color: #475569;

            font-size: 14px;
        }

        tr:hover td {
            background: #fafaff;
        }

        .student-name {
            color: #172554;

            font-weight: 700;
        }

        .student-id {
            color: #4f46e5;

            font-weight: 600;
        }

        .department-badge {
            display: inline-block;

            padding: 6px 9px;

            background: #ede9fe;

            color: #4f46e5;

            border-radius: 8px;

            font-size: 11px;

            font-weight: 700;
        }

        .year-badge {
            display: inline-block;

            padding: 6px 9px;

            background: #dbeafe;

            color: #1d4ed8;

            border-radius: 8px;

            font-size: 11px;

            font-weight: 700;
        }


        /* =====================================
           EMPTY
        ===================================== */

        .empty {
            background: white;

            border-radius: 18px;

            padding: 70px 25px;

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

            font-size: 21px;

            margin-bottom: 8px;
        }

        .empty p {
            color: #64748b;
        }


        /* =====================================
           RESPONSIVE
        ===================================== */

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

            .admin-topbar {
                padding: 25px 20px;

                height: auto;
            }

            .search-form {
                flex-direction: column;
            }

            .search-button {
                height: 48px;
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


            <a
                href="manage_students.php"
                class="active"
            >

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
         MAIN
    ===================================== -->

    <main class="admin-main">


        <!-- TOPBAR -->

        <header class="admin-topbar">

            <div>

                <h1>
                    Manage Students
                </h1>

                <p>
                    View all registered CampusFind students.
                </p>

            </div>


            <div class="bell">
                🔔
            </div>

        </header>


        <!-- PAGE -->

        <section class="page">


            <div class="page-heading">

                <h2>
                    👥 Registered Students
                </h2>

                <p>
                    Student accounts currently registered on CampusFind.
                </p>

                <span class="student-count">

                    Total Students:
                    <?php echo $result->num_rows; ?>

                </span>

            </div>


            <!-- SEARCH -->

            <div class="search-card">

                <form
                    method="GET"
                    class="search-form"
                >

                    <input
                        type="text"
                        name="search"
                        class="search-input"
                        placeholder="🔍 Search by name, student ID or email..."
                        value="<?php
                        echo htmlspecialchars(
                            $_GET['search'] ?? ''
                        );
                        ?>"
                    >

                    <button
                        type="submit"
                        class="search-button"
                    >

                        Search

                    </button>

                </form>

            </div>


            <?php

            /*
             * Re-query when search is used.
             */

            $search = trim($_GET['search'] ?? '');

            if ($search !== '') {

                $search_value = "%" . $search . "%";

                $search_sql = "
                    SELECT
                        id,
                        name,
                        student_id,
                        email,
                        phone,
                        department,
                        year
                    FROM students
                    WHERE name LIKE ?
                       OR student_id LIKE ?
                       OR email LIKE ?
                    ORDER BY id DESC
                ";

                $search_stmt =
                    $conn->prepare($search_sql);

                $search_stmt->bind_param(
                    "sss",
                    $search_value,
                    $search_value,
                    $search_value
                );

                $search_stmt->execute();

                $result =
                    $search_stmt->get_result();

            }

            ?>


            <?php if ($result->num_rows > 0): ?>


                <div class="students-card">


                    <div class="table-wrapper">


                        <table>


                            <thead>

                                <tr>

                                    <th>
                                        #
                                    </th>

                                    <th>
                                        Student
                                    </th>

                                    <th>
                                        Student ID
                                    </th>

                                    <th>
                                        Email
                                    </th>

                                    <th>
                                        Phone
                                    </th>

                                    <th>
                                        Department
                                    </th>

                                    <th>
                                        Year
                                    </th>

                                </tr>

                            </thead>


                            <tbody>


                                <?php

                                $number = 1;

                                while (
                                    $student =
                                    $result->fetch_assoc()
                                ):

                                ?>


                                    <tr>


                                        <td>

                                            <?php
                                            echo $number++;
                                            ?>

                                        </td>


                                        <td>

                                            <span
                                                class="student-name"
                                            >

                                                <?php
                                                echo htmlspecialchars(
                                                    $student['name']
                                                );
                                                ?>

                                            </span>

                                        </td>


                                        <td>

                                            <span
                                                class="student-id"
                                            >

                                                <?php
                                                echo htmlspecialchars(
                                                    $student['student_id']
                                                );
                                                ?>

                                            </span>

                                        </td>


                                        <td>

                                            <?php
                                            echo htmlspecialchars(
                                                $student['email']
                                            );
                                            ?>

                                        </td>


                                        <td>

                                            <?php
                                            echo htmlspecialchars(
                                                $student['phone']
                                            );
                                            ?>

                                        </td>


                                        <td>

                                            <span
                                                class="department-badge"
                                            >

                                                <?php
                                                echo htmlspecialchars(
                                                    $student['department']
                                                );
                                                ?>

                                            </span>

                                        </td>


                                        <td>

                                            <span
                                                class="year-badge"
                                            >

                                                <?php
                                                echo htmlspecialchars(
                                                    $student['year']
                                                );
                                                ?>

                                            </span>

                                        </td>


                                    </tr>


                                <?php endwhile; ?>


                            </tbody>


                        </table>


                    </div>


                </div>


            <?php else: ?>


                <div class="empty">

                    <div class="empty-icon">
                        👥
                    </div>

                    <h3>
                        No Students Found
                    </h3>

                    <p>
                        No registered student matches your search.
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