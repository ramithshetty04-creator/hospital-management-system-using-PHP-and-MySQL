<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}
include '../db.php';

$patients = mysqli_query($conn, "SELECT * FROM patients");
$rooms = mysqli_query($conn, "SELECT * FROM rooms WHERE status='Available'");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_id = $_POST['patient_id'];
    $room_id = $_POST['room_id'];
    $admit_date = $_POST['admit_date'];

    // Insert booking
    $sql = "INSERT INTO bookings (patient_id, room_id, admit_date) 
            VALUES ('$patient_id', '$room_id', '$admit_date')";

    if (mysqli_query($conn, $sql)) {
        // Update room status to Occupied
        mysqli_query($conn, "UPDATE rooms SET status='Occupied' WHERE id='$room_id'");
        $success = "Room allotted successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Room Allotment</title>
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
        .container {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 { margin-bottom: 20px; color: #2c3e50; }
        select, input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #2980b9;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            cursor: pointer;
        }
        button:hover { background: #1a6fa8; }
        .success { color: green; margin-bottom: 15px; }
        .error { color: red; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>🏥 Hospital MS</h1>
        <a href="../dashboard.php">← Back to Dashboard</a>
    </div>
    <div class="container">
        <h2>Room Allotment</h2>
        <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <select name="patient_id" required>
                <option value="">Select Patient</option>
                <?php 
                // Reset pointer
                mysqli_data_seek($patients, 0);
                while ($p = mysqli_fetch_assoc($patients)) { ?>
                <option value="<?php echo $p['id']; ?>">
                    <?php echo $p['name']; ?> (<?php echo $p['phone']; ?>)
                </option>
                <?php } ?>
            </select>

            <select name="room_id" required>
                <option value="">Select Available Room</option>
                <?php while ($r = mysqli_fetch_assoc($rooms)) { ?>
                <option value="<?php echo $r['id']; ?>">
                    Room <?php echo $r['room_number']; ?> - 
                    <?php echo $r['type']; ?> - 
                    ₹<?php echo $r['price_per_day']; ?>/day
                </option>
                <?php } ?>
            </select>

            <input type="date" name="admit_date" required>
            <button type="submit">Allot Room</button>
        </form>
    </div>
</body>
</html>