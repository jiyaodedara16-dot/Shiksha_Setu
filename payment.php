<?php
session_start();
require('resources/payment/vendor/autoload.php');
require('config/config.php');

use Razorpay\Api\Api;

$key_id = "rzp_test_T2FEgEk7yGwvn0";
$key_secret = "QHv33l11oYTGkRU8qUShfEcL";




if(isset($_POST['donate_btn'])){
    if(!isset($_SESSION['user'])){
        header("Location: login.php");
        exit();
    }
    else{
        // Get POST data
        $purpose = $_POST['donate_cause'];
        $amount = trim($_POST['donate_amount']) ?? ''; // in paise
        $useremail= $_SESSION['user'];
        if($purpose == 'title'){
            $purpose = 'General support';
        }
        //fetch data using email
        $user_result = mysqli_query($conn, "select * from users where email='$useremail'");
        $row = mysqli_fetch_assoc($user_result);
        $name = ucwords($row['full_name']);
        $email = $row['email'];
        $contact = $row['mobile'];

        if ($amount==="" OR $amount==0 OR $amount<0){
            ?><script>
                window.location.href="donate.php#donation";
                alert("Invalid request. Please fill out the from.");
            </script><?php
        }

        //creating api object
        $api = new Api($key_id, $key_secret);

        // Create order
        $order = $api->order->create([
            'receipt' => uniqid(),
            'amount' => $amount*100,
            'currency' => 'INR',
        ]);

        //fetching orderID from razorpay
        $order_id = $order['id'];

        // Log the order to the database with status 'created'
        $status = 'created';
        $stmt = mysqli_prepare($conn, "INSERT INTO donations (donor_name, donor_email, contact, amount, razorpay_order_id, status, purpose) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sssdsss", $name, $email, $contact, $amount, $order_id, $status, $purpose);
            if (!mysqli_stmt_execute($stmt)) {
                die("Database error while logging order: " . mysqli_stmt_error($stmt));
            }
            mysqli_stmt_close($stmt);
        } else {
            die("Database prepare error: " . mysqli_error($conn));
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Processing Payment...</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
  <!-- <style>
    body {
      background: linear-gradient(135deg, #1e1b4b, #312e81);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      color: white;
      font-family: 'Inter', sans-serif;
      margin: 0;
    }
    .spinner {
      width: 50px;
      height: 50px;
      border: 5px solid rgba(255,255,255,0.1);
      border-top-color: #818cf8;
      border-radius: 50%;
      animation: spin 1s linear infinite;
      margin-bottom: 20px;
    }
    @keyframes spin {
      to { transform: rotate(360deg); }
    }
    h2 { font-weight: 300; }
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
        radial-gradient(circle at top left, rgba(22,163,74,.15), transparent 30%),
        radial-gradient(circle at bottom right, rgba(59,130,246,.12), transparent 30%),
        #f8fafc;
    }

    .loader-card{
        width:450px;
        text-align:center;
        padding:50px 40px;

        background:rgba(255,255,255,.65);
        backdrop-filter:blur(18px);
        -webkit-backdrop-filter:blur(18px);

        border:1px solid rgba(255,255,255,.6);
        border-radius:24px;

        box-shadow:
        0 20px 40px rgba(0,0,0,.08),
        inset 0 1px 0 rgba(255,255,255,.8);
    }

    .spinner{
        width:80px;
        height:80px;
        margin:0 auto 25px;

        border:6px solid #e5e7eb;
        border-top:6px solid #16a34a;
        border-radius:50%;

        animation:spin 1s linear infinite;
    }

    @keyframes spin{
        to{
            transform:rotate(360deg);
        }
    }

    h2{
        color:#111827;
        font-size:28px;
        font-weight:700;
        margin-bottom:12px;
    }

    p{
        color:#6b7280;
        line-height:1.6;
        font-size:15px;
    }

    .progress{
        width:100%;
        height:8px;
        background:#e5e7eb;
        border-radius:50px;
        overflow:hidden;
        margin-top:25px;
    }

    .progress-bar{
        height:100%;
        width:40%;
        background:linear-gradient(
            90deg,
            #16a34a,
            #22c55e
        );
        animation:loading 1.5s infinite;
    }

    @keyframes loading{
        0%{
            transform:translateX(-100%);
        }
        100%{
            transform:translateX(300%);
        }
    }
    </style>
</head>
<body>
<div class="loader-card">
    <!-- <div class="spinner"></div> -->

    <h2>Processing Donation</h2>

    <p>
        Please wait while we securely connect to Razorpay and
        prepare your donation checkout.
    </p>

    <div class="progress">
        <div class="progress-bar"></div>
    </div>
</div>

<!-- Hidden form for submitting verification data to verify.php -->
<form id="verifyForm" action="verify.php" method="POST" style="display: none;">
    <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
    <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
    <input type="hidden" name="razorpay_signature" id="razorpay_signature">
</form>

<script>
var options = {
    "key": "<?= htmlspecialchars($key_id) ?>", 
    "amount": "<?= htmlspecialchars($amount) ?>",
    "currency": "INR",
    "name": "Shiksha Setu",
    "description": "Secure Payment Checkout",
    "order_id": "<?= htmlspecialchars($order_id) ?>",
    "handler": function (response) {
        // Populate the hidden form fields with the response data
        document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
        document.getElementById('razorpay_order_id').value = response.razorpay_order_id;
        document.getElementById('razorpay_signature').value = response.razorpay_signature;
        
        // Submit the form to verify.php
        document.getElementById('verifyForm').submit();
    },
    "prefill": {
        "name": "<?= htmlspecialchars($name) ?>",
        "email": "<?= htmlspecialchars($email) ?>",
        "contact": "<?= htmlspecialchars($contact) ?>"
    },
    "theme": {
        "color": "#16a34a"
    },
    "method": {
      "upi": true,
      "card": true,
      "wallet": true,
      "netbanking": true
    },
    "config": {
        "display": {
            "blocks": {
                "upi_block": {
                    "name": "Pay via UPI",
                    "instruments": [
                        {
                            "method": "upi"
                        }
                    ]
                }
            },
            "sequence": ["upi_block"],
            "preferences": {
                "show_default_blocks": true
            }
        }
    },
    "modal": {
        "ondismiss": function(){
            window.location.href = 'donate.php';
        }
    }
};
var rzp = new Razorpay(options);
rzp.open();
</script>
</body>
</html>
