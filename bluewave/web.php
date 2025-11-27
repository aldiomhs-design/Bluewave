<?php
session_start();

if (!isset($_SESSION['username'])) {
  header('Location: index.php');
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BlueWaves STORE</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Arial', sans-serif;
      background: linear-gradient(135deg, #1a8fff, rgba(0, 51, 102, 0.9), #0072ff);
      color: #333;

    }

    header {
      background-color: rgba(0, 51, 102, 0.9);
      color: white;
      text-align: center;
      padding: 30px 20px;
      position: relative;
      overflow: hidden;
      animation: fadeIn 1s ease-in;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
      }

      to {
        opacity: 1;
      }
    }

    header h1 {
      font-size: 2.5em;
      margin-bottom: 10px;
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
      position: relative;
      z-index: 2;
    }

    .search-bar {
      margin-top: 50px;
      position: relative;
      z-index: 2;
    }

    .search-bar input {
      padding: 10px;
      width: 60%;
      border: none;
      border-radius: 25px;
      font-size: 1em;
    }

    .search-bar button {
      padding: 10px 20px;
      background-color: #ff8c00;
      color: white;
      border: none;
      border-radius: 25px;
      cursor: pointer;
      margin-left: 10px;
      transition: all 0.3s;
    }

    .search-bar button:hover {
      background-color: #ff6a00;
      transform: scale(1.05);
    }

    /* Wave Animation */
    .wave-container {
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 100%;
      overflow: hidden;
      z-index: 1;
    }

    .wave {
      position: absolute;
      bottom: 0;
      left: 0;
      width: 200%;
      height: 100px;
      background: url('data:image/svg+xml;utf8,<svg viewBox="0 0 1200 120" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none"><path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".25" fill="%2300c6ff"/></svg>');
      background-size: 50% 100px;
      animation: wave 15s linear infinite;
    }

    .wave:nth-child(2) {
      animation-delay: -5s;
      opacity: 0.5;
      height: 80px;
      background: url('data:image/svg+xml;utf8,<svg viewBox="0 0 1200 120" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none"><path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".25" fill="%231a8fff"/></svg>');
      background-size: 50% 80px;
    }

    .wave:nth-child(3) {
      animation-delay: -10s;
      opacity: 0.3;
      height: 60px;
      background: url('data:image/svg+xml;utf8,<svg viewBox="0 0 1200 120" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none"><path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".25" fill="%230072ff"/></svg>');
      background-size: 50% 60px;
    }

    @keyframes moveWaves {
      0% {
        transform: translateX(0);
      }

      50% {
        transform: translateX(-25%);
      }

      100% {
        transform: translateX(-50%);
      }
    }

    body::before,
    body::after {
      content: "";
      position: fixed;
      left: 0;
      bottom: 0;
      width: 200%;
      height: 200px;
      background: url('data:image/svg+xml;utf8,<svg viewBox="0 0 1200 120" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none"><path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".25" fill="%2300c6ff"/></svg>');
      background-size: 50% 100%;
      background-repeat: repeat-x;
      animation: moveWaves 20s linear infinite;
      z-index: -1;
    }

    body::after {
      opacity: 0.5;
      height: 150px;
      animation-delay: -10s;
    }

    @keyframes wave {
      0% {
        transform: translateX(0);
      }

      50% {
        transform: translateX(-25%);
      }

      100% {
        transform: translateX(-50%);
      }
    }

    /* Navigasi */
    nav {
      background-color: #004080;
      padding: 23px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 50%;
      z-index: 3;
    }

    nav ul {
      list-style: none;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-wrap: wrap;
      gap: 20px;
    }

    nav ul h3 {
      color: white;
      margin-right: 20px;
    }

    nav ul li a {
      color: white;
      text-decoration: none;
      font-weight: bold;
      font-size: 1.1em;
      transition: color 0.3s;
    }

    nav ul li a:hover {
      color: #ffb700;
    }

    /* Konten */
    .container {
      max-width: 1200px;
      margin: 20px auto;
      padding: 25px;
    }

    .section {
      margin-bottom: 50px;
      background-color: rgba(255, 255, 255, 0.9);
      border-radius: 15px;
      padding: 10px;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    }

    .section h2 {
      font-size: 2em;
      margin-bottom: 20px;
      color: #0072ff;
      text-align: center;
    }

    /* Produk Populer - Diubah agar seperti Games */
    .product {
      width: 180px;
      height: 180px;
      background-color: white;
      border: 1px solid #ddd;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
      transition: transform 0.3s, box-shadow 0.3s;
      display: inline-flex;
      margin: 20px;
      /* Tambahkan margin untuk spacing */
    }

    .product:hover {
      transform: scale(1.05);
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
    }

    .image-container {
      position: relative;
      width: 100%;
      height: auto;
      overflow: hidden;
    }

    .image-container img {
      width: 100%;
      height: 100%;
      overflow: hidden;
      border-radius: 12px 12px 0 0;

    }

    .label {
      position: absolute;
      bottom: 0;
      width: 100%;
      text-align: center;
      padding: 5px 0;
      background: rgba(0, 100, 255, 0.5);
      color: rgba(255, 255, 255, 1);
      font-weight: bold;
    }

    .game {
      width: 180px;
      height: 180px;
      background-color: white;
      border: 1px solid #d1acacff;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
      transition: transform 0.3s, box-shadow 0.3s;
      display: inline-flex;
      margin: 20px;
      /* Tambahkan margin untuk spacing agar tidak mepet */
    }

    .game:hover {
      transform: scale(1.05);
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
    }

    /* Footer */
    footer {
      background-color: #004080;
      color: white;
      text-align: center;
      padding: 20px;
      margin-top: 40px;
      box-shadow: 0 -4px 8px rgba(0, 0, 0, 0.3);
      width: 100%;
      position: absolute;
      left: 0;
    }

    /* Responsif */
    @media (max-width: 768px) {
      nav ul {
        flex-direction: column;
      }

      .product,
      .game {
        width: 150px;
        height: 150px;
      }

      header h1 {
        font-size: 2em;
      }

      .search-bar input {
        width: 70%;
      }
    }
  </style>
