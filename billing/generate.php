<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}
include '../db.php';

$bookings = mysqli_query($conn, "
    SELECT b.id, p.name, r.room_number, r.type, r.price_per_day, 
           b.admit_date, b.discharge_date, b.status
    FROM bookings b
    JOIN patients p ON b.patient_id = p.id
    JOIN rooms r ON b.room_id = r.id
    WHERE b.status = 'Active'
");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $booking_id = $_POST['booking_id'];
    $discharge_date = $_POST['discharge_date'];
    $total_amount = $_POST['total_amount'];

    // Update booking discharge date and status
    mysqli_query($conn, "UPDATE bookings SET discharge_date='$discharge_date', 
                         status='Discharged' WHERE id='$booking_id'");

    // Get room id to free it
    $b = mysqli_fetch_assoc(mysqli_query($conn, 
         "SELECT room_id FROM bookings WHERE id='$booking_id'"));
    mysqli_query($conn, "UPDATE rooms SET status='Available' WHERE id='".$b['room_id']."'");

    // Insert bill
    $sql = "INSERT INTO billing (booking_id, total_amount, paid, payment_date) 
            VALUES ('$booking_id', '$total_amount', 'Yes', NOW())";
    mysqli_query($conn, $sql);

    $success = "Bill generated successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Generate Bill</title>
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
        h2 { margin-bottom: 20px; color: #2c3e50; }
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
        input[type="date"] {
            padding: 6px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .btn {
            padding: 6px 12px;
            background: #27ae60;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .success { color: green; margin-bottom: 15px; font-weight: bold; }
    </style>
    <script>
        function calculateBill(pricePerDay, admitDate, inputId) {
            var discharge = document.getElementById('discharge_' + inputId).value;
            if (discharge) {
                var admit = new Date(admitDate);
                var dis = new Date(discharge);
                var days = Math.ceil((dis - admit) / (1000 * 60 * 60 * 24));
                if (days < 1) days = 1;
                var total = days * pricePerDay;
                document.getElementById('total_' + inputId).value = total;
            }
        }
    </script>
</head>
<body>
    <div class="navbar">
        <h1>🏥 Hospital MS</h1>
        <a href="../dashboard.php">← Back to Dashboard</a>
    </div>
    <div class="container">
        <h2>Generate Bill</h2>
        <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>
        <table>
            <tr>
                <th>Patient</th>
                <th>Room</th>
                <th>Type</th>
                <th>Price/Day</th>
                <th>Admit Date</th>
                <th>Discharge Date</th>
                <th>Total (₹)</th>
                <th>Action</th>
            </tr>
            <?php 
            $i = 0;
            while ($row = mysqli_fetch_assoc($bookings)) { 
            $i++;
            ?>
            <tr>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['room_number']; ?></td>
                <td><?php echo $row['type']; ?></td>
                <td>₹<?php echo $row['price_per_day']; ?></td>
                <td><?php echo $row['admit_date']; ?></td>
                <td>
                    <input type="date" id="discharge_<?php echo $i; ?>" 
                           onchange="calculateBill(<?php echo $row['price_per_day']; ?>, 
                           '<?php echo $row['admit_date']; ?>', <?php echo $i; ?>)">
                </td>
                <td>
                    <input type="number" id="total_<?php echo $i; ?>" 
                           style="width:80px;padding:6px;border:1px solid #ddd;border-radius:4px;" 
                           readonly>
                </td>
                <td>
                    <form method="POST">
                        <input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">
                        <input type="hidden" name="discharge_date" 
                               id="hd_discharge_<?php echo $i; ?>">
                        <input type="hidden" name="total_amount" 
                               id="hd_total_<?php echo $i; ?>">
                        <button class="btn" type="submit" 
                                onclick="
                                document.getElementById('hd_discharge_<?php echo $i; ?>').value = 
                                document.getElementById('discharge_<?php echo $i; ?>').value;
                                document.getElementById('hd_total_<?php echo $i; ?>').value = 
                                document.getElementById('total_<?php echo $i; ?>').value;">
                            Generate
                        </button>
                    </form>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>