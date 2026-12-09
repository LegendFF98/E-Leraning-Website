<?php
require_once "functions.php";
require_login();
require_once "config.php";

$stmt = $pdo->prepare("SELECT COUNT(*) FROM enrolments WHERE user_id = ?");
$stmt->execute([$_SESSION["user_id"]]);
$total = (int)$stmt->fetchColumn();

$pageTitle = "Dashboard";
require "header.php";
?>
<section class="section">
    <h2>Dashboard</h2>
    <p>Welcome, <?= e($_SESSION["username"] ?? "Learner") ?>.</p>
    <div class="course-card">
        <h3>My Enrolments</h3>
        <p>Total enrolled courses: <strong><?= $total ?></strong></p>
        <a class="primary-button" href="my-courses.php">View My Courses</a>
    </div>
</section>
<?php require "footer.php"; ?>
