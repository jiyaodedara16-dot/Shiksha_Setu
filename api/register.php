<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer files
require '../resources/PHPMailer-master/src/Exception.php';
require '../resources/PHPMailer-master/src/PHPMailer.php';
require '../resources/PHPMailer-master/src/SMTP.php';
require '../resources/fpdf19/fpdf.php';
include "../config/config.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$captcha = $data['captcha'] ?? '';
$full_name = trim($data['full_name'] ?? '');
$email = trim($data['email'] ?? '');
$mobile = trim($data['mobile_no'] ?? '');
$state = trim($data['state'] ?? '');
$password = trim($data['password'] ?? '');
$confirm_password = trim($data['confirm_password'] ?? '');

$errors = [];

if(empty($full_name)){
    $errors['full_name'] = "Full name is required";
}
elseif(!preg_match("/^[a-zA-Z ]+$/", $full_name)){
    $errors['full_name'] = "Only letters and spaces allowed";
}

if(empty($email)){
    $errors['email'] = "Email is required";
}
elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    $errors['email'] = "Invalid email format";
}

if(empty($mobile)){
    $errors['mobile_no'] = "Mobile number is required";
}
elseif(!preg_match("/^[0-9]{10}$/", $mobile)){
    $errors['mobile_no'] = "Mobile must be 10 digits";
}

if($state == 'Select State'){
    $errors['state'] = "Please select state";
}

if(empty($password)){
    $errors['password'] = "Password is required";
}
elseif(strlen($password) < 8){
    $errors['password'] = "Password must be at least 8 characters";
}

if(empty($confirm_password)){
    $errors['confirm_password'] = "Confirm password is required";
}
elseif($password != $confirm_password){
    $errors['confirm_password'] = "Passwords do not match";
}

if(empty($captcha)){
    $errors['captcha'] = "Please complete captcha";
}

$checkEmail =mysqli_query($conn,"SELECT id FROM users WHERE email='$email'");

if(mysqli_num_rows($checkEmail) > 0){
    $errors['email'] = "Email already registered";
}


$secretKey = "6Lf8-BwtAAAAAC57_3TFBZs-IClpkBAhIiQ9HC6H";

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


$role = "student";

$sql = "INSERT INTO users (full_name,email,mobile,state,role,password) VALUES('$full_name','$email','$mobile','$state','$role','$password')";
    session_start();
    $_SESSION['user'] = $email;
    $_SESSION['role'] = $role;

if(mysqli_query($conn,$sql)){

    echo json_encode([
        "status" => true,
        "message" => "Registration Successful",
        "redirect"=>'dashboard.php'
    ]);
    $mail = new PHPMailer(true);

    try {
        // SMTP settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'shikshasetuofficail@gmail.com'; // your Gmail
        $mail->Password   = 'ihyu tywm teaq ylfy';    // NOT normal password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Sender & Receiver
        $mail->setFrom('shikshasetuofficail@gmail.com', 'Shiksha Setu');
        $mail->addAddress($email);

        // Email content
        $mail->isHTML(true);
        $mail->Subject = '"Welcome to Shiksha Setu – Your Learning Journey Begins"';
        $mail->Body = "
            <h2>Welcome to Shiksha Setu, $full_name! 🎉</h2>

            <p>Your account has been successfully created.</p>

            <p>Thank you for joining our educational platform. You can now access learning resources, courses, mentorship opportunities, and much more.</p>

            <p>
                <b>Name:</b> $full_name <br>
                <b>Email:</b> $email <br>
            </p>

            <p>We are excited to be part of your learning journey and wish you success in achieving your goals.</p>

            <p>
                Regards,<br>
                <b>Team Shiksha Setu</b><br>
                Empowering Every Dream Through Education
            </p>
            ";
        $mail->send();   
    } catch (Exception $e) {
        echo "Mail Failed: {$mail->ErrorInfo}";
    }

}else{

    echo json_encode([
        "status" => false,
        "message" => mysqli_error($conn)
    ]);
}