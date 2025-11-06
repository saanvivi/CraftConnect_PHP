<?php include '../includes/db_connect.php';
// Destroy session and redirect to home
session_start(); session_unset(); session_destroy();
header('Location: /CraftConnect_PHP/index.php');
exit;