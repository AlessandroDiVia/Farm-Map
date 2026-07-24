<?php
session_start();
require_once("PHP/config.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

require_once("PHP/get_prenotazioni.php")
?>

<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Utente - FarmàMap</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="CSS/navbar.css">
  <link rel="stylesheet" href="CSS/dashboard_utente.css">
</head>
<body>
<?php include 'navbar.php'; ?>

  <?php
if (isset($_SESSION['success'])) {
    echo "<div class='alert success'>".$_SESSION['success']."</div>";
    unset($_SESSION['success']);
} elseif (isset($_SESSION['error'])) {
    echo "<div class='alert error'>".$_SESSION['error']."</div>";
    unset($_SESSION['error']);
}
?>

<div class="container profile-container">
  <div class="profile-sidebar">
    <div class="profile-header">
      <?php if (!empty($_SESSION["immagine_profilo"])): ?>
        <img src="<?php echo $_SESSION["immagine_profilo"]; ?>" alt="Foto Profilo">

        <form id="form-immagine" action="PHP/aggiorna_img.php" method="post" enctype="multipart/form-data">
          <label for="upload" class="upload-plus-btn" title="Carica nuova immagine">
          <i class="fas fa-plus"></i>
          </label>
          <input type="file" id="upload" name="nuova_immagine" accept="image/*" hidden>
        </form>

        <form action="PHP/rimuovi_immagine.php" method="post" style="margin-top: 10px;">
          <button type="submit" class="remove-btn" title="Rimuovi immagine">
            <i id="upload" class="fas fa-trash-alt"></i> Rimuovi immagine
          </button>
        </form>
      <?php else: ?>
        <div style="width: 100px; height: 100px; border-radius: 50%; background-color: white; color: #2D336B; 
                    display: flex; margin-bottom: 1rem; justify-content: center; align-items: center; font-weight: bold; font-size: 3rem;">
          <?php echo strtoupper(substr($_SESSION["nome"], 0, 1)); ?>
        </div>
          
        <form id="form-immagine" action="PHP/aggiorna_img.php" method="post" enctype="multipart/form-data">
          <label for="upload" class="upload-plus-btn" title="Carica nuova immagine">
            <i class="fas fa-plus"></i>
          </label>
          <input type="file" id="upload" name="nuova_immagine" accept="image/*" hidden>
        </form>
        <?php endif; ?>
      </div>

      <ul class="select-button">
        <li class="pr" id="btn-profilo">Modifica</li>
        <li id="btn-salvati">Farmaci Prenotati</li>
        <li id="btn-ritirati" class="ut">Cronologia Ritirati</li>
      </ul>
      
      <div class="logdel">
        <div class="logout">
          <a href="PHP/logout.php">Esci dall'account</a>
        </div>
        <div class="logout">
          <a href="#" class="elimina-account-link">Elimina l'account</a>
        </div>
      </div>
  </div>

  <div class="profile-main" id="sezione-profilo">
    <div class="card">
      <h2>Modifica il tuo profilo</h2>
      <form method="POST" action="PHP/modifica_profilo.php">
        <div class="form-group">
          <label for="nome">Nome</label>
          <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($_SESSION["nome"]); ?>" required>
        </div>

        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_SESSION["email"]); ?>" required>
        </div>

        <div class="form-group">
          <label for="paese">Paese</label>
          <input type="text" id="paese" name="paese" value="<?php echo htmlspecialchars($_SESSION["paese"]); ?>" required>
        </div>

        <div class="actions">
          <button type="submit">Salva modifiche</button>
        </div>
      </form>
    </div>

    <div class="card2">
      <h2>Cambia password</h2>
      <form method="POST" action="PHP/cambia_password.php">
        <div class="form-group">
          <input type="password" name="pass1" placeholder="Nuova password" required>
          <input type="password" name="pass" placeholder="Password attuale" style="margin-top: 20px;" required>
        </div>
        <div class="actions">
          <button type="submit">Cambia password</button>
        </div>
      </form>
    </div>
  </div>

