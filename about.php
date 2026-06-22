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

<!-- 
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet"> -->
    <title>Shiksha Setu</title>
</head>
<body>
    <!-- header section -->
    <?php include 'includes/header.php'; ?>

    <!-- main section -->
         <main class="margin-top">
        <section>
            <div class="container p-lg-5 p-3">
                <div class="row">
                    <div class="col-12 text-center fw-bold">
                        <h4>Known About Shiksha Setu</h4>
                        <h5 class="muter-color my-3 line fw-lighter">We are dedicated to making education accessible,
                            affordable, and transformative for everyone, everywhere. Our mission is to break down
                            barriers and create opportunities through the power of learning.</h>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <div class="container p-lg-5 p-3 about">
                <div class="row g-4">
                    <div class="col-lg-4 col-12">
                        <div class="card p-3 h-100 card-hover card-radius">
                                <div class="col-12 d-flex justify-content-center align-items-center my-2">
                                    <div class="d-flex justify-content-center align-items-center p-3 icon-theme rounded-circle fs-2 "
                                        style="background: oklch(0.962 0.044 156.743);color: oklch(0.627 0.194 149.214);">
                                        <i class="bi bi-eye fs-1"></i>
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
                    <div class=" col-lg-4 col-12">
                        <div class="card p-3 h-100 card-hover card-radius">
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
                    <div class="col-lg-4 col-12">
                        <div class="card p-3 h-100 card-hover card-radius">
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
        </section>

        <section>
            <div class="container-fluid p-lg-5 p-3">
                <div class="row">
                    <div class="col-12 p-3 ">
                        <h2 class="my-3 text-center fw-semibold">Our Story</h2>
                    </div>
                    <div class="col-12 col-lg-6 line my-3 p-md-5 p-3 order-lg-1 order-2" style="text-align: justify;">
                        <p>Shiksha Setu was born from a simple yet powerful idea: education should be a right, not a
                            privilege. Founded in 2020 by a group of passionate educators and technologists, we
                            recognized that millions of eager learners were being left behind due to financial
                            constraints and lack of access to quality educational resources.</p>
                        <p>Our journey began in a small room with just three volunteers and a laptop. We started by
                            creating basic computer literacy courses for students in nearby villages. The response was
                            overwhelming. Students who had never touched a computer before were eagerly learning, asking
                            questions, and dreaming bigger.</p>
                        <p>Starting with just a handful of volunteers and a small collection of courses, we've grown
                            into a thriving community of learners, teachers, and supporters. Today, we reach thousands
                            of students across 25 states in India, providing them with the tools and knowledge they need
                            to build brighter futures.</p>
                        <p>Every day, we witness the transformative power of education. From students in remote villages
                            accessing their first computer course to working professionals upgrading their skills, from
                            mothers learning English to support their children's education to young entrepreneurs
                            starting their own businesses - Shiksha Setu is making a real difference in people's lives.
                        </p>
                        <p>But we're just getting started. Our vision extends beyond India's borders. We dream of a
                            world where geographical boundaries don't limit educational opportunities, where every
                            curious mind has access to knowledge, and where learning is a lifelong journey available to
                            all.</p>
                    </div>
                    <div class="col-12 col-lg-6 d-flex justify-content-center align-items-center order-1 order-lg-2">
                        <img src="assets/images/journey story.jpg" alt="our story image"
                            class="img-fluid rounded shadow-lg w-75">
                    </div>
                </div>

            </div>
        </section>

        <section>
            <div class="container p-lg-5 p-3 my-5 card-radius our-impact"
                style="background: linear-gradient(to right, #00b54a, #0099cc, #0066ff);">
                <div class="row">
                    <div class="col-12 text-center text-white fw-bold p-3 my-3">
                        <h2>Our Impact</h2>
                        <p class="my-3 fw-lighter">Measurable results that demonstrate the power of accessible
                            education.</p>
                    </div>
                </div>
                <div class="row g-4">
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card h-100 shadow-lg p-3 card-radius">
                            <div class="col-12 d-flex justify-content-center align-items-center my-2 ">
                                <div
                                    class="d-flex justify-content-center align-items-center p-3 icon-theme bg-white course rounded-circle fs-2">
                                    <i class="fa-solid fa-arrow-trend-up fs-1"></i>
                                </div>
                            </div>
                            <div class="col-12 card-title text-light text-center">
                                <p class="my-3">92%</p>
                                <h5 class="my-2">Course Completion Rate</h5>
                                <p class=" mt-2">Our student show exeptional commitment</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card h-100 shadow-lg p-3 card-radius">
                            <div class="col-12 d-flex justify-content-center align-items-center my-2 ">
                                <div
                                    class="d-flex justify-content-center align-items-center p-3 icon-theme bg-white course rounded-circle fs-2">
                                    <i class="fa-solid fa-award"></i>
                                </div>
                            </div>
                            <div class="col-12 card-title text-light text-center">
                                <p class="my-3">50,000+</p>
                                <h5 class="my-2">Certificates Issued</h5>
                                <p class=" mt-2">Recognized Achievement and skills</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card h-100 shadow-lg p-3 card-radius">
                            <div class="col-12 d-flex justify-content-center align-items-center my-2 ">
                                <div
                                    class="d-flex justify-content-center align-items-center p-3 course icon-theme bg-white rounded-circle fs-2">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>
                            </div>
                            <div class="col-12 card-title text-light text-center">
                                <p class="my-3">500+</p>
                                <h5 class="my-2">Villages Reached</h5>
                                <p class="mt-2">Bringing education to remote areas</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card h-100 shadow-lg p-3 card-radius">
                            <div class="col-12 d-flex justify-content-center align-items-center my-2 ">
                                <div
                                    class="d-flex justify-content-center align-items-center p-3 icon-theme course bg-white rounded-circle fs-2">
                                    <i class="bi bi-stopwatch fs-1"></i>
                                </div>
                            </div>
                            <div class="col-12 card-title text-light text-center">
                                <p class="my-3">250,000+</p>
                                <h5 class="my-2">Learning Hours</h5>
                                <p class=" mt-2">Total time invested in education</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section style="background: #fafafa;">
            <div class="container-fluid p-lg-5 p-3">
                <div class="row">
                    <div class="col-12 text-center p-3 my-3">
                        <h2>Awards & Recognition</h2>
                        <p class="my-3 fw-lighter">Our commitment to educational excellence has been recognized by
                            leading organizations and communities across India.</p>
                    </div>
                </div>
                <div class="row g-4 achieve pb-5">
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card h-100 shadow-lg p-3 card-radius card-hover ">
                            <div class="col-12 d-flex justify-content-center align-items-center my-2 ">
                                <div
                                    class="d-flex justify-content-center align-items-center p-3 icon-theme achiv-card rounded-circle fs-2">
                                    <i class="fa-solid fa-trophy"></i>
                                </div>
                            </div>
                            <div class="col-12 card-title text-center">
                                <p class="my-3">2024</p>
                                <h5 class="my-2 fw-normal">Best EdTech Initiative 2024</h5>
                                <p class="text-primary">National Education Awards</p>
                                <p class="muter-color mt-2">Recognized for innovative approach to accessible education
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card h-100 shadow-lg p-3 card-hover card-radius ">
                            <div class="col-12 d-flex justify-content-center align-items-center my-2 ">
                                <div
                                    class="d-flex justify-content-center align-items-center p-3 icon-theme achiv-card rounded-circle fs-2">
                                    <i class="fa-solid fa-award fs-1"></i>
                                </div>
                            </div>
                            <div class="col-12 card-title text-center">
                                <p class="my-3">2024</p>
                                <h5 class="my-2 fw-normal">Socail Impact Award</h5>
                                <p class="text-primary">India NGO Award</p>
                                <p class="muter-color mt-2">Honored for empowering over 10,000 underprivileged students
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card h-100 shadow-lg p-3 card-radius card-hover ">
                            <div class="col-12 d-flex justify-content-center align-items-center my-2 ">
                                <div
                                    class="d-flex justify-content-center align-items-center p-3 icon-theme achiv-card rounded-circle fs-2">
                                    <i class="fa-solid fa-medal"></i>
                                </div>
                            </div>
                            <div class="col-12 card-title text-center">
                                <p class="my-3">2023</p>
                                <h5 class="my-2 fw-normal">Digital Learning Excellence</h5>
                                <p class="text-primary">EDTech India Summit</p>
                                <p class="muter-color mt-2">Awarded for outstanding digital learning platform</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card h-100 shadow-lg p-3 card-hover card-radius ">
                            <div class="col-12 d-flex justify-content-center align-items-center my-2 ">
                                <div
                                    class="d-flex justify-content-center align-items-center p-3 icon-theme achiv-card rounded-circle fs-2">
                                    <i class="fa-regular fa-star"></i>
                                </div>
                            </div>
                            <div class="col-12 card-title text-center">
                                <p class="my-3">2023</p>
                                <h5 class="my-2 fw-normal">Community Choice Award</h5>
                                <p class="text-primary">Education India Expo</p>
                                <p class="muter-color mt-2">Recognized for innovative approach to accessible education
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <div class="container p-lg-5 p-3 my-5">
                <div class="row">
                    <div class="col-12 text-center p-3 my-3">
                        <h2>Meet Our Team</h2>
                        <p class="my-3 fw-lighter">Dedicated professionals working together to make education accessible
                            and transformative.</p>
                    </div>
                </div>
                <div class="row g-4 my-3 team">
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="card h-100 shadow-lg card-hover">
                            <img src="assets/images/bharti.png" class="card-img-top img-fluid h-100">
                            <div class="card-body">
                                <div class="card-title">
                                    <h5 class="my-2">Bharti Odedara</h5>
                                    <p class="fw-lighter" style="color: #00a63e;">Founder</p>
                                </div>
                                <div class="card-text">
                                    <p class="text-muted">Former professor with 20+ years in education. Passionate about
                                        making quality learning accessible to all.</p>
                                    <i class="fa-brands fa-linkedin-in muter-color me-2"></i><i
                                        class="fa-regular fa-envelope muter-color"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="card h-100 shadow-lg card-hover">
                            <img src="assets/images/jiya.png" class="card-img-top img-fluid h-100">
                            <div class="card-body">
                                <div class="card-title">
                                    <h5 class="my-2">Jiya Odedara</h5>
                                    <p class="fw-lighter" style="color: #00a63e;">CEO</p>
                                </div>
                                <div class="card-text">
                                    <p class="text-muted">Education expert with a focus on digital learning
                                        methodologies and student engagement.</p>
                                    <i class="fa-brands fa-linkedin-in muter-color me-2"></i><i
                                        class="fa-regular fa-envelope muter-color"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="card h-100 shadow-lg card-hover">
                            <img src="assets/images/dia-images.jpeg" class="card-img-top img-fluid h-100 ">
                            <div class="card-body">
                                <div class="card-title">
                                    <h5 class="my-2">Diya Odedara</h5>
                                    <p class="fw-lighter" style="color: #00a63e;">Founder</p>
                                </div>
                                <div class="card-text">
                                    <p class="text-muted">Tech innovator dedicated to building accessible platforms for
                                        learners in rural areas.</p>
                                    <i class="fa-brands fa-linkedin-in muter-color me-2"></i><i
                                        class="fa-regular fa-envelope muter-color"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <div class="container p-lg-5 p-3 my-5">
                <div class="row">
                    <div class="col-12 text-center p-3 my-3">
                        <h2>Frequently Asked Questions</h2>
                        <p class="my-3 fw-lighter">Got questions? We've got answers! Find everything you need to know
                            about Shiksha Setu.</p>
                    </div>
                    <div class="col-12">
                        <div class="accordion accordion-flush" id="accordion">
                            <div class="accordion-item shadow-lg my-3">
                                <h2 class="accordion-header p-2">
                                    <button
                                        class="accordion-button collapsed d-flex justify-content-start align-items-center"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#quaOne">
                                        <span>Is Shiksha Setu really Free?</span>
                                    </button>
                                </h2>
                                <div id="quaOne" class="accordion-collapse collapse" data-bs-parent="#accordion">
                                    <div class="accordion-body px-md-5 my-md-2 p-2 line">
                                        <p class="muter-color">Yes! All our courses are completely free. We believe
                                            education should be accessible to everyone, regardless of their financial
                                            situation. Our platform is supported by donations and partnerships with
                                            educational organizations.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item shadow-lg my-3">
                                <h2 class="accordion-header p-2">
                                    <button
                                        class="accordion-button collapsed d-flex justify-content-start align-items-center"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#quaTwo">
                                        <span>Do I get a certificate after completing a course?</span>
                                    </button>
                                </h2>
                                <div id="quaTwo" class="accordion-collapse collapse" data-bs-parent="#accordion">
                                    <div class="accordion-body px-md-5 my-md-2 p-2 line">
                                        <p class="muter-color">Yes, upon successful completion of a course, you will
                                            receive a verified digital certificate that you can share on LinkedIn, add
                                            to your resume, or use for academic credit at partner institutions.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item shadow-lg my-3">
                                <h2 class="accordion-header p-2">
                                    <button
                                        class="accordion-button collapsed d-flex justify-content-start align-items-center"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#quaThree">
                                        <span>What are the prerequisites for taking courses?</span>
                                    </button>
                                </h2>
                                <div id="quaThree" class="accordion-collapse collapse" data-bs-parent="#accordion">
                                    <div class="accordion-body px-md-5 my-md-2 p-2 line">
                                        <p class="muter-color">Most of our courses are designed for beginners and have
                                            no prerequisites. For advanced courses, we clearly mention any required
                                            background knowledge or skills in the course description.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item shadow-lg my-3">
                                <h2 class="accordion-header p-2">
                                    <button
                                        class="accordion-button collapsed d-flex justify-content-start align-items-center"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#quaFour">
                                        <span>Can I Learnt at my own pace?</span>
                                    </button>
                                </h2>
                                <div id="quaFour" class="accordion-collapse collapse" data-bs-parent="#accordion">
                                    <div class="accordion-body px-md-5 my-md-2 p-2 line">
                                        <p class="muter-color">Absolutely! Our courses are self-paced, allowing you to
                                            learn whenever and wherever it suits you. You can pause, rewind, and revisit
                                            lessons as many times as you need.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item shadow-lg my-2">
                                <h2 class="accordion-header p-2">
                                    <button
                                        class="accordion-button collapsed d-flex justify-content-start align-items-center"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#quaFive">
                                        <span>Are Your Courses availbale in languages other than English?</span>
                                    </button>
                                </h2>
                                <div id="quaFive" class="accordion-collapse collapse" data-bs-parent="#accordion">
                                    <div class="accordion-body px-md-5 my-md-2 p-2 line">
                                        <p class="muter-color">Yes! We offer courses in Hindi, Tamil, Telugu, Bengali, Marathi, and several other regional languages. We are continuously working to add more language options to make education accessible to everyone.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item shadow-lg my-3">
                                <h2 class="accordion-header p-2">
                                    <button
                                        class="accordion-button collapsed d-flex justify-content-start align-items-center"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#quasix">
                                        <span>How can i get help if I am stuck on a topic?</span>
                                    </button>
                                </h2>
                                <div id="quasix" class="accordion-collapse collapse" data-bs-parent="#accordion">
                                    <div class="accordion-body px-md-5 my-md-2 p-2 line">
                                        <p class="muter-color">We have a vibrant community forum where students and instructors help each other. You can also reach out to course mentors, join study groups, or attend live Q&A sessions scheduled regularly.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item shadow-lg my-3">
                                <h2 class="accordion-header p-2">
                                    <button
                                        class="accordion-button collapsed d-flex justify-content-start align-items-center"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#quaseven">
                                        <span>How can i download course materails for offline learning?</span>
                                    </button>
                                </h2>
                                <div id="quaseven" class="accordion-collapse collapse" data-bs-parent="#accordion">
                                    <div class="accordion-body px-md-5 my-md-2 p-2 line">
                                        <p class="muter-color">Yes! Our mobile app allows you to download video lectures, reading materials, and assignments for offline access. This is especially helpful for learners in areas with limited internet connectivity.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item shadow-lg my-3">
                                <h2 class="accordion-header p-2">
                                    <button
                                        class="accordion-button collapsed d-flex justify-content-start align-items-center"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#quaeight">
                                        <span>How can i support Shiksha setu?</span>
                                    </button>
                                </h2>
                                <div id="quaeight" class="accordion-collapse collapse" data-bs-parent="#accordion">
                                    <div class="accordion-body px-md-5 my-md-2 p-2 line">
                                        <p class="muter-color">You can support us by volunteering as a mentor, donating to help us reach more students, spreading the word about our mission, or partnering with us if you represent an organization. Every contribution makes a difference!</p>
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
</body>
</html>