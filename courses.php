<?php
require_once "functions.php";
require_once "config.php";
$pageTitle = "Courses";
$courses = $pdo->query("SELECT course_id, course_name, description FROM courses WHERE status='active' ORDER BY course_id")->fetchAll();
require "header.php";
?>
<section class="section">
    <h2>Available Courses</h2>
    <!-- <?php foreach ($courses as $course): ?> -->
        <article class="course-card">
            <h3><?= e($course["course_name"]) ?></h3>
            <?php if ($course["description"]): ?><p><?= e($course["description"]) ?></p><?php endif; ?>
            <?php if (is_logged_in()): ?>
                <form action="enroll.php" method="post">
                    <input type="hidden" name="course_id" value="<?= (int)$course["course_id"] ?>">
                    <button class="enroll-button" type="submit">Enroll</button>
                </form>
            <?php else: ?>
                <a class="enroll-button link-button" href="login.php">Enroll</a>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</section>
<?php require "footer.php"; ?>
