<?php
    include "config/config.php";
    $show_alert_email = false;
    $show_success = false;
    session_start();
    $new_pass_err = $old_pass_err = '';
    $email = $_SESSION['reset_email'];
    if(isset($_POST['change_btn'])){
        $new_pwd = trim($_POST['new_password']) ?? '';
        $old_pwd = trim($_POST['old_password']) ?? '';
        //new password validation
        if(empty($new_pwd)){
            $new_pass_err = "New Password is required";
        }
        elseif(strlen($new_pwd) < 8){
            $new_pass_err = "Password must be at least 8 characters";
        }
        //old password validation
        if(empty($old_pwd)){
            $old_pass_err = "New Password is required";
        }
        elseif(strlen($old_pwd) < 8){
            $old_pass_err = "Password must be at least 8 characters";
        }

        if(empty($new_pass_err) && empty($old_pass_err)){
            $check = mysqli_query($conn,"select * from users where email='$email'");
            if(mysqli_num_rows($check) > 0){
                $user = mysqli_fetch_assoc($check);
                $user_pass = $user['password'];
                if($old_pwd == $user_pass){
                    $update = mysqli_query($conn, "update users set password='$new_pwd' where email='$email'");
                    if($update){
                        $show_success = true;
                        ?>
                            <script>
                                document.getElementById("update-succ-alert").classList.add("show");
                            </script>
                        <?php
                    }
                }else{
                    $old_pass_err = "Old password is incorrect.$old_pwd   $user_pass";
                    
                }
            }else{
                $show_alert_email = true;
                ?>
                    <script>
                        document.getElementById("email-alert").classList.add("show");
                    </script>
                <?php
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel="shortcut icon" href="assets/images/logo.jpeg" type="image/x-icon"> -->
     <link rel="stylesheet" href="assets/css/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/forgot-password.css">
    <title>Forgot Password - Shiksha Setu</title>
</head>
<body>
    <div class="alert alert-danger alert-dismissible fade <?php echo ($show_alert_email)? 'show': ''; ?>" role="alert" id="email-alert">
        <strong>No registered account was found for the provided email address.</strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <div class="alert alert-success alert-dismissible fade <?php echo ($show_success)? 'show': ''; ?>" role="alert" id="update-succ-alert">
        Your password has been updated successfully! 
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <div class="forgot-container">

        <div class="left-side">
            <img src="assets/images/forgot-password.png" alt="">
        </div>

        <!-- Right Form -->
        <div class="right-side">
            <div class="progress-steps">
                <a href="forgot-password.php"><div class="step active"></div></a>
                <div class="step active"></div>
                <div class="step active"></div>
            </div>
            <h1>Forgot Password?</h1>
            <p>Create a new secure password for your Shiksha Setu account.</p>
            <form action="#" method="post">
                <div class="input-box">
                    <input type="text" name="old_password" placeholder="Old Password" class="input-password" value="<?php echo $old_pwd ?? ''; ?>">
                    <?php echo "<span class='error'>$old_pass_err</span>"; ?>
                    <input type="text" name="new_password" placeholder="New Password" class="input-password" value="<?php echo $new_pwd ?? ''; ?>">
                    <?php echo "<span class='error'>$new_pass_err</span>"; ?>
                </div>

                <button type="submit" class="btn" name="change_btn">Set New Password</button>
            </form>
            <div class="bottom-text">
                Remember your password?
                <a href="#">Back to Login</a>
            </div>

        </div>

    </div>
<script src="assets/js/js/bootstrap.bundle.min.js"></script>
</body>
</html>