<div class="farmaci-salvati" id="sezione-salvati">
  <div class="conteiner-farmaci">
    <h2>Farmaci Prenotati</h2>
    <?php 
    $prenotati = array_filter($prenotazioni, function($p) {
      return strtolower($p['stato']) === 'in attesa';
    });
    ?>
    <?php if (empty($prenotati)): ?>
      <p>Non hai ancora prenotato alcun farmaco.</p>
    <?php else: ?>
      <ul class="card-list">
        <?php foreach ($prenotati as $prenotazione): ?>
          <li class="card-farmaco">
            <h3><?php echo htmlspecialchars($prenotazione["nome_farmaco"]); ?></h3>
            <p><strong>Farmacia:</strong> <?php echo htmlspecialchars($prenotazione["farmacia"]); ?></p>
            <p><strong>Data:</strong> <?php echo htmlspecialchars($prenotazione["data_prenotazione"]); ?></p>
            <span class="stato attesa">Attesa</span>

            <form action="PHP/elimina_prenotazione.php" method="post" style="display:inline;">
              <input type="hidden" name="id_prenotazione" value="<?php echo htmlspecialchars($prenotazione['id']); ?>">
              <button type="submit" class="btn-elimina">Elimina Prenotazione</button>
            </form>

            <form action="PHP/ritira_farmaco.php" method="post" style="display:inline;">
              <input type="hidden" name="id_prenotazione" value="<?php echo htmlspecialchars($prenotazione['id']); ?>">
              <button type="submit" class="btn-ritira">Ritira Farmaco</button>
            </form>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
</div>

<div class="farmaci-salvati" id="sezione-ritirati">
  <div class="conteiner-farmaci">
    <h2>Farmaci Ritirati</h2>
    <?php 
    $ritirati = array_filter($prenotazioni, function($p) {
      return strtolower($p['stato']) === 'ritirato';
    });
    ?>
    <?php if (empty($ritirati)): ?>
      <p>Non hai ancora ritirato alcun farmaco.</p>
    <?php else: ?>
      <ul class="card-list">
        <?php foreach ($ritirati as $prenotazione): ?>
          <li class="card-farmaco">
            <h3><?php echo htmlspecialchars($prenotazione["nome_farmaco"]); ?></h3>
            <p><strong>Farmacia:</strong> <?php echo htmlspecialchars($prenotazione["farmacia"]); ?></p>
            <p><strong>Data Prenotazione:</strong> <?php echo htmlspecialchars($prenotazione["data_prenotazione"]); ?></p>
            <span class="stato ritirato">Ritirato</span>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
</div>


<div id="modal-elimina-account" style="display:none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
  background-color: rgba(0,0,0,0.5); align-items: center; justify-content: center; z-index: 999;">
  <div style="background: white; padding: 2rem; border-radius: 8px; width: 350px; text-align: center;">
    <h2>Conferma eliminazione</h2>
    <p>Inserisci la tua password per eliminare l'account:</p>
    <form method="POST" action="PHP/elimina_account.php">
      <input type="password" name="password_conferma" placeholder="Password" required style="width: 100%; padding: 0.5rem; margin-top: 10px; border-radius: 5px;">
      <div style="margin-top: 1rem; display: flex; justify-content: space-between;">
        <button type="submit" style="padding: 0.5rem 1rem; background-color: #e74c3c; color: white; border: none; border-radius: 5px;">Elimina</button>
        <button type="button" onclick="document.getElementById('modal-elimina-account').style.display='none'" style="padding: 0.5rem 1rem; background-color: gray; color: white; border: none; border-radius: 5px;">Annulla</button>
      </div>
    </form>
  </div>
</div>

<script>
const btnProfilo = document.getElementById("btn-profilo");
const btnSalvati = document.getElementById("btn-salvati");
const btnRitirati = document.getElementById("btn-ritirati");

const sezioneProfilo = document.getElementById("sezione-profilo");
const sezioneSalvati = document.getElementById("sezione-salvati");
const sezioneRitirati = document.getElementById("sezione-ritirati");

const eliminaBtn = document.querySelector('.logout a[href="PHP/logout.php"]:nth-child(2)');
const modale = document.getElementById('modal-elimina');

sezioneProfilo.style.display = "block";
sezioneSalvati.style.display = "none";

btnProfilo.addEventListener("click", () => {
  sezioneProfilo.style.display = "block";
  sezioneRitirati.style.display = "none";
  sezioneSalvati.style.display = "none";
});

btnSalvati.addEventListener("click", () => {
  sezioneProfilo.style.display = "none";
  sezioneRitirati.style.display = "none";
  sezioneSalvati.style.display = "block";
});

btnRitirati.addEventListener("click", () => {
  sezioneProfilo.style.display = "none";
  sezioneSalvati.style.display = "none";
  sezioneRitirati.style.display = "block";
});

document.addEventListener("DOMContentLoaded", function () {
  const eliminaLink = document.querySelector(".elimina-account-link");

  eliminaLink.addEventListener("click", function (e) {
    e.preventDefault();
    document.getElementById("modal-elimina-account").style.display = "flex";
  });
});

document.getElementById("upload").addEventListener("change", function () {
  document.getElementById("form-immagine").submit();
});

document.getElementById("upload").addEventListener("change", function () {
  document.getElementById("form-immagine").submit();
});

setTimeout(() => {
  const alert = document.querySelector('.alert');
  if (alert) alert.remove();
}, 5000);
</script>
</body>
</html>
