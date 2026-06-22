    <header>
        <nav class="navbar navbar-expand-lg fixed-top mb-5">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">
                    <img src="assets/images/logo.jpeg" alt="shiksha setu" class="img-fluid rounded" height="60px"
                        width="60px" />
                    <span class="fs-3 mt-lg-4 mx-2">Shiksha Setu</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar">
                    <i class="fa-solid fa-bars text-white fs-2"></i>
                </button>
                <div class="collapse navbar-collapse justify-content-end" id="navbar">
                    <ul class="navbar-nav d-flex underline">
                        <li class="nav-item mx-lg-2">
                            <a class="nav-link active" href="index.php">Home</a>
                        </li>
                        <li class="nav-item mx-lg-2">
                            <a class="nav-link" href="about.php">About us</a>
                        </li>
                        <li class="nav-item mx-lg-2">
                            <a class="nav-link" href="courses.php">Courses</a>
                        </li>
                        <li class="nav-item mx-lg-2">
                            <a class="nav-link" href="donate.php">Get involve</a>
                        </li>
                        <li class="nav-item mx-lg-2">
                            <a class="nav-link " href="success stories.php">Success Stories</a>
                        </li>
                        <li class="nav-item mx-lg-2">
                            <a class="nav-link" href="contact.php">Contact us</a>
                        </li>
                        <?php if(isset($_SESSION['user'])) { ?>
                            <!-- SHOW PROFILE ICON -->
                            <li class="nav-item mx-lg-2">
                                <a class="nav-link " href="dashboard.php">
                                    <div class=""><i class="bi bi-person-circle fs-5"></i></div>
                                </a>
                            </li>
                        <?php } else { ?>
                            <!-- SHOW LOGIN / SIGNUP -->
                            <li class="nav-item mx-lg-2"><a class="nav-link" href="signUp.php">Sign Up</a></li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>