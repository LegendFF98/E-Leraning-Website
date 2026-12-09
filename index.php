<?php
require_once "functions.php";
$pageTitle = "Home";
require "header.php";
?>
<section class="welcome">
    <h2>Welcome to E-Learning</h2>
    <p>Click on Courses to start learning!</p>
</section>

<?php if (!is_logged_in()): ?>
    <div class="hero-banner">
        <div class="hero-content">
            <h2>Learn Anytime, Anywhere</h2>
            <p>Explore courses and build your skills.</p>
            <a class="primary-button" href="courses.php">Explore Courses</a>
        </div>
    </div>
<?php endif; ?>

<section class="section">
    <h2>Available Courses</h2>
    <?php
    require_once "config.php";
    $stmt = $pdo->query("SELECT course_id, course_name, description FROM courses WHERE status = 'active' ORDER BY course_id");
    $courses = $stmt->fetchAll();
    ?>
    <?php foreach ($courses as $course): ?>
        <article class="course-card">
            <h3><?= e($course["course_name"]) ?></h3>
            <?php if (!empty($course["description"])): ?>
                <p><?= e($course["description"]) ?></p>
            <?php endif; ?>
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
