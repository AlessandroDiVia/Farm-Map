<?php
session_start();
require_once("config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION["user_id"];
    $current_password = $_POST["pass"] ?? '';
    $new_password = $_POST["pass1"] ?? '';

    if (empty($current_password) || empty($new_password)) {
        $_SESSION["error"] = "Tutti i campi sono obbligatori.";
        header("Location: ../dashboard_utente.php");
        exit();
    }

    $stmt = $conn->prepare("SELECT password_hash FROM utenti WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows !== 1) {
        $_SESSION["error"] = "Utente non trovato.";
        header("Location: ../dashboard_utente.php");
        exit();
    }

    $row = $result->fetch_assoc();

    if (!password_verify($current_password, $row["password_hash"])) {
        $_SESSION["error"] = "Password attuale errata.";
        header("Location: ../dashboard_utente.php");
        exit();
    }

    $new_hash = password_hash($new_password, PASSWORD_DEFAULT);

    $update = $conn->prepare("UPDATE utenti SET password_hash = ? WHERE id = ?");
    $update->bind_param("si", $new_hash, $user_id);

    if ($update->execute()) {
        $_SESSION["success"] = "Password cambiata con successo.";
    } else {
        $_SESSION["error"] = "Errore durante l'aggiornamento della password.";
    }

    $stmt->close();
    $update->close();
    $conn->close();

    header("Location: ../dashboard_utente.php");
    exit();
} else {
    header("Location: ../dashboard_utente.php");
    exit();
}
