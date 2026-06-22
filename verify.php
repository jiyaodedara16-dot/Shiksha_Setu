<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer files
require 'resources/PHPMailer-master/src/Exception.php';
require 'resources/PHPMailer-master/src/PHPMailer.php';
require 'resources/PHPMailer-master/src/SMTP.php';
require 'resources/fpdf19/fpdf.php';
require('resources/payment/vendor/autoload.php');
require('config/config.php');

use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

$key_id = "rzp_test_T2FEgEk7yGwvn0";
$key_secret = "QHv33l11oYTGkRU8qUShfEcL";

$success = false;
$error = "Razorpay Error";

$razorpay_payment_id = $_POST['razorpay_payment_id'] ?? '';
$razorpay_order_id = $_POST['razorpay_order_id'] ?? '';
$razorpay_signature = $_POST['razorpay_signature'] ?? '';

if (!empty($razorpay_payment_id) && !empty($razorpay_signature) && !empty($razorpay_order_id)) {
    $api = new Api($key_id, $key_secret);

    try {
        $attributes = array(
            'razorpay_order_id' => $razorpay_order_id,
            'razorpay_payment_id' => $razorpay_payment_id,
            'razorpay_signature' => $razorpay_signature
        );

        $api->utility->verifyPaymentSignature($attributes);
        $success = true;
    } catch(SignatureVerificationError $e) {
        $success = false;
        $error = 'Razorpay Error : ' . $e->getMessage();
    }
} else {
    $error = 'Invalid Payload data provided.';
}

// Update Database
$status = $success ? 'paid' : 'failed';
$stmt = mysqli_prepare($conn, "UPDATE donations SET status = ?, razorpay_payment_id = ?, razorpay_signature = ? WHERE razorpay_order_id = ?");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ssss", $status, $razorpay_payment_id, $razorpay_signature, $razorpay_order_id);
    if (!mysqli_stmt_execute($stmt)) {
        error_log("DB Update Error: " . mysqli_stmt_error($stmt));
    }
    mysqli_stmt_close($stmt);

    //fetch data using razorpay order id
    $user_result = mysqli_query($conn, "select * from donations where razorpay_order_id='$razorpay_order_id'");
    $row = mysqli_fetch_assoc($user_result);
    $donor_name = $row['donor_name'];
    $donor_email = $row['donor_email'];
    $amount = $row['amount'];
    $cause = $row['purpose'];
    //creating pdf
    $donateDate = date("d-m-Y");
    $pdf = new FPDF('P', 'mm', 'A4');
    $pdf->AddPage();

    $pdf->Image('assets/images/certificate.png',0, 0, 210, 297);

    $pdf->SetFont('Arial', 'B', 24);
    $pdf->SetTextColor(0, 0, 0);

    $pdf->SetXY(35, 148);
    $pdf->Cell(140, 10, ucwords($row['donor_name']), 0, 0, 'C');
    $pdf->SetFont('Arial', '', 17);
    $pdf->SetXY(35, 201);
    $pdf->Cell(140, 10, $donateDate, 0, 0, 'C');
    $pdfFile = "assets/donation_certificate/donation_certificate_" . time() . ".pdf";
    $pdf->Output('F', $pdfFile);


    //mail proccess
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
      $mail->addAddress($donor_email);

      // Email content
      $mail->isHTML(true);
      $mail->Subject = 'Thank You for Your Donation 💚';
      $mail->Body = "
        <html>
        <head>
          <title>Thank You</title>
        </head>
        <body style='font-family: Arial, sans-serif; color:#333;'>
          <h2 style='color:#00a63e;'>Thank You, ! 🙏</h2>
          <p>We truly appreciate your generous donation to <strong>Shiksha Setu</strong>.</p>
          <p>Your support helps us provide free education to students and build a brighter future.</p>
          <div style='background:#f4f4f4; padding:10px; border-radius:8px; margin:15px 0;'>
            <p><strong>Donation Amount:</strong> ₹$amount</p>
            <p><strong>Date:</strong> ".date("F d, Y")."</p>
            <p><strong>Donated In:</strong> ".$cause."</p>
          </div>

          <p>We are grateful for your support 💚</p>
          <p>Warm regards,<br>
          <strong>Shiksha Setu Team</strong></p>
          <hr>
          <small>This is a confirmation email for your donation.</small>
        </body>
        </html>
        ";
        $mail->addAttachment(__DIR__ . '/' . $pdfFile);
        $mail->send();
      } catch (Exception $e) {
        echo "Mail Failed: {$mail->ErrorInfo}";
      }

} else {
    error_log("DB Update Prepare Error: " . mysqli_error($conn));
}

