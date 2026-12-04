<?php
require_once "includes/bootstrap.php";

if ($auth->isLoggedIn()) {
    header("Location: dashboard.php");
    exit;
}

$error = "";
$email = trim($_POST["email"] ?? "");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        $error = "Please enter your email address and password.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        if ($auth->login($email, $password)) {
            header("Location: dashboard.php");
            exit;
        }
        $error = "The email or password you entered is incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in | CoffeeVibe</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<main class="page-shell">
    <section class="visual-panel">
        <div class="brand"><span class="brand-mark" aria-hidden="true"></span> CoffeeVibe</div>
        <div class="visual-copy">
            <span class="eyebrow">WELCOME TO YOUR SPACE</span>
            <h2>Good to see<br>you <em>again.</em></h2>
            <p>Your next great moment is just one sign-in away.</p>
        </div>
        <div class="visual-orbit orbit-one"></div>
        <div class="visual-orbit orbit-two"></div>
        <div class="visual-foot">A little space for big possibilities.</div>
    </section>

    <section class="form-panel">
        <div class="mobile-brand"><span class="brand-mark" aria-hidden="true"></span> CoffeeVibe</div>
        <div class="form-wrap login-wrap">
            <div class="form-heading">
                <span class="eyebrow purple">WELCOME BACK</span>
                <h1>Sign in to CoffeeVibe</h1>
                <p>Enter your account details below.</p>
            </div>

            <?php if ($error): ?><div class="alert error" role="alert"><?= e($error) ?></div><?php endif; ?>

            <form method="POST" action="login.php" class="auth-form">
                <label for="email">Email address</label>
                <input id="email" name="email" type="email" placeholder="you@example.com"
                       maxlength="150" autocomplete="email" value="<?= e($email) ?>" required>

                <div class="label-row">
                    <label for="password">Password</label>
                </div>
                <div class="password-field">
                    <input id="password" name="password" type="password"
                           placeholder="Enter your password" autocomplete="current-password" required>
                    <button class="toggle-password" type="button" data-target="password"
                            aria-label="Show password">Show</button>
                </div>

                <button class="primary-button" type="submit">Sign in <span>→</span></button>
            </form>
            <p class="switch-auth">Don't have an account? <a href="register.php">Create one</a></p>
            <p class="fine-print">Your account details are protected with secure password hashing.</p>
        </div>
    </section>
</main>
<script src="assets/js/script.js"></script>
</body>
</html>
