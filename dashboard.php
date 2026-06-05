<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f4f8; }
        .navbar {
            background: #2980b9;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar h1 { font-size: 20px; }
        .navbar a {
            color: white;
            text-decoration: none;
            font-size: 14px;
            background: #e74c3c;
            padding: 8px 16px;
            border-radius: 5px;
        }
        .cards {
            display: flex;
            gap: 20px;
            padding: 30px;
            flex-wrap: wrap;
        }
        .card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            width: 200px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-decoration: none;
            color: #2c3e50;
        }
        .card:hover { background: #2980b9; color: white; }
        .card h2 { font-size: 40px; margin-bottom: 10px; }
        .card p { font-size: 14px; }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>🏥 Hospital Management System</h1>
        <a href="logout.php">Logout</a>
    </div>
    <div class="cards">
        <a class="card" href="patients/add.php">
            <h2>👤</h2>
            <p>Add Patient</p>
        </a>
        <a class="card" href="patients/list.php">
            <h2>📋</h2>
            <p>Patient List</p>
        </a>
        <a class="card" href="rooms/allot.php">
            <h2>🛏️</h2>
            <p>Room Allotment</p>
        </a>
        <a class="card" href="rooms/list.php">
            <h2>🏠</h2>
            <p>Room List</p>
        </a>
        <a class="card" href="billing/generate.php">
            <h2>💰</h2>
            <p>Generate Bill</p>
        </a>
    </div>
</body>
</html>