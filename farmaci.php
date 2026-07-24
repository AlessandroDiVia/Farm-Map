<?php
session_start();
require_once 'PHP/config.php';

$query = "
SELECT 
    f.id AS farmaco_id,
    f.nome AS farmaco_nome,
    f.principio_attivo,
    f.descrizione,
    f.dosaggio,
    f.prescrizione,
    f.prezzo,
    fa.id AS farmacia_id,
    fa.nome AS farmacia_nome,
    df.quantita
FROM farmaci f
JOIN disponibilita_farmaci df ON f.id = df.farmaco_id
JOIN farmacie fa ON df.farmacia_id = fa.id
ORDER BY f.nome, fa.nome
";

$result = $conn->query($query);

$farmaci = [];

while ($row = $result->fetch_assoc()) {
    $fid = $row['farmaco_id'];
    if (!isset($farmaci[$fid])) {
        $farmaci[$fid] = [
            'nome' => $row['farmaco_nome'],
            'principio_attivo' => $row['principio_attivo'],
            'descrizione' => $row['descrizione'],
            'dosaggio' => $row['dosaggio'],
            'prescrizione' => $row['prescrizione'],
            'prezzo' => $row['prezzo'],
            'disponibilita' => []
        ];
    }

    $farmaci[$fid]['disponibilita'][] = [
        'farmacia_id' => $row['farmacia_id'],
        'farmacia_nome' => $row['farmacia_nome'],
        'quantita' => $row['quantita']
    ];
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <title>Farmaci - FarmàMap</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="CSS/navbar.css">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
  <style>
body {
  font-family: 'Montserrat', sans-serif;
  background: #f5f5f5;
  margin: 0;
  padding-top: 100px;
}

header {
  background-color: #1f254f;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 2rem 1rem;
  display: flex;
  flex-direction: column;
  align-items: center;
}

.container-search {
  width: 100%;
}

h1 {
  color: #2D336B;
  margin-bottom: 2rem;
}

.search-box {
  width: 100%;
  max-width: 500px;
  padding: 12px;
  font-size: 1rem;
  border: 1px solid #ccc;
  border-radius: 8px;
  margin-bottom: 1rem;
}

.filters {
  width: 100%;
  max-width: 500px;
  margin-bottom: 2rem;
}

.filters select {
  width: 100%;
  max-width: 200px;
  padding: 8px;
  border-radius: 6px;
  font-size: 0.95rem;
  border: 1px solid #bbb;
}

.farmaci-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
  gap: 1.5rem;
  justify-content: center;
  width: 100%;
  padding: 1rem 0;
}

.farmaco-card {
  background: white;
  padding: 1.5rem;
  border-radius: 16px;
  box-shadow: 0 6px 14px rgba(0, 0, 0, 0.1);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
  cursor: pointer;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  text-align: center;
}

.farmaco-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
}

.farmaco-card h3 {
  font-size: 1.1rem;
  color: #2D336B;
  margin-bottom: 0.5rem;
}

.farmaco-card p {
  font-size: 0.95rem;
  color: #555;
  margin: 2px 0;
}

.modale {
  display: none;
  position: fixed;
  z-index: 9999;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.6);
  justify-content: center;
  align-items: center;
}

.modale-contenuto {
  background: white;
  padding: 2rem;
  border-radius: 16px;
  width: 90%;
  max-width: 500px;
  max-height: 90%;
  overflow-y: auto;
  position: relative;
}

.chiudi {
  position: absolute;
  right: 1rem;
  top: 1rem;
  font-size: 1.5rem;
  cursor: pointer;
}

select, button {
  margin-top: 1rem;
  padding: 0.6rem;
  border-radius: 8px;
  border: 1px solid #ccc;
  font-size: 1rem;
}

button {
  background-color: #2D336B;
  color: white;
  font-weight: bold;
  cursor: pointer;
}

button:hover {
  background-color: #1f254f;
}

footer {
  background-color: #2D336B;
  color: white;
  text-align: center;
  padding: 1rem;
  margin-top: 3rem;
}

.alert {
  position: fixed;
  top: 70px;
  right: 20px;
  padding: 1rem 1.5rem;
  border-radius: 12px;
  background-color: #ffffff;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
  z-index: 9999;
  color: #333333;
  border: 1px solid transparent;
  min-width: 280px;
  transition: border-color 0.3s ease, color 0.3s ease, box-shadow 0.3s ease;
  animation: slideIn 0.4s ease-out;
}

.alert.success {
  color: #2ecc71;
  border-color: #2ecc71;
  box-shadow: 0 8px 25px rgba(46, 204, 113, 0.3);
}

