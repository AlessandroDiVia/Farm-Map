<?php session_start();?>

<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>FarmàMap - Trova farmacie vicine a te</title>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="CSS/navbar.css">
  <link rel="stylesheet" href="CSS/home.css">
</head>
<body>

<?php include 'navbar.php';?>

<section class="hero">
  <div class="hero-content">
    <div class="hero-text">
      <h1>Trova la farmacia più vicina a te</h1>
      <p>Con FarmàMap puoi localizzare farmacie aperte, visualizzare farmaci disponibili e ricevere indicazioni in pochi click.</p>
      <div class="hero-buttons">
        <button class="btn-primary">Scopri le farmacie</button>
        <button class="btn-secondary">Come funziona</button>
      </div>
    </div>
    <div class="hero-image">
      <img src="img/5ed59731-1a15-4719-bde5-6bf977b0d8a0.png" alt="Illustrazione farmacia">
    </div>
  </div>
</section>


<section id="mappa" class="map-section section">
  <h2>Geolocalizzazione</h2>
  <p>Scopri le farmacie più vicine a te con un semplice clic!</p>

  <div class="map-container">
    <div class="map-display">
      <div id="map">La mappa sarà visibile qui</div>
    </div>

      <div class="map-controls">
          <label for="pharmacy-search">Cerca farmacia:</label>
          <div id="pharmacy-cards" style="margin-top: 20px;"></div>

      <div id="pharmacy-cards" style="margin-top: 20px;"></div>
    </div>
  </div>
</section>

<section id="funzionalita" class="section">
  <h2>Funzionalità principali</h2>
  <div class="features">
    <div class="card">
      <h3>🔍 Cerca Farmacie</h3>
      <p>Ricerca farmacie in base alla posizione o nome.</p>
    </div>
    <div class="card">
      <h3>📦 Disponibilità Farmaci</h3>
      <p>Verifica quali farmaci sono presenti nelle farmacie vicine.</p>
    </div>
    <div class="card">
      <h3>🧭 Navigazione</h3>
      <p>Ottieni indicazioni stradali in tempo reale.</p>
    </div>
    <div class="card">
      <h3>📅 Orari e Servizi</h3>
      <p>Consulta orari di apertura e servizi offerti.</p>
    </div>
  </div>
</section>

<button id="chat-toggle" class="chat-toggle-btn"><img src="img/icon-bot.png" height="50px"></button>

<div id="chat-box" class="chat-box hidden">
  <div class="chat-header">
    <img src="img/icon-bot.png" height="20px">
    <span>FarmaBot</span>
    <button id="close-chat" class="close-btn">×</button>
  </div>
  <div class="chat-messages" id="chat-messages"></div>

  <form id="chat-form" class="chat-form">
    <input type="text" id="user-input" placeholder="Scrivi un messaggio..." autocomplete="off" required />
    <button type="submit">Invia</button>
  </form>
</div>


<footer>
  <p>&copy; 2025 FarmàMap. Tutti i diritti riservati.</p>
</footer>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const chatToggle = document.getElementById('chat-toggle');
const chatBox = document.getElementById('chat-box');
const closeChat = document.getElementById('close-chat');
const chatForm = document.getElementById('chat-form');
const chatMessages = document.getElementById('chat-messages');
const userInput = document.getElementById('user-input');

chatToggle.addEventListener('click', () => {
  chatBox.classList.toggle('hidden');
  chatToggle.style.display = 'none';
});

closeChat.addEventListener('click', () => {
  chatBox.classList.add('hidden');
  chatToggle.style.display = 'flex';
});

chatForm.addEventListener('submit', async (e) => {
  e.preventDefault();
  const message = userInput.value.trim();
  if (!message) return;

  appendMessage('Tu', message);
  userInput.value = '';

  try {
    const response = await fetch('PHP/chatbot.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({ message })
    });

    const data = await response.json();
    appendMessage('FarmaBot', data.reply || 'Nessuna risposta.');
  } catch (err) {
    appendMessage('FarmaBot', 'Errore nella connessione al server.');
    console.error(err);
  }
});

