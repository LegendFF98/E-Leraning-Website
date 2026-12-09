<?php
require_once "functions.php";
require_login();
require_once "config.php";

$stmt = $pdo->prepare(
    "SELECT c.course_id, c.course_name, c.description, e.enrolled_at
     FROM enrolments e
     INNER JOIN courses c ON c.course_id = e.course_id
     WHERE e.user_id = ?
     ORDER BY e.enrolled_at DESC"
);
$stmt->execute([$_SESSION["user_id"]]);
$courses = $stmt->fetchAll();

$pageTitle = "My Courses";
require "header.php";
?>
<section class="welcome">
    <h2>Welcome to E-Learning</h2>
    <p>Click on Courses to start learning!</p>
</section>
<section class="section">
    <h2>My Courses</h2>
    <?php if (!$courses): ?>
        <p>You have not enrolled in any courses yet. Visit <a href="courses.php">Available Courses</a> to get started.</p>
    <?php else: ?>
        <?php foreach ($courses as $course): ?>
            <article class="my-course-card">
                <h3><?= e($course["course_name"]) ?></h3>
                <?php if ($course["description"]): ?><p><?= e($course["description"]) ?></p><?php endif; ?>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</section>
<?php require "footer.php"; ?>
