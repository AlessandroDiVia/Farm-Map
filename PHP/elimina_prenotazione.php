<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id_prenotazione"])) {
    $id = intval($_POST["id_prenotazione"]);

    $sql = "DELETE FROM prenotazioni WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: ../dashboard_utente.php");
        exit();
    } else {
        echo "Errore durante l'eliminazione della prenotazione.";
    }

    $stmt->close();
}

$conn->close();
?>
