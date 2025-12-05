<?php
include 'config.php';

$data = json_decode(file_get_contents("php://input"));

$email = $data->email;
$password = $data->password;

$stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

$response = [];

if ($stmt->num_rows == 1) {
    $stmt->bind_result($id, $name, $hashed_pass);
    $stmt->fetch();

    if (password_verify($password, $hashed_pass)) {
        $response = [
            "status" => "success",
            "message" => "Login successful",
            "user" => ["id" => $id, "name" => $name, "email" => $email]
        ];
    } else {
        $response = ["status" => "error", "message" => "Incorrect password"];
    }
} else {
    $response = ["status" => "error", "message" => "Email not found"];
}

echo json_encode($response);
?>
