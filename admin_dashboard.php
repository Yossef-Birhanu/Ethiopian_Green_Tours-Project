<?php
session_start();
require 'db_connection.php';

if (!isset($_SESSION['admin_id'])) {
    header("login.php");
    exit();
}

// Fetch stats counts
$userCount = $conn->query("SELECT COUNT(*) AS count FROM users")->fetch_assoc()['count'];
$messageCount = $conn->query("SELECT COUNT(*) AS count FROM visitor_messages")->fetch_assoc()['count'];
$packageCount = $conn->query("SELECT COUNT(*) AS count FROM packages")->fetch_assoc()['count'];

// Count active sessions (within last 30 minutes)
$activeSessionCount = 0;
$result = $conn->query("SELECT COUNT(*) AS count FROM admin_sessions WHERE last_activity >= NOW() - INTERVAL 30 MINUTE");
if ($result) {
    $activeSessionCount = $result->fetch_assoc()['count'];
}

// Fetch recent activity logs (last 10)
$activityLogs = $conn->query("SELECT * FROM user_activity_logs ORDER BY created_at DESC LIMIT 10");

// Fetch notifications
$newMessagesCount = $conn->query("SELECT COUNT(*) AS count FROM visitor_messages WHERE status = 'unread'")->fetch_assoc()['count'];
$newUsersCount = $conn->query("SELECT COUNT(*) AS count FROM users WHERE created_at >= NOW() - INTERVAL 1 DAY")->fetch_assoc()['count'];

?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body { font-family: Arial; background:#f7f7f7; padding: 20px; }
        .stats { display: flex; gap: 20px; margin-bottom: 30px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); flex:1; }
        h2 { margin-top: 0; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; }
        th, td { padding: 10px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #333; color: white; }
        .notifications { margin-bottom: 30px; }
        .notification-item { background: #ffeeba; padding: 10px; border-radius: 5px; margin-bottom: 10px; }
    </style>
</head>
<body>

<h1>Welcome, Admin</h1>

<div class="notifications">
    <?php if ($newMessagesCount > 0): ?>
        <div class="notification-item">
            You have <?= $newMessagesCount ?> new visitor message(s).
            <a href="view_messages.php">View Messages</a>
        </div>
    <?php endif; ?>
    <?php if ($newUsersCount > 0): ?>
        <div class="notification-item">
            <?= $newUsersCount ?> new user(s) signed up in the last 24 hours.
            <a href="view_users.php">View Users</a>
        </div>
    <?php endif; ?>
</div>

<div class="stats">
    <div class="card">
        <h2>Users</h2>
        <p><?= $userCount ?></p>
    </div>
    <div class="card">
        <h2>Visitor Messages</h2>
        <p><?= $messageCount ?></p>
    </div>
    <div class="card">
        <h2>Packages</h2>
        <p><?= $packageCount ?></p>
    </div>
    <div class="card">
        <h2>Active Admin Sessions</h2>
        <p><?= $activeSessionCount ?></p>
    </div>
</div>

<h2>Recent Activity Logs</h2>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>User ID</th>
            <th>Username</th>
            <th>Action</th>
            <th>IP Address</th>
            <th>Timestamp</th>
        </tr>
    </thead>
    <tbody>
    <?php while ($log = $activityLogs->fetch_assoc()): ?>
        <tr>
            <td><?= $log['id'] ?></td>
            <td><?= $log['user_id'] ?></td>
            <td><?= htmlspecialchars($log['username']) ?></td>
            <td><?= htmlspecialchars($log['action']) ?></td>
            <td><?= $log['ip_address'] ?></td>
            <td><?= $log['created_at'] ?></td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

</body>
</html>
