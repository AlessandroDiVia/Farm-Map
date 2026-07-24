<?php
session_start();
require_once("config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = isset($_POST["email"]) ? trim($_POST["email"]) : '';
    $password = isset($_POST["password"]) ? $_POST["password"] : '';

    if (empty($email) || empty($password)) {
        $_SESSION["login_error"] = "Inserisci email e password.";
        header("Location: login.php");
        exit();
    }

    $sql = "SELECT id, nome, paese, password_hash, immagine_profilo FROM utenti WHERE email = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Errore nella query: " . $conn->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row["password_hash"])) {
            $_SESSION["user_id"] = $row["id"];
            $_SESSION["nome"] = $row["nome"];
            $_SESSION["email"] = $email;
            $_SESSION["paese"] = $row["paese"];

            if (!empty($row["immagine_profilo"])) {
                $_SESSION["immagine_profilo"] = "data:image/jpeg;base64," . base64_encode($row["immagine_profilo"]);
            } else {
                $_SESSION["immagine_profilo"] = null;
            }

            $stmt->close();
            $conn->close();

            header("Location: ../index.php");
            exit();
        } else {
            $_SESSION["error"] = "Password errata.";
        }
    } else {
        $_SESSION["error"] = "Email non trovata.";
    }

    $stmt->close();
    $conn->close();

    header("Location: ../login.php");
    exit();
} else {
    header("Location: ../login.php");
    exit();
}
