<?php
include 'db_connect.php';
session_start();

$message = "";
$registered = false;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["name"]) && isset($_POST["email"]) && isset($_POST["password"])) {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $message = "Email already registered!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $password);
        if ($stmt->execute()) {
            
    $user_id = $stmt->insert_id;

    $_SESSION["user_id"] = $user_id;           
    $_SESSION["user_name"] = $name;
    $_SESSION["user_email"] = $email;

    $registered = true;
            $message = "Registration Successful!";
        } else {
            $message = "Error registering user.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - Food Paradise</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: url('images/download (1).jpeg.jpg') no-repeat center center fixed;
            background-size: cover;
        }

        .overlay {
            backdrop-filter: blur(4px);
            background-color: rgba(255, 255, 255, 0.2);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        form {
            background: #fff8e1;
            padding: 30px;
            border-radius: 15px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 0 10px rgba(0,0,0,0.3);
            position: relative;
              border: 2px solid #ffd54f;
        }

        h2 {
            text-align: center;
            color: #d32f2f;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
        }

        input[type="submit"], .login-btn {
            background-color: #e53935;
            color: white;
            font-weight: bold;
            border: none;
            cursor: pointer;
            border-radius: 8px;
            padding: 10px 16px;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
         input[type="submit"]:hover {
            background-color: #c62828;
        }

        .msg {
            text-align: center;
            margin-top: 15px;
            color: green;
            font-weight: bold;
        }

        .error {
            color: red;
        }

        .login-box {
            text-align: center;
            margin-top: 15px;
        }

        .login-box p {
            margin: 8px;
            font-weight: bold;
            color: black;
        }
    </style>
</head>
<body>
<div class="overlay">
    <form method="post" action="">
        <h2>Create Your Account</h2>

        <?php if (!$registered): ?>
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="submit" value="Register Now">
        <?php endif; ?>

        <?php if (!empty($message)): ?>
            <p class="<?= $registered ? 'msg' : 'error' ?>"><?= $message ?></p>
        <?php endif; ?>

        <?php if ($registered): ?>
            <div class="login-box">
                <a href="user_dashboard.php" class="login-btn">OK</a>
            </div>
        <?php endif; ?>

        <?php if (!$registered): ?>
            <div class="login-box">
                <p>Already have an account?</p>
                <a href="login.php" class="login-btn">Login Now</a>
            </div>
        <?php endif; ?>
    </form>
</div>
</body>
</html>
