<?php
session_start();
include "config/config.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

// get email from session
$email = $_SESSION['user'];

// get user id from users table
$user_query = "SELECT id FROM users WHERE email='$email'";
$user_result = mysqli_query($conn, $user_query);
$user = mysqli_fetch_assoc($user_result);

$user_id = $user['id'];
$coming_course_id = $_POST['id'];

// insert reminder
$sql = "INSERT IGNORE INTO reminders (user_id, course_id) VALUES ('$user_id', '$coming_course_id')";
mysqli_query($conn, $sql);

// redirect back
header("Location: dashboard.php");
?>