<?php
$success=false;
use setasign\Fpdi\Fpdi;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer files
require 'resources/PHPMailer-master/src/Exception.php';
require 'resources/PHPMailer-master/src/PHPMailer.php';
require 'resources/PHPMailer-master/src/SMTP.php';

session_start();
include "config/config.php";
$username = $useremail = $phone = $subject = $message = "";
$usernameerr = $useremailerr = $phoneerr = $subjecterr = $messageerr = "";

if(isset($_POST['contact_btn'])){
    if(!isset($_SESSION['user'])){
        header("Location: login.php");
        exit();
    }else{
        $name = $_POST['username'];
        $email = $_POST['useremail'];
        $phone = $_POST['phone'];
        $subject = $_POST['subject'];
        $message = $_POST['message'];
         if(empty($name) or strlen($name) < 1 or !preg_match("/^[a-zA-Z ]+$/", $name)) {
            $usernameerr = "Invalid Username!";
        }

        //---Email Validation
        if(empty($email) or !filter_var($email, FILTER_VALIDATE_EMAIL) ) {
            $useremailerr = "Invalid email!";
        } 
        //---Mobile Validation
        if(empty($phone) or !preg_match("/^[0-9]{10}$/", $phone)) {
           $phoneerr = "Invalid phoneno!";
        } 
        if(empty($subject) or strlen($subject) < 1 or !preg_match("/^[a-zA-Z ]+$/", $subject)) {
            $subjecterr = "Invalid Subject!";
        } 
        if(empty($message) or strlen($message) < 1 or !preg_match("/^[a-zA-Z ]+$/", $message)) {
            $messageerr = "Invalid message!";
        } 
        if($usernameerr == '' && $useremailerr == '' && $phoneerr == '' && $subjecterr == '' && $messageerr == ''){
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'shikshasetuofficail@gmail.com';
            $mail->Password   = 'ihyu tywm teaq ylfy';
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            // Sender (your system)
            $mail->setFrom('shikshasetuofficail@gmail.com', 'Shiksha Setu');

            // Admin email (YOU)
            $mail->addAddress('shikshasetuofficail@gmail.com');

            // Email content
            $mail->isHTML(true);
            $mail->Subject = "New Contact Message";

            $mail->Body = "
                <h3>New Message Received</h3>
                <p><strong>Name:</strong> $name</p>
                <p><strong>Email:</strong> $email</p>
                <p><strong>Phone:</strong> $phone</p>
                <p><strong>Subject:</strong> $subject</p>
                <p><strong>Message:</strong><br>$message</p>
            ";

            $mail->send();
            $success=true;

        } catch (Exception $e) {
            echo "Mail Failed: {$mail->ErrorInfo}";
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
    <link rel="stylesheet" href="assets/css/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <title>Shiksha Setu</title>
</head>
<body>
    <!-- header section -->
    <?php include 'includes/header.php' ?>

    <!-- main section -->
    <main class="margin-top">
        <section>
            <div class="container p-lg-5 p-3">
                <div class="row">
                    <div class="col-12 text-center">
                        <h2 class="p-3 my-3">Contact Us😁</h2>
                        <p class="muter-color my-2">Have questions or want to get involved? We'd love to hear from you.
                            Reach out and let's start a conversation about making education accessible for all.</p>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <div class="container-fluid p-lg-5 p-3 icon-contaienr mb-4">
                <div class="row g-3">
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card p-3 h-100 card-hover shadow-lg card-radius">
                            <div class="col-12 d-flex justify-content-center align-items-center my-2">
                                <div
                                    class="d-flex justify-content-center align-items-center p-3 icon-theme rounded-circle icon1 p-3">
                                    <i class="bi bi-geo-alt fs-1"></i>
                                </div>
                            </div>
                            <div class="card-body text-center">
                                <div class="card-title">
                                    <h5 class="my-3">Visit Us</h5>
                                </div>
                                <div class="card-text text-center">
                                    <p class="my-2">123 Education Street, Porbandar.</p>
                                    <span class="muter-color my-2">Gujarat, India</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card p-3 h-100 card-hover shadow-lg card-radius">
                            <div class="col-12 d-flex justify-content-center align-items-center my-2">
                                <div
                                    class="d-flex justify-content-center align-items-center p-3 icon-theme rounded-circle icon2 p-3">
                                    <i class="fa-solid fa-phone fs-2"></i>
                                </div>
                            </div>
                            <div class="card-body text-center">
                                <div class="card-title">
                                    <h5 class="my-3">Call Us</h5>
                                </div>
                                <div class="card-text text-center">
                                    <p class="my-2">+91 123 456 7890</p>
                                    <span class="muter-color my-2">Mon-Sat: 9 AM - 6 PM</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card p-3 h-100 card-hover shadow-lg card-radius">
                            <div class="col-12 d-flex justify-content-center align-items-center my-2">
                                <div
                                    class="d-flex justify-content-center align-items-center p-3 icon-theme rounded-circle icon3 p-3">
                                    <i class="fa-regular fa-envelope fs-2"></i>
                                </div>
                            </div>
                            <div class="card-body text-center">
                                <div class="card-title">
                                    <h5 class="my-3">Email Us</h5>
                                </div>
                                <div class="card-text text-center">
                                    <p class="my-2">shikshasetuofficail@gmail.com</p>
                                    <span class="muter-color my-2">We response within 24 hour</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card p-3 h-100 card-hover shadow-lg card-radius">
                            <div class="col-12 d-flex justify-content-center align-items-center my-2">
                                <div
                                    class="d-flex justify-content-center align-items-center p-3 icon-theme rounded-circle icon4 p-3">
                                    <i class="bi bi-stopwatch fs-1"></i>
                                </div>
                            </div>
                            <div class="card-body text-center">
                                <div class="card-title">
                                    <h5 class="my-3">Office Hour</h5>
                                </div>
                                <div class="card-text text-center">
                                    <p class="my-2">Monday - Saturday</p>
                                    <span class="muter-color my-2">9:00 AM - 6:00 PM</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <div class="container p-lg-5 p-3 bg-light rounded-4 shadow-lg form-box">
                <div class="row">
                    <div class="col-12 d-flex p-3  px-3 px-lg-5">
                        <div
                            class="d-flex justify-content-center align-items-center p-3 icon-theme rounded-circle icon2 p-3 me-3">
                            <i class="fa-solid fa-phone fs-2"></i>
                        </div>
                        <div class="mt-2">
                            <h5>Send Us a Message</h5>
                            <p class="text-muted my-2">We'll respond within 24 hours</p>
                        </div>
                    </div>
                    <form class="form" method="post">
                        <div class="col-12">
                            <div class="row">
                                <div class="col-12 px-3 px-lg-5">
                                    <label for="name my-2">Your Name *</label>
                                    <input type="text" name="username" class="form-control px-3 py-2 my-2"
                                        placeholder="Enter your full name">
                                    <div style="color:red;margin-bottom:10px;font-size:12px;">
                                        <?php echo "<span>$usernameerr<?span>"; ?>
                                    </div>
                                </div>
                                <div class="col-md-6 col-12 px-3 px-lg-5">
                                    <label for="name my-2">Your Email *</label>
                                    <input type="email" name="useremail" class="form-control px-3 py-2 my-2"
                                        placeholder="your.email@example.com">
                                    <div style="color:red;margin-bottom:10px;font-size:12px;">
                                        <?php echo "<span>$useremailerr<?span>"; ?>
                                    </div>
                                </div>
                                <div class="col-md-6 col-12 px-3 px-lg-5">
                                    <label for="name my-2">Phone Number *</label>
                                    <input type="text" name="phone" class="form-control px-3 py-2 my-2"
                                        placeholder="+91 123 456 7890">
                                    <div style="color:red;margin-bottom:10px;font-size:12px;">
                                        <?php echo "<span>$phoneerr<?span>"; ?>
                                    </div>
                                </div>
                                <div class="col-12 px-3 px-lg-5">
                                    <label for="name my-2">Subject *</label>
                                    <input type="text" name="subject" class="form-control px-3 py-2 my-2"
                                        placeholder="What is this regarding?">
                                    <div style="color:red;margin-bottom:10px;font-size:12px;">
                                        <?php echo "<span>$subjecterr<?span>"; ?>
                                    </div>
                                </div>
                                <div class="col-12 px-3 px-lg-5">
                                    <label for="name my-2">Your Message *</label>
                                    <textarea name="message" class="textarea form-control  px-3 py-2 my-2"
                                        placeholder="Tell us how we can help you.."></textarea>
                                    <div style="color:red;margin-bottom:10px;font-size:12px;">
                                        <?php echo "<span>$messageerr<?span>"; ?>
                                    </div>
                                </div>
                                <div class="col-12 px-3 px-lg-5 my-3 d-flex justify-content-center align-items-center">
                                    <button name="contact_btn" id="liveToastBtn" class="btn rounded-pill send-btn p-2 w-75 mt-4"><i
                                            class="fa-regular fa-paper-plane mx-3"></i>Send Message</button>
                                    <div class="toast-container position-fixed bottom-0 end-0 p-3">
                                            <div id="liveToast" class="toast" role="alert">
                                                <div class="toast-header">
                                                <img src="images/logo.jpeg" height="30px" width="30px" class="rounded me-2" alt="...">
                                                <strong class="me-auto">Shiksha Setu</strong>
                                                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                                                </div>
                                                <div class="toast-body text-secondary text-secondary">
                                                Thank you for reaching out to the Shiksha Setu team.
                                                <br>We’ve received your message and will get back to you shortly. 
                                                </div>
                                            </div>
                                        </div>
                                </div>

                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <section>
            <div class="container p-lg-5 p-3 my-5">
                <div class="row">
                    <div class="col-lg-6 col-12">
                        <div class="contact-container shadow-lg p-3">
                            <p class="mt-3"><i class="fa-regular fa-comment text-primary mx-3 fs-5"></i>Department
                                Contact</p>
                            <div class="list-group contact-email">
                                <li
                                    class="list-group-item d-flex justify-content-between align-items-center border-0 border-bottom border-1 py-3">
                                    <span>General Inquiry</span><span class="email">info@shikshAsetu.org</span>
                                </li>
                                <li
                                    class="list-group-item d-flex justify-content-between align-items-center flex-wrap flex-md-nowrap border-0 border-bottom border-1 py-3">
                                    <span>Course Support</span><span class="email">support@shikshAsetu.org</span>
                                </li>
                                <li
                                    class="list-group-item d-flex justify-content-between align-items-center flex-wrap flex-md-nowrap border-0 border-bottom border-1 py-3">
                                    <span>Volunteer Program</span><span class="email">volunteer@info.org</span>
                                </li>
                                <li
                                    class="list-group-item d-flex justify-content-between align-items-center flex-wrap flex-md-nowrap border-0 border-bottom border-1 py-3">
                                    <span>Partnerships</span><span class="email">partners@shikshAsetu.org</span>
                                </li>
                                <li
                                    class="list-group-item d-flex justify-content-between align-items-center flex-wrap flex-md-nowrap border-0 border-bottom border-1 py-3">
                                    <span>Donations</span><span class="email">donate@shikshAsetu.org</span>
                                </li>
                                <li
                                    class="list-group-item d-flex justify-content-between align-items-center flex-wrap flex-md-nowrap border-0 py-3">
                                    <span>Media & Press</span><span class="email">media@shikshAsetu.org</span>
                                </li>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12 my-4">
                        <div class="contact-container shadow-lg p-3">
                            <p class="mt-3"><i class="fa-regular fa-clock mx-3 fs-5 text-danger"></i></i>Detailed Office
                                Hours</p>
                            <div class="list-group ">
                                <li
                                    class="list-group-item d-flex justify-content-between align-items-center border-0  py-3">
                                    <span>Monday - Friday</span><span class="">9:00 AM - 6:00 PM</span>
                                </li>
                                <li
                                    class="list-group-item d-flex justify-content-between align-items-center border-0 py-3">
                                    <span>Saturday</span><span class="">10:00 AM - 4:00 PM</span>
                                </li>
                                <li
                                    class="list-group-item d-flex justify-content-between align-items-center border-0  border-bottom border-1 py-3">
                                    <span>Sunday</span><span class="">Closed</span>
                                </li>
                                <li
                                    class="list-group-item d-flex justify-content-between align-items-center border-0 py-3">
                                    <span>Public Holidays</span><span class="">Closed</span>
                                </li>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="connect-container p-3 px-3 px-md-4 my-4 text-center">
                            <p class="my-3">Connect With Us</p>
                            <span class="my-2">Follow us on social media for updates, success stories, and educational
                                resources.</span>
                            <div class="row p-3 g-3">
                                <div class="col-6"><button class="btn rounded-pill py-2 px-3 w-100">Facebook</button>
                                </div>
                                <div class="col-6"><button class="btn rounded-pill py-2 px-3 w-100">Twitter</button>
                                </div>
                                <div class="col-6"><button class="btn rounded-pill py-2 px-3 w-100">Instagram</button>
                                </div>
                                <div class="col-6"><button class="btn rounded-pill py-2 px-3 w-100">LinkedIn</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <div class="container map p-lg-5 p-3">
                <div class="row">
                    <div class="card shadow-lg p-0">
                        <div class="row">
                            <div class="col-md-6 col-12">
                                <a
                                    href="https://www.google.com/maps/@21.6427798,69.6117438,14z?entry=ttu&g_ep=EgoyMDI1MTExMi4wIKXMDSoASAFQAw"><img
                                        src="assets/images/map.png" class="w-100 h-100 img-fluid border-start"></a>
                            </div>
                            <div class="col-md-6 col-12 px-md-4 px-3 py-3 text-center text-md-start">
                                <h1><i class="bi bi-geo-alt fs-1 fs-1"></i></h1>
                                <p>Visit Our Office</p>
                                <span class="muter-color my-3">Our doors are always open for students, volunteers,
                                    partners, and anyone interested in our mission. Drop by for a campus tour, meet our
                                    team, or just have a conversation about education.</span>
                                <br><label class="fw-bold mt-4 mb-2">Address :</label><br>
                                <span>123 Education Street, Porbandar, Gujarat -India.</span><br>
                                <a href="https://maps.app.goo.gl/wVHvwcxuod1Bgfxa9"><button
                                        class="btn rounded-pill w-50 w-md-25 mt-4 mb-3">Get Direction</button></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- footer section -->
    <?php include 'includes/footer.php'; ?>
</body>
</html>