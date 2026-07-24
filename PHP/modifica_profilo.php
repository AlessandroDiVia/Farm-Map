<?php
session_start();
require_once("config.php");

$user_id = $_SESSION["user_id"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $paese = $_POST["paese"];
    
    $update_query = "UPDATE utenti SET nome = ?, email = ?, paese = ? WHERE id = ?";
    $update_stmt = $conn->prepare($update_query);
    $update_stmt->bind_param("sssi", $nome, $email, $paese, $user_id);
    $update_stmt->execute();
    
    $_SESSION['nome'] = $nome;
    $_SESSION['email'] = $_POST["email"];
    $_SESSION['paese'] = $_POST["paese"];
    header("Location: ../dashboard_utente.php");
    exit();
}

header("Location: ../dashboard_utente.php");