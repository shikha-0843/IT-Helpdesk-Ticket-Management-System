
<?php
session_start();
include 'db.php';

$message = "";

if (isset($_POST['admin_login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM admins WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $admin = mysqli_fetch_assoc($result);

        if (password_verify($password, $admin['password'])) {

            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];

            header("Location: admin_dashboard.php");
            exit();

        } else {
            $message = "Incorrect password!";
        }

    } else {
        $message = "Admin email not registered!";
    }
}
?>



<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - IT Helpdesk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="register-container">

    <div class="register-left">
        <h1>IT Helpdesk</h1>
        <p>Administrator Portal</p>
        <p>Login to manage support tickets, monitor requests and assist users.</p>
    </div>

    <div class="register-right">

        <h2>Admin Login</h2>
        <p class="subtitle">Enter your administrator credentials.</p>

        <?php if ($message != "") { ?>
            <p class="message">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php } ?>

        <form method="POST" action="">

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email"
                placeholder="Enter admin email" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password"
                placeholder="Enter admin password" required>
            </div>

            <button type="submit" name="admin_login" class="register-btn">
                Admin Login
            </button>

        </form>

        <p><a href="index.php">Back to Home</a></p>

    </div>

</div>

</body>
</html>
