
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Total Tickets
$total_sql = "SELECT COUNT(*) AS total FROM tickets";
$total_result = mysqli_query($conn, $total_sql);
$total_tickets = mysqli_fetch_assoc($total_result)['total'];

// Open Tickets
$open_sql = "SELECT COUNT(*) AS total FROM tickets WHERE status='Open'";
$open_result = mysqli_query($conn, $open_sql);
$open_tickets = mysqli_fetch_assoc($open_result)['total'];

// In Progress Tickets
$progress_sql = "SELECT COUNT(*) AS total FROM tickets WHERE status='In Progress'";
$progress_result = mysqli_query($conn, $progress_sql);
$progress_tickets = mysqli_fetch_assoc($progress_result)['total'];

// Resolved Tickets
$resolved_sql = "SELECT COUNT(*) AS total FROM tickets WHERE status='Resolved'";
$resolved_result = mysqli_query($conn, $resolved_sql);
$resolved_tickets = mysqli_fetch_assoc($resolved_result)['total'];
?>


<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - IT Helpdesk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="admin-dashboard">

    <div class="admin-header">
        <div>
            <h1>IT Helpdesk</h1>
            <p>Administrator Control Panel</p>
        </div>

        <a href="admin_logout.php" class="admin-logout">Logout</a>
    </div>

    <div class="admin-welcome">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?>!</h2>
        <p>Manage support requests and monitor ticket activities.</p>
    </div>

    <h2 class="section-heading">Ticket Overview</h2>

    <div class="stats-container">

        <div class="stat-card">
            <h3>Total Tickets</h3>
            <h1><?php echo $total_tickets; ?></h1>
        </div>

        <div class="stat-card">
            <h3>Open Tickets</h3>
            <h1><?php echo $open_tickets; ?></h1>
        </div>

        <div class="stat-card">
            <h3>In Progress</h3>
            <h1><?php echo $progress_tickets; ?></h1>
        </div>

        <div class="stat-card">
            <h3>Resolved Tickets</h3>
            <h1><?php echo $resolved_tickets; ?></h1>
        </div>

    </div>

    <div class="admin-actions">
        <h2>Ticket Management</h2>
        <p>View and manage all support requests submitted by users.</p>

        <a href="admin_tickets.php" class="manage-btn">
            Manage All Tickets
        </a>
    </div>

    <footer class="admin-footer">
        IT Helpdesk Management System © 2026
    </footer>

</div>

</body>
</html>
