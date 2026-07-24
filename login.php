<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - FarmàMap</title>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="CSS/registerlogin.css">
</head>
<body>

  <div class="container">
    <div class="left">
      <div class="form-box">
        <h2>Accedi a FarmàMap</h2>
        <form action="PHP/login.php" method="POST">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" required>

          <label for="password">Password</label>
          <input type="password" id="password" name="password" required>

          <button type="submit" class="btn">Accedi</button>
        </form>

        <div class="link">
          Non hai un account? <a href="register.php">Registrati</a>
        </div>
        <div class="link">
          <a href="forgot_password.php">Password dimenticata?</a>
        </div>

      </div>
    </div>

    <div class="right"></div>
  </div>

  <?php
session_start();
if (isset($_SESSION['success'])) {
    echo "<div class='alert success'>".$_SESSION['success']."</div>";
    unset($_SESSION['success']);
} elseif (isset($_SESSION['error'])) {
    echo "<div class='alert error'>".$_SESSION['error']."</div>";
    unset($_SESSION['error']);
}
?>

<script>
  setTimeout(() => {
    const alert = document.querySelector('.alert');
    if (alert) alert.remove();
  }, 5000);

</script>
</body>
</html>
