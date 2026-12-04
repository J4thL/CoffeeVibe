<?php
require_once "includes/bootstrap.php";

if ($auth->isLoggedIn()) {
    header("Location: dashboard.php");
    exit;
}

$error = "";
$success = "";
$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm_password"] ?? "";

    if ($name === "" || $email === "" || $password === "" || $confirm === "") {
        $error = "Please complete all fields.";
    } elseif (mb_strlen($name) > 100) {
        $error = "Name must be 100 characters or fewer.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
        $error = "Please enter a valid email address (maximum 150 characters).";
    } elseif (strlen($password) < 8) {
        $error = "Your password must contain at least 8 characters.";
    } elseif ($password !== $confirm) {
        $error = "Your passwords do not match.";
    } else {
        try {
            $result = $auth->register($name, $email, $password);
            if ($result === true) {
                $success = "Your account has been created. You can now sign in.";
                $name = "";
                $email = "";
            } else {
                $error = $result;
            }
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $error = "Registration could not be completed. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create account | CoffeeVibe</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<main class="page-shell">
    <section class="visual-panel">
        <div class="brand"><span class="brand-mark" aria-hidden="true"></span> CoffeeVibe</div>
        <div class="visual-copy">
            <span class="eyebrow">YOUR SPACE. YOUR MOMENT.</span>
            <h2>A fresh start<br>begins <em>here.</em></h2>
            <p>Create your account and enjoy your coffee.</p>
        </div>
        <div class="visual-orbit orbit-one"></div>
        <div class="visual-orbit orbit-two"></div>
        <div class="visual-foot">A little space for a nice cup of coffee.</div>
    </section>

    <section class="form-panel">
        <div class="mobile-brand"><span class="brand-mark" aria-hidden="true"></span> CoffeeVibe</div>
        <div class="form-wrap">
            <div class="form-heading">
                <span class="eyebrow purple">GET STARTED</span>
                <h1>Create your account</h1>
                <p>Fill in your details to join CoffeeVibe.</p>
            </div>

            <?php if ($error): ?><div class="alert error" role="alert"><?= e($error) ?></div><?php endif; ?>
            <?php if ($success): ?><div class="alert success" role="status"><?= e($success) ?></div><?php endif; ?>

            <form method="POST" action="register.php" class="auth-form">
                <label for="name">Full name</label>
                <input id="name" name="name" type="text" placeholder="Your full name"
                       maxlength="100" autocomplete="name" value="<?= e($name) ?>" required>

                <label for="email">Email address</label>
                <input id="email" name="email" type="email" placeholder="you@example.com"
                       maxlength="150" autocomplete="email" value="<?= e($email) ?>" required>

                <label for="password">Password</label>
                <div class="password-field">
                    <input id="password" name="password" type="password"
                           placeholder="At least 8 characters" minlength="8"
                           autocomplete="new-password" required>
                    <button class="toggle-password" type="button" data-target="password"
                            aria-label="Show password">Show</button>
                </div>

                <label for="confirm_password">Confirm password</label>
                <div class="password-field">
                    <input id="confirm_password" name="confirm_password" type="password"
                           placeholder="Enter your password again" minlength="8"
                           autocomplete="new-password" required>
                    <button class="toggle-password" type="button" data-target="confirm_password"
                            aria-label="Show confirmation password">Show</button>
                </div>

                <button class="primary-button" type="submit">Create account <span>→</span></button>
            </form>
            <p class="switch-auth">Already have an account? <a href="login.php">Sign in</a></p>
            <p class="fine-print">By creating an account, you agree to use CoffeeVibe responsibly.</p>
        </div>
    </section>
</main>
<script src="assets/js/script.js"></script>
</body>
</html>
