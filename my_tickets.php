
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM tickets WHERE user_id = ? ORDER BY id DESC";
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Tickets - IT Helpdesk</title>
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
        <h2>My Support Tickets</h2>
        <p>View and track all your submitted support requests.</p>
    </div>

    <div class="admin-actions">
        <h2>Ticket History</h2>

        <?php if (mysqli_num_rows($result) > 0) { ?>
            <?php while ($ticket = mysqli_fetch_assoc($result)) { ?>

                <div class="ticket-card">
                    <h3><?php echo htmlspecialchars($ticket['subject']); ?></h3>

                    <p><strong>Ticket ID:</strong>
                    <?php echo $ticket['id']; ?></p>

                    <p><strong>Description:</strong>
                    <?php echo htmlspecialchars($ticket['description']); ?></p>

                    <p><strong>Priority:</strong>
                    <?php echo htmlspecialchars($ticket['priority']); ?></p>

                    <p><strong>Status:</strong>
                    <?php echo htmlspecialchars($ticket['status']); ?></p>

                    <p><strong>Created:</strong>
                    <?php echo htmlspecialchars($ticket['created_at']); ?></p>
                </div>

            <?php } ?>
        <?php } else { ?>

            <p>You have not submitted any tickets yet.</p>

        <?php } ?>

        <p>
            <a href="create_ticket.php" class="manage-btn">Raise New Ticket</a>
        </p>

        <p><a href="dashboard.php">Back to Dashboard</a></p>
    </div>

    <footer class="admin-footer">
        IT Helpdesk Management System © 2026
    </footer>

</div>

</body>
</html>