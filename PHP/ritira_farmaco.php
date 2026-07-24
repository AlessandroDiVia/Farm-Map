<?php
require_once 'config.php';

use PHPMailer\PHPMailer\PHPMailer;
require '../PHPMailer/PHPMailer.php';
require '../PHPMailer/SMTP.php';
require '../PHPMailer/Exception.php';

function generaCodiceRitiro($length = 10) {
    return strtoupper(substr(bin2hex(random_bytes($length)), 0, $length));
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id_prenotazione"])) {
    $id = intval($_POST["id_prenotazione"]);

    $query = "SELECT p.*, u.email, u.nome FROM prenotazioni p
              JOIN utenti u ON p.utente_id = u.id
              WHERE p.id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $prenotazione = $result->fetch_assoc();

    if ($prenotazione) {
        $codiceRitiro = generaCodiceRitiro(8);

        $update = "UPDATE prenotazioni SET stato = 'Ritirato', codice_ritiro = ? WHERE id = ?";
        $update_stmt = $conn->prepare($update);
        $update_stmt->bind_param("si", $codiceRitiro, $id);

        if ($update_stmt->execute()) {
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'diviaalessandro@gmail.com';
                $mail->Password   = 'hzwm npfu ocng nwah';
                $mail->SMTPSecure = 'tls';
                $mail->Port       = 587;

                $mail->setFrom('tua_email@example.com', 'FarmàMap');
                $mail->addAddress($prenotazione['email'], $prenotazione['nome']);

                $mail->isHTML(true);
                $mail->Subject = 'Codice di ritiro farmaco';
                $mail->Body = "
                    <h2>Ciao {$prenotazione['nome']} {$prenotazione['cognome']},</h2>
                    <p>Hai richiesto il ritiro del farmaco: <strong>{$prenotazione['farmaco']}</strong>.</p>
                    <p>Questo è il tuo <strong>codice univoco di ritiro</strong>:</p>
                    <h1 style='color: #2E86C1;'>{$codiceRitiro}</h1>
                    <p>Mostralo in farmacia per ricevere il tuo farmaco.</p>
                    <p>Grazie per aver utilizzato <strong>FarmàMap</strong>.</p>
                ";

                $mail->send();
            } catch (Exception $e) {
                echo "Email non inviata. Errore: {$mail->ErrorInfo}";
            }

            header("Location: ../dashboard_utente.php");
            exit();
        } else {
            echo "Errore durante l'aggiornamento dello stato.";
        }

        $update_stmt->close();
    } else {
        echo "Prenotazione non trovata.";
    }

    $stmt->close();
}

$conn->close();
?>
