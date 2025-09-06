<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = $_POST['password'];

    // Profile image upload
    $profile_name = $_FILES['profile']['name'];
    $profile_tmp  = $_FILES['profile']['tmp_name'];
    $profile_path = 'admin_images/' . $profile_name;

    move_uploaded_file($profile_tmp, $profile_path);

    // Insert into DB
    $stmt = $conn->prepare("INSERT INTO admin (name, email, password, profile) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $password, $profile_name);

    if ($stmt->execute()) {
        echo "<script>alert('Admin registered successfully!'); window.location.href='admin_login.php';</script>";
    } else {
        echo "Registration failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Register - Food Paradise</title>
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
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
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

        .login-link {
            text-align: center;
            margin-top: 10px;
        }

        .login-link a {
            text-decoration: none;
            background-color: green;
            color: white;
            padding: 8px 20px;
            border-radius: 8px;
            display: inline-block;
            margin-top: 10px;
            font-weight: bold;
        }

        .login-link a:hover {
            background-color: darkgreen;
        }
    </style>
</head>
<body>
    <div class="overlay">
        <form method="post" enctype="multipart/form-data">
            <h2>Admin Registration</h2>
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="file" name="profile" accept="image/*" required>
            <input type="submit" value="Register Now">
            <div class="login-link">
                <p>Already have an account?</p>
                <a href="admin_login.php">Login Now</a>
            </div>
        </form>
    </div>
</body>
</html>
