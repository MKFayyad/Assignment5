<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: login_ui.php");
    exit;
}

require_once "db.php";

if (isset($_POST["add_comment"])) {
    $comment = $_POST["comment"];

    $stmt = $conn->prepare("INSERT INTO comments (comment_text) VALUES (?)");
    $stmt->bind_param("s", $comment);
    $stmt->execute();
    $stmt->close();

    header("Location: home_page.php");
    exit;
}

header("Location: home_page.php");
exit;
