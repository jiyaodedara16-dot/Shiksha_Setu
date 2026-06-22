<?php
    session_start();
    include "config/config.php";

    // check login
    if(!isset($_SESSION['user'])){
        header("Location: login.php");
        exit();
    }

    // get email from session
    $email = $_SESSION['user'];

    // fetch user data
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){
        $user = mysqli_fetch_assoc($result);
        $user_id = $user['id'];

        $query = mysqli_query($conn, "SELECT courses.* FROM courses JOIN enrollments ON courses.course_id = enrollments.course_id WHERE enrollments.user_id = '$user_id'");
    } else {
        echo "User not found";
        exit();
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
    <link rel="stylesheet" href="assets/css/dashboard.css">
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
        <section class="section mt-5">
            <div class="container-md p-4 profile-card">
                <div class="avatar">
                        <i class="bi bi-person fs-2"></i>
                </div>
                <div class="profile-info">
                    <h2>Hello, <?php echo ucwords($user['full_name']); ?></h2>
                    <div class="info">
                        <i class="bi bi-envelope"></i>
                        <span><?php echo ucwords($user['email']); ?></span>
                    </div>
                    <div class="info">
                        <i class="bi bi-telephone"></i>
                        <span>+91 <?php echo ucwords($user['mobile']); ?></span>
                    </div>
                </div>
            </div>
        </section>
        <section class="continue-course">
            <div class="container-fluid p-5">
                <div class="left">
                    <div class="section-header">
                        <div class="icon"><i class="bi bi-stars"></i></div>
                        <h2>Enrolled Courses</h2>
                        <p>Discover our latest courses and expand your skills</p>
                    </div>
                    <div class="row g-4">
                        <?php 
                        if(mysqli_num_rows($query) > 0){
                            while($row = mysqli_fetch_assoc($query)) { 
                                ?>
                            <div class="col-4">
                                <div class="card">
                                    <div class="card-top">
                                        <span class="badge">Enrolled course</span>
                                        <img src='<?php echo $row['image']; ?>' class="card-img-top img-fluid h-100">
                                    </div>
                                    <div class="card-body">
                                        <h3><?php echo $row ['title']; ?></h3>
                                        <p><?php echo $row ['discription']; ?></p>

                                        <a href="#" class="continue-learning-btn">Continue Learning</a>
                                    </div>
                                </div>
                            </div>
                            <?php } ?>
                        <?php }else { ?>
                            <div class="card w-50 rounder bg-light align-center p-3">
                                <div class="text-center text-muted"><p>You have not enrolled yet in any courses!</p></div>
                            </div>
                            
                        <?php } ?>
                    </div>
                </div>
                <div class="right">
                    <div class="reminder">
                        <div class="reminder-header">
                            <h3>Upcoming Reminders</h3>
                        </div>
                        <?php
                            $reminder_sql = "SELECT c.title,c.teacher,c.date,r.created_at FROM reminders r JOIN comming_courses c ON r.course_id = c.id WHERE r.user_id = '$user_id' ORDER BY r.created_at DESC";
                            
                            $reminder_result = mysqli_query($conn, $reminder_sql);
                            if(mysqli_num_rows($reminder_result) > 0){
                                while($row = mysqli_fetch_assoc($reminder_result)){
                        ?>
                        <div class="item">
                            <div class="item-icon"><i class="bi bi-book"></i></div>
                            <div class="item-text">
                                <?php echo $row['title']; ?><br>
                                <small><?php echo date("F d, Y", strtotime($row['date'])); ?></small>
                            </div>
                            <span class="status upcoming">Upcoming</span>
                        </div>
                        <?php
                            }
                        }else{
                            echo "<p class='text-start text-muted'>No reminders yet</p>";
                        }
                        ?>
                    </div>

                </div>
            </div>
        </section>
        <form action="logout.php" method="post">
            <div class="logout py-4">
                <button type="submit" name="logout"><i class="bi bi-box-arrow-right"></i> Logout</button>
            </div>
        </form>
    </main>

    <!-- footer section -->
     <?php include 'includes/footer.php'; ?>

    
</body>
</html>