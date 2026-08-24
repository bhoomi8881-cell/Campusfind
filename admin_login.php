<?php

session_start();

include "config.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($email) || empty($password)) {

        $error = "Please enter email and password.";

    } else {

        $stmt = $conn->prepare(
            "SELECT id, name, email, password
             FROM admins
             WHERE email = ?"
        );

        if (!$stmt) {
            die("Database error: " . $conn->error);
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $admin = $result->fetch_assoc();

            if (password_verify($password, $admin["password"])) {

                $_SESSION["admin_id"] = $admin["id"];
                $_SESSION["admin_name"] = $admin["name"];
                $_SESSION["admin_email"] = $admin["email"];

                header("Location: admin_dashboard.php");
                exit();

            } else {

                $error = "Invalid email or password.";

            }

        } else {

            $error = "Invalid email or password.";

        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Login | CampusFind</title>

    <link rel="stylesheet" href="style.css">

    <style>

        .admin-page {
            min-height: 100vh;
            background: #f5f7ff;
            display: flex;
            flex-direction: column;
        }

        .admin-login-header {
            height: 80px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .admin-logo {
            color: #4f46e5;
            font-size: 30px;
            font-weight: 800;
            text-decoration: none;
        }

        .admin-logo span {
            color: #172554;
        }

        .admin-login-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        .admin-login-card {
            width: 100%;
            max-width: 450px;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(30, 41, 59, 0.10);
        }

        .admin-icon {
            width: 65px;
            height: 65px;
            background: #ede9fe;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin-bottom: 20px;
        }

        .admin-login-card h1 {
            color: #172554;
            font-size: 32px;
            margin-bottom: 8px;
        }

        .admin-login-card p {
            color: #64748b;
            margin-bottom: 28px;
        }

        .admin-group {
            margin-bottom: 20px;
        }

        .admin-group label {
            display: block;
            color: #172554;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .admin-group input {
            width: 100%;
            height: 50px;
            padding: 0 14px;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            font-size: 15px;
            outline: none;
            box-sizing: border-box;
        }

        .admin-group input:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79,70,229,0.10);
        }

        .admin-login-button {
            width: 100%;
            height: 50px;
            border: none;
            border-radius: 10px;
            background: #4f46e5;
            color: white;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
        }

        .admin-login-button:hover {
            background: #4338ca;
        }

        .admin-error {
            background: #fee2e2;
            color: #b91c1c;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

    </style>

</head>

<body class="admin-page">

<header class="admin-login-header">

    <a href="index.php" class="admin-logo">
        Campus<span>Find</span>
    </a>

</header>


<main class="admin-login-container">

    <div class="admin-login-card">

        <div class="admin-icon">
            👨‍💼
        </div>

        <h1>
            Admin Login
        </h1>

        <p>
            Sign in to manage CampusFind.
        </p>


        <?php if (!empty($error)): ?>

            <div class="admin-error">
                <?php echo htmlspecialchars($error); ?>
            </div>

        <?php endif; ?>


        <form method="POST">

            <div class="admin-group">

                <label>
                    Email Address
                </label>

                <input
                    type="email"
                    name="email"
                    placeholder="admin@campusfind.com"
                    required
                >

            </div>


            <div class="admin-group">

                <label>
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    placeholder="Enter admin password"
                    required
                >

            </div>


            <button
                type="submit"
                class="admin-login-button"
            >
                Login as Admin
            </button>

        </form>

    </div>

</main>

</body>

</html>