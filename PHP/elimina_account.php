<?php
session_start();
require_once("config.php");

if (!isset($_SESSION["user_id"]) || !isset($_POST["password_conferma"])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION["user_id"];
$password_input = $_POST["password_conferma"];

$query = $conn->prepare("SELECT password_hash FROM utenti WHERE id = ?");
$query->bind_param("i", $user_id);
$query->execute();
$query->bind_result($hash_password);
$query->fetch();
$query->close();

if (password_verify($password_input, $hash_password)) {
    $delete = $conn->prepare("DELETE FROM utenti WHERE id = ?");
    $delete->bind_param("i", $user_id);
    $delete->execute();
    $delete->close();

    session_destroy();
    header("Location: ../login.php");
    exit();
} else {
    echo "<p style='text-align: center;'>Password errata. <a href='../dashboard.php'>Torna indietro</a></p>";
}
?>
