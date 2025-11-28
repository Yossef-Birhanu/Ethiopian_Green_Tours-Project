<?php include '../session_check.php'; ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Green Eden Tours Admin Dashboard</title>
    <meta
      content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
      name="viewport"
    />
    <link
      rel="icon"
      href="../assets/img/kaiadmin/favicon.ico"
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
    <link rel="stylesheet" href="../assets/css/kaiadmin.min.css" />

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
                src="../assets/img/kaiadmin/logo_light.svg"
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
                <h4 class="text-section">Managing</h4>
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
                      <a href="../forms/user_management.php">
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
                      <a href="../tables/datatables.php">
                        <span class="sub-item">Datatables</span>
                      </a>
                    </li>
                  </ul>
                </div>
              </li>
			  

              <li class="nav-item">
                <a href="../../../documentation/index.html">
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
                  src="../assets/img/kaiadmin/logo_light.svg"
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
		  
<nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom" style="padding:10px 20px; background:#4db6ac;">
  <div class="container-fluid" style="display:flex; align-items:center; justify-content:space-between;">
    
    <!-- Home Link -->
    <a href="../index.php" style="color:white; font-weight:bold; font-size:1.1rem; text-decoration:none; margin-right:20px;">Home</a>
    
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
                  <a href="profile.php" class="btn btn-xs btn-secondary btn-sm" style="margin-top:5px; padding:4px 8px; display:inline-block;">View Profile</a>
                </div>
              </div>
            </li>
            <div class="dropdown-divider" style="margin:5px 0;"></div>
            <a class="dropdown-item" href="logout.php" style="color:#333; display:block; padding:5px 10px; text-decoration:none;">Logout</a>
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

// Check connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Fetch Users
$users = $conn->query("SELECT * FROM users ORDER BY id DESC");
if (!$users) {
    die("Error fetching users: " . $conn->error);
}

// Fetch Bookings
$bookings = $conn->query("SELECT * FROM bookings ORDER BY id DESC");
if (!$bookings) {
    die("Error fetching bookings: " . $conn->error);
}

// Fetch Visitor Messages
$messages = $conn->query("SELECT * FROM messages ORDER BY id DESC");
if (!$messages) {
    die("Error fetching messages: " . $conn->error);
}
?>

