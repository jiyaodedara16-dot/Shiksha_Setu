<?php
session_start();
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
    <?php include 'includes/header.php'; ?>

    <!-- main section -->
    <main>
        <section class="herosection-img d-flex align-items-center heading">
            <div class="container-fluid px-lg-5">
                <div class="col-12 col-lg-6 px-4">
                    <h1 class="text-center text-md-start mb-3">Education For <br> Everyone</h1>
                    <p class="hs-quote text-center text-md-start mb-4">Breaking Down barriers to quality education.
                        Access
                        thousands of Freecourses, learn new skills, and transform your future-no matter where you are.
                    </p>

                    <div class="d-flex flex-column flex-md-row justify-content-center justify-content-md-start gap-3">
                        <a href="courses.php"><button class="btn hs-btn py-2 px-3 rounded-pill"><i class="fa-solid fa-book me-2"></i>Start
                            Learning Today <i class="fa-solid fa-arrow-right ms-2 i2"></i>
                        </button>
                        </a>
                        <a href="success stories.php">
                        <button  class="btn hs-btn py-2 px-3 rounded-pill"><i class="fa-solid fa-play me-2"></i>Watch Our
                            Story
                        </button>
                        </a>
                    </div>
                </div>

            </div>
        </section>
        <!-- herosection ends here -->

        <!--impact numbers section-->
        <section class="bg-white">
            <div class="container-fluid p-lg-5 p-3 impact-no mb-5">
                <div class="row">
                    <div class="col-12 mt-5">
                        <h2 class="mb-2 text-center">Our Impact in Number</h2>
                        <p class="text-muted text-center"> Every number tells a story of transformation, hopes, and
                            endless possibilities through education.</p>
                    </div>
                    <div class="row g-4">
                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="card h-100 shadow-lg p-3 card-radius card-hover">
                                <div class="col-12 d-flex justify-content-center align-items-center my-2 ">
                                    <div
                                        class="d-flex justify-content-center align-items-center p-3 icon-theme course rounded-circle fs-2">
                                        <i class="fa-solid fa-users"></i>
                                    </div>
                                </div>
                                <div class="col-12 card-title text-center">
                                    <p class="my-3" style="color: oklch(0.627 0.194 149.214);">10,000+</p>
                                    <h5 class="my-2">Computer Skills</h5>
                                    <p class="text-muted">12 Courses</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="card h-100 shadow-lg p-3 card-radius card-hover">
                                <div class="col-12 d-flex justify-content-center align-items-center my-2 ">
                                    <div
                                        class="d-flex justify-content-center align-items-center p-3 icon-theme course rounded-circle ">
                                        <i class="fa-solid fa-book-open fs-1"></i>
                                    </div>
                                </div>
                                <div class="col-12 card-title text-center">
                                    <p class="my-3" style="color: oklch(0.627 0.194 149.214);">50+</p>
                                    <h5 class="my-2">Free Cources Available</h5>
                                    <p class="text-muted">In Multiple Languages</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="card h-100 shadow-lg p-3 card-hover card-radius">
                                <div class="col-12 d-flex justify-content-center align-items-center my-2">
                                    <div
                                        class="d-flex justify-content-center align-items-center p-3 icon-theme course rounded-circle fs-2 ">
                                        <i class="fa-solid fa-award "></i>
                                    </div>
                                </div>
                                <div class="col-12 card-title text-center">
                                    <p class="my-3" style="color: oklch(0.627 0.194 149.214);">100+</p>
                                    <h5 class="my-2">Volunteer Teachers</h5>
                                    <p class="text-muted">Expert instructors</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="card h-100 shadow-lg p-3 card-hover card-radius">
                                <div class="col-12 d-flex justify-content-center align-items-center my-2">
                                    <div
                                        class="d-flex justify-content-center align-items-center p-3 icon-theme course rounded-circle fs-2 ">
                                        <i class="fa-solid fa-earth-africa fs-1"></i>
                                    </div>
                                    <!-- background: oklch(0.962 0.044 156.743);color: oklch(0.627 0.194 149.214) -->
                                </div>
                                <div class="col-12 card-title text-center">
                                    <p class="my-3" style="color: oklch(0.627 0.194 149.214);">500+</p>
                                    <h5 class="my-2">Villages Reached</h5>
                                    <p class="text-muted">Digital education access</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--impact numbers section over-->

        <!-- about us section starts here -->
        <section style="background: #fafafa;">
            <div class="container-lg container-fluid-md  p-lg-5 p-3 about">
                <div class="row">
                    <div class="col-12">
                        <h2 class="text-center fw-bold mb-2">About Us</h2>
                        <p class="text-muted text-center">Building a brighter tomorrow with a mission to serve, a vision
                            to transform, and values that unite us.</p>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-4 col-12">
                            <div class="card p-3 h-100 card-hover">
                                <div class="col-12 d-flex justify-content-center align-items-center my-2">
                                    <div class="d-flex justify-content-center align-items-center p-3 icon-theme rounded-circle fs-2 "
                                        style="background: oklch(0.962 0.044 156.743);color: oklch(0.627 0.194 149.214);">
                                        <i class="fa-solid fa-eye fs-1"></i>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="card-title">
                                        <h5 class="text-center my-3">Our Vission</h5>
                                    </div>
                                    <div class="card-text text-muted text-center">
                                        <p> Our vision is to provide free and quality education to every learner,
                                            empowering them to achieve their dreams. we aim to remove barriers of
                                            location, cost, and background so that learning becomes accessible to
                                            all.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-12">
                            <div class="card p-3 h-100 card-hover">
                                <div class="card-img-top d-flex justify-content-center my-2">
                                    <div class="d-flex justify-content-center align-items-center p-3 icon-theme rounded-circle fs-2 "
                                        style="background: #dbeafe;color: #155dfc;">
                                        <i class="bi bi-bullseye fs-1"></i>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="card-title">
                                        <h5 class="text-center my-3">Our Mission</h5>
                                    </div>
                                    <div class="card-text text-muted text-center">
                                        <p> Our mission is to create digital platform that offers easy, clear, and
                                            useful study materials for students. we strive to connect learners and
                                            teachers globally, promote self-learning, and inspire curiosity and
                                            creativity in every student.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-12">
                            <div class="card p-3 h-100 card-hover">
                                <div class="card-img-top d-flex justify-content-center my-2">
                                    <div class="d-flex justify-content-center align-items-center p-3 icon-theme rounded-circle fs-2 "
                                        style="background: #f3e8ff;color: #9810fa;">
                                        <i class="fa-regular fa-heart"></i>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="card-title">
                                        <h5 class="text-center my-3">Our Values</h5>
                                    </div>
                                    <div class="card-text text-muted text-center">
                                        <p> We believe in quality, honesty, and innovation in education. Our values
                                            guide us to build a supportive learning community focused on excellence,
                                            integrity, and continuous growth for all learners.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row ">
                    <div class="col-12 d-flex justify-content-center btn-icon">
                        <a href="about.php"><button class="btn p-2 p-md-3 shade-cream2 rounded-pill text-white mt-5 text-decoration-none"
                            style="background: oklch(.546 .245 262.881);">Explore More About Us
                            <i class="fa-solid fa-arrow-right"></i>
                        </button></a>
                    </div>
                </div>
            </div>
        </section>
        <!-- about us section ends here -->

        <!--free cources-->
        <section>
            <div class="container-fluid p-lg-5 p-3 courses">
                <div class="row">
                    <div class="col-12 mb-4">
                        <h2 class="mb-2 text-center fw-bold">Explore Course Categories</h>
                            <p class="text-muted text-center mt-2">From basic computer skills to advanced programming,
                                we offer a wide range of courses to match your learning goals.</p>
                    </div>
                    <div class="row g-4">
                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="card h-100 shadow-md p-3 card-hover">
                                <div class="col-12 d-flex justify-content-center align-items-center my-2">
                                    <div
                                        class="d-flex justify-content-center align-items-center p-3 icon-theme course rounded-circle fs-2">
                                        <i class="fa-solid fa-laptop"></i>
                                    </div>
                                </div>
                                <div class="col-12 card-title text-center">
                                    <h5 class="my-2">Computer Skills</h5>
                                    <p class="text-muted">12 Courses</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="card h-100 p-3 card-hover">
                                <div class="col-12 d-flex justify-content-center align-items-center my-2">
                                    <div
                                        class="d-flex justify-content-center align-items-center p-3 icon-theme course rounded-circle fs-2 ">
                                        <i class="fa-solid fa-message"></i>
                                    </div>
                                </div>
                                <div class="col-12 card-title text-center">
                                    <h5 class="my-2">English & Communication</h5>
                                    <p class="text-muted">8 Courses</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="card h-100 p-3 card-hover">
                                <div class="col-12 d-flex justify-content-center align-items-center my-2">
                                    <div
                                        class="d-flex justify-content-center align-items-center p-3 icon-theme course rounded-circle fs-2">
                                        <i class="fa-solid fa-calculator"></i>
                                    </div>
                                </div>
                                <div class="col-12 card-title text-center">
                                    <h5 class="my-2">Mathematics</h5>
                                    <p class="text-muted">10 Courses</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="card h-100 p-3 card-hover">
                                <div class="col-12 d-flex justify-content-center align-items-center my-2">
                                    <div
                                        class="d-flex justify-content-center align-items-center p-3 icon-theme course rounded-circle fs-2">
                                        <i class="fa-solid fa-microscope"></i>
                                    </div>
                                </div>
                                <div class="col-12 card-title text-center">
                                    <h5 class="my-2">Science & Tecnology</h5>
                                    <p class="text-muted">6 Courses</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="card h-100 p-3 card-hover">
                                <div class="col-12 d-flex justify-content-center align-items-center my-2">
                                    <div
                                        class="d-flex justify-content-center align-items-center p-3 icon-theme course rounded-circle fs-2">
                                        <span class="material-symbols-outlined">trip</span>
                                    </div>
                                </div>
                                <div class="col-12 card-title text-center">
                                    <h5 class="my-2">Career Devlopment</h5>
                                    <p class="text-muted">7 Courses</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="card h-100 p-3 card-hover">
                                <div class="col-12 d-flex justify-content-center align-items-center my-2">
                                    <div
                                        class="d-flex justify-content-center align-items-center p-3 icon-theme course rounded-circle fs-2">
                                        <i class="fa-solid fa-language"></i>
                                    </div>
                                </div>
                                <div class="col-12 card-title text-center">
                                    <h5 class="my-2">Language</h5>
                                    <p class="text-muted">5 Courses</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="card h-100 p-3 card-hover">
                                <div class="col-12 d-flex justify-content-center align-items-center my-2">
                                    <div
                                        class="d-flex justify-content-center align-items-center p-3 icon-theme course rounded-circle fs-2">
                                        <i class="fa-solid fa-code"></i>
                                    </div>
                                </div>
                                <div class="col-12 card-title text-center">
                                    <h5 class="my-2">Programming</h5>
                                    <p class="text-muted">9 Courses</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="card h-100 p-3 card-hover">
                                <div class="col-12 d-flex justify-content-center align-items-center my-2">
                                    <div
                                        class="d-flex justify-content-center align-items-center p-3 icon-theme course rounded-circle fs-2">
                                        <i class="fa-solid fa-palette"></i>
                                    </div>
                                </div>
                                <div class="col-12 card-title text-center">
                                    <h5 class="my-2">Creative Arts</h5>
                                    <p class="text-muted">4 Courses</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 d-flex justify-content-center align-items-center mt-5 p-3">
                        <a href="courses.php"><button class="btn p-2 px-5 rounded-pill text-white text-deconration-none" style="background:#4CAF50;">View All
                            Course</button></a>
                    </div>
                </div>
            </div>
        </section>

        <!-- our success Stories section starts here -->
        <section class="stories" style="background: #fafafa;">
            <div class="container-fluid p-lg-5 p-3">
                <div class="row">
                    <div class="col-12 p-2 mb-4 mt-3">
                        <h2 class="text-center fw-bold mb-2">What Our Students Say</h2>
                        <p class="text-muted text-center">Real experiences from real students who transformed their
                            lives through education.</p>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-12 col-md-4">
                        <div class="card h-100 shadow-lg p-2 p-md-3 rounded-4 card-hover">
                            <div class="row">
                                <div class="col-12">
                                    <h1><i class="fa-solid fa-quote-left green-color"></i></h1>
                                </div>
                                <div class="col-12">
                                    <i class="fa-solid fa-star text-warning"></i>
                                    <i class="fa-solid fa-star text-warning"></i>
                                    <i class="fa-solid fa-star text-warning"></i>
                                    <i class="fa-solid fa-star text-warning"></i>
                                    <i class="fa-solid fa-star text-warning"></i>
                                </div>
                                <div class="col-12 p-3">
                                    <p class="muter-color fst-italic text-muted">Shiksha Setu changed my life
                                        completely. Coming from a village where quality education seemed like a distant
                                        dream, this platform gave me the tools to compete with the best. I am now
                                        pursuing engineering at a top college.</p>
                                </div>
                                <div class="d-flex align-items-center">
                                    <img src="assets/images/story2.jpg" alt="Ritika Kumar"
                                        class="rounded-circle me-3 img-fluid" width="45" height="45">
                                    <div>
                                        <h6 class="mb-0 fw-semibold">Ruchika Kumar</h6>
                                        <small class="text-muted">Student, Bihar</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card h-100 shadow-lg p-2 p-md-3 rounded-4 card-hover">
                            <div class="row">
                                <div class="col-12">
                                    <h1><i class="fa-solid fa-quote-left green-color"></i></h1>
                                </div>
                                <div class="col-12">
                                    <i class="fa-solid fa-star text-warning"></i>
                                    <i class="fa-solid fa-star text-warning"></i>
                                    <i class="fa-solid fa-star text-warning"></i>
                                    <i class="fa-solid fa-star text-warning"></i>
                                    <i class="fa-solid fa-star text-warning"></i>
                                </div>
                                <div class="col-12 p-3">
                                    <p class="muter-color fst-italic text-muted">As a working mother, I had
                                        almost given up on my dreams of learning English. The flexible courses and
                                        supportive community here helped me achieve fluency. I recently got promoted at
                                        work thanks to my improved communication skills.</p>
                                </div>
                                <div class="d-flex align-items-center">
                                    <img src="assets/images/story3.jpg" alt="Ritika Kumar"
                                        class="rounded-circle me-3 img-fluid" width="45" height="45">
                                    <div>
                                        <h6 class="mb-0 fw-semibold">Priya Sharma </h6>
                                        <small class="text-muted">Working Professional, Delhi</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card h-100 shadow-lg p-2 p-md-3 rounded-4 card-hover">
                            <div class="row">
                                <div class="col-12">
                                    <h1><i class="fa-solid fa-quote-left green-color"></i></h1>
                                </div>
                                <div class="col-12">
                                    <i class="fa-solid fa-star text-warning"></i>
                                    <i class="fa-solid fa-star text-warning"></i>
                                    <i class="fa-solid fa-star text-warning"></i>
                                    <i class="fa-solid fa-star text-warning"></i>
                                    <i class="fa-solid fa-star text-warning"></i>
                                </div>
                                <div class="col-12 p-3">
                                    <p class="muter-color fst-italic text-muted">The digital skills courses on Shiksha
                                        Setu helped me start my own small business. The best part? Everything is
                                        completely free and taught by amazing volunteer teachers who genuinely care
                                        about your success.</p>
                                </div>
                                <div class="d-flex align-items-center">
                                    <img src="assets/images/story1.jpg" alt="Ritika Kumar"
                                        class="rounded-circle me-3 img-fluid" width="45" height="45">
                                    <div>
                                        <h6 class="mb-0 fw-semibold">Amit Patel</h6>
                                        <small class="text-muted">Entrepreneur, Gujarat</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- our success stories section over here -->
    </main>

    <!-- footer section -->
    <?php include 'includes/footer.php'; ?>


</body>
</html>