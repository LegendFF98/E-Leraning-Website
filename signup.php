<?php
require_once "functions.php";
require_once "config.php";

if (is_logged_in()) {
    header("Location: index.php");
    exit;
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $password === "") {
        $error = "Please complete all fields.";
    } elseif (strlen($username) < 3 || strlen($username) > 50) {
        $error = "Username must contain 3 to 50 characters.";
    } elseif (strlen($password) < 8) {
        $error = "Password must contain at least 8 characters.";
    } else {
        $check = $pdo->prepare("SELECT user_id FROM users WHERE username = ?");
        $check->execute([$username]);

        if ($check->fetch()) {
            $error = "That username is already registered.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare("INSERT INTO users (username, password_hash) VALUES (?, ?)");
            $insert->execute([$username, $hash]);
            set_flash("Account created successfully. Please log in.");
            header("Location: login.php");
            exit;
        }
    }
}

$pageTitle = "Signup";
require "header.php";
?>
<section class="auth-box signup-box">
    <h2>Signup</h2>
    <?php if ($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" action="signup.php">
        <input type="text" name="username" placeholder="Username" autocomplete="username" required>
        <input type="password" name="password" placeholder="Password (minimum 8 characters)" autocomplete="new-password" required>
        <button class="primary-button" type="submit">Create Account</button>
    </form>
</section>
<?php require "footer.php"; ?>