.alert.error {
  color: #e74c3c;
  border-color: #e74c3c;
  box-shadow: 0 8px 25px rgba(231, 76, 60, 0.3);
}

@keyframes slideIn {
  0% {
    opacity: 0;
    transform: translateX(50px);
  }
  100% {
    opacity: 1;
    transform: translateX(0);
  }
}

@keyframes slideIn {
  from { opacity: 0; transform: translateX(100%); }
  to   { opacity: 1; transform: translateX(0); }
}

  </style>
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

<div class="container">
  <div class="container-search">
  <h1>Elenco Farmaci</h1>

  <input type="text" id="searchInput" class="search-box" placeholder="Cerca un farmaco...">

  <div class="filters">
    <select id="prescrizioneFilter">
      <option value="">Tutti i farmaci</option>
      <option value="Sì">Solo con prescrizione</option>
      <option value="No">Senza prescrizione</option>
    </select>
      <select id="prescrizioneFilter">
      <option value="">Tutti i paesi</option>
      <option value="Sì">Paceco</option>
      <option value="No">Trapani</option>
    </select>
  </div>
  </div>

  <div id="farmaciList" class="farmaci-grid">
    <?php foreach ($farmaci as $id => $farmaco): ?>
      <div class="farmaco-card"
           onclick="apriModale(<?= $id ?>)"
           data-nome="<?= strtolower($farmaco['nome']) ?>"
           data-prescrizione="<?= $farmaco['prescrizione'] ?>">
        <h3><?= htmlspecialchars($farmaco['nome']) ?></h3>
        <p><?= htmlspecialchars($farmaco['principio_attivo']) ?></p>
        <p><?= htmlspecialchars($farmaco['dosaggio']) ?></p>
      </div>

      <div class="modale" id="modale-<?= $id ?>">
        <div class="modale-contenuto">
          <span class="chiudi" onclick="chiudiModale(<?= $id ?>)">&times;</span>
          <h2><?= htmlspecialchars($farmaco['nome']) ?></h2>
          <p><strong>Principio attivo:</strong> <?= htmlspecialchars($farmaco['principio_attivo']) ?></p>
          <p><strong>Dosaggio:</strong> <?= htmlspecialchars($farmaco['dosaggio']) ?></p>
          <p><strong>Descrizione:</strong> <?= htmlspecialchars($farmaco['descrizione']) ?></p>
          <p><strong>Prescrizione:</strong> <?= htmlspecialchars($farmaco['prescrizione']) ?></p>
          <p><strong>Prezzo:</strong> € <?= number_format($farmaco['prezzo'], 2) ?></p>

          <h4>Disponibile in:</h4>
          <form action="PHP/prenota.php" method="POST">
            <select name="farmacia_id" required>
              <option value="">Seleziona farmacia</option>
              <?php foreach ($farmaco['disponibilita'] as $disp): ?>
                <option value="<?= $disp['farmacia_id'] ?>">
                  <?= htmlspecialchars($disp['farmacia_nome']) ?> (<?= (int)$disp['quantita'] ?> pezzi)
                </option>
              <?php endforeach; ?>
            </select>
            <input type="hidden" name="farmaco_id" value="<?= $id ?>">
            <button type="submit">Prenota</button>
          </form>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<script>
  const searchInput = document.getElementById("searchInput");
  const prescrizioneFilter = document.getElementById("prescrizioneFilter");
  const farmaciList = document.getElementById("farmaciList");
  const cards = farmaciList.getElementsByClassName("farmaco-card");

function filtraFarmaci() {
  const searchValue = searchInput.value.toLowerCase();
  const prescrizioneValue = prescrizioneFilter.value.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");

  for (let card of cards) {
    const nome = card.dataset.nome;
    const prescrizione = card.dataset.prescrizione.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");

    const matchNome = nome.includes(searchValue);
    const matchPrescrizione = !prescrizioneValue || prescrizione === prescrizioneValue;

    card.style.display = (matchNome && matchPrescrizione) ? "" : "none";
  }
}

  searchInput.addEventListener("input", filtraFarmaci);
  prescrizioneFilter.addEventListener("change", filtraFarmaci);

  function apriModale(id) {
    document.getElementById('modale-' + id).style.display = 'flex';
  }

  function chiudiModale(id) {
    document.getElementById('modale-' + id).style.display = 'none';
  }

  setTimeout(() => {
    const alert = document.querySelector('.alert');
    if (alert) alert.remove();
  }, 5000);
</script>

</body>
</html>
