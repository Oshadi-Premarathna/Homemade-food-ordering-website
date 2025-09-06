<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Optional: database connection (if needed)
// include 'db_connect.php';

// You can use session variables to show user details
$user_name = $_SESSION['user_name'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard - Food Paradise</title>
    <style>
       body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    position: relative;
    min-height: 100vh;
    overflow: hidden;
}

body::before {
    content: "";
    background: url('images/download (1).jpeg.jpg') no-repeat center center fixed;
    background-size: cover;
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    z-index: -1;
    filter: blur(8px);
    transform: scale(1.1); /* prevent edge blur cutoff */
}
        }
        .overlay {
            backdrop-filter: blur(5px);
            background-color: rgba(255, 255, 255, 0.2);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
             background-color: rgba(0,0,0,0.4); /* helps to see light text */
        }

        .header {
            background-color: #b71c1c;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .dashboard {
            padding: 40px;
            text-align: center;
        }

        .dashboard h2 {
            color: white;
        }
        .dashboard p{
            color: white;
        }

        .btn {
            display: inline-block;
            margin: 10px;
            padding: 12px 24px;
            background-color: #e53935;
            color: white;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn:hover {
            background-color: #c62828;
        }


.btn-logout {
    background-color: #e53935;
    color: white;
    padding: 10px 15px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
}
.btn-logout:hover {
    background-color: #b71c1c;
}


    </style>
</head>
<body>

<div class="header">
    <h1>Welcome to Food Paradise</h1>
</div>

<div class="dashboard">
    <h2>Hello, <?= htmlspecialchars($user_name) ?>!</h2>
    <p>What would you like to do today?</p>

    <a href="view_menu.php" class="btn">View Menu</a>
    <a href="my_orders.php" class="btn">My Orders</a>
    <a href="account.php" class="btn">Account Settings</a>
    <a href="logout.php" onclick="return confirmLogout();" class="btn-logout">Logout</a>
<script>
function confirmLogout() {
    return confirm("Do you want to logout?");
}
</script>

</div>

</body>
</html>
