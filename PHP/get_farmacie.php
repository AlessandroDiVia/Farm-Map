<?php
session_start();

require_once 'config.php';

if (!isset($_SESSION['paese'])) {
    echo json_encode([]);
    exit;
}

$paese = $_SESSION['paese'];

$stmt = $conn->prepare("SELECT nome, indirizzo, latitudine, longitudine, orario_apertura, orario_chiusura FROM farmacie WHERE paese = ?");
$stmt->bind_param("s", $paese);
$stmt->execute();
$result = $stmt->get_result();

$farmacie = [];
while ($row = $result->fetch_assoc()) {
    $farmacie[] = $row;
}

echo json_encode($farmacie);
?>
