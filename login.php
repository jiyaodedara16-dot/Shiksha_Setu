<?php 
    session_start();
    include "config/config.php";
    $email = $password = "";
    $emailerr = $passworderr = "";
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $email = $_POST['email'];
        $password = $_POST['password'];

        //---Email Validation
        if(empty($email)) {
            $emailerr = "Email is required";
        } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailerr = "Invalid email format";
        }

        //---Password Validation
        if(empty($password)) {
            $passworderr = "Password is required";
        } elseif(strlen($password) < 8) {
            $passworderr = "Password must be at least 8 characters";
        }

        if($emailerr == '' && $passworderr == ''){
            $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
            $result = mysqli_query($conn, $sql);
            if(mysqli_num_rows($result) == 1){

                $row = mysqli_fetch_assoc($result);

                if($password == $row['password']){

                    $_SESSION['user'] = $row['email'];
                    $_SESSION['role'] = $row['role'];

                    if($row['role'] == 'admin'){
                        header("Location: admin/index.php");
                    } else {
                        header("Location: dashboard.php");
                    }

                    exit();
                }
                else{
                    echo "<script>alert('Incorrect Password');</script>";
                }
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="assets/images/logo.jpeg" type="image/x-icon">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <title>Shiksha Setu</title>
    <link rel="stylesheet" href="assets/css/loginCss.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
     <style>
        .captcha-wrapper{
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 20px 0;
        }

        .g-recaptcha{
            transform-origin: center;
        }
     </style>
     <script>
        function enableCaptcha(){
            document.getElementById("login").disabled = false;
        }
     </script>
</head>
<body>

<div class="container">

    <!-- LEFT SIDE -->
    <div class="left">
        <div class="overlay">
            <h1>Empowering Every Dream Through Education</h1>
            <p>
                Join Shiksha Setu and become part of a mission that transforms lives 
                through accessible learning, mentorship, and digital education support.
            </p>

            <ul>
                <div class="listDiv">
                    <div class="listIcon"><i class="bi bi-book"></i></div>
                    <li>Learn from expert volunteers</li>
                </div>
                <div class="listDiv">
                    <div class="listIcon"><i class="bi bi-people-fill"></i></div>
                    <li>Free community courses</li>
                </div>
                <div class="listDiv">
                    <div class="listIcon"><i class="bi bi-globe2"></i></div>
                    <li>Reach opportunities everywhere</li>
                </div>
            </ul>

            <div class="stats">
                <div class="box">
                    <h2>10,000+</h2>
                    <p>Learners</p>
                </div>
                <div class="box">
                    <h2>500+</h2>
                    <p>Villages Reached</p>
                </div>
                <div class="box">
                    <h2>100+</h2>
                    <p>Teachers</p>
                </div>
            </div>
        </div>
    </div>

    <!-- RIGHT SIDE -->
    <div class="right">
        <div class="login-card">

            <h2>Welcome Back</h2>
            <p class="sub">Sign in to access your courses, progress, and community support</p>

            <form id="loginForm">
                <label>Email Address</label>
                <input type="email" name="email" id="email" placeholder="xyz@gmail.com">
                <div id="email_error" style="color:red;margin-bottom:10px;font-size:12px;"></div>

                <label>Password</label>
                <input type="password" name="password" id="password" placeholder="Enter your password">
                <div id="password_error" style="color:red;margin-bottom:10px;font-size:12px;"></div>

                <div class="g-recaptcha captcha-wrapper" data-sitekey="6LcBcyQtAAAAAM_P9oAu-oZzwi8o56eu6ipr2Kuy" data-callback='enableCaptcha'>
                </div>
                <div id="captcha_error" style="color:red;margin-bottom:10px;font-size:12px;"></div>

                <div class="row">
                    <label><input type="checkbox"> Remember me</label>
                    <a href="#">Forgot Password?</a>
                </div>

                <button type="submit" name="loginBtn" id="login" disabled="disabled">Sign In</button>
            </form>

            <p class="bottom">New here? <a href="signUp.php">Create your account </a></p>

        </div>
    </div>

</div>
<script>
function enableCaptcha(){
    document.getElementById("login").disabled = false;
}

document.getElementById("loginForm").addEventListener("submit", async function(e){

    e.preventDefault();

    // clear old messages
    document.getElementById("email_error").innerHTML = "";
    document.getElementById("password_error").innerHTML = "";

    const formData = {
        email: document.getElementById("email").value,
        password: document.getElementById("password").value,
        captcha: grecaptcha.getResponse()
    };

    try{
        if(formData.captcha === ""){
            document.getElementById("captcha_error").innerHTML =
            "Please verify that you are not a robot";
            return;
        }

        let response = await fetch("api/loginAPI.php", {
            method: "POST",
            headers: {
                "Content-Type": "Application/json"
            },
            body: JSON.stringify(formData)
        });

        let text = await response.text();
        console.log(text);

        let data = JSON.parse(text);
        console.log(data);

        if(data.status){

            document.getElementById("loginForm").reset();

            window.location.href= data.redirect;

        }else{
            if(data.errors.email){
                document.getElementById("email_error").innerHTML =data.errors.email;
            }
 
            if(data.errors.password){
                document.getElementById("password_error").innerHTML =data.errors.password;
            }
 
            if(data.errors.captcha){
                document.getElementById("captcha_error").innerHTML =data.errors.captcha;
            }
            grecaptcha.reset();

        }

    }catch(error){

        console.log(error);
        alert("API Error");

    }

});

</script>
</body>
</html>