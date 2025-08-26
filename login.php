<?php
session_start();
include "../Backend/config.php";

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Handles registration
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])) {
    // Get the form data
    $signup_username = $_POST['signup-username'];
    $signup_gender = $_POST['signup-gender'];
    $signup_email = $_POST['signup-email'];
    $signup_password = password_hash($_POST['signup-password'], PASSWORD_DEFAULT); // Hashing the password

    // Check if username or email already present in database
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? OR email=?");
    $stmt->bind_param("ss", $signup_username, $signup_email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $error = "Username or Email already exists.";
    } else {
        // Insert new user into the database
        $created_at = date("Y-m-d H:i:s"); // Get the current timestamp

        $stmt = $conn->prepare("INSERT INTO users (username, email, gender, password, created_at) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $signup_username, $signup_email, $signup_gender, $signup_password, $created_at);
        
        if ($stmt->execute()) {
            $success = "Account created successfully!";
        } else {
            $error = "Error: " . $stmt->error;  // Output the error message if query fails
        }
    }
}

// Handles Login
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    // Get the form data
    $signin_username = $_POST['signin-username'];
    $signin_password = $_POST['signin-password'];

    // Check if user exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $signin_username);
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // Verify password
        if(password_verify($signin_password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id']; // Updated to match your database column name
            $_SESSION['username'] = $user['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid username or password.";
        }
    } else {
        $error = "No user found with that username.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="x-UA-Compatible" content="IE-edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- CSS -->
    <link rel="stylesheet" href="style.css">
    <!-- Boxicons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <title>HOPE FOR LIFE | LOGIN</title>
</head>
<body>
    <div class="container" id="container">
        <!-- Sign-up Form -->
        <div class="form-container sign-up-container">
            <form id="signup-form" action="login.php" method="POST">
                <h1>Create Account</h1>
                <div class="social-container">
                    <a href="#" class="social"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="social"><i class="fa-brands fa-google-plus-g"></i></a>
                    <a href="#" class="social"><i class="fa-brands fa-linkedin"></i></a>
                </div>
                <span>or use your email for registration</span>
                <div class="input-container">
                    <input type="text" name="signup-username" placeholder="Username">
                </div>
                <div class="input-container">
                    <select name="signup-gender" class="gender-select">
                        <option value="" disabled selected>Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="input-container">
                    <input type="email" name="signup-email" placeholder="Email">
                </div>
                <div class="input-container">
                    <input type="password" name="signup-password" placeholder="Password">
                </div>
                <div class="alert-box">
                    <?php if (isset($error)) echo "<p class='error-message'>$error</p>"; ?>
                    <?php if (isset($success)) echo "<p class='success-message'>$success</p>"; ?>
                </div>
                <button type="submit" name="register">Sign Up</button>
            </form>
        </div>

        <!-- Sign-in Form -->
        <div class="form-container sign-in-container">
            <form id="signin-form" action="login.php" method="POST">
                <h1>Sign In</h1>
                <div class="social-container">
                    <a href="#" class="social"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="social"><i class="fa-brands fa-google-plus-g"></i></a>
                    <a href="#" class="social"><i class="fa-brands fa-linkedin"></i></a>
                </div>
                <span>or use your account</span>
                <div class="input-container">
                    <input type="text" name="signin-username" placeholder="Username">
                </div>
                <div class="input-container">
                    <input type="password" name="signin-password" placeholder="Password">
                </div>
                <a href="#">Forgot your password?</a>
                <div class="alert-box">
                    <?php if (isset($error)) echo "<p class='error-message'>$error</p>"; ?>
                </div>
                <button type="submit" name="login">Sign In</button>
            </form>
        </div>

        <!-- Overlay -->
        <div class="overlay-container">
            <div class="overlay">
                <div class="overlay-panel overlay-left">
                    <h1>Welcome to HFL</h1>
                    <p>Please Subscribe and Support Our Channel</p>
                    <button class="press" id="signIn">Sign In</button>
                </div>
                <div class="overlay-panel overlay-right">
                    <h1>HOPE FOR LIFE</h1>
                    <p>Stay Safely and Stay Healthy!!</p>
                    <button class="press" id="signUp">Sign Up</button>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        // Panel Switch Functionality
        const signUpButton = document.getElementById("signUp");
        const signInButton = document.getElementById("signIn");
        const container = document.getElementById("container");
        
        signUpButton.addEventListener('click', () => {
            container.classList.add("right-panel-active");
        });

        signInButton.addEventListener('click', () => {
            container.classList.remove("right-panel-active");
        });
    });
    </script>
</body>
</html>