
<?php
session_start();
include 'db.php';
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

if (isset($_POST['update_status'])) {

    $ticket_id = $_POST['ticket_id'];
    $status = $_POST['status'];

if (!in_array($status, ['Open', 'In Progress', 'Resolved'], true)) {
    die("Invalid ticket status.");
}

    $sql = "UPDATE tickets SET status = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "si", $status, $ticket_id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: admin_tickets.php");
        exit();
    }
}




$sql = "SELECT tickets.*, 
        users.name AS user_name, 
        users.email AS user_email
        FROM tickets
        INNER JOIN users ON tickets.user_id = users.id
        ORDER BY tickets.id DESC";

$result = mysqli_query($conn, $sql);
?>


<!DOCTYPE html>
<html>
<head>
    <title>Manage Tickets - IT Helpdesk</title>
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
        <h2>Manage All Tickets</h2>
        <p>View user requests and update their support status.</p>
    </div>

    <div class="admin-actions">

        <h2>All Support Tickets</h2>

        <?php if (mysqli_num_rows($result) > 0) { ?>

            <?php while ($ticket = mysqli_fetch_assoc($result)) { ?>

                <div class="ticket-card">

                    <h3><?php echo htmlspecialchars($ticket['subject']); ?></h3>

                    <p><strong>Ticket ID:</strong>
                    <?php echo $ticket['id']; ?></p>

                    <p><strong>User Name:</strong>
                    <?php echo htmlspecialchars($ticket['user_name']); ?></p>

                    <p><strong>User Email:</strong>
                    <?php echo htmlspecialchars($ticket['user_email']); ?></p>

                    <p><strong>Description:</strong>
                    <?php echo htmlspecialchars($ticket['description']); ?></p>

                    <p><strong>Priority:</strong>
                    <?php echo htmlspecialchars($ticket['priority']); ?></p>

                    <p><strong>Status:</strong>
                    <?php echo htmlspecialchars($ticket['status']); ?></p>

                    <p><strong>Created:</strong>
                    <?php echo htmlspecialchars($ticket['created_at']); ?></p>

                    <form method="POST" action="">
                        <input type="hidden" name="ticket_id"
                        value="<?php echo $ticket['id']; ?>">

                        <label><strong>Update Status:</strong></label>

                        <select name="status" required>
                            <option value="Open">Open</option>
                            <option value="In Progress">In Progress</option>
                            <option value="Resolved">Resolved</option>
                        </select>

                        <button type="submit" name="update_status">
                            Update Status
                        </button>
                    </form>

                </div>

            <?php } ?>

        <?php } else { ?>

            <p>No tickets available.</p>

        <?php } ?>

        <p><a href="admin_dashboard.php">Back to Dashboard</a></p>

    </div>

</div>

</body>
</html>
