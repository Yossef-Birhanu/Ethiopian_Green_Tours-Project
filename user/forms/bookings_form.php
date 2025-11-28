<?php 
// --- Session & DB Setup ---
include '../session_check.php'; 
include 'db_connection.php';

$username = $_SESSION['username'];
$message = "";

// --- Fetch user info ---
$stmt = $conn->prepare("SELECT username, email, phone, photo FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$photo = $user['photo'];
$email = $user['email']; 

// --- Handle booking form submission ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['first_name'])) {
    $firstName = $conn->real_escape_string($_POST['first_name']);
    $lastName = $conn->real_escape_string($_POST['last_name']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $email = $conn->real_escape_string($_POST['email']);
    $tour = $conn->real_escape_string($_POST['tour']);
    $amount = $conn->real_escape_string($_POST['amount']);
    $start_time = $conn->real_escape_string($_POST['start_time']);
    $end_time = $conn->real_escape_string($_POST['end_time']);
    $payment_method = $conn->real_escape_string($_POST['payment_method']);
    $notes = $conn->real_escape_string($_POST['notes']);
    
    // ✅ Also allow photo upload in booking form
    $photoFile = null;
    if (!empty($_FILES["user_photo"]["name"])) {
        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) { mkdir($uploadDir, 0777, true); }
        $photoFile = time() . "_" . basename($_FILES["user_photo"]["name"]);
        $uploadPath = $uploadDir . $photoFile;
        if (!move_uploaded_file($_FILES["user_photo"]["tmp_name"], $uploadPath)) {
            $photoFile = null;
        }
    }

    // Check if email already exists
    $checkEmail = $conn->query("SELECT * FROM bookings WHERE email='$email'");
    if ($checkEmail->num_rows > 0) {
        echo "<div style='background:#fff3cd;color:#856404;padding:10px;border-radius:5px;margin-top:100px;'>
                ❌ This email has already been used for a booking!
              </div>";
    } else {
        $sql = "INSERT INTO bookings 
                (first_name, last_name, phone, email, tour, amount, start_time, end_time, payment_method, notes, photo) 
                VALUES ('$firstName', '$lastName', '$phone', '$email', '$tour', '$amount', '$start_time', '$end_time', '$payment_method', '$notes', '$photoFile')";

        if ($conn->query($sql) === TRUE) {
            echo "<div style='background:#d4edda;color:#155724;padding:10px;border-radius:5px;margin:10px 0;'>
                    ✅ Booking Successful! $firstName, you booked <b>$tour</b> tour for <b>$$amount</b> 
                    from <b>$start_time</b> to <b>$end_time</b>.
                  </div>";
        } else {
            echo "<div style='background:#f8d7da;color:#721c24;padding:10px;border-radius:5px;margin:10px 0;'>
                    ❌ Error: " . $conn->error . "
                  </div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Ethiopian Green Tours User Dashboard</title>
    <meta
      content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
      name="viewport"
    />
    <link
      rel="icon"
      href="../assets/img/Josiadmin/green.jpg"
      type="image/x-icon"
    />

    <!-- Fonts and icons -->
    <script src="../assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
      WebFont.load({
        google: { families: ["Public Sans:300,400,500,600,700"] },
        custom: {
          families: [
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons",
          ],
          urls: ["../assets/css/fonts.min.css"],
        },
        active: function () {
          sessionStorage.fonts = true;
        },
      });
    </script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../assets/css/plugins.min.css" />
    <link rel="stylesheet" href="../assets/css/Josiadmin.min.css" />

    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link rel="stylesheet" href="../assets/css/demo.css" />
  </head>
  <body>
    <div class="wrapper">
      <!-- Sidebar -->
      <div class="sidebar" data-background-color="dark">
        <div class="sidebar-logo">
          <!-- Logo Header -->
          <div class="logo-header" data-background-color="dark">
            <a href="../index.php" class="logo">
              <img
                src="../assets/img/Josiadmin/green.jpg"
                alt="navbar brand"
                class="navbar-brand"
                height="80"
              />
            </a>
            <div class="nav-toggle">
              <button class="btn btn-toggle toggle-sidebar">
                <i class="gg-menu-right"></i>
              </button>
              <button class="btn btn-toggle sidenav-toggler">
                <i class="gg-menu-left"></i>
              </button>
            </div>
            <button class="topbar-toggler more">
              <i class="gg-more-vertical-alt"></i>
            </button>
          </div>
          <!-- End Logo Header -->
        </div>
        <div class="sidebar-wrapper scrollbar scrollbar-inner">
          <div class="sidebar-content">
            <ul class="nav nav-secondary">
              <li class="nav-item">
                <a
                  data-bs-toggle="collapse"
                  href="#dashboard"
                  class="collapsed"
                  aria-expanded="false"
                >
                  <i class="fas fa-home"></i>
                  <p>Dashboard</p>
                  <span class="caret"></span>
                </a>

              </li>
              <li class="nav-section">
                <span class="sidebar-mini-icon">
                  <i class="fa fa-ellipsis-h"></i>
                </span>
                <h4 class="text-section">Interesting</h4>
              </li>
			  
              <li class="nav-item active submenu">
                <a data-bs-toggle="collapse" href="#forms">
                  <i class="fas fa-pen-square"></i>
                  <p>Bookings</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse show" id="forms">
                  <ul class="nav nav-collapse">
                    <li class="active">
                      <a href="../forms/bookings_form.php">
                        <span class="sub-item">Booking Form</span>
                      </a>
                    </li>
                  </ul>
                </div>
              </li>
             

            </ul>
          </div>
        </div>
      </div>
      <!-- End Sidebar -->

      <div class="main-panel">
        <div class="main-header">
          <div class="main-header-logo">
            <!-- Logo Header -->
            <div class="logo-header" data-background-color="dark">
              <a href="../index.html" class="logo">
                <img
                  src="../assets/img/Josiadmin/logo_light.svg"
                  alt="navbar brand"
                  class="navbar-brand"
                />
              </a>
              <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                  <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                  <i class="gg-menu-left"></i>
                </button>
              </div>
              <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
              </button>
            </div>
            <!-- End Logo Header -->
          </div>
          <!-- Navbar Header -->
<nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom" style="padding:10px 20px; background:#4db6ac;">
  <div class="container-fluid" style="display:flex; align-items:center; justify-content:space-between;">
    
    <!-- Home Link -->
    <a href="../index.php" style="color:white; font-weight:bold; font-size:1.1rem; text-decoration:none; margin-right:20px;">Home</a>
    
    <!-- Topbar Items -->
    <ul class="navbar-nav topbar-nav ms-md-auto align-items-center" style="list-style:none; display:flex; margin:0; padding:0;">
      

      
      <!-- User Profile Dropdown -->
      <li class="nav-item topbar-user dropdown hidden-caret" style="position:relative;">
        <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#" aria-expanded="false" style="display:flex; align-items:center; color:white; text-decoration:none;">
          <div class="avatar-sm">
            <img src="<?php echo htmlspecialchars($photo ?: 'default.png'); ?>" alt="Profile Photo" class="avatar-img rounded-circle" style="width:40px; height:40px; object-fit:cover;" />
          </div>
          <span class="profile-username" style="margin-left:10px;">
            <span class="op-7">Hello,</span>
            <span class="fw-bold"><?php echo htmlspecialchars($username); ?></span>
          </span>
        </a>
        <ul class="dropdown-menu dropdown-user animated fadeIn" style="min-width:220px; padding:10px;">
          <div class="dropdown-user-scroll scrollbar-outer">
            <li>
              <div class="user-box" style="text-align:center;">
                <form method="POST" enctype="multipart/form-data">
                  <label for="photo-input">
                    <img src="<?= htmlspecialchars($user['photo'] ?: 'default.png') ?>" 
                         alt="Profile Photo"
                         style="cursor:pointer; border-radius:50%; width:80px; height:80px; object-fit:cover; margin-bottom:5px;">
                  </label>
                  <input type="file" id="photo-input" name="photo" style="display:none;" onchange="this.form.submit()">
                  <p style="font-size:0.75rem; color:#555; margin-bottom:5px;">Click on the photo to change</p>
                </form>
                <div class="u-text">
                  <h5 style="margin:5px 0;"><?php echo htmlspecialchars($username); ?></h5>
                  <p class="text-muted" style="margin:0; font-size:0.85rem;"><?php echo htmlspecialchars($email); ?></p>
                  <a href="../profile.php" class="btn btn-xs btn-secondary btn-sm" style="margin-top:5px; padding:4px 8px; display:inline-block;">View Profile</a>
                </div>
              </div>
            </li>
            <div class="dropdown-divider" style="margin:5px 0;"></div>
            <a class="dropdown-item" href="../logout.php" style="color:#333; display:block; padding:5px 10px; text-decoration:none;">Logout</a>
          </div>
        </ul>
      </li>

    </ul>

  </div>
</nav>

<!-- BOOKING FORM -->
<div style="background:#fff;padding:20px;border-radius:10px;max-width:800px;width:100%;box-shadow:0 4px 12px rgba(0,0,0,0.1);margin:auto;">
    <h2 style="text-align:center;margin-bottom:20px;color:#2d572c;">Tour Booking Form</h2>
<form method="POST" enctype="multipart/form-data" style="display:flex;flex-wrap:wrap;gap:20px;">

  <!-- Left Column -->
  <div style="flex:1;min-width:250px;">
    
    <div style="display:flex;align-items:center;margin-bottom:8px;">
      <label style="width:120px;font-weight:bold;">First Name</label>
      <input type="text" name="first_name" required 
             style="flex:1;padding:6px;border:1px solid #ccc;border-radius:6px;">
    </div>

    <div style="display:flex;align-items:center;margin-bottom:8px;">
      <label style="width:120px;font-weight:bold;">Phone</label>
      <input type="tel" name="phone" required 
             style="flex:1;padding:6px;border:1px solid #ccc;border-radius:6px;">
    </div>

    <div style="display:flex;align-items:center;margin-bottom:8px;">
      <label style="width:120px;font-weight:bold;">Select Tour</label>
      <select name="tour" id="tour" required 
              style="flex:1;padding:6px;border:1px solid #ccc;border-radius:6px;">
        <option value="">-- Choose --</option>
        <option value="Lalibela" data-price="120">Lalibela Historic Tour</option>
        <option value="Axum" data-price="100">Axum Ancient City Tour</option>
        <option value="Simien Mountains" data-price="150">Simien Mountains Hiking</option>
        <option value="Omo Valley" data-price="130">Omo Valley Cultural Tour</option>
        <option value="Awash Park" data-price="90">Awash National Park Safari</option>
      </select>
    </div>

    <div style="display:flex;align-items:center;margin-bottom:8px;">
      <label style="width:120px;font-weight:bold;">Start Date</label>
      <input type="datetime-local" name="start_time" id="start_time" required 
             style="flex:1;padding:6px;border:1px solid #ccc;border-radius:6px;">
    </div>

    <div style="display:flex;align-items:center;margin-bottom:8px;">
      <label style="width:120px;font-weight:bold;">Payment</label>
      <select name="payment_method" id="payment_method" required 
              style="flex:1;padding:6px;border:1px solid #ccc;border-radius:6px;">
        <option value="">-- Choose --</option>
        <option value="Telebirr">Telebirr</option>
        <option value="CBE">Commercial Bank of Ethiopia (CBE)</option>
        <option value="Awash">Awash Bank</option>
        <option value="PayPal">PayPal</option>
      </select>
    </div>
  </div>

  <!-- Right Column -->
  <div style="flex:1;min-width:250px;">

    <div style="display:flex;align-items:center;margin-bottom:8px;">
      <label style="width:120px;font-weight:bold;">Last Name</label>
      <input type="text" name="last_name" required 
             style="flex:1;padding:6px;border:1px solid #ccc;border-radius:6px;">
    </div>

    <div style="display:flex;align-items:center;margin-bottom:8px;">
      <label style="width:120px;font-weight:bold;">Email</label>
      <input type="email" name="email" required 
             style="flex:1;padding:6px;border:1px solid #ccc;border-radius:6px;">
    </div>

    <div style="display:flex;align-items:center;margin-bottom:8px;">
      <label style="width:120px;font-weight:bold;">Amount ($)</label>
      <input type="text" name="amount" id="amount" readonly required 
             style="flex:1;padding:6px;border:1px solid #ccc;border-radius:6px;">
    </div>

    <div style="display:flex;align-items:center;margin-bottom:8px;">
      <label style="width:120px;font-weight:bold;">End Date</label>
      <input type="datetime-local" name="end_time" id="end_time" required 
             style="flex:1;padding:6px;border:1px solid #ccc;border-radius:6px;">
    </div>

    <div style="display:flex;align-items:center;margin-bottom:8px;">
      <label style="width:120px;font-weight:bold;">Notes</label>
      <textarea name="notes" rows="2" 
                style="flex:1;padding:6px;border:1px solid #ccc;border-radius:6px;"></textarea>
    </div>

    <div style="display:flex;align-items:center;margin-bottom:8px;">
      <label style="width:120px;font-weight:bold;">Photo</label>
      <input type="file" name="user_photo" accept="image/*" 
             style="flex:1;padding:4px;border:1px solid #ccc;border-radius:6px;">
    </div>

    <div style="text-align:right;">
      <button type="submit" 
              style="padding:8px 16px;background:#2d572c;color:white;font-weight:bold;
                     border:none;border-radius:6px;cursor:pointer;">
        Book Now
      </button>
    </div>

  </div>
</form>


</div>
<script>
// Auto-fill amount when tour is selected
document.getElementById("tour").addEventListener("change", function() {
    let price = this.options[this.selectedIndex].getAttribute("data-price");
    document.getElementById("amount").value = price ? price : "";
});

// Ensure end date is after start date
document.getElementById("start_time").addEventListener("change", function() {
    document.getElementById("end_time").min = this.value;
});
</script>

        <footer class="footer">
          <div class="container-fluid d-flex justify-content-between">
            <nav class="pull-left">
              <ul class="nav">
                <li class="nav-item">
                  <a class="nav-link" href="#">
                   Ethiopian Green Tours
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#"> Help </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#"> Licenses </a>
                </li>
              </ul>
            </nav>
            <div class="copyright">
              2024, made with <i class="fa fa-heart heart text-danger"></i> by
              <a href="#">Yossef Birhanu</a>
            </div>
            <div>
              Distributed by
              <a target="_blank" href="#">Ethiopian Green Tours</a>.
            </div>
          </div>
        </footer>
      </div>

      <!-- Custom template | don't include it in your project! -->
      <div class="custom-template">
        <div class="title">Settings</div>
        <div class="custom-content">
          <div class="switcher">
            <div class="switch-block">
              <h4>Logo Header</h4>
              <div class="btnSwitch">
                <button
                  type="button"
                  class="selected changeLogoHeaderColor"
                  data-color="dark"
                ></button>
                <button
                  type="button"
                  class="selected changeLogoHeaderColor"
                  data-color="blue"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="purple"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="light-blue"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="green"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="orange"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="red"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="white"
                ></button>
                <br />
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="dark2"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="blue2"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="purple2"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="light-blue2"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="green2"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="orange2"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="red2"
                ></button>
              </div>
            </div>
            <div class="switch-block">
              <h4>Navbar Header</h4>
              <div class="btnSwitch">
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="dark"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="blue"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="purple"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="light-blue"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="green"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="orange"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="red"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="white"
                ></button>
                <br />
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="dark2"
                ></button>
                <button
                  type="button"
                  class="selected changeTopBarColor"
                  data-color="blue2"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="purple2"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="light-blue2"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="green2"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="orange2"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="red2"
                ></button>
              </div>
            </div>
            <div class="switch-block">
              <h4>Sidebar</h4>
              <div class="btnSwitch">
                <button
                  type="button"
                  class="selected changeSideBarColor"
                  data-color="white"
                ></button>
                <button
                  type="button"
                  class="changeSideBarColor"
                  data-color="dark"
                ></button>
                <button
                  type="button"
                  class="changeSideBarColor"
                  data-color="dark2"
                ></button>
              </div>
            </div>
          </div>
        </div>
        <div class="custom-toggle">
          <i class="icon-settings"></i>
        </div>
      </div>
      <!-- End Custom template -->
    </div>
    <!--   Core JS Files   -->
    <script src="../assets/js/core/jquery-3.7.1.min.js"></script>
    <script src="../assets/js/core/popper.min.js"></script>
    <script src="../assets/js/core/bootstrap.min.js"></script>

    <!-- jQuery Scrollbar -->
    <script src="../assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

    <!-- Chart JS -->
    <script src="../assets/js/plugin/chart.js/chart.min.js"></script>

    <!-- jQuery Sparkline -->
    <script src="../assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

    <!-- Chart Circle -->
    <script src="../assets/js/plugin/chart-circle/circles.min.js"></script>

    <!-- Datatables -->
    <script src="../assets/js/plugin/datatables/datatables.min.js"></script>

    <!-- Bootstrap Notify -->
    <script src="../assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>

    <!-- jQuery Vector Maps -->
    <script src="../assets/js/plugin/jsvectormap/jsvectormap.min.js"></script>
    <script src="../assets/js/plugin/jsvectormap/world.js"></script>

    <!-- Google Maps Plugin -->
    <script src="../assets/js/plugin/gmaps/gmaps.js"></script>

    <!-- Sweet Alert -->
    <script src="../assets/js/plugin/sweetalert/sweetalert.min.js"></script>

    <!-- Kaiadmin JS -->
    <script src="../assets/js/Josiadmin.min.js"></script>

    <!-- Kaiadmin DEMO methods, don't include it in your project! -->
    <script src="../assets/js/setting-demo2.js"></script>
  </body>
</html>
