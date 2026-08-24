<?php
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

include "config.php";

$student_name = $_SESSION['student_name'];
$student_email = $_SESSION['student_email'];

$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');
$type = trim($_GET['type'] ?? '');

$items = [];

/* ============================
   GET LOST ITEMS
============================ */

$lost_sql = "
    SELECT
        id,
        student_id,
        item_name,
        category,
        description,
        lost_location AS location,
        lost_date AS item_date,
        status,
        'Lost' AS item_type
    FROM lost_items
";

$lost_conditions = [];
$lost_params = [];
$lost_types = "";

if ($search !== "") {
    $lost_conditions[] = "(item_name LIKE ? OR description LIKE ? OR lost_location LIKE ?)";
    $search_value = "%" . $search . "%";

    $lost_params[] = $search_value;
    $lost_params[] = $search_value;
    $lost_params[] = $search_value;

    $lost_types .= "sss";
}

if ($category !== "") {
    $lost_conditions[] = "category = ?";
    $lost_params[] = $category;
    $lost_types .= "s";
}

if (!empty($lost_conditions)) {
    $lost_sql .= " WHERE " . implode(" AND ", $lost_conditions);
}

$lost_sql .= " ORDER BY created_at DESC";

if ($stmt = $conn->prepare($lost_sql)) {

    if (!empty($lost_params)) {
        $stmt->bind_param($lost_types, ...$lost_params);
    }

    $stmt->execute();

    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }

    $stmt->close();
}


/* ============================
   GET FOUND ITEMS
============================ */

if ($type !== "Lost") {

    $found_sql = "
        SELECT
            id,
            student_id,
            item_name,
            category,
            description,
            found_location AS location,
            found_date AS item_date,
            status,
            'Found' AS item_type
        FROM found_items
    ";

    $found_conditions = [];
    $found_params = [];
    $found_types = "";

    if ($search !== "") {
        $found_conditions[] = "(item_name LIKE ? OR description LIKE ? OR found_location LIKE ?)";
        $search_value = "%" . $search . "%";

        $found_params[] = $search_value;
        $found_params[] = $search_value;
        $found_params[] = $search_value;

        $found_types .= "sss";
    }

    if ($category !== "") {
        $found_conditions[] = "category = ?";
        $found_params[] = $category;
        $found_types .= "s";
    }

    if (!empty($found_conditions)) {
        $found_sql .= " WHERE " . implode(" AND ", $found_conditions);
    }

    $found_sql .= " ORDER BY created_at DESC";

    if ($stmt = $conn->prepare($found_sql)) {

        if (!empty($found_params)) {
            $stmt->bind_param($found_types, ...$found_params);
        }

        $stmt->execute();

        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }

        $stmt->close();
    }
}


/* If Found filter is selected, remove lost items */

if ($type === "Found") {

    $items = array_filter($items, function ($item) {
        return $item['item_type'] === 'Found';
    });
}


/* Sort newest first */

