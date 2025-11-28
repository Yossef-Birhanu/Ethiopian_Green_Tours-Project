<?php
require 'db_connection.php';
require 'session_check.php';

$username = $_SESSION['username'] ?? '';
$message = "";

// Fetch user info for profile dropdown
$stmt = $conn->prepare("SELECT username, email, phone, photo FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Handle sending verification code
if (isset($_POST['send_code'])) {
    $contact = $_POST['contact'];
    $code = rand(100000, 999999);
    $_SESSION['verification_code'] = $code;
    $_SESSION['contact'] = $contact;
    $message = "Verification code sent to $contact";
}

// Handle password reset
if (isset($_POST['reset_password'])) {
    $entered_code = $_POST['code'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($entered_code != $_SESSION['verification_code']) {
        $message = "Invalid verification code.";
    } elseif ($new_password !== $confirm_password) {
        $message = "Passwords do not match.";
    } else {
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $contact = $_SESSION['contact'];
        $stmt = $conn->prepare("UPDATE users SET password=? WHERE email=? OR phone=?");
        $stmt->bind_param("sss", $hashed, $contact, $contact);
        if ($stmt->execute()) {
            $message = "Password reset successfully!";
            unset($_SESSION['verification_code']);
            unset($_SESSION['contact']);
        } else {
            $message = "Failed to reset password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Ethiopian Green Tours Admin Dashboard</title>
    <meta
      content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
      name="viewport"
    />
    <link
      rel="icon"
      href="assets/img/Josiadmin/greeneden.png"
      type="image/x-icon"
    />

    <!-- Fonts and icons -->
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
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
          urls: ["assets/css/fonts.min.css"],
        },
        active: function () {
          sessionStorage.fonts = true;
        },
      });
    </script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/plugins.min.css" />
    <link rel="stylesheet" href="assets/css/kaiadmin.min.css" />

    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link rel="stylesheet" href="assets/css/demo.css" />
  </head>
  <body>
    <div class="wrapper">
      <!-- Sidebar -->
      <div class="sidebar" data-background-color="dark">
        <div class="sidebar-logo">
          <!-- Logo Header -->
          <div class="logo-header" data-background-color="dark">
            <a href="index.html" class="logo">
              <img
                src="assets/img/Josiadmin/green.jpg"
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
              <li class="nav-item active">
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
                <div class="collapse" id="dashboard">
                  <ul class="nav nav-collapse">
                    <li>
                      <a href="../demo1/index.php">
                 
                      </a>
                    </li>
                  </ul>
                </div>
              </li>
              <li class="nav-section">
                <span class="sidebar-mini-icon">
                  <i class="fa fa-ellipsis-h"></i>
                </span>
                <h4 class="text-section">managing</h4>
              </li>

              <li class="nav-item">
                <a data-bs-toggle="collapse" href="#forms">
                  <i class="fas fa-pen-square"></i>
                  <p>manage</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse" id="forms">
                  <ul class="nav nav-collapse">
                    <li>
                      <a href="forms/User_management.php">
                        <span class="sub-item">Users management</span>
                      </a>
                    </li>
                  </ul>
                </div>
              </li>
			     <li class="nav-item active submenu">
                <a data-bs-toggle="collapse" href="#tables">
                  <i class="fas fa-table"></i>
                  <p>Tables</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse show" id="tables">
                  <ul class="nav nav-collapse">
                    
                    <li class="active">
                      <a href="tables/datatables.php">
                        <span class="sub-item">Datatables</span>
                      </a>
                    </li>
                  </ul>
                </div>
              </li>

              <li class="nav-item">
                <a href="../../documentation/index.php">
                  <i class="fas fa-file"></i>
                  <p>Documentation</p>
                  <span class="badge badge-secondary">1</span>
                </a>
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
              <a href="index.html" class="logo">
                <img
                  src="assets/img/kaiadmin/logo_light.svg"
                  alt="navbar brand"
                  class="navbar-brand"
                  height="20"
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

<!-- Navbar with Profile Dropdown -->
<nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom" style="padding:10px 20px; background:#4db6ac;">
  <div class="container-fluid" style="display:flex; align-items:center; justify-content:space-between;">
    <a href="index.php" style="color:white; font-weight:bold; font-size:1.1rem; text-decoration:none; margin-right:20px;">Home</a>

    <ul class="navbar-nav topbar-nav ms-md-auto align-items-center" style="list-style:none; display:flex; margin:0; padding:0;">
      <!-- Messages -->
      <li class="nav-item dropdown" style="margin-right:15px; position:relative;">
        <a class="nav-link" href="#" data-bs-toggle="dropdown" style="color:white; text-decoration:none; font-size:1.2rem; position:relative;">
          <i class="fa fa-envelope"></i>
          <span style="position:absolute; top:-5px; right:-10px; background:red; color:white; border-radius:50%; padding:2px 6px; font-size:0.7rem;">4</span>
        </a>
        <ul class="dropdown-menu animated fadeIn" style="min-width:250px; padding:10px;">
          <li><strong>Messages</strong></li>
          <li style="margin-top:5px;"><a href="#" style="display:flex; align-items:center; text-decoration:none; color:#333; margin-bottom:5px;">
            <img src="assets/img/jm_denis.jpg" style="width:30px; height:30px; border-radius:50%; margin-right:5px;" />
            <span><strong>Workneh</strong>: How are you?</span>
          </a></li>
          <li style="text-align:center;"><a href="#" style="text-decoration:none; color:#4db6ac;">See all messages</a></li>
        </ul>
      </li>

      <!-- Notifications -->
      <li class="nav-item dropdown" style="margin-right:15px; position:relative;">
        <a class="nav-link" href="#" data-bs-toggle="dropdown" style="color:white; text-decoration:none; font-size:1.2rem; position:relative;">
          <i class="fa fa-bell"></i>
          <span style="position:absolute; top:-5px; right:-10px; background:red; color:white; border-radius:50%; padding:2px 6px; font-size:0.7rem;">3</span>
        </a>
        <ul class="dropdown-menu animated fadeIn" style="min-width:250px; padding:10px;">
          <li><strong>Notifications</strong></li>
          <li style="margin-top:5px;"><a href="#" style="display:flex; align-items:center; text-decoration:none; color:#333; margin-bottom:5px;">
            <i class="fa fa-user-plus" style="color:#4db6ac; margin-right:5px;"></i> New user registered
          </a></li>
          <li style="text-align:center;"><a href="#" style="text-decoration:none; color:#4db6ac;">See all notifications</a></li>
        </ul>
      </li>

      <!-- Profile Dropdown -->
      <li class="nav-item topbar-user dropdown hidden-caret" style="position:relative;">
        <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#" aria-expanded="false" style="display:flex; align-items:center; color:white; text-decoration:none;">
          <div class="avatar-sm">
            <img src="<?= htmlspecialchars($user['photo'] ?: 'default.png'); ?>" alt="Profile Photo" class="avatar-img rounded-circle" style="width:40px; height:40px; object-fit:cover;" />
          </div>
          <span class="profile-username" style="margin-left:10px;">
            <span class="op-7">Hello,</span>
            <span class="fw-bold"><?= htmlspecialchars($username); ?></span>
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
                  <h5 style="margin:5px 0;"><?= htmlspecialchars($username); ?></h5>
                  <p style="margin:0; font-size:0.85rem; color:#555;"><?= htmlspecialchars($user['email']); ?></p>
                  <a href="profile.php" style="margin-top:5px; padding:4px 8px; display:inline-block; background:#4db6ac; color:white; border-radius:4px; text-decoration:none;">View Profile</a>
                  <a href="logout.php" style="margin-top:5px; padding:4px 8px; display:inline-block; background:#f39c12; color:white; border-radius:4px; text-decoration:none;">Logout</a>
                </div>
              </div>
            </li>
          </div>
        </ul>
      </li>

    </ul>
  </div>
</nav>

<!-- Forget Password Form -->
<div style="font-family:Arial, sans-serif; background:#f4f4f4; min-height:80vh; padding:30px 0;">
    <div style="width:750px; margin:auto; display:flex; gap:20px; justify-content:space-between; background:#eaf7e9; padding:25px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.15);">
        
        <!-- Step 1: Send Verification Code -->
        <div style="flex:1;">
            <h2 style="text-align:center; margin-bottom:20px; color:#333;">Send Code</h2>
            <form method="POST" style="display:flex; flex-direction:column;">
                <input type="text" name="contact" placeholder="Email or Phone" required
                       style="margin:5px 0; padding:10px; border-radius:6px; border:1px solid #ccc; outline:none;">
                <button type="submit" name="send_code"
                        style="margin:10px 0; padding:10px; background:#f39c12; color:white; border:none; border-radius:6px; font-weight:bold; cursor:pointer;"
                        onmouseover="this.style.background='#e67e22';" onmouseout="this.style.background='#f39c12';">
                    Send Verification Code
                </button>
            </form>
        </div>

        <!-- Step 2: Reset Password -->
        <div style="flex:1;">
            <h2 style="text-align:center; margin-bottom:20px; color:#333;">Reset Password</h2>
            <form method="POST" style="display:flex; flex-direction:column;">
                <input type="text" name="code" placeholder="Verification Code" required
                       style="margin:5px 0; padding:10px; border-radius:6px; border:1px solid #ccc; outline:none;">
                <input type="password" name="new_password" placeholder="New Password" required
                       style="margin:5px 0; padding:10px; border-radius:6px; border:1px solid #ccc; outline:none;">
                <input type="password" name="confirm_password" placeholder="Confirm New Password" required
                       style="margin:5px 0; padding:10px; border-radius:6px; border:1px solid #ccc; outline:none;">
                <button type="submit" name="reset_password"
                        style="margin:15px 0; padding:10px; background:#4db6ac; color:white; border:none; border-radius:6px; font-weight:bold; cursor:pointer;"
                        onmouseover="this.style.background='#43a298';" onmouseout="this.style.background='#4db6ac';">
                    Reset Password
                </button>
            </form>
        </div>

    </div>
</div>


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
              2025, made with <i class="fa fa-heart heart text-danger"></i> by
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
                  class="changeLogoHeaderColor"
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
                  class="selected changeTopBarColor"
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
                  class="changeTopBarColor"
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
                  class="changeSideBarColor"
                  data-color="white"
                ></button>
                <button
                  type="button"
                  class="selected changeSideBarColor"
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
    <script src="assets/js/core/jquery-3.7.1.min.js"></script>
    <script src="assets/js/core/popper.min.js"></script>
    <script src="assets/js/core/bootstrap.min.js"></script>

    <!-- jQuery Scrollbar -->
    <script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

    <!-- Chart JS -->
    <script src="assets/js/plugin/chart.js/chart.min.js"></script>

    <!-- jQuery Sparkline -->
    <script src="assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

    <!-- Chart Circle -->
    <script src="assets/js/plugin/chart-circle/circles.min.js"></script>

    <!-- Datatables -->
    <script src="assets/js/plugin/datatables/datatables.min.js"></script>

    <!-- Bootstrap Notify -->
    <script src="assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>

    <!-- jQuery Vector Maps -->
    <script src="assets/js/plugin/jsvectormap/jsvectormap.min.js"></script>
    <script src="assets/js/plugin/jsvectormap/world.js"></script>

    <!-- Sweet Alert -->
    <script src="assets/js/plugin/sweetalert/sweetalert.min.js"></script>

    <!-- Kaiadmin JS -->
    <script src="assets/js/Josiadmin.min.js"></script>

    <!-- Kaiadmin DEMO methods, don't include it in your project! -->
    <script src="assets/js/setting-demo.js"></script>
    <script src="assets/js/demo.js"></script>
    <script>
      $("#lineChart").sparkline([102, 109, 120, 99, 110, 105, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#177dff",
        fillColor: "rgba(23, 125, 255, 0.14)",
      });

      $("#lineChart2").sparkline([99, 125, 122, 105, 110, 124, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#f3545d",
        fillColor: "rgba(243, 84, 93, .14)",
      });

      $("#lineChart3").sparkline([105, 103, 123, 100, 95, 105, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#ffa534",
        fillColor: "rgba(255, 165, 52, .14)",
      });
    </script>
  </body>
</html>
