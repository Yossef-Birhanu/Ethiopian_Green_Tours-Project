
<?php include '../session_check.php'; ?>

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
            <a href="../index.html" class="logo">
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
                <h4 class="text-section">managing</h4>
              </li>

              <li class="nav-item active submenu">
                <a data-bs-toggle="collapse" href="#forms">
                  <i class="fas fa-pen-square"></i>
                  <p>manage</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse show" id="forms">
                  <ul class="nav nav-collapse">
                    <li class="active">
                      <a href="../forms/user_management.php">
                        <span class="sub-item">Users management</span>
                      </a>
                    </li>
                  </ul>
                </div>
              </li>
              <li class="nav-item">
                <a data-bs-toggle="collapse" href="#tables">
                  <i class="fas fa-table"></i>
                  <p>Tables</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse" id="tables">
                  <ul class="nav nav-collapse">                   
                    <li>
                      <a href="../tables/datatables.php">
                        <span class="sub-item">Datatables</span>
                      </a>
                    </li>
                  </ul>
                </div>
              </li>

              <li class="nav-item">
                <a href="../../../documentation/index.php">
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
    <a href="index.php" style="color:white; font-weight:bold; font-size:1.1rem; text-decoration:none; margin-right:20px;">Home</a>
    
    <!-- Topbar Items -->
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
          <li><a href="#" style="display:flex; align-items:center; text-decoration:none; color:#333; margin-bottom:5px;">
            <img src="assets/img/chadengle.jpg" style="width:30px; height:30px; border-radius:50%; margin-right:5px;" />
            <span><strong>Abdisa</strong>: Ok, Thanks!</span>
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
            <i class="fa fa-user-plus" style="color:#4db6ac; margin-right:5px;"></i>
            New user registered
          </a></li>
          <li><a href="#" style="display:flex; align-items:center; text-decoration:none; color:#333; margin-bottom:5px;">
            <i class="fa fa-comment" style="color:#ff9800; margin-right:5px;"></i>
            Mimi commented on Admin
          </a></li>
          <li style="text-align:center;"><a href="#" style="text-decoration:none; color:#4db6ac;">See all notifications</a></li>
        </ul>
      </li>
      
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

          <!-- End Navbar -->
</div>
<?php
include 'db_connection.php';