function appendMessage(sender, text) {
  const msg = document.createElement('div');
  msg.innerHTML = `<strong>${sender}:</strong> ${text}`;
  chatMessages.appendChild(msg);
  chatMessages.scrollTop = chatMessages.scrollHeight;
}

</script>

<script>
const map = L.map('map').setView([37.9912, 12.5043], 13);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

const customIcon = L.icon({
  iconUrl: 'img/icon-marker.png',
  iconSize: [32, 32],                
  iconAnchor: [16, 32],              
  popupAnchor: [0, -32]              
});


let allPharmacies = [];
let markers = [];

const pharmacyCardsContainer = document.getElementById("pharmacy-cards");

const searchInput = document.createElement('input');
searchInput.type = "text";
searchInput.id = "pharmacy-search";
searchInput.placeholder = "Cerca farmacia...";
searchInput.style.width = "100%";
searchInput.style.padding = "10px";
searchInput.style.marginBottom = "15px";
pharmacyCardsContainer.parentNode.insertBefore(searchInput, pharmacyCardsContainer);

function timeToMinutes(timeStr) {
  if (!timeStr || !timeStr.includes(":")) return null;
  const [h, m] = timeStr.split(':').map(Number);
  return h * 60 + m;
}

function aggiornaVista(farmacieFiltrate) {
  markers.forEach(m => map.removeLayer(m));
  markers = [];
  pharmacyCardsContainer.innerHTML = "";

  let bounds = L.latLngBounds([]);

  const now = new Date();
  const currentMinutes = now.getHours() * 60 + now.getMinutes();

  farmacieFiltrate.forEach(farmacia => {
const marker = L.marker([farmacia.latitudine, farmacia.longitudine], { icon: customIcon }).addTo(map);
    marker.bindPopup(`<strong>${farmacia.nome}</strong><br>${farmacia.indirizzo}`);
    markers.push(marker);
    bounds.extend(marker.getLatLng());

    const card = document.createElement("div");
    card.style.background = "#f9f9f9";
    card.style.border = "1px solid #ccc";
    card.style.borderRadius = "8px";
    card.style.padding = "10px";
    card.style.marginBottom = "10px";
    card.style.boxShadow = "0 2px 6px rgba(0,0,0,0.1)";
    card.style.fontSize = "0.9rem";
    card.style.cursor = "pointer";

    const apertura = timeToMinutes(farmacia.orario_apertura);
    const chiusura = timeToMinutes(farmacia.orario_chiusura);

    let status = "<span style='color: green;'>🟢 Aperta</span>";
    if (apertura === null || chiusura === null || currentMinutes < apertura || currentMinutes >= chiusura) {
      status = "<span style='color: red;'>🔴 Chiusa</span>";
    }

    card.innerHTML = `
      <strong>${farmacia.nome}</strong><br>
      ${farmacia.indirizzo}<br>
      ${status}<br>
      <small>Orari: ${farmacia.orario_apertura} - ${farmacia.orario_chiusura}</small>
    `;

    card.addEventListener("click", () => {
      map.setView([farmacia.latitudine, farmacia.longitudine], 18);
      marker.openPopup();
    });

    pharmacyCardsContainer.appendChild(card);
  });

  if (farmacieFiltrate.length > 0) {
    map.fitBounds(bounds);
  }
}

function caricaFarmacie() {
  fetch('PHP/get_farmacie.php')
    .then(response => response.json())
    .then(data => {
      allPharmacies = data;
      aggiornaVista(allPharmacies);
    });
}

searchInput.addEventListener('input', () => {
  const query = searchInput.value.toLowerCase();
  const filtered = allPharmacies.filter(f =>
    f.nome.toLowerCase().includes(query) || f.indirizzo.toLowerCase().includes(query)
  );
  aggiornaVista(filtered);
});

caricaFarmacie();

window.addEventListener('scroll', function() {
  const header = document.querySelector('header');
  if (window.scrollY > 50) {
    header.style.backgroundColor = '#1f254f';
  } else {
    header.style.backgroundColor = 'transparent';
  }
});
</script>

</body>
</html>
