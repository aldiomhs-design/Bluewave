<?php
require_once "database.php";

$msg = "";
if (isset($_POST["register"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $password2 = $_POST["password2"];

    if (empty($username) || empty($password) || empty($password2)) {
        $msg = "Semua Kolom harus di isi!";
    } elseif ($password !== $password2) {
        $msg = "Konfirmasi password tidak sesuai!";
    }elseif(strlen($password) < 6) {
        $msg = "Password Minimal 6 Karakter!";
    } else {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO user (username, password) VALUES (?,?)");
        $stmt->bind_param("ss", $username, $hashpassword, );
        $stmt->execute();

        if ($conn->affected_rows > 0) {
            $msg = "Akun Berhasil dibuat";
        } else {
            $msg = "Akun Tidak Berhasil Dibuat Silahkan Coba Lagi!";
        }
    }
}
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Login - BlueWaves</title>

  <style>
    :root {
      --blue1: #0a4b78;
      --blue2: #0f6fb8;
      --blue3: #4ab3ff;
      --red: #d9534f;
      --radius: 12px;
      --shadow: 0 6px 20px rgba(0, 0, 0, .2);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #00152e;
      overflow: hidden;
    }

    /* VIDEO BACKGROUND */
    .bg-video {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      z-index: -1;
      filter: brightness(55%);
    }

    .card {
      width: 360px;
      padding: 28px;
      background: rgba(255, 255, 255, 0.07);
      backdrop-filter: blur(24px);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      border: 1px solid rgba(255, 255, 255, 0.2);
      animation: fadeIn 0.6s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    h1 {
      color: #fff;
      text-align: center;
      margin-bottom: 16px;
      font-size: 1.9rem;
      letter-spacing: 2px;
      font-weight: 600;
    }

    form {
      margin-top: 15px;
      display: flex;
      flex-direction: column;
    }

    label {
      font-size: 14px;
      margin-bottom: 5px;
      color: #fff;
      font-weight: 500;
    }

    input {
      padding: 12px 14px;
      border-radius: var(--radius);
      border: none;
      margin-bottom: 15px;
      font-size: 14px;
      background: rgba(255, 255, 255, .12);
      color: #fff;
      outline: none;
      transition: .2s;
    }

    input:focus {
      background: rgba(255, 255, 255, .22);
    }

    button {
      padding: 12px;
      background: var(--blue2);
      border: none;
      border-radius: var(--radius);
      color: #fff;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      transition: .2s;
    }

    button:hover {
      background: var(--blue3);
      color: #00152e;
    }

    .msg {
      margin-bottom: 15px;
      padding: 10px;
      border-radius: var(--radius);
      text-align: center;
      font-size: 14px;
    }

    .msg.error {
      background: rgba(217, 83, 79, .2);
      color: #ffb8b6;
    }

    p {
      font-size: 13px;
      text-align: center;
      margin-top: 12px;
      color: #eee;
    }

    a {
      color: var(--blue3);
      text-decoration: none;
      font-weight: 500;
    }

    a:hover {
      text-decoration: underline;
    }

    @media(max-width: 480px) {
      .card { width: 90%; }
    }
  </style>
</head>

<body>

  <video autoplay muted loop class="bg-video">
    <source src="ombak.mp4" type="video/mp4" />
  </video>

  <div class="card">
    <h1>BlueWaves</h1>

    <form action="" method="post">
      <label>Username</label>
      <input type="text" name="username" placeholder="Masukkan username">

      <label>Password</label>
      <input type="password" name="password" placeholder="Masukkan password">

      <button name="login">Login</button>
    </form>

    <p>Belum punya akun? <a href="register.php">Daftar</a></p>
  </div>

</body>
</html>