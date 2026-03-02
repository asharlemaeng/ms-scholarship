<?php
session_start();
session_destroy();
// Redirect based on who they were
$role = isset($_GET['role']) ? $_GET['role'] : 'student';

if ($role === 'admin') {
    header("Location: admin_login.php");
} else {
    header("Location: login.php");
}
exit();
?>
