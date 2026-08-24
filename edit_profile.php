<?php

session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

include "config.php";

$student_id = $_SESSION['student_id'];

$message = "";
$error = "";


/* =========================
   GET CURRENT STUDENT
========================= */

$sql = "SELECT id, name, student_id, email, phone, department, year
        FROM students
        WHERE id = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param("i", $student_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    $stmt->close();
    die("Student details not found.");
}

$student = $result->fetch_assoc();

$stmt->close();


/* =========================
   UPDATE PROFILE
========================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $student_id_value = trim($_POST["student_id"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $department = trim($_POST["department"] ?? "");
    $year = trim($_POST["year"] ?? "");

    if (
        empty($name) ||
        empty($student_id_value) ||
        empty($email) ||
        empty($phone) ||
        empty($department) ||
        empty($year)
    ) {

        $error = "Please fill in all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {

        /* Check duplicate email */

        $check = $conn->prepare(
            "SELECT id FROM students
             WHERE email = ? AND id != ?"
        );

        if (!$check) {
            $error = "Database error: " . $conn->error;
        } else {

            $check->bind_param(
                "si",
                $email,
                $student_id
            );

            $check->execute();

            $check_result = $check->get_result();

            if ($check_result->num_rows > 0) {

                $error = "This email is already used by another account.";

            } else {

                /* Update student */

                $update = $conn->prepare(
                    "UPDATE students
                     SET name = ?,
                         student_id = ?,
                         email = ?,
                         phone = ?,
                         department = ?,
                         year = ?
                     WHERE id = ?"
                );

                if (!$update) {

                    $error = "Database error: " . $conn->error;

                } else {

                    $update->bind_param(
                        "ssssssi",
                        $name,
                        $student_id_value,
                        $email,
                        $phone,
                        $department,
                        $year,
                        $student_id
                    );

                    if ($update->execute()) {

                        /* Update session */

                        $_SESSION["student_name"] = $name;
                        $_SESSION["student_email"] = $email;

                        /* Update current display */

                        $student["name"] = $name;
                        $student["student_id"] = $student_id_value;
                        $student["email"] = $email;
                        $student["phone"] = $phone;
                        $student["department"] = $department;
                        $student["year"] = $year;

                        $message = "Profile updated successfully!";

                    } else {

                        $error = "Unable to update profile.";

                    }

                    $update->close();
                }
            }

            $check->close();
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Profile | CampusFind</title>

    <link rel="stylesheet" href="style.css">

    <style>

        .edit-page {
            padding: 40px 50px;
        }

        .edit-title {
            margin-bottom: 30px;
        }

        .edit-title h1 {
            font-size: 32px;
            color: #172554;
            margin-bottom: 6px;
        }

        .edit-title p {
            color: #64748b;
        }

        .edit-card {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(30, 41, 59, 0.08);
        }

        .edit-header {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 30px;
            padding-bottom: 25px;
            border-bottom: 1px solid #e5e7eb;
        }

        .edit-icon {
            width: 65px;
            height: 65px;
            background: #ede9fe;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
        }

        .edit-header h2 {
            color: #172554;
            margin-bottom: 5px;
        }

        .edit-header p {
            color: #64748b;
            font-size: 14px;
        }

        .edit-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
        }

        .edit-group {
            margin-bottom: 20px;
        }

        .edit-group label {
            display: block;
            color: #172554;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .edit-group input,
        .edit-group select {
            width: 100%;
            height: 50px;
            padding: 0 14px;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            font-size: 15px;
            color: #172554;
            outline: none;
            background: white;
        }

        .edit-group input:focus,
        .edit-group select:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .success-message {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
            padding: 13px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .error-message {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            padding: 13px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .edit-buttons {
            display: flex;
            gap: 12px;
            margin-top: 10px;
            padding-top: 25px;
            border-top: 1px solid #e5e7eb;
        }

        .save-button {
            border: none;
            background: #4f46e5;
            color: white;
            padding: 13px 22px;
            border-radius: 9px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
        }

        .save-button:hover {
            background: #4338ca;
        }

        .cancel-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 13px 22px;
            border-radius: 9px;
            background: #f1f5f9;
            color: #475569;
            text-decoration: none;
            font-size: 15px;
            font-weight: 600;
        }

        .cancel-button:hover {
            background: #e2e8f0;
        }

        @media (max-width: 700px) {

            .edit-page {
                padding: 25px 20px;
            }

            .edit-card {
                padding: 25px;
            }

            .edit-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .edit-buttons {
                flex-direction: column;
            }

            .save-button,
            .cancel-button {
                width: 100%;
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
                <?php echo htmlspecialchars($student['name']); ?>
            </h3>

            <p>
                <?php echo htmlspecialchars($student['email']); ?>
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

            <a href="my_claims.php">
                🤝
                <span>My Claims</span>
            </a>

            <a href="profile.php"
               class="active">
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
                    Edit Profile
                </h1>

                <p>
                    Update your CampusFind account information.
                </p>

            </div>

            <div class="notification">
                🔔
            </div>

        </header>


        <section class="edit-page">

            <div class="edit-title">

                <h1>
                    ✏️ Edit Student Profile
                </h1>

                <p>
                    Keep your information up to date.
                </p>

            </div>


            <div class="edit-card">

                <div class="edit-header">

                    <div class="edit-icon">
                        👤
                    </div>

                    <div>

                        <h2>
                            Account Information
                        </h2>

                        <p>
                            Update the details associated with your account.
                        </p>

                    </div>

                </div>


                <?php if (!empty($message)): ?>

                    <div class="success-message">
                        ✅ <?php echo htmlspecialchars($message); ?>
                    </div>

                <?php endif; ?>


                <?php if (!empty($error)): ?>

                    <div class="error-message">
                        ❌ <?php echo htmlspecialchars($error); ?>
                    </div>

                <?php endif; ?>


                <form method="POST"
                      action="edit_profile.php">


                    <div class="edit-row">

                        <div class="edit-group">

                            <label>
                                Full Name
                            </label>

                            <input
                                type="text"
                                name="name"
                                value="<?php echo htmlspecialchars($student['name']); ?>"
                                required
                            >

                        </div>


                        <div class="edit-group">

                            <label>
                                Student ID
                            </label>

                            <input
                                type="text"
                                name="student_id"
                                value="<?php echo htmlspecialchars($student['student_id']); ?>"
                                required
                            >

                        </div>

                    </div>


                    <div class="edit-row">

                        <div class="edit-group">

                            <label>
                                Email Address
                            </label>

                            <input
                                type="email"
                                name="email"
                                value="<?php echo htmlspecialchars($student['email']); ?>"
                                required
                            >

                        </div>


                        <div class="edit-group">

                            <label>
                                Phone Number
                            </label>

                            <input
                                type="text"
                                name="phone"
                                value="<?php echo htmlspecialchars($student['phone']); ?>"
                                required
                            >

                        </div>

                    </div>


                    <div class="edit-row">

                        <div class="edit-group">

                            <label>
                                Department
                            </label>

                            <select name="department" required>

                                <option value="CSE"
                                    <?php echo ($student['department'] == 'CSE') ? 'selected' : ''; ?>>
                                    Computer Science & Engineering
                                </option>

                                <option value="ISE"
                                    <?php echo ($student['department'] == 'ISE') ? 'selected' : ''; ?>>
                                    Information Science & Engineering
                                </option>

                                <option value="ECE"
                                    <?php echo ($student['department'] == 'ECE') ? 'selected' : ''; ?>>
                                    Electronics & Communication
                                </option>

                                <option value="EEE"
                                    <?php echo ($student['department'] == 'EEE') ? 'selected' : ''; ?>>
                                    Electrical & Electronics
                                </option>

                                <option value="ME"
                                    <?php echo ($student['department'] == 'ME') ? 'selected' : ''; ?>>
                                    Mechanical Engineering
                                </option>

                                <option value="CE"
                                    <?php echo ($student['department'] == 'CE') ? 'selected' : ''; ?>>
                                    Civil Engineering
                                </option>

                            </select>

                        </div>


                        <div class="edit-group">

                            <label>
                                Year
                            </label>

                            <select name="year" required>

                                <option value="1st Year"
                                    <?php echo ($student['year'] == '1st Year') ? 'selected' : ''; ?>>
                                    1st Year
                                </option>

                                <option value="2nd Year"
                                    <?php echo ($student['year'] == '2nd Year') ? 'selected' : ''; ?>>
                                    2nd Year
                                </option>

                                <option value="3rd Year"
                                    <?php echo ($student['year'] == '3rd Year') ? 'selected' : ''; ?>>
                                    3rd Year
                                </option>

                                <option value="4th Year"
                                    <?php echo ($student['year'] == '4th Year') ? 'selected' : ''; ?>>
                                    4th Year
                                </option>

                            </select>

                        </div>

                    </div>


                    <div class="edit-buttons">

                        <button
                            type="submit"
                            class="save-button"
                        >
                            💾 Save Changes
                        </button>

                        <a
                            href="profile.php"
                            class="cancel-button"
                        >
                            Cancel
                        </a>

                    </div>


                </form>

            </div>

        </section>

    </main>

</div>

</body>

</html>

<?php

$conn->close();

?>