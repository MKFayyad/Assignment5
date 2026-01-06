<?php
session_start();
require_once "db.php";

if (isset($_POST["login"])) {
  $email = trim($_POST["email"] ?? "");
  $pass  = $_POST["password"] ?? "";

  $stmt = $conn->prepare("SELECT id, username, email, password FROM users WHERE email = ?");
  $stmt->bind_param("s", $email);
  $stmt->execute();

  $result = $stmt->get_result();
  $user = $result->fetch_assoc();
  $stmt->close();

  if ($user && password_verify($pass, $user["password"])) {
    // store user in session
    $_SESSION["user_id"] = $user["id"];
    $_SESSION["username"] = $user["username"];
    header("Location: home_page.php");
    exit;
  }

  echo "Invalid email or password";
}
