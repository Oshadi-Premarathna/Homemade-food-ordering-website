<?php
include 'db_connect.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = $_POST['email'];
    $password = $_POST['password'];

    // Fetch admin from DB
    $stmt = $conn->prepare("SELECT * FROM admin WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();

        if ($admin['password'] === $password) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['admin_profile'] = $admin['profile'];

            echo "<script>alert('Login successful!'); window.location.href='admin_dashboard.php';</script>";
        } else {
            echo "<script>alert('Invalid password!');</script>";
        }
    } else {
        echo "<script>alert('Admin account not found!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - Food Paradise</title>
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
            display: block;
            margin: 10px 0;
            padding: 10px;
            width: 100%;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        input[type="submit"] {
            background-color: #e53935;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #c62828;
        }

        .registation-link {
            text-align: center;
            margin-top: 10px;
        }

        .registation-link a {
            text-decoration: none;
            background-color: green;
            color: white;
            padding: 8px 20px;
            border-radius: 8px;
            display: inline-block;
            margin-top: 10px;
            font-weight: bold;
        }

        .registation-link a:hover {
            background-color: darkgreen;
        }
    </style>
</head>
<body>
    <div class="overlay">
    <form method="post">
        <h2>Admin Login</h2>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" value="Login Now">
         <div class="registation-link">
                <p>You have not an account?</p>
                <a href="admin.php">Register Now</a>
            </div>
    </form>
</body>
</html>
