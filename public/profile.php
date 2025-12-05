<?php
session_start();
include "../backend/config.php";

// Check if user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];
$user_name = $_SESSION["user_name"];
$user_email = "";

// Optional: fetch email from database if needed
$stmt_user = $conn->prepare("SELECT email FROM users WHERE id=?");
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$stmt_user->bind_result($user_email);
$stmt_user->fetch();
$stmt_user->close();

// Fetch appointments of logged-in user
$stmt = $conn->prepare("SELECT doctor, appointment_date, appointment_time, symptoms FROM appointments WHERE patient_email=? ORDER BY appointment_date DESC");
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="box">
    <h2>Welcome, <?php echo htmlspecialchars($user_name); ?> 👋</h2>
    <p>Email: <?php echo htmlspecialchars($user_email); ?></p>

    <h3>Your Appointments:</h3>

    <?php if ($result->num_rows > 0): ?>
        <table border="1" width="100%" style="border-collapse: collapse; margin-top:10px;">
            <tr>
                <th>Doctor</th>
                <th>Date</th>
                <th>Time</th>
                <th>Symptoms</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['doctor']); ?></td>
                <td><?php echo htmlspecialchars($row['appointment_date']); ?></td>
                <td><?php echo htmlspecialchars($row['appointment_time']); ?></td>
                <td><?php echo htmlspecialchars($row['symptoms']); ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No appointments found.</p>
    <?php endif; ?>

    <br>
    <a href="form.php">Book New Appointment</a> | 
    <a href="logout.php">Logout</a>
</div>

</body>
</html>
