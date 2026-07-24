<?php
session_start();
require_once("config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = trim($_POST["nome"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password_raw = $_POST["password"] ?? "";
    $paese = trim($_POST["paese"] ?? "");
    $immagine = null;

    $errors = [];

    if (empty($nome)) {
        $errors[] = "Il nome è obbligatorio.";
    }

    if (empty($email)) {
        $errors[] = "L'email è obbligatoria.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Formato email non valido.";
    }

    if (empty($password_raw)) {
        $errors[] = "La password è obbligatoria.";
    } elseif (strlen($password_raw) < 6) {
        $errors[] = "La password deve contenere almeno 6 caratteri.";
    }

    if (empty($paese)) {
        $errors[] = "Il paese è obbligatorio.";
    }

    if (isset($_FILES["immagine"]) && $_FILES["immagine"]["size"] > 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $file_type = mime_content_type($_FILES["immagine"]["tmp_name"]);

        if (!in_array($file_type, $allowed_types)) {
            $errors[] = "Il formato dell'immagine non è supportato. Usa JPG, PNG o GIF.";
        } elseif ($_FILES["immagine"]["size"] > 2 * 1024 * 1024) { // max 2MB
            $errors[] = "L'immagine non deve superare i 2MB.";
        } else {
            $immagine = file_get_contents($_FILES["immagine"]["tmp_name"]);
        }
    }

    if (!empty($errors)) {
        $_SESSION['error'] = implode("<br>", $errors);
        header("Location: ../register.php");
        exit();
    }

    $check_sql = "SELECT id FROM utenti WHERE email = ?";
    $check_stmt = $conn->prepare($check_sql);
    if ($check_stmt === false) {
        $_SESSION['error'] = "Errore nel database: " . $conn->error;
        header("Location: ../register.php");
        exit();
    }
    $check_stmt->bind_param("s", $email);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        $_SESSION['error'] = "Questa email è già registrata.";
        $check_stmt->close();
        header("Location: ../register.php");
        exit();
    }
    $check_stmt->close();

    $password = password_hash($password_raw, PASSWORD_DEFAULT);

    $sql = "INSERT INTO utenti (nome, email, password_hash, paese, immagine_profilo) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        $_SESSION['error'] = "Errore nel database: " . $conn->error;
        header("Location: ../register.php");
        exit();
    }

    $stmt->bind_param("sssss", $nome, $email, $password, $paese, $immagine);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Registrazione avvenuta con successo! Puoi effettuare il login.";
        header("Location: ../login.php?registrazione=ok");
    } else {
        $_SESSION['error'] = "Errore durante la registrazione: " . $stmt->error;
        header("Location: ../register.php");
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: ../register.php");
    exit();
}
?>
