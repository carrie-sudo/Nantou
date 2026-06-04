<?php
session_start();

$current = basename($_SERVER['PHP_SELF']);
if (!isset($_SESSION['admin_logged_in']) && $current != 'login.php') {
  header("Location: login.php");
  exit();
}
?>
