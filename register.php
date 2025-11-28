<?php
// --- Database Connection ---
include 'db_connection.php'; // Make sure this file sets up $conn

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize input
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $username  = $conn->real_escape_string($_POST['username']);
    $email     = $conn->real_escape_string($_POST['email']);
    $phone     = $conn->real_escape_string($_POST['phone']);
    $password  = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // --- Password validation ---
    if ($password !== $confirm_password) {
        $message = "❌ Passwords do not match!";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // --- Handle photo upload ---
        $photo_path = NULL;
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
            $target_dir = "uploads/";
            if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }

            $filename = basename($_FILES["photo"]["name"]);
            $target_file = $target_dir . time() . "_" . $filename;

            if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
                $photo_path = $conn->real_escape_string($target_file);
            } else {
                $message = "❌ Error uploading photo.";
            }
        }

        // --- Check if username or email already exists ---
        $check = $conn->query("SELECT * FROM users WHERE username='$username' OR email='$email'");
        if ($check->num_rows > 0) {
            $message = "❌ Username or email already exists!";
        } else {
            // --- Insert into database ---
            $stmt = $conn->prepare("INSERT INTO users (full_name, username, email, phone, password, photo) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $full_name, $username, $email, $phone, $hashed_password, $photo_path);

            if ($stmt->execute()) {
                $message = "✅ Registration successful!";
            } else {
                $message = "❌ Error: " . $stmt->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <title>Ethiopian Green Tours Website</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Alex+Brush" rel="stylesheet">

    <link rel="stylesheet" href="css/open-iconic-bootstrap.min.css">
    <link rel="stylesheet" href="css/animate.css">
    
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="css/magnific-popup.css">

    <link rel="stylesheet" href="css/aos.css">

    <link rel="stylesheet" href="css/ionicons.min.css">

    <link rel="stylesheet" href="css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="css/jquery.timepicker.css">

    
    <link rel="stylesheet" href="css/flaticon.css">
    <link rel="stylesheet" href="css/icomoon.css">
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body>
    
  <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
    <div class="container">
      <a class="navbar-brand" href="index.php">Ethiopian Green Tours.</a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="oi oi-menu"></span> Menu
      </button>

      <div class="collapse navbar-collapse" id="ftco-nav">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item"><a href="index.php" class="nav-link">Home</a></li>
          <li class="nav-item"><a href="about.php"class="nav-link">About</a></li>
          <li class="nav-item"><a href="tour.php" class="nav-link">Tour</a></li>
          <li class="nav-item active"><a href="contact.php" class="nav-link">Contact</a></li>
          <li class="nav-item cta"><a href="login.php" class="nav-link"><span>login</span></a></li>
        </ul>
      </div>
    </div>
  </nav>
    <!-- END nav -->
    
    <div class="hero-wrap js-fullheight" style="background-image: url('images/bg_2.jpg');">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-center justify-content-center" data-scrollax-parent="true">
          <div class="col-md-9 ftco-animate text-center" data-scrollax=" properties: { translateY: '70%' }">
             <!-- Register Form -->
<center>
<form method="POST" action="register.php" enctype="multipart/form-data"
    style="background: linear-gradient(135deg, #d7f0d8 25%, #a9d6a7 100%);
           width: 340px; padding: 12px; border-radius: 10px;
           box-shadow: 0 6px 12px rgba(0,0,0,0.1); 
           font-family: Arial, sans-serif; color: #2c3e50; margin-top: 80px;">

    <h3 style="text-align: center; margin-bottom: 12px; color: #1b5e20; font-size: 18px;">User Registration</h3>

    <?php if (!empty($message)): ?>
        <p style="color: <?= strpos($message, 'successful') !== false ? 'green' : 'red' ?>;
                  text-align: center; font-weight: bold; margin-bottom: 8px; font-size: 13px;">
            <?= $message ?>
        </p>
    <?php endif; ?>

    <!-- Full Name -->
    <div style="display: flex; align-items: center; margin-bottom: 5px;">
        <label style="flex: 1; font-weight: bold; font-size: 12px;">Full Name:</label>
        <input type="text" name="full_name" required
               style="flex: 1.5; padding: 5px; border-radius: 4px; border: 1px solid #bbb; font-size: 13px;">
    </div>

    <!-- Username -->
    <div style="display: flex; align-items: center; margin-bottom: 5px;">
        <label style="flex: 1; font-weight: bold; font-size: 12px;">Username:</label>
        <input type="text" name="username" required
               style="flex: 1.5; padding: 5px; border-radius: 4px; border: 1px solid #bbb; font-size: 13px;">
    </div>

    <!-- Email -->
    <div style="display: flex; align-items: center; margin-bottom: 5px;">
        <label style="flex: 1; font-weight: bold; font-size: 12px;">Email:</label>
        <input type="email" name="email" required
               style="flex: 1.5; padding: 5px; border-radius: 4px; border: 1px solid #bbb; font-size: 13px;">
    </div>

    <!-- Phone -->
    <div style="display: flex; align-items: center; margin-bottom: 5px;">
        <label style="flex: 1; font-weight: bold; font-size: 12px;">Phone:</label>
        <input type="text" name="phone"
               style="flex: 1.5; padding: 5px; border-radius: 4px; border: 1px solid #bbb; font-size: 13px;">
    </div>

    <!-- Password -->
    <div style="display: flex; align-items: center; margin-bottom: 5px;">
        <label style="flex: 1; font-weight: bold; font-size: 12px;">Password:</label>
        <input type="password" name="password" required
               style="flex: 1.5; padding: 5px; border-radius: 4px; border: 1px solid #bbb; font-size: 13px;">
    </div>

    <!-- Confirm Password -->
    <div style="display: flex; align-items: center; margin-bottom: 5px;">
        <label style="flex: 1; font-weight: bold; font-size: 12px;">Confirm:</label>
        <input type="password" name="confirm_password" required
               style="flex: 1.5; padding: 5px; border-radius: 4px; border: 1px solid #bbb; font-size: 13px;">
    </div>

    <!-- Profile Photo -->
    <div style="display: flex; align-items: center; margin-bottom: 10px;">
        <label style="flex: 1; font-weight: bold; font-size: 12px;">Photo:</label>
        <input type="file" name="photo" accept="image/*"
               style="flex: 1.5; font-size: 12px;">
    </div>

    <!-- Buttons -->
    <div style="display: flex; gap: 6px;">
        <button type="submit"
            style="flex: 1; padding: 6px; background: #4caf50; color: white;
                   border: none; border-radius: 4px; font-size: 13px; font-weight: bold; cursor: pointer;"
            onmouseover="this.style.background='#388e3c'"
            onmouseout="this.style.background='#4caf50'">
            Register
        </button>

        <button type="reset"
            style="flex: 1; padding: 6px; background: #f44336; color: white;
                   border: none; border-radius: 4px; font-size: 13px; font-weight: bold; cursor: pointer;"
            onmouseover="this.style.background='#d32f2f'"
            onmouseout="this.style.background='#f44336'">
            Clear
        </button>
    </div>

    <p style="text-align: center; margin-top: 8px; font-size: 12px;">
        Already have an account? <a href="login.php" style="color: #2e7d32; font-weight: bold;">Login here</a>.
    </p>
</form>
</center>
		</div>
        </div>
      </div>
    </div>

		
    <footer class="ftco-footer ftco-bg-dark ftco-section">
      <div class="container">
        <div class="row mb-5">
          <div class="col-md">
            <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2">Ethiopian Green Tours</h2>
              <p>1. Far beyond the bustling cities and the well-trodden paths, deep within Ethiopia’s untouched landscapes, lies a world waiting to be explored — where every step tells a story, and every horizon whispers adventure.<br/>

					2. Hidden between ancient mountains and shimmering lakes, Ethiopian Green Tours guides you through a land where legends live and nature reigns, far from the ordinary and close to the heart of discovery.<br/>
					</p><ul class="ftco-footer-social list-unstyled float-md-left float-lft mt-5">
                <li class="ftco-animate"><a href="#"><span class="icon-twitter"></span></a></li>
                <li class="ftco-animate"><a href="#"><span class="icon-facebook"></span></a></li>
                <li class="ftco-animate"><a href="#"><span class="icon-instagram"></span></a></li>
              </ul>
            </div>
          </div>
          <div class="col-md">
            <div class="ftco-footer-widget mb-4 ml-md-5">
              <h2 class="ftco-heading-2">Information</h2>
              <ul class="list-unstyled">
                <li><a href="#" class="py-2 d-block">About</a></li>
                <li><a href="#" class="py-2 d-block">Service</a></li>
                <li><a href="#" class="py-2 d-block">Terms and Conditions</a></li>
                <li><a href="#" class="py-2 d-block">Become a partner</a></li>
                <li><a href="#" class="py-2 d-block">Best Price Guarantee</a></li>
                <li><a href="#" class="py-2 d-block">Privacy and Policy</a></li>
              </ul>
            </div>
          </div>
          <div class="col-md">
             <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2">Customer Support</h2>
              <ul class="list-unstyled">
                <li><a href="#" class="py-2 d-block">FAQ</a></li>
                <li><a href="#" class="py-2 d-block">Payment Option</a></li>
                <li><a href="#" class="py-2 d-block">Booking Tips</a></li>
                <li><a href="#" class="py-2 d-block">How it works</a></li>
                <li><a href="#" class="py-2 d-block">Contact Us</a></li>
              </ul>
            </div>
          </div>
          <div class="col-md">
            <div class="ftco-footer-widget mb-4">
            	<h2 class="ftco-heading-2">Have a Questions?</h2>
            	<div class="block-23 mb-3">
	              <ul>
	                <li><span class="icon icon-map-marker"></span><span class="text">Ethiopian Green Tours in Ethiopia</span></li>
	                <li><a href="#"><span class="icon icon-phone"></span><span class="text">+251965199622</span></a></li>
	                <li><a href="#"><span class="icon icon-envelope"></span><span class="text">yossefbir26@gmail.com</span></a></li>
	              </ul>
	            </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12 text-center">

            <p><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
  Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved | This Website is made with <i class="icon-heart" aria-hidden="true"></i> by <a href="https://colorlib.com" target="_blank">Ethiopian Green Tours</a>
  <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. --></p>
          </div>
        </div>
      </div>
    </footer>
    
  

  <!-- loader -->
  <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/></svg></div>


  <script src="js/jquery.min.js"></script>
  <script src="js/jquery-migrate-3.0.1.min.js"></script>
  <script src="js/popper.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/jquery.easing.1.3.js"></script>
  <script src="js/jquery.waypoints.min.js"></script>
  <script src="js/jquery.stellar.min.js"></script>
  <script src="js/owl.carousel.min.js"></script>
  <script src="js/jquery.magnific-popup.min.js"></script>
  <script src="js/aos.js"></script>
  <script src="js/jquery.animateNumber.min.js"></script>
  <script src="js/bootstrap-datepicker.js"></script>
  <script src="js/jquery.timepicker.min.js"></script>
  <script src="js/scrollax.min.js"></script>
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
  <script src="js/google-map.js"></script>
  <script src="js/main.js"></script>
    
  </body>
</html>