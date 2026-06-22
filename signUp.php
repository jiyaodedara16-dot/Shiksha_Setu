
<?php
$states = [
    "Select State",
    "Andhra Pradesh",
    "Arunachal Pradesh",
    "Assam",
    "Bihar",
    "Chhattisgarh",
    "Goa",
    "Gujarat",
    "Haryana",
    "Himachal Pradesh",
    "Jharkhand",
    "Karnataka",
    "Kerala",
    "Madhya Pradesh",
    "Maharashtra",
    "Manipur",
    "Meghalaya",
    "Mizoram",
    "Nagaland",
    "Odisha",
    "Punjab",
    "Rajasthan",
    "Sikkim",
    "Tamil Nadu",
    "Telangana",
    "Tripura",
    "Uttar Pradesh",
    "Uttarakhand",
    "West Bengal"
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="assets/images/logo.jpeg" type="image/x-icon">
    <title>Shiksha Setu</title>
    <link rel="stylesheet" href="assets/css/signUpCss.css">
        <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
     <script src="https://www.google.com/recaptcha/api.js"></script>
     <style>
        .captcha-wrapper{
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 20px 0;
        }

        .g-recaptcha{
            transform-origin: center;
        }
     </style>
     <script>
        function enableCaptcha(){
            document.getElementById("signUp").disabled = false;
        }
     </script>
</head>
<body>

<div class="container">
    
    <!-- LEFT SIDE -->
    <div class="left">
        <div class="overlay">
            <h1>Empowering Every Dream Through Education</h1>
            <p>
                Join Shiksha Setu and become part of a mission that transforms lives 
                through accessible learning, mentorship, and digital education support.
            </p>

            <ul>
                <div class="listDiv">
                    <div class="listIcon"><i class="bi bi-book"></i></div>
                    <li>Learn from expert volunteers</li>
                </div>
                <div class="listDiv">
                    <div class="listIcon"><i class="bi bi-people-fill"></i></div>
                    <li>Free community courses</li>
                </div>
                <div class="listDiv">
                    <div class="listIcon"><i class="bi bi-globe2"></i></div>
                    <li>Reach opportunities everywhere</li>
                </div>
            </ul>

            <div class="stats">
                <div class="box">
                    <h2>10,000+</h2>
                    <p>Learners</p>
                </div>
                <div class="box">
                    <h2>500+</h2>
                    <p>Villages Reached</p>
                </div>
                <div class="box">
                    <h2>100+</h2>
                    <p>Teachers</p>
                </div>
            </div>
        </div>
    </div>

    <!-- RIGHT SIDE -->
    <div class="right">
        <div class="header">
            <div class="headerTitle">
                <div class="logoImage">
                    <img src="assets/images/logo.jpeg" alt="">
                </div>
                <h2>Shiksha Setu</h2>
            </div>
            <div class="HeaderSub"><span>Continue your learning journey</span></div>
        </div>
        <div class="login-card">
            <h2>Create Account</h2>
            <p class="sub">Join thousands of learners transforming their future</p>
            <form id="signupForm">
                <label>Full Name</label>
                <input type="text" id="full_name" name="full_name" placeholder="Enter your full name">
                <div id="full_name_error" style="color:red;font-size:12px;margin-bottom:10px;"></div>
                
                <label>Email Address</label>
                <input type="email" id="email" name="email" placeholder="xyz@gmail.com">
                <div id="email_error" style="color:red;font-size:12px;margin-bottom:10px;"></div>
                
                <label>Mobile Number</label>
                <input type="text" id="mobile_no" name="mobile_no" placeholder="Enter your mobile no">
                <div id="mobile_error" style="color:red;font-size:12px;margin-bottom:10px;"></div>

                <label>State</label>
                <select id="state" name="state">
                    <?php
                    $selectedState = $state;
                    foreach ($states as $state) {
                        if($state == 'Select State' and $selectedState == 'Selected State'){
                            echo "<option value='$state' selected>$state</option>";
                        }else{
                            echo "<option value='$state'".($state == $selectedState? "selected": '').">$state</option>";
                        }
                    }
                    ?>
                </select>
                <div id="state_error" style="color:red;font-size:12px;margin-bottom:10px;"></div>

                <label>Password</label>
                <input type="password" id="password" name="password" placeholder="your password">
                <div id="password_error" style="color:red;font-size:12px;margin-bottom:10px;"></div>

                <label>Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter password">
                <div id="confirm_password_error" style="color:red;font-size:12px;margin-bottom:10px;"></div>
                
                <div class="g-recaptcha captcha-wrapper" data-sitekey="6Lf8-BwtAAAAAFm86Q3RDa0kUswGg2VUj8G7p9Un" data-callback='enableCaptcha'></div>

                <div id="captcha_error" style="color:red;font-size:12px;"></div>
                <div id="success_msg" style="color:green;margin-bottom:10px;"></div>
                <button type="submit" name="signupBtn" id="signUp" disabled="disabled">Sign Up</button>
            </form>

            <p class="bottom">Already have an account? <a href="login.php">Sign In</a></p>

        </div>
    </div>

</div>

<script>
function enableCaptcha(){
    document.getElementById("signUp").disabled = false;
}

document.getElementById("signupForm").addEventListener("submit", async function(e){

    e.preventDefault();

    // clear old messages
    document.getElementById("full_name_error").innerHTML = "";
    document.getElementById("email_error").innerHTML = "";
    document.getElementById("mobile_error").innerHTML = "";
    document.getElementById("state_error").innerHTML = "";
    document.getElementById("password_error").innerHTML = "";
    document.getElementById("confirm_password_error").innerHTML = "";
    document.getElementById("success_msg").innerHTML = "";

    const formData = {
        full_name: document.getElementById("full_name").value,
        email: document.getElementById("email").value,
        mobile_no: document.getElementById("mobile_no").value,
        state: document.getElementById("state").value,
        password: document.getElementById("password").value,
        confirm_password: document.getElementById("confirm_password").value,
        captcha: grecaptcha.getResponse()
    };

    try{
        if(formData.captcha === ""){
            document.getElementById("captcha_error").innerHTML =
            "Please verify that you are not a robot";
            return;
        }

        let response = await fetch("api/register.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(formData)
        });

        let text = await response.text();
        console.log(text);

        let data = JSON.parse(text);
        console.log(data);

        if(data.status){

            document.getElementById("success_msg").innerHTML =data.message;

            document.getElementById("signupForm").reset();

            window.location.href=data.redirect;

        }else{

            if(data.errors.full_name){
                document.getElementById("full_name_error").innerHTML =data.errors.full_name;
            }

            if(data.errors.email){
                document.getElementById("email_error").innerHTML =data.errors.email;
            }

            if(data.errors.mobile_no){
                document.getElementById("mobile_error").innerHTML =data.errors.mobile_no;
            }

            if(data.errors.state){
                document.getElementById("state_error").innerHTML =data.errors.state;
            }

            if(data.errors.password){
                document.getElementById("password_error").innerHTML =data.errors.password;
            }

            if(data.errors.confirm_password){
                document.getElementById("confirm_password_error").innerHTML =data.errors.confirm_password;
            }

            if(data.errors.captcha){
                document.getElementById("captcha_error").innerHTML =data.errors.captcha;
            }
            grecaptcha.reset();

        }

    }catch(e){

        console.log(e);
        alert("API Error");

    }

});

</script>
</body>
</html>