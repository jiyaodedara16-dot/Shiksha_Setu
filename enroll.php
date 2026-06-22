<?php
session_start();
include "config/config.php"; // your DB connection
if(!isset($_SESSION['user'])){
    header("Location: login.php");
}else{
    $user_email = $_SESSION['user'];
    $result = mysqli_query($conn, "select * from users where email='$user_email'");
    $id = mysqli_fetch_assoc($result);
    $user_id = $id['id'];
    $course_id = $_POST['course_id'];

    //check enrolled before
    $check = mysqli_query($conn, "SELECT * FROM enrollments 
    WHERE user_id='$user_id' AND course_id='$course_id'");

    if(mysqli_num_rows($check) == 0){
        mysqli_query($conn, "INSERT INTO enrollments (user_id, course_id) VALUES ('$user_id', '$course_id')");
    }

    header("Location: dashboard.php");
    exit();
}
?>