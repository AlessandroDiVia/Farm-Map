<?php
session_start();
require_once("config.php");

if (!isset($_SESSION["user_id"])) {
    die("Accesso negato. Effettua il login.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["nuova_immagine"])) {
    $userId = $_SESSION["user_id"];
    $immagine = $_FILES["nuova_immagine"]["tmp_name"];

    if (is_uploaded_file($immagine)) {
        $datiImmagine = file_get_contents($immagine);

        $sql = "UPDATE utenti SET immagine_profilo = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            die("Errore nella preparazione della query: " . $conn->error);
        }

        $stmt->bind_param("bi", $null, $userId); // placeholder per il blob
        $stmt->send_long_data(0, $datiImmagine);

        if ($stmt->execute()) {
            $_SESSION["immagine_profilo"] = "data:image/jpeg;base64, " . base64_encode($datiImmagine);
            echo "Immagine aggiornata con successo.";
        } else {
            echo "Errore durante l'aggiornamento dell'immagine: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Errore nel caricamento del file.";
    }

    $conn->close();
} else {
    echo "Nessun file inviato.";
}

header("Location: ../dashboard_utente.php");
exit();
?>
