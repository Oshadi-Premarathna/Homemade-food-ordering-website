<?php
include 'db_connect.php';
session_start();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["user_type"] = $user["user_type"];

            header("Location:user_dashboard.php"); // Redirect after login
            exit();
        } else {
            $message = "Incorrect password.";
        }
    } else {
        $message = "No user found with this email.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Food Paradise</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: url('images/download (1).jpeg.jpg') no-repeat center center fixed;
            background-size: cover;
        }

        .overlay {
            backdrop-filter: blur(6px);
            background-color: rgba(255, 255, 255, 0.2);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

         form {
            background: #fff8e1;
            border: 2px solid #ffd54f;
            border-radius: 15px;
            padding: 30px;
            width: 350px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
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

        input[type="submit"] {
            background-color: #e53935;
            color: white;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }

        .msg {
            text-align: center;
            margin-top: 15px;
            color: black;
        }

        .register-box {
            text-align: center;
            margin-top: 10px;
        }

        .register-box p {
            margin: 5px;
            font-weight: bold;
            color: black;
        }

        .register-btn {
            display: inline-block;
            background-color:green;
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="overlay">
    <form method="post" action="">
        <h2>Welcome Back</h2>

        

        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" value="Login">
        <div class="register-box">
            <p>Don't have an account?</p>
            <a href="register.php" class="register-btn">Register Here</a>
        </div>

        <?php if ($message != ""): ?>
            <p class="msg"><?= $message ?></p>
        <?php endif; ?>
    </form>
</div>

</body>
</html>
