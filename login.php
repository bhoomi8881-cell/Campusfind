<?php

session_start();

include "config.php";

$error = "";
$success = "";

/* =========================================
   LOGIN
========================================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($email) || empty($password)) {

        $error = "Please enter your email and password.";

    } else {

        $sql = "
            SELECT
                id,
                name,
                email,
                password
            FROM students
            WHERE email = ?
        ";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {

            $error = "Database error: " . $conn->error;

        } else {

            $stmt->bind_param("s", $email);

            $stmt->execute();

            $result = $stmt->get_result();

            if ($result->num_rows === 1) {

                $student = $result->fetch_assoc();

                if (password_verify($password, $student["password"])) {

                    /* Store login session */

                    $_SESSION["student_id"] =
                        $student["id"];

                    $_SESSION["student_name"] =
                        $student["name"];

                    $_SESSION["student_email"] =
                        $student["email"];

                    header(
                        "Location: dashboard.php"
                    );

                    exit();

                } else {

                    $error = "Incorrect password.";

                }

            } else {

                $error =
                    "No account found with this email.";

            }

            $stmt->close();
        }
    }
}


/* Registration success message */

if (isset($_GET["registered"])) {

    $success =
        "Account created successfully! Please login.";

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

    <title>Login | CampusFind</title>


    <style>

        /* =========================================
           RESET
        ========================================= */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        body {

            font-family:
                Arial,
                Helvetica,
                sans-serif;

            background:
                linear-gradient(
                    135deg,
                    #eef2ff,
                    #f8faff
                );

            color: #172554;

            min-height: 100vh;
        }


        /* =========================================
           PAGE
        ========================================= */

        .login-page {

            min-height: 100vh;

            display: flex;

            flex-direction: column;
        }


        /* =========================================
           NAVBAR
        ========================================= */

        .login-navbar {

            height: 80px;

            background: white;

            border-bottom:
                1px solid #e5e7eb;

            padding:
                0 7%;

            display: flex;

            align-items: center;

            justify-content: space-between;
        }


        .logo {

            font-size: 29px;

            font-weight: 800;

            color: #4f46e5;

            text-decoration: none;
        }


        .logo span {

            color: #172554;
        }


        .nav-links {

            display: flex;

            gap: 28px;

            align-items: center;
        }


        .nav-links a {

            text-decoration: none;

            color: #172554;

            font-size: 15px;

            font-weight: 600;

        }


        .nav-links a:hover {

            color: #4f46e5;

        }


        .nav-login {

            color: #4f46e5 !important;

        }


        /* =========================================
           LOGIN AREA
        ========================================= */

        .login-wrapper {

            flex: 1;

            display: flex;

            justify-content: center;

            align-items: center;

            padding: 55px 20px;
        }


        /* =========================================
           LOGIN CARD
        ========================================= */

        .login-card {

            width: 100%;

            max-width: 510px;

            background: white;

            border-radius: 24px;

            padding: 42px;

            box-shadow:
                0 20px 60px
                rgba(30, 41, 59, 0.10);

            border:
                1px solid #e8eaf3;
        }


        /* =========================================
           ICON
        ========================================= */

        .login-icon {

            width: 68px;

            height: 68px;

            border-radius: 18px;

            background: #ede9fe;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 32px;

            margin-bottom: 22px;
        }


        /* =========================================
           TITLE
        ========================================= */

        .login-card h1 {

            font-size: 36px;

            color: #172554;

            margin-bottom: 8px;

        }


        .subtitle {

            color: #64748b;

            font-size: 16px;

            margin-bottom: 28px;
        }


        /* =========================================
           ALERTS
        ========================================= */

        .error-message {

            background: #fee2e2;

            color: #b91c1c;

            border:
                1px solid #fecaca;

            padding: 13px 15px;

            border-radius: 10px;

            margin-bottom: 20px;

            font-size: 14px;

            font-weight: 600;
        }


        .success-message {

            background: #dcfce7;

            color: #166534;

            border:
                1px solid #bbf7d0;

            padding: 13px 15px;

            border-radius: 10px;

            margin-bottom: 20px;

            font-size: 14px;

            font-weight: 600;
        }


        /* =========================================
           FORM
        ========================================= */

        .form-group {

            margin-bottom: 21px;
        }


        .form-group label {

            display: block;

            margin-bottom: 8px;

            color: #172554;

            font-size: 14px;

            font-weight: 700;
        }


        .form-group input {

            width: 100%;

            height: 52px;

            padding:
                0 15px;

            border:
                1px solid #d1d5db;

            border-radius: 11px;

            outline: none;

            font-size: 15px;

            color: #172554;

            background: white;

            transition: 0.25s;
        }


        .form-group input::placeholder {

            color: #94a3b8;
        }


        .form-group input:focus {

            border-color: #4f46e5;

            box-shadow:
                0 0 0 4px
                rgba(79, 70, 229, 0.10);
        }


        /* =========================================
           LOGIN BUTTON
        ========================================= */

        .login-button {

            width: 100%;

            height: 52px;

            border: none;

            border-radius: 11px;

            background:
                linear-gradient(
                    135deg,
                    #4f46e5,
                    #6366f1
                );

            color: white;

            font-size: 16px;

            font-weight: 700;

            cursor: pointer;

            transition: 0.25s;

            margin-top: 5px;
        }


        .login-button:hover {

            transform:
                translateY(-1px);

            box-shadow:
                0 8px 20px
                rgba(79, 70, 229, 0.25);
        }


        /* =========================================
           REGISTER LINK
        ========================================= */

        .register-text {

            text-align: center;

            margin-top: 24px;

            color: #64748b;

            font-size: 14px;
        }


        .register-text a {

            color: #4f46e5;

            text-decoration: none;

            font-weight: 700;
        }


        .register-text a:hover {

            text-decoration: underline;
        }


        /* =========================================
           FOOTER
        ========================================= */

        .login-footer {

            text-align: center;

            padding:
                20px;

            color: #64748b;

            font-size: 13px;
        }


        /* =========================================
           MOBILE
        ========================================= */

        @media (max-width: 700px) {

            .login-navbar {

                height: auto;

                padding:
                    18px 20px;

                flex-direction: column;

                gap: 14px;
            }


            .nav-links {

                gap: 18px;

            }


            .login-wrapper {

                padding:
                    35px 18px;
            }


            .login-card {

                padding: 30px 24px;

                border-radius: 20px;
            }


            .login-card h1 {

                font-size: 30px;
            }

        }

    </style>

</head>


<body>


<div class="login-page">


    <!-- =========================================
         NAVBAR
    ========================================= -->

    <header class="login-navbar">


        <a
            href="index.php"
            class="logo"
        >

            Campus<span>Find</span>

        </a>


        <nav class="nav-links">


            <a href="index.php">

                Home

            </a>


            <a
                href="login.php"
                class="nav-login"
            >

                Login

            </a>


            <a href="register.php">

                Register

            </a>


        </nav>


    </header>



    <!-- =========================================
         LOGIN
    ========================================= -->

    <main class="login-wrapper">


        <div class="login-card">


            <div class="login-icon">

                🔐

            </div>


            <h1>

                Welcome Back 👋

            </h1>


            <p class="subtitle">

                Login to your CampusFind account

            </p>



            <!-- ERROR -->

            <?php if (!empty($error)): ?>

                <div class="error-message">

                    ❌

                    <?php

                    echo htmlspecialchars(
                        $error
                    );

                    ?>

                </div>

            <?php endif; ?>



            <!-- SUCCESS -->

            <?php if (!empty($success)): ?>

                <div class="success-message">

                    ✅

                    <?php

                    echo htmlspecialchars(
                        $success
                    );

                    ?>

                </div>

            <?php endif; ?>



            <!-- FORM -->

            <form
                method="POST"
                action="login.php"
            >


                <!-- EMAIL -->

                <div class="form-group">

                    <label>
                        Email Address
                    </label>


                    <input
                        type="email"
                        name="email"
                        placeholder="Enter your email"
                        autocomplete="email"
                        required
                    >

                </div>



                <!-- PASSWORD -->

                <div class="form-group">

                    <label>
                        Password
                    </label>


                    <input
                        type="password"
                        name="password"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required
                    >

                </div>



                <!-- LOGIN -->

                <button
                    type="submit"
                    class="login-button"
                >

                    Login

                </button>


            </form>



            <!-- REGISTER -->

            <div class="register-text">

                Don't have an account?

                <a href="register.php">

                    Create Account

                </a>

            </div>


        </div>


    </main>



    <!-- =========================================
         FOOTER
    ========================================= -->

    <footer class="login-footer">

        © 2026 CampusFind. All rights reserved.

    </footer>


</div>


</body>

</html>

<?php

$conn->close();

?>