usort($items, function ($a, $b) {
    return strtotime($b['item_date']) - strtotime($a['item_date']);
});

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Browse Items | CampusFind</title>

    <link rel="stylesheet" href="style.css">

    <style>

        .browse-page {
            padding: 35px 50px;
        }

        .browse-title {
            margin-bottom: 25px;
        }

        .browse-title h1 {
            font-size: 32px;
            color: #172554;
            margin-bottom: 6px;
        }

        .browse-title p {
            color: #64748b;
        }

        /* SEARCH BOX */

        .search-card {
            background: white;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 8px 22px rgba(30, 41, 59, 0.06);
            margin-bottom: 30px;
        }

        .search-form {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr auto;
            gap: 12px;
        }

        .search-form input,
        .search-form select {
            width: 100%;
            height: 48px;
            padding: 0 14px;
            border: 1px solid #d8dbe8;
            border-radius: 9px;
            font-size: 14px;
            outline: none;
            background: white;
        }

        .search-form input:focus,
        .search-form select:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.10);
        }

        .search-button {
            height: 48px;
            padding: 0 22px;
            border: none;
            border-radius: 9px;
            background: #4f46e5;
            color: white;
            font-weight: 700;
            cursor: pointer;
        }

        .search-button:hover {
            background: #4338ca;
        }

        /* ITEMS */

        .items-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .items-heading h2 {
            color: #172554;
            font-size: 24px;
        }

        .items-count {
            color: #64748b;
            font-size: 14px;
        }

        .items-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .item-box {
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 22px rgba(30, 41, 59, 0.07);
            border: 1px solid #edf0f7;
            transition: 0.25s;
        }

        .item-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 30px rgba(30, 41, 59, 0.12);
        }

        .item-top {
            padding: 22px 22px 12px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
        }

        .item-icon {
            width: 52px;
            height: 52px;
            border-radius: 13px;
            background: #f0edff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
        }

        .item-type {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .item-type.lost {
            background: #ede9fe;
            color: #4f46e5;
        }

        .item-type.found {
            background: #dcfce7;
            color: #15803d;
        }

        .item-content {
            padding: 0 22px 22px;
        }

        .item-content h3 {
            font-size: 20px;
            color: #172554;
            margin-bottom: 5px;
        }

        .item-category {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 15px;
        }

        .item-detail {
            display: flex;
            gap: 8px;
            font-size: 13px;
            color: #475569;
            margin-bottom: 9px;
        }

        .item-description {
            border-top: 1px solid #e5e7eb;
            margin-top: 15px;
            padding-top: 15px;
            color: #64748b;
            font-size: 13px;
            line-height: 1.5;

            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .view-button {
            display: block;
            text-align: center;
            margin-top: 18px;
            padding: 11px;
            border-radius: 9px;
            background: #4f46e5;
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        .view-button:hover {
            background: #4338ca;
        }

        .empty-items {
            background: white;
            padding: 65px 30px;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 8px 22px rgba(30, 41, 59, 0.05);
        }

        .empty-items .icon {
            font-size: 55px;
            margin-bottom: 12px;
        }

        .empty-items h3 {
            color: #172554;
            margin-bottom: 8px;
        }

        .empty-items p {
            color: #64748b;
        }

        @media (max-width: 1100px) {
            .items-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .search-form {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 700px) {
            .browse-page {
                padding: 25px 20px;
            }

            .items-grid,
            .search-form {
                grid-template-columns: 1fr;
            }

            .items-heading {
                flex-direction: column;
                align-items: flex-start;
                gap: 5px;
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


    <!-- MAIN CONTENT -->

    <main class="main-content">

        <header class="topbar">

            <div>

                <h1>
                    Browse Items
                </h1>

                <p>
                    Search lost and found items reported by students.
                </p>

            </div>

            <div class="notification">
                🔔
            </div>

        </header>


        <section class="browse-page">

            <div class="browse-title">

                <h1>
                    👀 Lost & Found Items
                </h1>

                <p>
                    Find an item reported by another student.
                </p>

            </div>


            <!-- SEARCH -->

            <div class="search-card">

                <form
                    method="GET"
                    action="browse_items.php"
                    class="search-form"
                >

                    <input
                        type="text"
                        name="search"
                        value="<?php echo htmlspecialchars($search); ?>"
                        placeholder="🔍 Search item, description or location..."
                    >


                    <select name="category">

                        <option value="">
                            All Categories
                        </option>

                        <option value="Electronics"
                            <?php echo ($category == "Electronics") ? "selected" : ""; ?>>
                            Electronics
                        </option>

                        <option value="Documents"
                            <?php echo ($category == "Documents") ? "selected" : ""; ?>>
                            Documents
                        </option>

                        <option value="Books"
                            <?php echo ($category == "Books") ? "selected" : ""; ?>>
                            Books
                        </option>

                        <option value="Wallet"
                            <?php echo ($category == "Wallet") ? "selected" : ""; ?>>
                            Wallet
                        </option>

                        <option value="Keys"
                            <?php echo ($category == "Keys") ? "selected" : ""; ?>>
                            Keys
                        </option>

                        <option value="Clothing"
                            <?php echo ($category == "Clothing") ? "selected" : ""; ?>>
                            Clothing
                        </option>

                        <option value="Accessories"
                            <?php echo ($category == "Accessories") ? "selected" : ""; ?>>
                            Accessories
                        </option>

                        <option value="Other"
                            <?php echo ($category == "Other") ? "selected" : ""; ?>>
                            Other
                        </option>

                    </select>


                    <select name="type">

                        <option value="">
                            Lost & Found
                        </option>

                        <option value="Lost"
                            <?php echo ($type == "Lost") ? "selected" : ""; ?>>
                            Lost Items
                        </option>

                        <option value="Found"
                            <?php echo ($type == "Found") ? "selected" : ""; ?>>
                            Found Items
                        </option>

                    </select>


                    <button
                        type="submit"
                        class="search-button"
                    >
                        Search
                    </button>

                </form>

            </div>


            <!-- RESULTS -->

            <div class="items-heading">

                <h2>
                    Available Items
                </h2>

                <div class="items-count">

                    <?php echo count($items); ?>

                    item(s) found

                </div>

            </div>


            <?php if (count($items) > 0): ?>

                <div class="items-grid">

                    <?php foreach ($items as $item): ?>

                        <div class="item-box">

                            <div class="item-top">

                                <div class="item-icon">

                                    <?php
                                    echo ($item['item_type'] === 'Lost')
                                        ? '🔍'
                                        : '📦';
                                    ?>

                                </div>

                                <span
                                    class="item-type
                                    <?php echo strtolower($item['item_type']); ?>"
                                >

                                    <?php echo $item['item_type']; ?>

                                </span>

                            </div>


                            <div class="item-content">

                                <h3>
                                    <?php
                                    echo htmlspecialchars(
                                        $item['item_name']
                                    );
                                    ?>
                                </h3>


                                <div class="item-category">

                                    <?php
                                    echo htmlspecialchars(
                                        $item['category']
                                    );
                                    ?>

                                </div>


                                <div class="item-detail">

                                    📍

                                    <span>
                                        <?php
                                        echo htmlspecialchars(
                                            $item['location']
                                        );
                                        ?>
                                    </span>

                                </div>


                                <div class="item-detail">

                                    📅

                                    <span>
                                        <?php
                                        echo htmlspecialchars(
                                            $item['item_date']
                                        );
                                        ?>
                                    </span>

                                </div>


                                <div class="item-description">

                                    <?php
                                    echo nl2br(
                                        htmlspecialchars(
                                            $item['description']
                                        )
                                    );
                                    ?>

                                </div>


                                <a
                                    href="item_details.php?id=<?php echo $item['id']; ?>&type=<?php echo strtolower($item['item_type']); ?>"
                                    class="view-button"
                                >

                                    View Details →

                                </a>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="empty-items">

                    <div class="icon">
                        📦
                    </div>

                    <h3>
                        No Items Found
                    </h3>

                    <p>
                        Try changing your search or category filter.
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