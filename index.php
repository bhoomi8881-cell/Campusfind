<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>CampusFind | College Lost & Found</title>

    <link rel="stylesheet" href="style.css">

    <style>

        /* =========================================
           HOME PAGE
        ========================================= */

        .home-page {
            min-height: 100vh;
            background: #f5f7ff;
        }

        /* NAVBAR */

        .home-navbar {
            height: 80px;
            background: white;

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 0 8%;

            border-bottom: 1px solid #e5e7eb;
        }

        .home-logo {
            font-size: 30px;
            font-weight: 800;
            color: #4f46e5;
            text-decoration: none;
        }

        .home-logo span {
            color: #172554;
        }

        .home-nav {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .home-nav a {
            text-decoration: none;
            color: #172554;
            font-weight: 600;
        }

        .home-nav a:hover {
            color: #4f46e5;
        }

        .nav-login {
            color: #4f46e5 !important;
        }

        .nav-register {
            background: #4f46e5;
            color: white !important;
            padding: 11px 18px;
            border-radius: 9px;
        }

        .nav-register:hover {
            background: #4338ca;
        }

        /* HERO */

        .home-hero {
            min-height: 560px;
            padding: 80px 8%;

            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 50px;

            background:
                linear-gradient(
                    135deg,
                    #eef2ff,
                    #f8faff
                );
        }

        .hero-text {
            max-width: 650px;
        }

        .hero-badge {
            display: inline-block;

            background: #e0e7ff;
            color: #4f46e5;

            padding: 8px 14px;

            border-radius: 20px;

            font-size: 13px;
            font-weight: 700;

            margin-bottom: 20px;
        }

        .hero-text h1 {
            font-size: 58px;
            line-height: 1.08;

            color: #172554;

            margin-bottom: 20px;
        }

        .hero-text h1 span {
            color: #4f46e5;
        }

        .hero-text p {
            font-size: 19px;
            color: #64748b;

            max-width: 600px;

            margin-bottom: 30px;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .hero-btn {
            display: inline-block;

            padding: 14px 24px;

            border-radius: 10px;

            text-decoration: none;

            font-weight: 700;

            font-size: 15px;
        }

        .hero-primary {
            background: #4f46e5;
            color: white;
        }

        .hero-primary:hover {
            background: #4338ca;
        }

        .hero-secondary {
            background: white;
            color: #4f46e5;

            border: 1px solid #c7d2fe;
        }

        .hero-secondary:hover {
            background: #eef2ff;
        }

        /* HERO VISUAL */

        .hero-visual {
            width: 420px;
            min-width: 350px;

            background: white;

            border-radius: 25px;

            padding: 35px;

            box-shadow:
                0 20px 50px rgba(79, 70, 229, 0.12);

            text-align: center;
        }

        .hero-main-icon {
            width: 110px;
            height: 110px;

            margin: 0 auto 20px;

            border-radius: 30px;

            background: #ede9fe;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 55px;
        }

        .hero-visual h2 {
            color: #172554;
            margin-bottom: 10px;
        }

        .hero-visual p {
            color: #64748b;
            line-height: 1.6;
        }

        /* FEATURES */

        .home-section {
            padding: 80px 8%;
        }

        .home-section-title {
            text-align: center;
            margin-bottom: 45px;
        }

        .home-section-title h2 {
            font-size: 36px;
            color: #172554;
            margin-bottom: 10px;
        }

        .home-section-title p {
            color: #64748b;
            font-size: 17px;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .feature-card {
            background: white;

            padding: 30px;

            border-radius: 18px;

            text-align: center;

            box-shadow:
                0 8px 25px rgba(30, 41, 59, 0.06);

            border: 1px solid #edf0f7;

            transition: 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        .feature-icon {
            width: 65px;
            height: 65px;

            background: #ede9fe;

            border-radius: 17px;

            display: flex;
            align-items: center;
            justify-content: center;

            margin: 0 auto 18px;

            font-size: 30px;
        }

        .feature-card h3 {
            color: #172554;
            margin-bottom: 10px;
        }

        .feature-card p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
        }

        /* HOW IT WORKS */

        .steps-section {
            background: white;
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .step-card {
            text-align: center;
        }

        .step-number {
            width: 55px;
            height: 55px;

            background: #4f46e5;
            color: white;

            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;

            margin: 0 auto 15px;

            font-size: 20px;
            font-weight: 700;
        }

        .step-card h3 {
            color: #172554;
            margin-bottom: 8px;
        }

        .step-card p {
            color: #64748b;
            font-size: 14px;
        }

        /* CTA */

        .home-cta {
            margin: 0 8% 80px;

            padding: 55px;

            border-radius: 22px;

            background:
                linear-gradient(
                    135deg,
                    #4f46e5,
                    #6366f1
                );

            text-align: center;

            color: white;
        }

        .home-cta h2 {
            font-size: 34px;
            margin-bottom: 10px;
        }

        .home-cta p {
            opacity: 0.9;
            margin-bottom: 25px;
        }

        .cta-button {
            display: inline-block;

            background: white;
            color: #4f46e5;

            padding: 13px 24px;

            border-radius: 9px;

            text-decoration: none;

            font-weight: 700;
        }

        /* FOOTER */

        .home-footer {
            background: #172554;
            color: white;

            padding: 30px 8%;

            text-align: center;
        }

        .home-footer p {
            color: #cbd5e1;
            font-size: 14px;
        }

        /* RESPONSIVE */

        @media (max-width: 1000px) {

            .home-hero {
                flex-direction: column;
                text-align: center;
            }

            .hero-text {
                max-width: 750px;
            }

            .hero-buttons {
                justify-content: center;
            }

            .feature-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .steps-grid {
                grid-template-columns: repeat(2, 1fr);
            }

        }

        @media (max-width: 700px) {

            .home-navbar {
                height: auto;
                padding: 18px 20px;

                flex-direction: column;
                gap: 15px;
            }

            .home-nav {
                gap: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .home-hero {
                padding: 55px 25px;
            }

            .hero-text h1 {
                font-size: 40px;
            }

            .hero-visual {
                width: 100%;
                min-width: 0;
            }

            .home-section {
                padding: 55px 25px;
            }

            .feature-grid,
            .steps-grid {
                grid-template-columns: 1fr;
            }

            .home-cta {
                margin: 0 25px 55px;
                padding: 35px 25px;
            }

        }

    </style>

</head>


<body class="home-page">


<!-- ================= NAVBAR ================= -->

<header class="home-navbar">

    <a href="index.php" class="home-logo">
        Campus<span>Find</span>
    </a>


    <nav class="home-nav">

        <a href="index.php">
            Home
        </a>

        <a href="#features">
            Features
        </a>

        <a href="#how-it-works">
            How It Works
        </a>

        <a href="login.php" class="nav-login">
            Login
        </a>

        <a href="register.php" class="nav-register">
            Get Started
        </a>

    </nav>

</header>


<!-- ================= HERO ================= -->

<section class="home-hero">


    <div class="hero-text">


        <div class="hero-badge">
            🎓 Built for College Students
        </div>


        <h1>

            Find What You
            <span>Lost.</span>

            <br>

            Return What You
            <span>Found.</span>

        </h1>


        <p>

            CampusFind is your college's digital lost & found
            community. Report lost items, share found items,
            and help students reconnect with their belongings.

        </p>


        <div class="hero-buttons">

            <a
                href="report_lost.php"
                class="hero-btn hero-primary"
            >
                🔍 Report Lost Item
            </a>


            <a
                href="report_found.php"
                class="hero-btn hero-secondary"
            >
                📦 Report Found Item
            </a>

        </div>


    </div>


    <div class="hero-visual">

        <div class="hero-main-icon">
            🔎
        </div>

        <h2>
            CampusFind
        </h2>

        <p>
            A simple and secure way for students
            to find lost belongings and help others
            recover what they found.
        </p>

    </div>


</section>


<!-- ================= FEATURES ================= -->

<section class="home-section" id="features">


    <div class="home-section-title">

        <h2>
            Everything You Need
        </h2>

        <p>
            One place to manage your campus lost & found activity.
        </p>

    </div>


    <div class="feature-grid">


        <div class="feature-card">

            <div class="feature-icon">
                🔍
            </div>

            <h3>
                Report Lost Items
            </h3>

            <p>
                Quickly report something you lost with
                item details, location and date.
            </p>

        </div>


        <div class="feature-card">

            <div class="feature-icon">
                📦
            </div>

            <h3>
                Report Found Items
            </h3>

            <p>
                Help your classmates by reporting items
                you find around campus.
            </p>

        </div>


        <div class="feature-card">

            <div class="feature-icon">
                👀
            </div>

            <h3>
                Browse & Search
            </h3>

            <p>
                Search through lost and found reports
                using categories and keywords.
            </p>

        </div>


        <div class="feature-card">

            <div class="feature-icon">
                🤝
            </div>

            <h3>
                Claim Items
            </h3>

            <p>
                Submit a claim with ownership details
                when you find your belonging.
            </p>

        </div>


        <div class="feature-card">

            <div class="feature-icon">
                🔐
            </div>

            <h3>
                Student Only
            </h3>

            <p>
                A college-focused platform designed
                specifically for students.
            </p>

        </div>


        <div class="feature-card">

            <div class="feature-icon">
                ❤️
            </div>

            <h3>
                Help Each Other
            </h3>

            <p>
                Build a helpful campus community by
                returning belongings to their owners.
            </p>

        </div>


    </div>


</section>


<!-- ================= HOW IT WORKS ================= -->

<section
    class="home-section steps-section"
    id="how-it-works"
>


    <div class="home-section-title">

        <h2>
            How CampusFind Works
        </h2>

        <p>
            Finding or returning an item takes only a few steps.
        </p>

    </div>


    <div class="steps-grid">


        <div class="step-card">

            <div class="step-number">
                1
            </div>

            <h3>
                Create Account
            </h3>

            <p>
                Register using your student information.
            </p>

        </div>


        <div class="step-card">

            <div class="step-number">
                2
            </div>

            <h3>
                Report Item
            </h3>

            <p>
                Report something you lost or found.
            </p>

        </div>


        <div class="step-card">

            <div class="step-number">
                3
            </div>

            <h3>
                Search
            </h3>

            <p>
                Browse reports from your campus community.
            </p>

        </div>


        <div class="step-card">

            <div class="step-number">
                4
            </div>

            <h3>
                Reconnect
            </h3>

            <p>
                Claim and return the item to its owner.
            </p>

        </div>


    </div>


</section>


<!-- ================= CTA ================= -->

<section class="home-cta">


    <h2>
        Ready to find what you lost?
    </h2>


    <p>
        Join your campus lost & found community today.
    </p>


    <a
        href="register.php"
        class="cta-button"
    >
        🎓 Create Student Account
    </a>


</section>


<!-- ================= FOOTER ================= -->

<footer class="home-footer">

    <p>
        © 2026 CampusFind. All rights reserved.
    </p>

    <p>
        College Lost & Found Management System
    </p>

</footer>


</body>

</html>