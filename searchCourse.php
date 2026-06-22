<?php
include 'config/config.php';

$coursename = isset($_GET['course'])? $_GET['course'] : '';
$categoryname = isset($_GET['category'])? $_GET['category'] : 'all';

$coursename = trim($coursename);
$categoryname = trim($categoryname);

$sql="select * from courses where 1";

if($categoryname != 'all'){
    $sql .= " and lable='$categoryname'";
}


if(!empty($coursename)){
    $sql .= " and (title LIKE '%$coursename%' or lable LIKE '%$coursename%')";
}

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){  ?>
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100 shadow-lg border-0">
                <div class="position-relative">
                    <img src="<?php echo $row['image']; ?>" class="card-img-top img-fluid h-100">
                    <div class="badge-container position-absolute d-flex align-items-center justify-content-between p-3">
                        <span class="badge bg-white text-dark border shadow-sm rounded-pill p-2 "><?php echo $row['language']; ?></span>
                        <span class="badge shadow-sm">
                            <i class="fa-solid fa-star text-warning me-2"></i><?php echo $row['rating']; ?>
                        </span>
                    </div>
                </div>
                <div class="card-body mt-3 px-4 py-3">
                    <span class="badge py-1 py-2  me-2"><?php echo $row['lable']; ?></span>
                    <h5 class="card-title my-4 fw-normal"><?php echo $row['title']; ?></h5>
                    <p class="muter-color my-4"><?php echo $row['discription']; ?></p>
                    <div class="d-flex align-items-center">
                        <div class="me-3"><i class="fa-regular fa-clock i1 me-2"></i>
                            <span class="muter-color"><?php echo $row['weeks']; ?> Weeks</span>
                        </div>
                        <div><i class="fa-solid fa-book i2 me-2"></i>
                            <span class="muter-color"><?php echo $row['modules']; ?> Modules</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center my-4 enrolBtns">
                        <form action="enroll.php" method="POST" class="d-flex align-items-center my-4">
                            <input type="hidden" name="course_id" value="<?php echo $row['course_id']; ?>">
                            <button name="enroll_Btn" type="submit" class="btn px-3 py-2 w-100 enrolBtn">Enroll Now</button>
                            <button class="d-flex justify-content-center align-items-center ms-2 rounded-circle play-container play-btn fs-2">
                                <i class="bi bi-play "></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
<?php
    }
}else {
    echo "<h4 class='text-center'>No courses found</h4>";
}



?>

                   
                                        
                                            
                                            
                                        </div>
                                    </div>

                            
                                
                                
                                    
                                    
                                    
                                    
                                        
                