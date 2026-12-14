
<?php
include 'db.php';

$message = "";

if (isset($_POST['register'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password)
            VALUES (?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $name, $email, $password);

    if (mysqli_stmt_execute($stmt)) {
        $message = "Registration successful!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>



<!DOCTYPE html>
<html>
<head>
    <title>Register - IT Helpdesk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="register-container">

    <div class="register-left">
        <h1>IT Helpdesk</h1>
        <p>Create Your Account</p>
        <p>Register to submit technical support requests and track their progress easily.</p>
    </div>

    <div class="register-right">

        <h2>User Registration</h2>
        <p class="subtitle">Fill in your details to create an account.</p>

        <?php if ($message != "") { ?>
            <p class="message">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php } ?>

        <form method="POST" action="">

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name"
                placeholder="Enter your full name" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email"
                placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password"
                placeholder="Create a password" required>
            </div>

            <button type="submit" name="register" class="register-btn">
                Create Account
            </button>

        </form>

        <p>Already have an account?
            <a href="login.php">Login here</a>
        </p>

        <p><a href="index.php">Back to Home</a></p>

    </div>

</div>

</body>
</html>
