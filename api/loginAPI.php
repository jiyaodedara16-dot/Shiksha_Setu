<?php

include "../config/config.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$captcha = $data['captcha'] ?? '';
$email = trim($data['email'] ?? '');
$password = trim($data['password'] ?? '');

$errors = [];

if(empty($email)){
    $errors['email'] = "Email is required";
}
elseif(!preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/", $email)){
    $errors['email'] = "Invalid email format";
}

if(empty($password)){
    $errors['password'] = "Password is required";
}
elseif(strlen($password) < 8){
    $errors['password'] = "Password must be at least 8 characters";
}

if(empty($captcha)){
    $errors['captcha'] = "Please complete captcha";
}

$secretKey = "6LcBcyQtAAAAABmjDNty9ekkpfQDvMyZ04vta7Ky";

$response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=".$secretKey."&response=".$captcha);

$responseKeys = json_decode($response, true);

if(!$responseKeys["success"]){
    $errors['captcha'] = "Captcha verification failed";
}

if(!empty($errors)){

    echo json_encode([
        "status" => false,
        "errors" => $errors
    ]);

    exit;
}

$checkuser =mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

if(mysqli_num_rows($checkuser) > 0){
    $user = mysqli_fetch_assoc($checkuser);
    if($password == $user['password']){
        $last_login = date('Y-m-d H:i:s');
        $id = $user['id'];
        $login = mysqli_query($conn,"update users set last_login='$last_login' where id='$id'");
        session_start();
        $_SESSION['user'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        echo json_encode([
            "status"=>true,
            "message"=>"Login Successful",
            "redirect"=>($user['role']=='admin')?'admin/dashboard.php':'dashboard.php'
        ]);

        exit();

    }else{
        echo json_encode([
            "status"=>false,
            "message"=>"Invalid Password"
        ]);
    }
}else{
        echo json_encode([
        "status"=>false,
        "message"=>"User Not Found"
    ]);
}