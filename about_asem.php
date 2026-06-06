<?php
session_start();
require_once "config/db.php";


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
<meta charset="UTF-8">
<title>About the Developer</title>
<style>
    /* =====PAGE LAYOUT===== */
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f9;
        margin: 0;
        padding: 0;
        color: #333;
    }

    .container {
        max-width: 800px;
        margin: 50px auto;
        background-color: #fff;
        padding: 30px 40px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        border-radius: 10px;
    }

    h1 {
        text-align: center;
        color: #2c3e50;
        margin-bottom: 20px;
        font-size: 2rem;
    }

    .profile-img {
        display: block;
        margin: 0 auto 20px auto;
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #3498db;
    }

    .section-title {
        color: #3498db;
        margin-top: 25px;
        margin-bottom: 10px;
        font-size: 1.2rem;
        border-bottom: 2px solid #3498db;
        display: inline-block;
        padding-bottom: 3px;
    }

    p {
        line-height: 1.6;
        margin-bottom: 10px;
        font-size: 1rem;
    }

    ul {
        margin: 10px 0 10px 20px;
    }

    li {
        margin-bottom: 5px;
    }

    .btn-back {
        display: inline-block;
        margin-top: 20px;
        padding: 10px 20px;
        background-color: #3498db;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        transition: background-color 0.3s;
    }

    .btn-back:hover {
        background-color: #2980b9;
    }

    .footer {
        text-align: center;
        margin-top: 30px;
        font-size: 0.9rem;
        color: #777;
    }
</style>
</head>
<body>

<div class="container">
    <h1>About the Developer</h1>

    <img src="images/asem.jpg" alt="Asem Al-Zaghal" class="profile-img">

    <p>Hello! I am <strong>Asem Al-Zaghal</strong>, a <strong>Software Engineering graduate</strong> and developer specializing in web and backend development.</p>

    <div class="section">
        <h2 class="section-title">General Information</h2>
        <p>I am passionate about designing software systems and developing applications that help users manage data efficiently and effectively.</p>
    </div>

    <div class="section">
        <h2 class="section-title">Education & Expertise</h2>
        <p>I am a Software Engineering graduate with expertise in:</p>
        <ul>
            <li>Web Development: PHP, HTML, CSS, JavaScript</li>
            <li>Backend Development: Java 21, MySQL databases</li>
            <li>Building systems for ERP, educational apps, and interactive web applications</li>
        </ul>
    </div>

	<div class="section">
		<h2 class="section-title">About This System</h2>
		<p>This Inventory Management System was designed and developed to help businesses efficiently track imports, exports, products, and branches. It provides a user-friendly interface to manage stock, generate reports, and monitor overall inventory operations. Built with PHP, MySQL, and JavaScript on the frontend, and Java for backend logic where needed, the system ensures accurate data management, quick access to information, and smooth daily operations.</p>
	</div>


    <a href="dashboard.php" class="btn-back">⬅ Back to System</a>

    <div class="footer">
        &copy; 2026 Inventory Management System | Developed by Asem Al-Zaghal
    </div>
</div>

</body>
</html>

<!---------------------------------------------------------
--Warehouse Managment System Developed By A'sem Al-Zaghal--
----------مشروع إدارة المخازن برمجة عاصم الزغل---------------
---------------------------------------------------------->