//ceating pdf


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Payment <?= $success ? 'Successful' : 'Failed' ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
  <!-- Load Font Awesome via CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">


  <!-- <style>
    body {
      background: linear-gradient(135deg, #1e1b4b, #312e81);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-family: 'Inter', sans-serif;
      margin: 0;
      text-align: center;
    }
    .glass-card {
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 24px;
      padding: 50px 40px;
      width: 100%;
      max-width: 450px;
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    }
    .icon {
      font-size: 80px;
      margin-bottom: 20px;
      animation: pop 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
      transform: scale(0);
    }
    @keyframes pop {
      to { transform: scale(1); }
    }
    .success-icon { color: #34d399; }
    .error-icon { color: #f87171; }
    
    h1 {
      font-size: 2rem;
      margin-bottom: 10px;
      font-weight: 600;
    }
    p {
      color: #cbd5e1;
      margin-bottom: 30px;
      line-height: 1.6;
    }
    .payment-id {
      background: rgba(0,0,0,0.3);
      padding: 10px;
      border-radius: 8px;
      font-family: monospace;
      color: #a5b4fc;
      word-break: break-all;
      margin-bottom: 30px;
    }
    .btn {
      display: inline-block;
      padding: 14px 30px;
      background: #4f46e5;
      color: white;
      text-decoration: none;
      border-radius: 12px;
      font-weight: 600;
      transition: all 0.3s ease;
    }
    .btn:hover {
      background: #4338ca;
      transform: translateY(-2px);
      box-shadow: 0 10px 20px -10px #4f46e5;
    }
  </style> -->
  <!-- <style>
    body{
        background:#f8fafc;
        min-height:100vh;
        display:flex;
        align-items:center;
        justify-content:center;
        font-family:'Inter',sans-serif;
        margin:0;
        color:#1f2937;
    }

    .glass-card{
        background:#ffffff;
        border-radius:20px;
        padding:45px 40px;
        width:100%;
        max-width:500px;
        text-align:center;
        border:1px solid #e5e7eb;
        box-shadow:0 10px 30px rgba(0,0,0,0.08);
    }

    .icon{
        font-size:80px;
        margin-bottom:20px;
        animation:pop .5s ease forwards;
        transform:scale(0);
    }

    @keyframes pop{
        to{
            transform:scale(1);
        }
    }

    .success-icon{
        color:#16a34a;
    }

    .error-icon{
        color:#ef4444;
    }

    h1{
        font-size:2rem;
        font-weight:700;
        margin-bottom:12px;
        color:#111827;
    }

    p{
        color:#6b7280;
        line-height:1.6;
        margin-bottom:25px;
    }

    .payment-id{
        background:#f3f4f6;
        border:1px solid #e5e7eb;
        padding:12px;
        border-radius:10px;
        font-family:monospace;
        color:#15803d;
        word-break:break-all;
        margin-bottom:30px;
    }

    .btn{
        display:inline-block;
        padding:14px 32px;
        background:#16a34a;
        color:#fff;
        text-decoration:none;
        border-radius:10px;
        font-weight:600;
        transition:.3s;
    }

    .btn:hover{
        background:#15803d;
        transform:translateY(-2px);
        box-shadow:0 10px 20px rgba(22,163,74,.25);
    }
  </style> -->
  <style>
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
    }

    body{
        min-height:100vh;
        display:flex;
        justify-content:center;
        align-items:center;
        font-family:'Inter',sans-serif;
        background:
            radial-gradient(circle at top left, rgba(22,163,74,.15), transparent 35%),
            radial-gradient(circle at bottom right, rgba(59,130,246,.12), transparent 35%),
            #f8fafc;
        padding:20px;
    }

    .glass-card{
        width:100%;
        max-width:550px;
        padding:50px 40px;
        text-align:center;

        background:rgba(255,255,255,.65);
        backdrop-filter:blur(18px);
        -webkit-backdrop-filter:blur(18px);

        border:1px solid rgba(255,255,255,.5);
        border-radius:28px;

        box-shadow:
            0 20px 50px rgba(0,0,0,.08),
            inset 0 1px 0 rgba(255,255,255,.7);

        position:relative;
        overflow:hidden;
    }

    .glass-card::before{
        content:'';
        position:absolute;
        width:180px;
        height:180px;
        background:rgba(22,163,74,.15);
        border-radius:50%;
        top:-60px;
        right:-60px;
    }

    .glass-card::after{
        content:'';
        position:absolute;
        width:150px;
        height:150px;
        background:rgba(59,130,246,.12);
        border-radius:50%;
        bottom:-50px;
        left:-50px;
    }

    .icon{
        position:relative;
        z-index:2;
        width:110px;
        height:110px;
        margin:auto;
        border-radius:50%;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:60px;

        background:rgba(255,255,255,.8);
        box-shadow:0 10px 25px rgba(0,0,0,.08);

        animation:pop .5s ease forwards;
        transform:scale(0);
    }

    @keyframes pop{
        to{
            transform:scale(1);
        }
    }

    .success-icon{
        color:#16a34a;
    }

    .error-icon{
        color:#ef4444;
    }

    h1{
        position:relative;
        z-index:2;
        margin-top:25px;
        font-size:2rem;
        color:#111827;
        font-weight:700;
    }

    p{
        position:relative;
        z-index:2;
        color:#6b7280;
        line-height:1.7;
        margin:15px 0 25px;
    }

    .payment-id{
        position:relative;
        z-index:2;
        padding:14px;
        border-radius:14px;
        background:rgba(255,255,255,.7);
        border:1px solid rgba(0,0,0,.06);

        font-family:monospace;
        color:#15803d;
        word-break:break-all;

        margin-bottom:30px;
    }

    .btn{
        position:relative;
        z-index:2;

        display:inline-flex;
        align-items:center;
        justify-content:center;

        padding:15px 35px;
        border-radius:14px;
        text-decoration:none;
        color:#fff;
        font-weight:600;

        background:linear-gradient(
            135deg,
            #16a34a,
            #22c55e
        );

        transition:.3s;
        box-shadow:0 10px 25px rgba(22,163,74,.3);
    }

    .btn:hover{
        transform:translateY(-3px);
        box-shadow:0 15px 35px rgba(22,163,74,.4);
    }
    </style>
</head>
<body>

  <div class="glass-card">
    <?php if ($success): ?>
        <!-- <div class="icon success-icon">✓</div> -->
         <div class="icon success-icon">
          <i class="fa-solid fa-circle-check"></i>
      </div>
        <h1>Payment Successful!</h1>
        <p>Thank you for your Donation. A donation certificate and appreciation letter have been sent to your registered email address. Thank you for supporting our cause and helping create brighter futures through education.</p>
        <div class="payment-id">ID: <?= htmlspecialchars($razorpay_payment_id) ?></div>
    <?php else: ?>
        <!-- <div class="icon error-icon">✕</div> -->
          <div class="icon error-icon">
            <i class="fa-solid fa-circle-xmark"></i>
          </div>
        <h1>Payment Failed</h1>
        <p>We could not verify your payment. Please try again or contact support.</p>
        <div class="payment-id">Error: <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    
    <a href="donate.php" class="btn">Return to Home</a>
  </div>

</body>
</html>
