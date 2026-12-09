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
        $error = "Please enter both username and password.";
    } else {
        $stmt = $pdo->prepare("SELECT user_id, username, password_hash FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user["password_hash"])) {
            session_regenerate_id(true);
            $_SESSION["user_id"] = (int)$user["user_id"];
            $_SESSION["username"] = $user["username"];
            set_flash("Login successful. Welcome, " . $user["username"] . "!");
            header("Location: index.php");
            exit;
        } else {
            $error = "Invalid username or password.";
        }
    }
}

$pageTitle = "Login";
require "header.php";
?>
<section class="auth-box">
    <h2 class="center">Login</h2>
    <?php if ($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" action="login.php">
        <input type="text" name="username" placeholder="Username" autocomplete="username" required>
        <input type="password" name="password" placeholder="Password" autocomplete="current-password" required>
        <button class="primary-button" type="submit">Login</button>
    </form>
    <p class="auth-link">New user? <a href="signup.php">Signup</a></p>
</section>
<?php require "footer.php"; ?>
