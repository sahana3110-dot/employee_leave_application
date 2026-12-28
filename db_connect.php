<?php
// XAMPP defaults. Change these four values on your live host.
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'employee_leave_db';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    die('Database connection failed. Check the settings in db_connect.php.');
}
