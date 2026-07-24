<header>
  <div><strong>FarmàMap</strong></div>
  <nav style="align-items: center;  display: inline-flex;">
    <a href="index.php">Home</a>
    <a href="#chisiamo">Chi siamo</a>
    <a href="farmaci.php">Farmaci</a>
    <a href="#mappa">Mappa</a>

    <?php if (isset($_SESSION["nome"])): ?>
    <span style="display: inline-flex; align-items: center; gap: 0.5rem;">
      <a href="dashboard_utente.php" style="color: white; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
        <?php if (!empty($_SESSION["immagine_profilo"])): ?>
          <img src="<?php echo $_SESSION["immagine_profilo"]; ?>" alt="Foto Profilo" 
               style="width: 30px; height: 30px; border-radius: 50%; object-fit: cover; border: 2px solid white;">
        <?php else: ?>
          <div style="width: 30px; height: 30px; border-radius: 50%; background-color: white; color: #2D336B; 
                      display: flex; justify-content: center; align-items: center; font-weight: bold;">
            <?php echo strtoupper(substr($_SESSION["nome"], 0, 1)); ?>
          </div>
        <?php endif; ?>

        <?php echo htmlspecialchars($_SESSION["nome"]); ?>
      </a>
    </span>
    <?php else: ?>
    <a href="login.php">Login</a>
    <a href="register.php">Registrati</a>
    <?php endif; ?>
  </nav>
</header>