<div style="max-width:1200px;margin:auto;padding:20px;font-family:Arial,sans-serif;margin-top:100px">

    <!-- Users Table -->
    <h2 style="color:#2d572c;margin-bottom:10px;">Users Data</h2>
    <table style="width:100%;border-collapse:collapse;margin-bottom:30px;">
        <tr style="background:#2d572c;color:white;">
            <th style="padding:8px;border:1px solid #ccc;">ID</th>
            <th style="padding:8px;border:1px solid #ccc;">Full Name</th>
            <th style="padding:8px;border:1px solid #ccc;">Username</th>
            <th style="padding:8px;border:1px solid #ccc;">Phone</th>
            <th style="padding:8px;border:1px solid #ccc;">Email</th>
            <th style="padding:8px;border:1px solid #ccc;">Role</th>
            <th style="padding:8px;border:1px solid #ccc;">Created At</th>
        </tr>
        <?php while($user = $users->fetch_assoc()): ?>
        <tr>
            <td style="padding:8px;border:1px solid #ccc;"><?php echo htmlspecialchars($user['id']); ?></td>
            <td style="padding:8px;border:1px solid #ccc;"><?php echo htmlspecialchars($user['full_name']); ?></td>
            <td style="padding:8px;border:1px solid #ccc;"><?php echo htmlspecialchars($user['username']); ?></td>
            <td style="padding:8px;border:1px solid #ccc;"><?php echo htmlspecialchars($user['phone']); ?></td>
            <td style="padding:8px;border:1px solid #ccc;"><?php echo htmlspecialchars($user['email']); ?></td>
            <td style="padding:8px;border:1px solid #ccc;"><?php echo htmlspecialchars($user['role']); ?></td>
            <td style="padding:8px;border:1px solid #ccc;"><?php echo htmlspecialchars($user['created_at']); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <!-- Bookings Table -->
    <h2 style="color:#2d572c;margin-bottom:10px;">Bookings Data</h2>
    <table style="width:100%;border-collapse:collapse;margin-bottom:30px;">
        <tr style="background:#2d572c;color:white;">
            <th style="padding:8px;border:1px solid #ccc;">ID</th>
            <th style="padding:8px;border:1px solid #ccc;">First Name</th>
            <th style="padding:8px;border:1px solid #ccc;">Last Name</th>
            <th style="padding:8px;border:1px solid #ccc;">Phone</th>
            <th style="padding:8px;border:1px solid #ccc;">Email</th>
            <th style="padding:8px;border:1px solid #ccc;">Tour</th>
            <th style="padding:8px;border:1px solid #ccc;">Amount</th>
            <th style="padding:8px;border:1px solid #ccc;">Start Time</th>
            <th style="padding:8px;border:1px solid #ccc;">End Time</th>
            <th style="padding:8px;border:1px solid #ccc;">Payment Method</th>
            <th style="padding:8px;border:1px solid #ccc;">Notes</th>
            <th style="padding:8px;border:1px solid #ccc;">Created At</th>
        </tr>
        <?php while($booking = $bookings->fetch_assoc()): ?>
        <tr>
            <td style="padding:8px;border:1px solid #ccc;"><?php echo htmlspecialchars($booking['id']); ?></td>
            <td style="padding:8px;border:1px solid #ccc;"><?php echo htmlspecialchars($booking['first_name']); ?></td>
            <td style="padding:8px;border:1px solid #ccc;"><?php echo htmlspecialchars($booking['last_name']); ?></td>
            <td style="padding:8px;border:1px solid #ccc;"><?php echo htmlspecialchars($booking['phone']); ?></td>
            <td style="padding:8px;border:1px solid #ccc;"><?php echo htmlspecialchars($booking['email']); ?></td>
            <td style="padding:8px;border:1px solid #ccc;"><?php echo htmlspecialchars($booking['tour']); ?></td>
            <td style="padding:8px;border:1px solid #ccc;"><?php echo htmlspecialchars($booking['amount']); ?></td>
            <td style="padding:8px;border:1px solid #ccc;"><?php echo htmlspecialchars($booking['start_time']); ?></td>
            <td style="padding:8px;border:1px solid #ccc;"><?php echo htmlspecialchars($booking['end_time']); ?></td>
            <td style="padding:8px;border:1px solid #ccc;"><?php echo htmlspecialchars($booking['payment_method']); ?></td>
            <td style="padding:8px;border:1px solid #ccc;"><?php echo htmlspecialchars($booking['notes']); ?></td>
            <td style="padding:8px;border:1px solid #ccc;"><?php echo htmlspecialchars($booking['created_at']); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <!-- Visitor Messages Table -->
    <h2 style="color:#2d572c;margin-bottom:10px;">Visitor Messages</h2>
    <table style="width:100%;border-collapse:collapse;margin-bottom:30px;">
        <tr style="background:#2d572c;color:white;">
            <th style="padding:8px;border:1px solid #ccc;">ID</th>
            <th style="padding:8px;border:1px solid #ccc;">Name</th>
            <th style="padding:8px;border:1px solid #ccc;">Email</th>
            <th style="padding:8px;border:1px solid #ccc;">Subject</th>
            <th style="padding:8px;border:1px solid #ccc;">Message</th>
            <th style="padding:8px;border:1px solid #ccc;">Created At</th>
        </tr>
        <?php while($msg = $messages->fetch_assoc()): ?>
        <tr>
            <td style="padding:8px;border:1px solid #ccc;"><?php echo htmlspecialchars($msg['id']); ?></td>
            <td style="padding:8px;border:1px solid #ccc;"><?php echo htmlspecialchars($msg['name']); ?></td>
            <td style="padding:8px;border:1px solid #ccc;"><?php echo htmlspecialchars($msg['email']); ?></td>
            <td style="padding:8px;border:1px solid #ccc;"><?php echo htmlspecialchars($msg['subject']); ?></td>
            <td style="padding:8px;border:1px solid #ccc;"><?php echo htmlspecialchars($msg['message']); ?></td>
            <td style="padding:8px;border:1px solid #ccc;"><?php echo htmlspecialchars($msg['created_at']); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

</div>



        <footer class="footer">
          <div class="container-fluid d-flex justify-content-between">
            <nav class="pull-left">
              <ul class="nav">
                <li class="nav-item">
                  <a class="nav-link" href="http://www.themekita.com">
                    TEACHERS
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
              <a href="#">Developer.T </a>
            </div>
            <div>
              Distributed by
              <a target="_blank" href="#">Green Eden Tours</a>.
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
    <!-- Datatables -->
    <script src="../assets/js/plugin/datatables/datatables.min.js"></script>
    <!-- Kaiadmin JS -->
    <script src="../assets/js/kaiadmin.min.js"></script>
    <!-- Kaiadmin DEMO methods, don't include it in your project! -->
    <script src="../assets/js/setting-demo2.js"></script>
    <script>
      $(document).ready(function () {
        $("#basic-datatables").DataTable({});

        $("#multi-filter-select").DataTable({
          pageLength: 5,
          initComplete: function () {
            this.api()
              .columns()
              .every(function () {
                var column = this;
                var select = $(
                  '<select class="form-select"><option value=""></option></select>'
                )
                  .appendTo($(column.footer()).empty())
                  .on("change", function () {
                    var val = $.fn.dataTable.util.escapeRegex($(this).val());

                    column
                      .search(val ? "^" + val + "$" : "", true, false)
                      .draw();
                  });

                column
                  .data()
                  .unique()
                  .sort()
                  .each(function (d, j) {
                    select.append(
                      '<option value="' + d + '">' + d + "</option>"
                    );
                  });
              });
          },
        });

        // Add Row
        $("#add-row").DataTable({
          pageLength: 5,
        });

        var action =
          '<td> <div class="form-button-action"> <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-primary btn-lg" data-original-title="Edit Task"> <i class="fa fa-edit"></i> </button> <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-danger" data-original-title="Remove"> <i class="fa fa-times"></i> </button> </div> </td>';

        $("#addRowButton").click(function () {
          $("#add-row")
            .dataTable()
            .fnAddData([
              $("#addName").val(),
              $("#addPosition").val(),
              $("#addOffice").val(),
              action,
            ]);
          $("#addRowModal").modal("hide");
        });
      });
    </script>
  </body>
</html>
