<?php

$conn = new mysqli("localhost", "root", "", "sghitech_db");

if ($conn->connect_error) {
  die("Database Connection Failed");
}

$name = $_POST['name'];
$email = $_POST['email'];
$subject = $_POST['subject'];
$message = $_POST['message'];

$stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $subject, $message);

if ($stmt->execute()) {
  echo "OK";
} else {
  echo "Error";
}

$stmt->close();
$conn->close();

?>