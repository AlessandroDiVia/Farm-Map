<?php
session_start();

$API_KEY = 'AIzaSyC2nwbL-u-41w3A3e6v3tNW8g70yxC4zqw';
$DB_HOST = 'localhost';
$DB_NAME = 'db_farmamap';
$DB_USER = 'root';
$DB_PASS = '';

$utente_id = $_SESSION['user_id'] ?? null;
if (!$utente_id || !is_numeric($utente_id)) {
    echo json_encode(["reply" => "Utente non autenticato."]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$prompt = trim($data["message"] ?? "");

if (empty($prompt)) {
    echo json_encode(["reply" => "Messaggio vuoto."]);
    exit;
}

$system_prompt = <<<EOT
Sei FarmaBot, un assistente virtuale del sito FarmaMap. Ricevi una domanda da un utente e rispondi con la query SQL necessaria in formato semplice.

Regole importanti:
- Non fornire mai informazioni su utenti diversi dall'utente autenticato.
- Non generare query di modifica (INSERT, UPDATE, DELETE).
- Non generare query sulla tabella utenti per motivi di sicurezza.
- Se la domanda è ambigua, genera la query più probabile.
- Usa solo query SELECT.

Tabelle disponibili:
farmacie(id, nome, indirizzo, paese, orario_apertura, orario_chiusura, servizi)
farmaci(id, nome, principio_attivo, dosaggio, descrizione, controindicazioni, casa_farmaceutica, prescrizione, prezzo)
disponibilita_farmaci(id, farmacia_id, farmaco_id, quantita)
prenotazioni(id, utente_id, farmacia_id, farmaco_id, data_prenotazione, stato)
utenti(id, nome, email, password_hash, paese, data_registrazione, immagine_profilo)
EOT;

$payload = [
    "contents" => [
        ["role" => "user", "parts" => [["text" => $system_prompt]]],
        ["role" => "user", "parts" => [["text" => $prompt]]]
    ]
];

$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=$API_KEY";
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
$response = curl_exec($ch);
curl_close($ch);

$json = json_decode($response, true);
$sql = $json['candidates'][0]['content']['parts'][0]['text'] ?? null;

if (!$sql || stripos($sql, "select") === false) {
    echo json_encode(["reply" => "Nessuna query valida generata."]);
    exit;
}

$sql = trim($sql);
$sql = preg_replace('/^```sql\s*/i', '', $sql);
$sql = preg_replace('/\s*```$/', '', $sql);
$sql = rtrim($sql, "; \t\n\r\0\x0B");

if (stripos($sql, "from prenotazioni") !== false) {
    $wherePos = stripos($sql, "where");
    $clause = "utente_id = " . intval($utente_id);
    if ($wherePos !== false) {
        $sql = preg_replace('/where/i', "WHERE $clause AND", $sql, 1);
    } else {
        $sql .= " WHERE $clause";
    }
}

file_put_contents('debug_gemini_response.json', $response);


try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8", $DB_USER, $DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query($sql);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$results) {
        echo json_encode(["reply" => "Nessun risultato trovato."]);
        exit;
    }

    $reply = "";
    foreach ($results as $row) {
        $reply .= implode(" | ", $row) . "\n";
    }

    echo json_encode(["reply" => $reply]);
} catch (Exception $e) {
    echo json_encode(["reply" => "Errore SQL: " . $e->getMessage()]);
}
?>
