<?php
require_once "db.php";

if (isset($_POST["register"])) {
  $username = trim($_POST["username"] ?? "");
  $email    = trim($_POST["email"] ?? "");
  $password = $_POST["password"] ?? "";

  if ($username === "" || $email === "" || $password === "") {
    die("Missing data");
  }

  // hash password
  $hashed = password_hash($password, PASSWORD_BCRYPT);

  // Prepared statement (prevents SQL Injection)
  $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
  $stmt->bind_param("sss", $username, $email, $hashed);

  if ($stmt->execute()) {
    echo "insertion done";
  } else {
    echo "Error: " . $stmt->error;
  }
  $stmt->close();
}
