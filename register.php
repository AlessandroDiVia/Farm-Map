<?php session_start();?>

<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Registrazione - FarmàMap</title>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="CSS/registerlogin.css">
</head>
<body>
    <?php
    if (isset($_SESSION['error'])) {
        echo '<div class="alert error">'.$_SESSION['error'].'</div>';
        unset($_SESSION['error']);
    }
    ?>

  <div class="container">
    <div class="left">
      <div class="form-box">
        <h2>Registrazione Utente</h2>
        <form action="PHP/register.php" method="POST" enctype="multipart/form-data">
          
          <!-- Pulsante immagine con + -->
          <label for="immagine" class="label-immagine" title="Carica immagine profilo">
            <input type="file" id="immagine" name="immagine" accept="image/*" onchange="anteprimaImmagine(event)" />
            <div id="boxAnteprima" class="box-anteprima">
              <span id="plusSign" class="plus-sign">+</span>
              <img id="preview" alt="Anteprima Immagine" />
            </div>
          </label>

          <label for="nome">Nome</label>
          <input type="text" id="nome" name="nome" required />

          <label for="email">Email</label>
          <input type="email" id="email" name="email" required />

          <label for="paese">Paese</label>
          <input type="text" id="paese" name="paese" required />

          <label for="password">Password</label>
          <input type="password" id="password" name="password" required />

          <button type="submit" class="btn">Registrati</button>
        </form>
            <div class="link">
      Hai già un account? <a href="login.php">Accedi</a>
    </div>
      </div>
    </div>

    <div class="right"></div>
  </div>

  <script>
    function anteprimaImmagine(event) {
      const input = event.target;
      const anteprima = document.getElementById('preview');
      const plusSign = document.getElementById('plusSign');

      if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
          anteprima.src = e.target.result;
          anteprima.style.display = 'block';
          plusSign.style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
      } else {
        anteprima.src = "";
        anteprima.style.display = 'none';
        plusSign.style.display = 'block';
      }
    }

      setTimeout(() => {
    const alert = document.querySelector('.alert');
    if (alert) alert.remove();
  }, 5000);
  </script>
</body>
</html>
