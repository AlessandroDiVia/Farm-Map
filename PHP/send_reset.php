<?php
session_start();
require 'config.php';

use PHPMailer\PHPMailer\PHPMailer;
require '../PHPMailer/PHPMailer.php';
require '../PHPMailer/SMTP.php';
require '../PHPMailer/Exception.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    $stmt = $conn->prepare("SELECT * FROM utenti WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $new_password = bin2hex(random_bytes(4));
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        $update = $conn->prepare("UPDATE utenti SET password_hash = ? WHERE email = ?");
        $update->bind_param("ss", $hashed_password, $email);
        $update->execute();

        $mail = new PHPMailer();
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'diviaalessandro@gmail.com';
        $mail->Password = 'hzwm npfu ocng nwah';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('noreply@farmamap.it', 'FarmàMap');
        $mail->addAddress($email);
        $mail->Subject = 'Recupero Password - FarmàMap';
        $mail->Body = "Ecco la tua nuova password temporanea: $new_password\nTi consigliamo di cambiarla dopo l'accesso.";

        if ($mail->send()) {
        $_SESSION["success"] = "Una nuova password è stata inviata alla tua email.";
        header("Location: ../login.php");
        exit();
        } else {
        $_SESSION["error"] = "Errore nell'invio della mail.";
        header("Location: ../login.php");
        }

    } else {
        $_SESSION["error"] = "Email non trovata.";
        header("Location: ../login.php");
        
    }

    $stmt->close();
    $conn->close();
}
?>
