
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if (isset($_POST['submit_ticket'])) {

    $user_id = $_SESSION['user_id'];
    $subject = trim($_POST['subject']);
    $description = trim($_POST['description']);
    $priority = $_POST['priority'];

if (!in_array($priority, ['Low', 'Medium', 'High'], true)) {
    $message = "Please select a valid priority.";
} else {
    $status = "Open";

    $sql = "INSERT INTO tickets (user_id, subject, description, status, priority)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "issss",
        $user_id,
        $subject,
        $description,
        $status,
        $priority
    );

    if (mysqli_stmt_execute($stmt)) {
        $message = "Ticket submitted successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Create Ticket - IT Helpdesk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="admin-dashboard">

    <div class="admin-header">
        <div>
            <h1>IT Helpdesk</h1>
            <p>Technical Support Portal</p>
        </div>

        <a href="logout.php" class="admin-logout">Logout</a>
    </div>

    <div class="admin-welcome">
        <h2>Raise a New Support Ticket</h2>
        <p>Describe your technical issue. Our IT support team will review your request.</p>
    </div>

    <div class="admin-actions">

        <h2>Ticket Details</h2>

        <?php if ($message != "") { ?>
            <p class="message"><?php echo htmlspecialchars($message); ?></p>
        <?php } ?>

        <form method="POST" action="">

            <div class="form-group">
                <label>Subject</label>
                <input type="text" name="subject"
                placeholder="Enter your issue subject" required>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="5"
                placeholder="Describe your technical issue..." required></textarea>
            </div>

            <div class="form-group">
                <label>Priority</label>
                <select name="priority" required>
                    <option value="">Select Priority</option>
                    <option value="Low">Low</option>
                    <option value="Medium">Medium</option>
                    <option value="High">High</option>
                </select>
            </div>

            <button type="submit" name="submit_ticket" class="register-btn">
                Submit Ticket
            </button>

        </form>

        <p style="margin-top:20px;">
            <a href="dashboard.php">Back to Dashboard</a>
        </p>

    </div>

    <footer class="admin-footer">
        IT Helpdesk Management System © 2026
    </footer>

</div>

</body>
</html>
