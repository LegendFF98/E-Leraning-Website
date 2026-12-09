E-LEARNING PLATFORM – PHP PROJECT
=================================

PROJECT FEATURES
- User signup and login
- Password hashing using PHP password_hash()
- Login sessions and logout
- Home page with navigation
- Available courses: Web Development, Python Programming, Database Management
- Enroll action for each course
- My Courses page showing the logged-in user's enrolments
- Simple dashboard with enrolment count
- MySQL database using PDO prepared statements

REQUIREMENTS
- PHP 8.0 or later recommended
- MySQL or MariaDB
- Apache / XAMPP / WAMP / MAMP
- Web browser

INSTALLATION USING XAMPP
1. Install and open XAMPP.
2. Start Apache and MySQL.
3. Copy the folder "e_learning_platform_php" into:
   C:\xampp\htdocs\
4. Open phpMyAdmin:
   http://localhost/phpmyadmin
5. Select the Import tab and import database.sql.
   This creates elearning_db, users, courses and enrolments tables.
6. Open config.php and update database username/password if necessary.
   Default XAMPP settings are usually user=root and blank password.
7. Open this URL in your browser:
   http://localhost/e_learning_platform_php/

HOW TO USE
1. Select Login.
2. Choose Signup to create an account.
3. Use a username and password of at least 8 characters.
4. Log in using the new account.
5. Open Courses or Available Courses.
6. Click Enroll for a course.
7. Open My Courses to see the selected course.
8. Use Logout to end the session.

IMPORTANT
- This project uses PHP and MySQL. Firebase is not used.
- PHP must run on a PHP-enabled server. Opening PHP files directly as file:// will not work.
- GitHub Pages is static hosting and cannot execute PHP.
- Do not upload config.php with production database credentials to a public repository.
- This is an academic starter project. Before public deployment, add CSRF protection,
  HTTPS, rate limiting, stronger operational error logging and production configuration.
- The dashboard is a simple implementation added for the Dashboard navigation link.
