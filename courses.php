<?php
    session_start();
    include 'config/config.php';
    $success=false;

    if(isset($_POST['s_course_btn'])){
        if(!isset($_SESSION['user'])){
            header("Location: login.php");
            exit();
        }
        else{
            $s_course=trim($_POST['s_course']);
            $username=$_SESSION['user'];
            if(empty($s_course)) {
                echo "<script>alert('Suggested Course is Invalid!');</script>";
            } elseif(strlen($s_course) < 1) {
                echo "<script>alert('Suggested Course is Invalid!');</script>";
            } elseif(!preg_match("/^[a-zA-Z ]+$/", $s_course)) {
                echo "<script>alert('Suggested Course is Invalid!');</script>";
            }else{
                $s_course_result=mysqli_query($conn,"insert into suggest_course (sug_course,user) values ('$s_course','$username')");
                if($s_course_result){
                    $success=true;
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
    <?php include 'includes/header.php'; ?>

    <!-- main section -->
    <main style="background: #f8fafb;" class="pb-5">
    <!--intro & searchbar-->
    <section>
        <div class="container p-lg-5 p-3">
            <div class="row mt-5">
                <div class="col-12 text-center p-3 my-3">
                    <h2>Our Free Courses</h2>
                    <p class="muter-color my-3">
                        Access high-quality education for free. All our courses are designed to empower you with
                        knowledge and skills for a brighter future.
                    </p>
                </div>
                <div class="col-12 mt-2">
                    <form action="#" method="get">
                    <div class="d-flex align-items-center search-bar mx-2 ">
                        <div class="d-flex align-items-center justify-content-center"><i class="fa-solid fa-magnifying-glass fs-3"></i></div>
                        <input type="search" name="search" id="search" class="form-control " placeholder="Search courses by title or keyword" onKeyUp="searchCourse(this.value)" />
                        <input type="hidden" name="category" id="category" value="all">
                        <script>
                           function searchCourse(){

                                let search = document.getElementById("search").value;
                                let category = document.getElementById("category").value;

                                console.log(search);
                                console.log(category);
                                
                                let xhr = new XMLHttpRequest();

                                xhr.open(
                                    "GET",
                                    "searchCourse.php?course="+encodeURIComponent(search)+
                                    "&category="+encodeURIComponent(category),
                                    true
                                );

                                xhr.onreadystatechange = function (){
                                    if(xhr.readyState == 4 && xhr.status == 200){
                                        document.querySelector(".courses-card").innerHTML = xhr.responseText;
                                    }
                                }

                                xhr.send();
                            }
                        
                        </script>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <!--cards-->
    <section>
        <div class="container-fluid py-3 px-3 px-md-5">
            <div class="row subject g-3 px-md-5 px-3">
                <div class="col-12 col-md-4">
                    <div
                        class="card card-1 shadow-md h-100 d-flex align-items-center justify-content-between py-4 px-4 flex-row ">
                        <div>
                            <p class="mb-0">Total Courses</p>
                            <p class="mb-0" style="color: #00a63e;">50+</p>
                        </div>
                        <i class="fa-solid fa-arrow-trend-up fs-2" style="color: #00a63e;"></i>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div
                        class="card card-2 shadow-md h-100 d-flex align-items-center justify-content-between py-3 px-4 flex-row ">
                        <div>
                            <p class="mb-0">Active Learners</p>
                            <p class="mb-0" style="color: #155dfc;">10,000+</p>
                        </div>
                        <i class="fa-brands fa-leanpub fs-2" style="color: #155dfc;"></i>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div
                        class="card card-3 shadow-md h-100 d-flex align-items-center justify-content-between py-3 px-4 flex-row ">
                        <div>
                            <p class="mb-0">Certificates Issued</p>
                            <p class="mb-0" style="color: #9810fa;">15,000+</p>
                        </div>
                        <i class="fa-solid fa-certificate fs-2" style="color: #9810fa;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--subjects-->
    <section>
        <div class="container-fluid p-lg-5 p-3">
            <div class="row " >
                <div class="col-12 p-3 fw-light" id="course-section">
                    <p>Filter By Category</p>
                </div>
                <div class="col-12">
                    <ul class="nav nav-pills subject-nav category-list">
                        <li class="nav-item">
                            <a class="nav-link category-btn active" onclick="filter('all')" id="all">All Courses</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link category-btn" onclick="filter('computer skills')" id="computerskill">Computer Skills</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link category-btn" onclick="filter('languages')" id="language">Languages</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link category-btn" onclick="filter('Mathematics')" id="maths">Mathematics</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link category-btn" onclick="filter('Science')" id="science">Science</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link category-btn" onclick="filter('Career Development')" id="careerDev">Career Development</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link category-btn" onclick="filter('Creative art')" id="creativeArt">Creative Art</a>
                        </li>
                        <script>
                            function filter(category){
                                document.getElementById('category').value= category;
                                searchCourse();
                            }
                            const buttons = document.querySelectorAll('.category-btn');

                            buttons.forEach(button => {
                                button.addEventListener('click', () => {

                                    document.querySelector('.category-btn.active')
                                            .classList.remove('active');

                                    button.classList.add('active');

                                });
                            });         
                            window.onload = searchCourse;
                        </script>
                    </ul>
                </div>
                <div class="row mt-5 g-4 courses-card">
                
                </div>
            </div>
        </div>

    </section>

    <!--upcoming-->
    <section class="mx-lg-5 m-2 my-5">
        <div class="container-fluid p-lg-5 p-3 umcoming card-radius">
            <div class="row">
                <div class="col-12 d-flex justify-content-center align-items-center p-3">
                    <div class="circle p-4 d-flex justify-content-center align-items-center">
                        <i class="fa-solid fa-arrow-trend-up fs-1"></i>
                    </div>
                </div>
                <div class="col-12 text-center my-3">
                    <h2 class=" muter-color">Upcoming Courses</h2>
                    <p class="muter-color mt-2">Be the first to enroll in our exciting new courses launching soon.
                        Reserve your spot now!</p>
                </div>
            </div>
            <div class="row my-3 g-5 courseContainer">
                <?php $result= mysqli_query($conn, "select * from comming_courses");
                    while($row = mysqli_fetch_assoc($result)){ ?>
                        <div class="col-12 col-md-6">
                            <div class="card h-100 shadow-lg border-0 coming-up card-radius">
                                <div class="coming-top p-3">
                                    <div class="d-flex justify-content-between align-items-center ">
                                        <span class="badge p-2">Coming Soon</span>
                                        <div class="time"><i class="fa-regular fa-clock me-2"></i><?php echo $row['weeks'] ?> Weeks</div>
                                    </div>
                                </div>
                                <div class="card-body p-3 mt-3">
                                    <h5 class="fw-normal my-3"><?php echo $row['title'] ?></h5>
                                    <p class="muter-color">by <?php echo $row['teacher'] ?></p>
                                    <div class="my-3"><i class="fa-regular fa-calendar me-2 " style="color: #00a63e;"></i><span
                                            class="muter-color"><?php echo date("F d, Y", strtotime($row['date'])); ?></span></div>
                                    <div class="coming-badge pb-3">
                                        <span class="badge p-2 me-2"><?php echo $row['feature1'] ?></span>
                                        <span class="badge p-2 me-2"><?php echo $row['feature2'] ?></span>
                                        <span class="badge p-2"><?php echo $row['feature3'] ?></span>
                                    </div>
                                    <div class="register">
                                        <div class="col-12 p-3 d-flex align-items-center justify-content-between">
                                        <form action="notify.php" method="post">
                                            <p class="muter-color"><Span class="me-2" style="color: #00a63e;"><?php echo $row['registered'] ?></Span>Already
                                                Registered</p>
                                            <button type="submit" name="id" value="<?php echo $row['id']; ?>" class="btn rounded-pill"><i class="fa-solid fa-bell mx-2"></i>Notify
                                                Me</button>
                                        </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>                   
                  <?php  }  ?>

            </div>
        </div>
    </section>
    <!--ready to get join-->
    <section>
        <div class="container p-lg-5 p-3">
            <div class="row">
                <div class="col-12 join-msg">
                    <div class="card shadow-lg h-100">
                        <div class="numbers p-4">
                            <div class="row justify-content-center">
                                <div class="col-12 col-md-4 p-3 text-center">
                                    <div><i class="bi bi-file-text fs-1"></i>
                                    </div>
                                    <h4 class="text-light">12,000+</h4>
                                    <p>Certificates Earned</p>
                                </div>
                                <div class="col-12 col-md-4 p-3 text-center">
                                    <div><i class="fa-solid fa-users fs-1 my-3 "></i></div>
                                    <h4 class="text-light">88%</h4>
                                    <p>Completion Rate</p>
                                </div>
                                <div class="col-12 col-md-4 p-3 text-center">
                                    <div><i class="bi bi-stopwatch fs-1"></i>
                                    </div>
                                    <h4 class="text-light">6-8 Weeks</h4>
                                    <p>Average Time</p>
                                </div>
                            </div>
                        </div>
                        <div class="card-body py-4 px-md-5 px-2  text-center">
                            <p class="my-3">Ready To Start Your Journey?</p>
                            <span class="text-muted mb-3">Join thousands of learners who have transformed their careers
                                with our certificates. Start learning today and earn your first certificate within
                                weeks!</span>
                            <div class="my-4">
                                <button class="btn px-3 py-2 button rounded-pill mx-3 fw-bold">Browse Courses<i
                                        class="fa-solid fa-arrow-right mx-2"></i></button>
                                <button class="btn px-3 py-2 btn-outline-success rounded-pill fw-bold">View Sample
                                    Certificate<i class="fa-solid fa-arrow-right mx-2"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--suggest course-->
    <section>
        <div class="container p-lg-5 p-3">
            <div class="row">
                <div class="col-12 suggest p-lg-5 p-3 text-center">
                    <div class="row">
                        <div class="col-12">
                            <p>Can't Find What You're Looking For?</p>
                            <span class="text-light">We're constantly adding new courses based on student feedback and
                                industry demands. Let us know what you'd like to learn, and we'll work to make it
                                available.</span>
                            <form action="#" method="post">
                            <div class="mt-4 mb-3 d-flex align-items-center justify-content-center">
                                
                                <input type="text" name="s_course" class="form-control w-50 rounded-pill px-3 py-2"
                                    placeholder="Course Name">
                            </div>
                            <button type="submit" name="s_course_btn" class="btn rounded-pill px-3 py-2 my-3" id="liveToastBtn">Suggest Course</button>
                            <div class="toast-container position-fixed bottom-0 end-0 p-3">
                            <div id="liveToast" class="toast" role="alert" data-bs-toggle="tooltip" data-bs-placement="top">
                                <div class="toast-header">
                                    <img src="images/logo.jpeg" alt="shiksha setu" class="img-fluid rounded" height="30px"
                        width="30px" />
                                    <strong class="me-auto mx-3">Shiksha Setu</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                                </div>
                                <div class="toast-body text-secondary">Nice choice! Your course has been sent to our team. We’ll review it and add it to your learning list soon.</div>
                            </div>
                            </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <script src="js/bootstrap.bundle.min.js"></script>

</main>

<!-- footer section -->
 <?php include 'includes/footer.php'; ?>


<script src="assets/js/js/bootstrap.bundle.min.js"></script>
</body>
</html>