// Handle registration
if (isset($_POST['register'])) {
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $username = $conn->real_escape_string($_POST['username']);
    $password = $conn->real_escape_string($_POST['password']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $email = $conn->real_escape_string($_POST['email']);
    $role = $conn->real_escape_string($_POST['role']);

    $check = $conn->query("SELECT * FROM users WHERE username='$username' OR email='$email'");
    if ($check->num_rows > 0) {
        echo "<div style='background:#fff3cd;color:#856404;padding:10px;border-radius:5px;margin-top:50px;'>⚠️ Username or Email already exists!</div>";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $conn->query("INSERT INTO users (full_name, username, password, phone, email, role) VALUES ('$full_name','$username','$hashedPassword','$phone','$email','$role')");
        echo "<div style='background:#d4edda;color:#155724;padding:10px;border-radius:5px;margin-top:50px;'>✅ Registration successful!</div>";
    }
}

// Handle update
if (isset($_POST['update'])) {
    $id = $conn->real_escape_string($_POST['id']);
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $username = $conn->real_escape_string($_POST['username']);
    $password = $conn->real_escape_string($_POST['password']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $email = $conn->real_escape_string($_POST['email']);
    $role = $conn->real_escape_string($_POST['role']);

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $conn->query("UPDATE users SET full_name='$full_name', username='$username', password='$hashedPassword', phone='$phone', email='$email', role='$role' WHERE id='$id'");
    echo "<div style='background:#d4edda;color:#155724;padding:10px;border-radius:5px;margin-top:50px;'>✅ User updated successfully!</div>";
}

// Handle delete
if (isset($_GET['delete_id'])) {
    $delete_id = $conn->real_escape_string($_GET['delete_id']);
    $conn->query("DELETE FROM users WHERE id='$delete_id'");
    echo "<div style='background:#d4edda;color:#155724;padding:10px;border-radius:5px;margin-top:50px;'>✅ User deleted successfully!</div>";
}

// Fetch users
$users = $conn->query("SELECT * FROM users ORDER BY id DESC");

// Fetch user for editing if edit_id is provided
$edit_user = null;
if (isset($_GET['edit_id'])) {
    $edit_id = $conn->real_escape_string($_GET['edit_id']);
    $res = $conn->query("SELECT * FROM users WHERE id='$edit_id'");
    if($res->num_rows > 0) $edit_user = $res->fetch_assoc();
}
?>


<div style="display:flex;gap:20px;max-width:1000px;margin:auto;margin-top:50px">

    <!-- Register User Form -->
    <div style="flex:1;background:#fff;padding:20px;border-radius:10px;box-shadow:0 4px 12px rgba(0,0,0,0.1);">
        <h3 style="color:#2d572c;margin-bottom:15px;margin-top:50px;">Register User</h3>
        <form method="POST">
            <label>Full Name</label>
            <input type="text" name="full_name" style="width:100%;padding:6px;margin:5px 0;" required>

            <label>Username</label>
            <input type="text" name="username" style="width:100%;padding:6px;margin:5px 0;" required>

            <label>Password</label>
            <input type="password" name="password" style="width:100%;padding:6px;margin:5px 0;" required>

            <label>Phone</label>
            <input type="text" name="phone" style="width:100%;padding:6px;margin:5px 0;" required>

            <label>Email</label>
            <input type="email" name="email" style="width:100%;padding:6px;margin:5px 0;" required>

            <label>Role</label>
            <select name="role" style="width:100%;padding:6px;margin:5px 0;" required>
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>

            <div style="display:flex;gap:10px;margin-top:10px;">
                <button type="submit" name="register" style="flex:1;padding:10px;background:#2d572c;color:white;border:none;">Register</button>
                <button type="reset" style="flex:1;padding:10px;background:#6c757d;color:white;border:none;">Clear</button>
            </div>
        </form>
    </div>

    <!-- Edit User Form -->
    <?php if($edit_user): ?>
    <div style="flex:1;background:#fff;padding:20px;border-radius:10px;box-shadow:0 4px 12px rgba(0,0,0,0.1);">
        <h3 style="color:#2d572c;margin-bottom:15px;margin-top:50px;">Edit User</h3>
        <form method="POST">
            <input type="hidden" name="id" value="<?php echo $edit_user['id']; ?>">

            <label>Full Name</label>
            <input type="text" name="full_name" value="<?php echo $edit_user['full_name']; ?>" style="width:100%;padding:6px;margin:5px 0;" required>

            <label>Username</label>
            <input type="text" name="username" value="<?php echo $edit_user['username']; ?>" style="width:100%;padding:6px;margin:5px 0;" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Enter new password" style="width:100%;padding:6px;margin:5px 0;" required>

            <label>Phone</label>
            <input type="text" name="phone" value="<?php echo $edit_user['phone']; ?>" style="width:100%;padding:6px;margin:5px 0;" required>

            <label>Email</label>
            <input type="email" name="email" value="<?php echo $edit_user['email']; ?>" style="width:100%;padding:6px;margin:5px 0;" required>

            <label>Role</label>
            <select name="role" style="width:100%;padding:6px;margin:5px 0;" required>
                <option value="user" <?php if($edit_user['role']=="user") echo "selected"; ?>>User</option>
                <option value="admin" <?php if($edit_user['role']=="admin") echo "selected"; ?>>Admin</option>
            </select>

            <div style="display:flex;gap:10px;margin-top:10px;">
                <button type="submit" name="update" style="flex:1;padding:10px;background:#2d572c;color:white;border:none;">Update</button>
                <button type="reset" style="flex:1;padding:10px;background:#6c757d;color:white;border:none;">Clear</button>
            </div>
        </form>
    </div>
    <?php endif; ?>

</div>

<!-- Users Table -->
<div style="background:#fff;padding:20px;border-radius:10px;max-width:1000px;margin:30px auto;box-shadow:0 4px 12px rgba(0,0,0,0.1);">
    <h3 style="color:#2d572c;">Existing Users</h3>
    <table style="width:100%;border-collapse:collapse;">
        <tr style="background:#2d572c;color:white;">
            <th style="padding:8px;border:1px solid #ccc;">ID</th>
            <th style="padding:8px;border:1px solid #ccc;">Full Name</th>
            <th style="padding:8px;border:1px solid #ccc;">Username</th>
            <th style="padding:8px;border:1px solid #ccc;">Phone</th>
            <th style="padding:8px;border:1px solid #ccc;">Email</th>
            <th style="padding:8px;border:1px solid #ccc;">Role</th>
            <th style="padding:8px;border:1px solid #ccc;">Actions</th>
        </tr>
        <?php while($row = $users->fetch_assoc()): ?>
            <tr>
                <td style='padding:8px;border:1px solid #ccc;'><?php echo $row['id']; ?></td>
                <td style='padding:8px;border:1px solid #ccc;'><?php echo $row['full_name']; ?></td>
                <td style='padding:8px;border:1px solid #ccc;'><?php echo $row['username']; ?></td>
                <td style='padding:8px;border:1px solid #ccc;'><?php echo $row['phone']; ?></td>
                <td style='padding:8px;border:1px solid #ccc;'><?php echo $row['email']; ?></td>
                <td style='padding:8px;border:1px solid #ccc;'><?php echo $row['role']; ?></td>
                <td style='padding:8px;border:1px solid #ccc;'>
                    <a href='?edit_id=<?php echo $row['id']; ?>' style='color:#2d572c;margin-right:5px;'>Edit</a> | 
                    <a href='?delete_id=<?php echo $row['id']; ?>' style='color:red;' onclick="return confirm('Are you sure?');">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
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
