<?php
session_start();

require_once "config.php";

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST["full_name"]);
    $student_id = trim($_POST["student_id"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $department = trim($_POST["department"]);
    $year = trim($_POST["year"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    if (
        empty($full_name) ||
        empty($student_id) ||
        empty($email) ||
        empty($phone) ||
        empty($department) ||
        empty($year) ||
        empty($password) ||
        empty($confirm_password)
    ) {

        $error = "Please fill in all fields.";

    } elseif ($password !== $confirm_password) {

        $error = "Passwords do not match.";

    } else {

        // Check whether email already exists
        $check = $conn->prepare(
            "SELECT id FROM students WHERE email = ?"
        );

        $check->bind_param("s", $email);
        $check->execute();

        $result = $check->get_result();

        if ($result->num_rows > 0) {

            $error = "An account with this email already exists.";

        } else {

            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $conn->prepare(
                "INSERT INTO students
                (full_name, student_id, email, phone, department, year, password)
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "sssssss",
                $full_name,
                $student_id,
                $email,
                $phone,
                $department,
                $year,
                $hashed_password
            );

            if ($stmt->execute()) {

                header("Location: login.php?registered=1");
                exit();

            } else {

                $error = "Registration failed. Please try again.";

            }

            $stmt->close();
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Student Registration | CampusFind</title>

    <link rel="stylesheet" href="style.css">

</head>


<body class="register-page">


<!-- ================= NAVBAR ================= -->

<header class="register-navbar">

    <a href="index.php" class="register-logo">
        Campus<span>Find</span>
    </a>

    <nav>

        <a href="index.php">
            Home
        </a>

        <a href="login.php">
            Login
        </a>

    </nav>

</header>


<!-- ================= REGISTER AREA ================= -->

<main class="register-container">

    <div class="register-card">


        <div class="register-icon">
            🎓
        </div>


        <h1>
            Create Student Account
        </h1>


        <p class="register-subtitle">
            Join your college lost & found community
        </p>


        <?php if (!empty($error)): ?>

            <div class="error-message">
                <?php echo htmlspecialchars($error); ?>
            </div>

        <?php endif; ?>


        <form method="POST" action="register.php">


            <!-- ROW 1 -->

            <div class="register-row">

                <div class="register-form-group">

                    <label>
                        Full Name
                    </label>

                    <input
                        type="text"
                        name="full_name"
                        placeholder="Enter your full name"
                        required
                    >

                </div>


                <div class="register-form-group">

                    <label>
                        Student ID
                    </label>

                    <input
                        type="text"
                        name="student_id"
                        placeholder="Enter your student ID"
                        required
                    >

                </div>

            </div>


            <!-- ROW 2 -->

            <div class="register-row">

                <div class="register-form-group">

                    <label>
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        placeholder="Enter your email"
                        required
                    >

                </div>


                <div class="register-form-group">

                    <label>
                        Phone Number
                    </label>

                    <input
                        type="text"
                        name="phone"
                        placeholder="Enter your phone number"
                        required
                    >

                </div>

            </div>


            <!-- ROW 3 -->

            <div class="register-row">

                <div class="register-form-group">

                    <label>
                        Department
                    </label>

                    <select name="department" required>

                        <option value="">
                            Select Department
                        </option>

                        <option value="CSE">
                            Computer Science & Engineering
                        </option>

                        <option value="ISE">
                            Information Science & Engineering
                        </option>

                        <option value="ECE">
                            Electronics & Communication
                        </option>

                        <option value="EEE">
                            Electrical & Electronics
                        </option>

                        <option value="ME">
                            Mechanical Engineering
                        </option>

                        <option value="CE">
                            Civil Engineering
                        </option>

                    </select>

                </div>


                <div class="register-form-group">

                    <label>
                        Year
                    </label>

                    <select name="year" required>

                        <option value="">
                            Select Year
                        </option>

                        <option value="1st Year">
                            1st Year
                        </option>

                        <option value="2nd Year">
                            2nd Year
                        </option>

                        <option value="3rd Year">
                            3rd Year
                        </option>

                        <option value="4th Year">
                            4th Year
                        </option>

                    </select>

                </div>

            </div>


            <!-- ROW 4 -->

            <div class="register-row">

                <div class="register-form-group">

                    <label>
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        placeholder="Create a password"
                        required
                    >

                </div>


                <div class="register-form-group">

                    <label>
                        Confirm Password
                    </label>

                    <input
                        type="password"
                        name="confirm_password"
                        placeholder="Confirm your password"
                        required
                    >

                </div>

            </div>


            <!-- BUTTON -->

            <button
                type="submit"
                class="register-button"
            >
                Create Student Account
            </button>


        </form>


        <p class="already-account">

            Already have an account?

            <a href="login.php">
                Login
            </a>

        </p>


    </div>

</main>


<!-- ================= FOOTER ================= -->

<footer class="register-footer">

    © 2026 CampusFind. All rights reserved.

</footer>


</body>

</html>