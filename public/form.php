<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);
include "../backend/config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $doctor = trim($_POST["doctor"]);
    $date = $_POST["date"];
    $time = $_POST["time"];
    $symptoms = trim($_POST["symptoms"]);

    $stmt = $conn->prepare("INSERT INTO appointments (patient_name, patient_email, phone, doctor, appointment_date, appointment_time, symptoms) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $name, $email, $phone, $doctor, $date, $time, $symptoms);

    if ($stmt->execute()) {
        $message = "Appointment booked successfully!";
    } else {
        $message = "Error booking appointment!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Doctor Appointment</title>
    <link rel="stylesheet" href="stylee.css">
</head>
<body>

<div class="box">
    <h2>Book Doctor Appointment</h2>

    <form method="POST" action="">
        <input type="text" name="name" placeholder="Full Name" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="text" name="phone" placeholder="Phone Number" required><br>
        
        <select name="doctor" required>
            <option value="">Select Doctor</option>
            <option value="Dr. Smith">Dr. Smith</option>
            <option value="Dr. John">Dr. John</option>
            <option value="Dr. Emily">Dr. Emily</option>
        </select><br>

        <label>Appointment Date:</label><br>
        <input type="date" name="date" required><br>
        
        <label>Appointment Time:</label><br>
        <input type="time" name="time" required><br>

        <textarea name="symptoms" placeholder="Describe your symptoms..." rows="4"></textarea><br>

        <button type="submit">Book Appointment</button>
    </form>

    <p><?php echo $message; ?></p>
</div>

</body>
</html>
