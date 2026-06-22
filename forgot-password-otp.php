<?php  
    use setasign\Fpdi\Fpdi;
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    // Include PHPMailer files
    require 'resources/PHPMailer-master/src/Exception.php';
    require 'resources/PHPMailer-master/src/PHPMailer.php';
    require 'resources/PHPMailer-master/src/SMTP.php';  
    session_start();
    $otp_error = '';
    $otp = '';
    $remaining = max(0, $_SESSION['otp_expiry'] - time());
    if(isset($_POST['otp_btn'])){
        $otp =(int) $_POST['otp1'].$_POST['otp2'].$_POST['otp3'].$_POST['otp4'].$_POST['otp5'].$_POST['otp6'];

        if (empty($otp)) {
            $otp_error = "Please enter OTP.";
        }
        else if (!preg_match('/^\d{6}$/', $otp)) {
            $otp_error = "Please enter a valid 6-digit OTP.";
        }
        else if ($otp != $_SESSION['otp']) {
            $otp_error = "Invalid OTP.";
        }
        else {
            $otp_error = '';
        }
        
        if($otp_error == false){
            header("Location: forgot-password-change.php");
        }

    }
    if(isset($_POST['resend-otp'])){
        $email = $_SESSION['reset_email'];
        $otp = random_int(000000, 999999);
        $_SESSION['otp'] = $otp;
        $_SESSION['otp_expiry'] = time() + 60; // valid for 1 minute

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
                $mail->Subject = 'New Password Reset OTP';
                $mail->Body = "
                    <p>Dear User,</p>
                    <p>As requested, a new OTP has been generated for your Shiksha Setu account.</p>

                    <h2 style='color: #2e7d32;'>Your OTP: $otp</h2>

                    <p>This OTP is valid for the next <strong>1 minutes</strong>.</p>

                    <p>If you did not request a password reset, please ignore this email. Your account will remain secure.</p>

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
                <a href="forgot-password.php"><div class="step active"></div></a>
                <div class="step active"></div>
                <div class="step"></div>
            </div>
            <h1>Forgot Password?</h1>
            <p>Verify your identity to continue resetting your password.</p>
            <form action="#" method="post">
                <div class="otp-inputs">
                    <input type="text" maxlength="1" name="otp1">
                    <input type="text" maxlength="1" name="otp2">
                    <input type="text" maxlength="1" name="otp3">
                    <input type="text" maxlength="1" name="otp4">
                    <input type="text" maxlength="1" name="otp5">
                    <input type="text" maxlength="1" name="otp6">
                </div>
                <p id="timer"></p>
                <span class="error" id="error"><?php echo $otp_error; ?></span>
                

                <button type="submit" id="otp_btn" name="otp_btn" class="btn">Send OTP</button>
            </form>
            <div class="bottom-text">
                Remember your password?
                <a href="#">Back to Login</a>
            </div>

        </div>

    </div>
<script>

document.getElementById("otp_btn").addEventListener('submit',() =>{
    document.getElementById("error").innerHTML = '';
})
   
let timeLeft = <?php echo $remaining; ?>; // seconds

const timer = setInterval(() => {

    let minutes = Math.floor(timeLeft / 60);
    let seconds = timeLeft % 60;

    document.getElementById("timer").innerHTML =
        `${String(minutes).padStart(2,'0')}:${String(seconds).padStart(2,'0')}`;

    if (timeLeft <= 0) {
        clearInterval(timer);

        document.getElementById("timer").innerHTML = '<button type="submit" name="resend-otp" id="resendBtn">Resend OTP</button>';
        document.getElementById("error").innerHTML = '';
        return;
    }

    timeLeft--;

}, 1000);

const inputs = document.querySelectorAll(".otp-inputs input");

inputs.forEach((input, index) => {

    input.addEventListener("input", () => {

        // Allow only numbers
        input.value = input.value.replace(/[^0-9]/g, "");

        // Move to next box
        if (input.value.length === 1 && index < inputs.length - 1) {
            inputs[index + 1].focus();
        }
    });

    // Backspace moves to previous box
    input.addEventListener("keydown", (e) => {
        if (e.key === "Backspace" && input.value === "" && index > 0) {
            inputs[index - 1].focus();
        }
    });

});


</script>
</body>
</html>