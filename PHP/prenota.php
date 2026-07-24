<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $utente_id = $_SESSION['user_id'];
    $farmaco_id = $_POST['farmaco_id'] ?? null;
    $farmacia_id = $_POST['farmacia_id'] ?? null;

    if ($farmaco_id && $farmacia_id) {
        $stmt = $conn->prepare("INSERT INTO prenotazioni (utente_id, farmaco_id, farmacia_id) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $utente_id, $farmaco_id, $farmacia_id);
        $stmt->execute();

        $update = $conn->prepare("UPDATE disponibilita_farmaci SET quantita = quantita - 1 WHERE farmaco_id = ? AND farmacia_id = ? AND quantita > 0");
        $update->bind_param("ii", $farmaco_id, $farmacia_id);
        $update->execute();

        if ($stmt->affected_rows > 0) {
            header("Location: ../farmaci.php");
            $_SESSION["success"] = "Prenotazione avvenuta con successo!";
        } else {
            header("Location: ../farmaci.php");
            $_SESSION["error"] = "Prenotazione non avvenuta";
        }

    } else {
        header("Location: ../farmaci.php");
        $_SESSION["error"] = "Errore nella prenotazione";
    }
}
?>
