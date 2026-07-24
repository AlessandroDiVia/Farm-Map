<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <title>Recupera Password - FarmàMap</title>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
    }

    body, html {
      margin: 0;
      padding: 0;
      height: 100%;
      font-family: 'Montserrat', sans-serif;
    }

    h2 {
      color: #2D336B;
      margin-bottom: 1rem;
    }

    input {
      width: 100%;
      padding: 0.8rem;
      margin-top: 1rem;
      border: 1px solid #A9B5DF;
      border-radius: 8px;
    }

    button {
      width: 100%;
      margin-top: 1.5rem;
      background-color: #2D336B;
      color: white;
      padding: 0.9rem;
      border: none;
      border-radius: 8px;
      font-size: 1rem;
      cursor: pointer;
    }

    button:hover {
      background-color: #7886C7;
    }

    .container {
      display: flex;
      height: 100vh;
    }

    .left {
      width: 50%;
      background-color: #ffffff;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem;
    }

    .form-box {
      width: 100%;
      max-width: 400px;
    }

    h2 {
      color: #2D336B;
      text-align: center;
      margin-bottom: 2rem;
    }

    label {
      display: block;
      margin-top: 1rem;
      font-weight: 600;
      color: #2D336B;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 0.8rem;
      margin-top: 0.5rem;
      border: 1px solid #A9B5DF;
      border-radius: 8px;
      font-size: 1rem;
      background-color: #f9faff;
    }

    .btn {
      width: 100%;
      background-color: #2D336B;
      color: white;
      border: none;
      padding: 0.9rem;
      font-size: 1rem;
      margin-top: 2rem;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .btn:hover {
      background-color: #7886C7;
    }

    .link {
      text-align: center;
      margin-top: 1rem;
    }

    .link a {
      color: #7886C7;
      text-decoration: none;
      font-weight: 600;
    }

    .right {
      width: 50%;
      background: url('img/background.png') no-repeat center center;
      background-size: cover;
    }

    @media (max-width: 768px) {
      .container {
        flex-direction: column;
      }

      .left, .right {
        width: 100%;
        height: 50vh;
      }

      .form-box {
        padding: 1rem;
      }
    }

    input[type="file"] {
      display: none;
    }

    .label-immagine {
      display: flex;
      justify-content: center;
    }

    .box-anteprima {
      width: 120px;
      height: 120px;
      border: 2px dashed #2D336B;
      border-radius: 50%;
      cursor: pointer;
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      margin-bottom: 1rem;
      background-color: #f9faff;
      transition: border-color 0.3s ease;
    }

    .box-anteprima:hover {
      border-color: #7886C7;
    }

    .plus-sign {
      font-size: 3rem;
      font-weight: 600;
      color: #2D336B;
      user-select: none;
    }

    #preview {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: none;
      border-radius: 50%;
      position: absolute;
      top: 0;
      left: 0;
    }
  </style>
</head>
<body>
    
<div class="container">
    <div class="left">
          <div class="box">
        <h2>Recupera Password</h2>
        <form action="PHP/send_reset.php" method="POST">
        <label for="email">Inserisci la mail</label>
        <input type="email" name="email"required>
        <button type="submit">Invia nuova password</button>
        </form>

        <div class="link">
        <a href="login.php">Torna indietro</a>
        </div>
    </div>
    </div>
    <div class="right"></div>
  </div>
</body>
</html>
