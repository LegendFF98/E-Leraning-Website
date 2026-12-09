<?php
require_once __DIR__ . "/functions.php";
$pageTitle = $pageTitle ?? "E-Learning";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | E-Learning</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <h1><a href="index.php">E-Learning</a></h1>
    <nav>
        <a class="nav-button" href="index.php">Home</a>
        <a class="nav-button" href="courses.php">Courses</a>
        <a class="nav-button" href="dashboard.php">Dashboard</a>
        <?php if (is_logged_in()): ?>
            <a class="nav-button" href="my-courses.php">My Courses</a>
            <a class="nav-button" href="logout.php">Logout</a>
        <?php else: ?>
            <a class="nav-button" href="login.php">Login</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
<?php show_flash(); ?>
