<?php
session_start();
require_once 'config/db_connect.php';

// If user is already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Use prepared statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verify the hashed password
        if (password_verify($password, $user['password'])) {
            // Password is correct, start the session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            // Redirect to the dashboard
            header("Location: index.php");
            exit();
        } else {
            $error_message = "Username or Password incorrect!";
        }
    } else {
        $error_message = "Username or Password incorrect!";
    }
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Library Management System</title>
    <!-- We still need style.css for colors, fonts, and dark mode variables -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- FOUC Prevention Script is still useful -->
    <script>
        (function() {
            try {
                const theme = localStorage.getItem('theme');
                if (theme === 'dark') {
                    document.documentElement.classList.add('dark-theme');
                }
            } catch (e) {}
        })();
    </script>
</head>

<body>
    <!-- Simple Centered Login Wrapper -->
    <div class="login-wrapper">
        <div class="card login-box">
            <div style="text-align: center; margin-bottom: 24px;">
                <i class="fa-solid fa-book-bookmark" style="font-size: 40px; color: var(--c-primary);"></i>
                <h2 style="margin-top: 16px;">Login to LMS</h2>
            </div>

            <?php if (!empty($error_message)): ?>
                <div class="card message error" style="text-align: center;"><?php echo $error_message; ?></div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="btn" style="width: 100%; justify-content: center;">Login</button>
            </form>
        </div>
    </div>
</body>

</html>