<?php
require_once "functions.php";
require_login();
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: courses.php");
    exit;
}

$courseId = filter_input(INPUT_POST, "course_id", FILTER_VALIDATE_INT);
if (!$courseId) {
    set_flash("Invalid course selection.", "error");
    header("Location: courses.php");
    exit;
}

$courseCheck = $pdo->prepare("SELECT course_id FROM courses WHERE course_id = ? AND status = 'active'");
$courseCheck->execute([$courseId]);
if (!$courseCheck->fetch()) {
    set_flash("The selected course is not available.", "error");
    header("Location: courses.php");
    exit;
}

try {
    $insert = $pdo->prepare("INSERT INTO enrolments (user_id, course_id) VALUES (?, ?)");
    $insert->execute([$_SESSION["user_id"], $courseId]);
    set_flash("You have successfully enrolled in the selected course.");
} catch (PDOException $e) {
    if ($e->getCode() === "23000") {
        set_flash("You are already enrolled in this course.", "error");
    } else {
        set_flash("Unable to complete enrolment. Please try again.", "error");
    }
}

header("Location: my-courses.php");
exit;
