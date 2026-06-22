<?php
    use setasign\Fpdi\Fpdi;
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    // Include PHPMailer files
    require 'resources/PHPMailer-master/src/Exception.php';
    require 'resources/PHPMailer-master/src/PHPMailer.php';
    require 'resources/PHPMailer-master/src/SMTP.php';  
    session_start();
    $email_error = '';
    if(isset($_POST['email_btn'])){
        $email = trim($_POST['email']) ?? '';

        if(empty($email)){
            $email_error = "Please enter registered email.";
        }else if(!preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',$email)){
            $email_error = "Please enter valid email.";
        }else{
            //opt generate
            $_SESSION['reset_email'] = $email;
            $otp = random_int(000000, 999999);
            $_SESSION['otp'] = $otp;
            $_SESSION['otp_expiry'] = time() + 60; // valid for 1 minute

            //mail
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
                $mail->Subject = 'Password Reset Verification Code';
                $mail->Body = "
                    <p>Dear User,</p>
                    <p>We received a request to reset the password for your <strong>Shiksha Setu</strong> account.</p>
                    <p>Your One-Time Password (OTP) for password verification is:</p>

                    <h2 style='color: #2e7d32;'>$otp</h2>

                    <p>This OTP is valid for the next <strong>10 minutes</strong>. Please do not share this code with anyone for security reasons.</p>

                    <p>If you did not request a password reset, please ignore this email. Your account will remain secure.</p>

                    <p>Thank you for using <strong>Shiksha Setu</strong>.</p>

                    <p>
                        Best Regards,<br>
                        <strong>Shiksha Setu Team</strong><br>
                        Empowering Education for Everyone
                    </p>
                ";

                $mail->send();
            } catch (Exception $e) {
                    echo "Mail Failed: {$mail->ErrorInfo}";
                }
            finally{
                header("Location: forgot-password-otp.php");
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
    <link rel="stylesheet" href="assets/css/forgot-password.css">
    <title>Forgot Password - Shiksha Setu</title>
</head>
<body>
    <div class="forgot-container">

        <div class="left-side">
            <img src="assets/images/forgot-password.png" alt="">
        </div>

        <!-- Right Form -->
        <div class="right-side">
            <div class="progress-steps">
                <div class="step active"></div>
                <div class="step"></div>
                <div class="step"></div>
            </div>
            <h1>Forgot Password?</h1>
            <p>Enter your registered email address to receive an OTP and securely recover your Shiksha Setu account.</p>
            <form action="#" method="post">
                <div class="input-box">
                    <input type="email" name="email" placeholder="Enter your email address" value="<?php echo $_SESSION['reset_email'] ?? ''; ?>">
                    <?php echo "<span class='error'>$email_error</span>"; ?>
                </div>

                <button type="submit" class="btn" name="email_btn">Send OTP</button>
            </form>
            <div class="bottom-text">
                Remember your password?
                <a href="#">Back to Login</a>
            </div>

        </div>

    </div>

</body>
</html>