
<?php
session_start();
include 'db.php';

$message = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            header("Location: dashboard.php");
            exit();

        } else {
            $message = "Incorrect password!";
        }

    } else {
        $message = "Email not registered!";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Login - IT Helpdesk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="register-container">

    <div class="register-left">
        <h1>IT Helpdesk</h1>
        <p>Welcome Back!</p>
        <p>Login to your account to raise support tickets and track your technical issues.</p>
    </div>

    <div class="register-right">

        <h2>User Login</h2>
        <p class="subtitle">Enter your account details to continue.</p>

        <?php if ($message != "") { ?>
            <p class="message">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php } ?>

        <form method="POST" action="">

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email"
                placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password"
                placeholder="Enter your password" required>
            </div>

            <button type="submit" name="login" class="register-btn">
                Login
            </button>

        </form>

        <p>Don't have an account?
            <a href="register.php">Register here</a>
        </p>

        <p><a href="index.php">Back to Home</a></p>

    </div>

</div>

</body>
</html>
