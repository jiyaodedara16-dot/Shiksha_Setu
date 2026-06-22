<?php
session_start();
include "config/config.php";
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
    <!-- main section -->
    <?php include 'includes/header.php'; ?>

    <!-- main section -->
    <main class="margin-top">
        <section class="donate-intro">
            <div class="container-fluid p-lg-5 p-3">
                <div class="row">
                    <div class="col-12 my-4 text-center">
                        <h2 class="mb-3">Support Education for Every Child</h2>
                        <p class="muter-color">Your small donation helps us provide free learning resources, digital
                            skills, and better opportunities for underprivileged students.Donate Now</p>
                    </div>
                </div>
            </div>
        </section>
        <section>
            <div class="container p-lg-5 p-3 donate-cards">
                <div class="row ">
                    <div class="col-12 text-center mb-5">
                        <h2 class="my-3 ">Why Donate?</h2>
                        <p class="my-2">Every contribution makes a real difference in students' lives. See how your
                            donation helps</p>
                    </div>
                </div>
                <div class="row g-4">
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card shadow-lg h-100 p-3 card-hover card-radius">
                            <div class="col-12 d-flex justify-content-center align-items-center my-2">
                                <div
                                    class="d-flex justify-content-center align-items-center p-3 icon-theme rounded-circle icon1 p-3">
                                    <i class="fa-solid fa-book-open fs-2"></i>
                                </div>
                            </div>
                            <div class="card-body text-center">
                                <div class="card-title">
                                    <h5 class="my-2">Education Kits</h5>
                                </div>
                                <div class="card-text text-center">
                                    <p class="my-2 muter-color">Helps us provide books and study materials.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card shadow-lg h-100 p-3 card-hover card-radius">
                            <div class="col-12 d-flex justify-content-center align-items-center my-2">
                                <div
                                    class="d-flex justify-content-center align-items-center p-3 icon-theme rounded-circle icon2 p-3">
                                    <i class="fa-solid fa-laptop fs-2"></i>
                                </div>
                            </div>
                            <div class="card-body text-center">
                                <div class="card-title">
                                    <h5 class="my-2">Digital Skills</h5>
                                </div>
                                <div class="card-text text-center">
                                    <p class="my-2 muter-color">Supports our free computer courses.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card shadow-lg h-100 p-3 card-hover card-radius">
                            <div class="col-12 d-flex justify-content-center align-items-center my-2">
                                <div
                                    class="d-flex justify-content-center align-items-center p-3 icon-theme rounded-circle icon3 p-3">
                                    <i class="fa-solid fa-building fs-1"></i>
                                </div>
                            </div>
                            <div class="card-body text-center">
                                <div class="card-title">
                                    <h5 class="my-2">Community Learning</h5>
                                </div>
                                <div class="card-text text-center">
                                    <p class="my-2 muter-color">Funds local workshops and training.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card shadow-lg h-100 p-3 card-hover card-radius">
                            <div class="col-12 d-flex justify-content-center align-items-center my-2">
                                <div
                                    class="d-flex justify-content-center align-items-center p-3 icon-theme rounded-circle icon4 p-3">
                                    <i class="fa-solid fa-graduation-cap fs-2"></i>
                                </div>
                            </div>
                            <div class="card-body text-center">
                                <div class="card-title">
                                    <h5 class="my-2">Scholarships</h5>
                                </div>
                                <div class="card-text text-center">
                                    <p class="my-2 muter-color">Gives bright students a chance to learn.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section>
            <div class="container p-lg-5 p-3 " id="donation">
                <div class="row">
                    <div class="col-12 text-center">
                        <h2 class="my-3">Make Your Donation</h2>
                        <p>Choose your donation amount and the cause you'd like to support.</p>
                    </div>
                    <div class="col-12 d-flex justify-content-center align-items-center my-4">
                        <div class="donate-container p-lg-4 p-3  shadow-lg">
                            <div class="row">
                                <div class="col-12">
                                    <span class="my-3 fw-bold">Select Donation Amount</span>
                                </div>
                                <form method="post" action="payment.php">
                                    <div class="col-12  my-3">
                                        <label for="name my-2">Enter Custom Amount (₹)</label>
                                        <input type="number" name="donate_amount" class="form-control px-3 py-2 my-2"
                                            placeholder="Enter Amount">
                                    </div>
                                    <div class="col-12 my-3">
                                        <label for="name my-3">Choose Cause</label>
                                        <div class="input-group my-3">
                                            <select name="donate_cause" class="form-select text-center">
                                                <option value="title" selected class="">Choose donation field</option>
                                                <option value="Education kits ">Education kits </option>
                                                <option value="Digital skills">Digital skills</option>
                                                <option value="Community Learning">Community Learning</option>
                                                <option value="Scholarship">Scholarship</option>
                                                <option value="General support">General support</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 my-4 d-flex justify-content-center align-items-center">
                                        <button name="donate_btn" id="LiveToastBtn" class="btn px-1 px-3 w-75 rounded-pill donate-btn" type="submit" style="background:#00a63e !important;
                                            color: #fff;  font-size: 18px;">
                                           <i class="fa-regular fa-heart mx-2"></i>Donate Now
                                        </button>
                                        <div class="toast-container position-fixed bottom-0 end-0 p-3">
                                            <div id="liveToast" class="toast" role="alert">
                                                <div class="toast-header">
                                                <img src="images/logo.jpeg" height="30px" width="30px" class="rounded me-2" alt="...">
                                                <strong class="me-auto">Shiksha Setu</strong>
                                                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                                                </div>
                                                <div class="toast-body text-secondary">
                                                We sincerely appreciate your support in empowering students. Your donation certificate has been emailed to you. 
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                 
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section>
            <div class="container p-lg-5 p-3">
                <div class="row">
                    <div class="col-12 p-3 my-3 text-center">
                        <h2 class="my-3">Transparency & Trust</h2>
                        <p class="muter-color">We believe in complete transparency. See our impact and get answers to
                            common questions.</p>
                    </div>
                    <div class="col-12">
                        <div class="bar-container shadow-lg p-3 my-5">
                            <p class="my-3">Our impact so far</p>
                            <div class="row">
                                <div class="col-12 p-3">
                                    <div class="d-flex align-items-start">
                                        <div
                                            class="icon-bg i1 d-flex justify-content-center align-items-center p-3 me-2">
                                            <i class="bi bi-people-fill"></i>
                                        </div>
                                        <div>
                                            <p class="color1 mb-0">500+</p>
                                            <p class="muter-color">Students Reached</p>
                                        </div>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar" style="width: 72%;"></div>
                                    </div>
                                </div>
                                <div class="col-12 p-3">
                                    <div class="d-flex align-items-start">
                                        <div
                                            class="icon-bg i2 d-flex justify-content-center align-items-center p-3 me-2">
                                            <i class="fa-solid fa-laptop"></i>
                                        </div>
                                        <div>
                                            <p class="color1 mb-0">25+</p>
                                            <p class="muter-color">Digital Workshops</p>
                                        </div>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar" style="width: 60%;"></div>
                                    </div>
                                </div>
                                <div class="col-12 p-3">
                                    <div class="d-flex align-items-start">
                                        <div
                                            class="icon-bg i3 d-flex justify-content-center align-items-center p-3 me-2">
                                            <i class="bi bi-check2-all"></i>
                                        </div>
                                        <div>
                                            <p class="color1 mb-0">100+</p>
                                            <p class="muter-color">Donors Jioned</p>
                                        </div>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar" style="width: 69%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bar-container shadow-lg p-3 my-5">
                            <p class="my-3">Frequently Asked Questions</p>
                            <div class="row">
                                <div class="col-12 p-3">
                                    <div class="accordion accordion-flush" id="accordion">
                                        <div class="accordion-item my-3">
                                            <h2 class="accordion-header p-2">
                                                <button
                                                    class="accordion-button collapsed d-flex justify-content-start align-items-center"
                                                    type="button" data-bs-toggle="collapse" data-bs-target="#quaOne">
                                                    <span>Where does my money go?</span>
                                                </button>
                                            </h2>
                                            <div id="quaOne" class="accordion-collapse collapse"
                                                data-bs-parent="#accordion">
                                                <div class="accordion-body px-md-5 my-md-2 p-2 line">
                                                    <p class="muter-color">100% of your donation goes directly to
                                                        educational programs. We use funds to purchase books, digital
                                                        learning tools, conduct workshops, and provide scholarships. We
                                                        maintain complete transparency with quarterly reports showing
                                                        exactly how donations are utilized.</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item my-3">
                                            <h2 class="accordion-header p-2">
                                                <button
                                                    class="accordion-button collapsed d-flex justify-content-start align-items-center"
                                                    type="button" data-bs-toggle="collapse" data-bs-target="#quatwo">
                                                    <span>is my donation tax-deductible?</span>
                                                </button>
                                            </h2>
                                            <div id="quatwo" class="accordion-collapse collapse"
                                                data-bs-parent="#accordion">
                                                <div class="accordion-body px-md-5 my-md-2 p-2 line">
                                                    <p class="muter-color">Yes! We are a registered non-profit
                                                        organization. You will receive a donation receipt via email that
                                                        can be used for tax deduction purposes under Section 80G. Keep
                                                        this receipt for your tax filing.</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item my-3">
                                            <h2 class="accordion-header p-2">
                                                <button
                                                    class="accordion-button collapsed d-flex justify-content-start align-items-center"
                                                    type="button" data-bs-toggle="collapse" data-bs-target="#quathree">
                                                    <span>How can I track my donation impact?</span>
                                                </button>
                                            </h2>
                                            <div id="quathree" class="accordion-collapse collapse"
                                                data-bs-parent="#accordion">
                                                <div class="accordion-body px-md-5 my-md-2 p-2 line">
                                                    <p class="muter-color">After donating, you'll receive regular email
                                                        updates about the programs your donation supports. You can also
                                                        log into your donor dashboard to see real-time impact metrics,
                                                        student testimonials, and photo updates from our projects.</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item my-3">
                                            <h2 class="accordion-header p-2">
                                                <button
                                                    class="accordion-button collapsed d-flex justify-content-start align-items-center"
                                                    type="button" data-bs-toggle="collapse" data-bs-target="#quafour">
                                                    <span>Can i donate anonymously?</span>
                                                </button>
                                            </h2>
                                            <div id="quafour" class="accordion-collapse collapse"
                                                data-bs-parent="#accordion">
                                                <div class="accordion-body px-md-5 my-md-2 p-2 line">
                                                    <p class="muter-color">Absolutely. During the donation process, you
                                                        have the option to remain anonymous. Your donation will still be
                                                        acknowledged in our overall statistics, but your personal
                                                        information will not be shared publicly.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
        </section>
    </main>

    <!-- footer section -->
    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/js/bootstrap.bundle.min.js"></script>
<script>
    function setAmount(val) {
        document.getElementById("amount").value = val;
    }
</script>

<script>
    const toastTrigger = document.getElementById('liveToastBtn')
    const toastLiveExample = document.getElementById('liveToast')

    if (toastTrigger) {
    const toastBootstrap = bootstrap.Toast.getOrCreateInstance(toastLiveExample)
    toastTrigger.addEventListener('click', () => {
        toastBootstrap.show()
    })
    }
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    var toastEl = document.getElementById('liveToast');
    if(toastEl){
        var toast = new bootstrap.Toast(toastEl);

        <?php if($success){ ?>
            toast.show();
        <?php } ?>
    }
});
</script>

<script>
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl)
    })
</script>
</body>
</html>