</head>

<body>
  <!-- Header -->
  <header>
    <div class="wave-container">
      <div class="wave"></div>
      <div class="wave"></div>
      <div class="wave"></div>
    </div>

    <nav>
      <ul>
        <h3>🌊 BlueWaves 🌊</h3>
        <li><a href="#popular">Produk Populer</a></li>
        <li><a href="#games">Games</a></li>
        <li><a href="dashboard.php">Riwayat Pesanan</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </nav>

    <div class="search-bar">
      <input type="text" placeholder="Cari produk...">
      <button>Cari</button>
    </div>
  </header>

  <div class="container">
    <!-- Produk Populer -->
    <section id="popular" class="section">
      <h2>🌊 Produk Populer 🌊</h2>
      <div class="product">
        <div class="image-container">
          <a href="dmml.php">
            <img src="ml.jpg" alt="Mobile Legends">
            <div class="label">Mobile Legends</div>
          </a>
        </div>
      </div>
      <div class="product">
        <div class="image-container">
          <a href="ucpubg.php">
            <img src="pubg.webp" alt="PUBG">
            <div class="label">PUBG Mobile</div>
          </a>
        </div>
      </div>
      <div class="product">
        <div class="image-container">
          <a href="dmff.php">
            <img src="ff.webp" alt="FREE FIRE">
            <div class="label">Free Fire</div>
          </a>
        </div>
      </div>
      <div class="product">
        <div class="image-container">
          <img src="bs.webp" alt="BLOOD STRIKE">
          <div class="label">Blood Strike</div>
        </div>
      </div>
      <div class="product">
        <div class="image-container">
          <a href="tokenhok.php">
          <img src="hok.webp" alt="HONOR OF KINGS">
          <div class="label">Honor Of Kings</div>
          </a>
        </div>
      </div>
    </section>


    <!-- Games -->
    <section id="games" class="section">
      <h2>Games</h2>

      <div class="game">
        <div class="image-container">
          <img src="mcgg.webp" alt="MAGIC CHESS: GO GO">
          <div class="label">Magic Chess: Go Go</div>
        </div>
      </div>

      <div class="game">
        <div class="image-container">
          <a href="dmml.php">
            <img src="ml.jpg" alt="MOBILE LEGENDS">
            <div class="label">Mobile Legends</div>
          </a>
        </div>
      </div>

      <div class="game">
        <div class="image-container">
          <img src="bs.webp" alt="BLOOD STRIKE">
          <div class="label">Blood Strike</div>
        </div>
      </div>

      <div class="game">
        <div class="image-container">
          <img src="ef.webp" alt="EFOOTBALL">
          <div class="label">eFootball™</div>
        </div>
      </div>

      <div class="game">
        <div class="image-container">
          <img src="ss.webp" alt="SUPER SUS">
          <div class="label">Super Sus</div>
        </div>
      </div>

      <div class="game">
        <div class="image-container">
          <img src="gi.webp" alt="GENSHIN IMPACT">
          <div class="label">Genshin Impact</div>
        </div>
      </div>

      <div class="game">
        <div class="image-container">
          <a href="tokenhok.php">
            <img src="hok.webp" alt="HONOR OF KINGS">
            <div class="label">Honor Of Kings</div>
          </a>
        </div>
      </div>

      <div class="game">
        <div class="image-container">
          <img src="hsr.webp" alt="HONKAI: STAR RAIL">
          <div class="label">Honkai: Star Rail</div>
        </div>
      </div>

      <div class="game">
        <div class="image-container">
          <img src="ff.webp" alt="FREE FIRE">
          <div class="label">Free Fire</div>
        </div>
      </div>

      <div class="game">
        <div class="image-container">
          <a href="ucpubg.php">
            <img src="pubg.webp" alt="PUBG">
            <div class="label">PUBG Mobile</div>
          </a>
        </div>
      </div>

      <div class="game">
        <div class="image-container">
          <a href="dcdf.php">
            <img src="df.webp" alt="DELTA FORCE">
            <div class="label">Garena Delta Force</div>
          </a>
        </div>
      </div>

      <div class="game">
        <div class="image-container">
          <img src="coc.webp" alt="CLASH OF CLANS">
          <div class="label">Clash OF Clans</div>
        </div>
      </div>

      <div class="game">
        <div class="image-container">
          <img src="sm.webp" alt="SAUSAGE MAN">
          <div class="label">Sausage Man</div>
        </div>
      </div>

      <div class="game">
        <div class="image-container">
          <img src="opbr.webp" alt="ONE PIECE BOUNTY RUSH">
          <div class="label">ONE PIECE Bounty Rush</div>
        </div>
      </div>

      <div class="game">
        <div class="image-container">
          <img src="cod.webp" alt="CALL OF DUTY">
          <div class="label">Call Of Duty: Mobile</div>
        </div>
      </div>

      <div class="game">
        <div class="image-container">
          <img src="pb.png" alt="POINT BLANK">
          <div class="label">Point Blank</div>
        </div>
      </div>

      <div class="game">
        <div class="image-container">
          <img src="hi.webp" alt="HONKAI IMPACT">
          <div class="label">Honkai Impact</div>
        </div>
      </div>

      <div class="game">
        <div class="image-container">
          <img src="wuwa.webp" alt="WUTHERING WAVE">
          <div class="label">Wuthering Wave</div>
        </div>
      </div>
    </section>

    <footer>
      <p>&copy; 2025 BlueWaves STORE. All rights reserved. Hubungi kami untuk top-up! 📞</p>
    </footer>

</body>

</html>