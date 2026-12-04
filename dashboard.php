<?php
require_once "includes/bootstrap.php";
if (!$auth->isLoggedIn()) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your dashboard | CoffeeVibe</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="dashboard-body">
<header class="topbar">
    <a class="brand dark-brand" href="dashboard.php"><span class="brand-mark" aria-hidden="true"></span> CoffeeVibe</a>
    <a class="logout-link" href="logout.php">Sign out <span>↗</span></a>
</header>
<main class="dashboard-content">
    <div class="dashboard-badge">YOUR PERSONAL SPACE</div>
    <h1>Welcome, <?= e($_SESSION["user_name"]) ?>!</h1>
    <p class="dashboard-lead">You're signed in. It's great to have you here.</p>
    <section class="welcome-card">
        <div>
            <span class="eyebrow purple">ACCOUNT OVERVIEW</span>
            <h2>Your account</h2>
            <p><strong>Name:</strong> <?= e($_SESSION["user_name"]) ?></p>
            <p><strong>Email:</strong> <?= e($_SESSION["user_email"]) ?></p>
            <p class="account-note">You have successfully logged in to the system.</p>
        </div>
    </section>
</main>
</body>
</html>
