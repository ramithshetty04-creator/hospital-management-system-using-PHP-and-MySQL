<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}
include '../db.php';

// Add room if form submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $room_number = $_POST['room_number'];
    $type = $_POST['type'];
    $price = $_POST['price_per_day'];

    $sql = "INSERT INTO rooms (room_number, type, price_per_day) 
            VALUES ('$room_number', '$type', '$price')";
    mysqli_query($conn, $sql);
}

$result = mysqli_query($conn, "SELECT * FROM rooms ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Room List</title>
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
        .navbar a { color: white; text-decoration: none; }
        .container { padding: 30px; }
        .form-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        input, select {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            flex: 1;
        }
        button {
            padding: 10px 20px;
            background: #2980b9;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        th {
            background: #2980b9;
            color: white;
            padding: 12px;
            text-align: left;
        }
        td { padding: 12px; border-bottom: 1px solid #ddd; }
        tr:hover { background: #f5f5f5; }
        .available { color: green; font-weight: bold; }
        .occupied { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>🏥 Hospital MS</h1>
        <a href="../dashboard.php">← Back to Dashboard</a>
    </div>
    <div class="container">
        <h2 style="margin-bottom:20px; color:#2c3e50;">Room List</h2>
        <form method="POST" class="form-box">
            <input type="text" name="room_number" placeholder="Room Number" required>
            <select name="type" required>
                <option value="">Select Type</option>
                <option value="General">General</option>
                <option value="Semi-Private">Semi-Private</option>
                <option value="Private">Private</option>
                <option value="ICU">ICU</option>
            </select>
            <input type="number" name="price_per_day" placeholder="Price Per Day" required>
            <button type="submit">Add Room</button>
        </form>
        <table>
            <tr>
                <th>ID</th>
                <th>Room No</th>
                <th>Type</th>
                <th>Price/Day</th>
                <th>Status</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['room_number']; ?></td>
                <td><?php echo $row['type']; ?></td>
                <td>₹<?php echo $row['price_per_day']; ?></td>
                <td class="<?php echo strtolower($row['status']); ?>">
                    <?php echo $row['status']; ?>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>