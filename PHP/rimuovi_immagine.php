<?php
session_start();
require_once("config.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

if (!empty($_SESSION["immagine_profilo"]) && file_exists("../" . $_SESSION["immagine_profilo"])) {
    unlink("../" . $_SESSION["immagine_profilo"]);
}

$stmt = $conn->prepare("UPDATE utenti SET immagine_profilo = NULL WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();

$_SESSION["immagine_profilo"] = null;

header("Location: ../dashboard_utente.php");
exit();
?>
