<?php
$prenotazioni = [];

$user_id = $_SESSION["user_id"];
$sql = "SELECT
          p.id,
          p.data_prenotazione,
          p.stato,
          f.nome AS nome_farmaco,
          fc.nome AS farmacia
        FROM prenotazioni p
        JOIN farmaci f ON p.farmaco_id = f.id
        JOIN farmacie fc ON p.farmacia_id = fc.id
        WHERE p.utente_id = ?
        ORDER BY p.data_prenotazione DESC";

if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $prenotazioni[] = $row;
    }
    $stmt->close();
}