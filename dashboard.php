
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard - IT Helpdesk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="admin-dashboard">

    <div class="admin-header">
        <div>
            <h1>IT Helpdesk</h1>
            <p>User Support Portal</p>
        </div>

        <a href="logout.php" class="admin-logout">Logout</a>
    </div>

    <div class="admin-welcome">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
        <p>Manage your technical support requests and track their progress.</p>
    </div>

    <div class="admin-actions">
        <h2>What would you like to do?</h2>

        <p>Submit a new technical issue and get support from the IT team.</p>

        <a href="create_ticket.php" class="manage-btn">
            Raise a New Ticket
        </a>

        <br><br>

        <p>Check the status of your submitted support requests.</p>

        <a href="my_tickets.php" class="manage-btn">
            View My Tickets
        </a>
    </div>

    <footer class="admin-footer">
        IT Helpdesk Management System © 2026
    </footer>

</div>

</body>
</html>
