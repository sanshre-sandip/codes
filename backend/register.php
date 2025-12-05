<?php
include 'config.php';

$data = json_decode(file_get_contents("php://input"));

$name = $data->name;
$email = $data->email;
$password = password_hash($data->password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $password);

$response = [];

if ($stmt->execute()) {
    $response = ["status" => "success", "message" => "User registered"];
} else {
    $response = ["status" => "error", "message" => "Email already exists"];
}

echo json_encode($response);
?>
