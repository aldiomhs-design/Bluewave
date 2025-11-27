<?php
require_once "database.php";
session_start();

$idAkun = $_SESSION['user_id'];

if (!isset($_SESSION["username"])) {
  echo "<script>
  alert('Kamu Harus Login Untuk Akses Halaman Ini!');
  window.location.href='index.php';
  </script>";
}

if (isset($_POST["pesan"])) {
  $game = $_POST["game"];
  $userId = $_POST['userId'];
  $serverId = $_POST['serverId'];
  $namaProduk = $_POST['selectedProductName'];
  $hargaProduk = $_POST['selectedProductPrice'];
  $metode = $_POST['selectedPayment'];

  if (empty($game) || empty($userId) || empty($serverId)) {
    echo "<script>alert('Semua Kolom Wajib Di isi!');</script>";
  } else {
    $query = "INSERT INTO topup (game, user_id, id_akun, server_id, produk, harga, pembayaran) VALUES ('$game','$userId','$idAkun','$serverId','$namaProduk','$hargaProduk','$metode')";
    $result = $conn->query($query);

    if ($conn->affected_rows > 0) {
      echo "<script>alert('Pesanan Berhasil Dibuat');</script>";
    } else {
      echo "<script>alert('Pesanan Gagal Dibuat');</script>";
    }
  }
}
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>BlueWaves STORE — Honor of Kings</title>
  <style>
    :root {
      --blue1: #0a4b78;
      --blue2: #0f6fb8;
      --blue3: #4ab3ff;
      --bg: #0a4b78;
      --card: #ffffff;
      --dark: #1f2b38;
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: system-ui, Arial;
      background: linear-gradient(180deg, var(--bg), #dff1ff);
      color: var(--dark);
    }

    header {
      background: #fff;
      padding: 14px 18px;
      display: flex;
      align-items: center;
      gap: 14px;
      box-shadow: 0 2px 0 rgba(0, 0, 0, .05);
      position: sticky;
      top: 0;
      z-index: 50;
      border-bottom: 3px solid var(--blue3);
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .logo-mark {
      width: 42px;
      height: 42px;
      background: linear-gradient(135deg, var(--blue2), var(--blue1));
      border-radius: 10px;
    }

    .logo h1 {
      margin: 0;
      font-size: 20px;
      font-weight: 700;
    }

    .icons {
      margin-left: auto;
      display: flex;
      gap: 10px;
    }

    .icon {
      width: 36px;
      height: 36px;
      background: #f0f6ff;
      border-radius: 50%;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    main {
      padding: 18px;
      max-width: 1080px;
      margin: auto;
      padding-bottom: 50px;
    }

    .card {
      background: var(--card);
      border-radius: 14px;
      padding: 18px;
      box-shadow: 0 6px 16px rgba(0, 0, 0, .07);
      margin-bottom: 18px;
    }

    .user-inputs {
      display: flex;
      gap: 10px;
    }

    .user-inputs input {
      flex: 1;
      padding: 12px;
      border-radius: 10px;
      border: 1px solid #ddd;
      background: #f7fbff;
    }

    .product-list {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 12px;
      max-height: 420px;
      overflow: auto;
    }

    .product {
      padding: 12px;
      background: #fff;
      border-radius: 12px;
      border: 1px solid #e2ecf5;
      box-shadow: 0 4px 12px rgba(0, 0, 0, .05);
      cursor: pointer;
      transition: .15s;
    }

    .product:hover {
      transform: translateY(-2px);
    }

    .product.selected {
      border: 2px solid var(--blue3);
      box-shadow: 0 6px 18px rgba(0, 130, 255, .15);
    }

    /* PAYMENT */
    .payment-item {
      padding: 12px;
      display: flex;
      align-items: center;
      border-radius: 10px;
      background: #f8fcff;
      border: 1px solid #d9ecff;
      cursor: pointer;
      margin-bottom: 10px;
    }

    .payment-item.selected {
      border: 2px solid var(--blue3);
      background: #eafbff;
    }

    /* bottom bar */
    .bottom-bar {
      position: relative;
      bottom: 0;
      left: 0;
      background: linear-gradient(90deg, var(--blue1), var(--blue2));
      padding: 14px 18px;
      display: flex;
      justify-content: space-between;
      color: #fff;
      z-index: 100;
      width: 100%;
    }

    #walletList {
      position: relative;
      z-index: 200;
    }


    .btn {
      padding: 12px 20px;
      background: #fff;
      color: var(--blue1);
      border-radius: 10px;
      font-weight: 700;
      cursor: pointer;
      border: none;
    }

    @media(max-width:900px) {
      .product-list {
        grid-template-columns: repeat(3, 1fr);
      }
    }

    @media(max-width:480px) {
      .product-list {
        grid-template-columns: repeat(2, 1fr);
      }
    }
  </style>
</head>

<body>

  <header>
    <div class="logo">
      <div class="logo-mark"></div>
      <div>
        <h1>BlueWaves</h1>
        <div style="font-size:12px;color:#777">Top-up Honor of Kings</div>
      </div>
    </div>
    <div class="icons">
      <div class="icon">👤</div>
      <div class="icon">☰</div>
      <a href="web.php">Kembali Ke Beranda</a>
    </div>
  </header>

  <main>
    <form action="" method="post">
      <!-- USER ID -->
      <input type="hidden" value="Honor of kings" name="game">
      <div class="card">
        <h3>Masukkan User ID & Server ID HOK Anda</h3>
        <div class="user-inputs">
          <input id="userId" placeholder="Masukkan User ID" name="userId">
          <input id="serverId" placeholder="Masukkan Server ID" name="serverId">
        </div>
      </div>

      <!-- PRODUK -->
      <div class="card">
        <h2>Pilih Nominal</h2>
        <div class="product-list" id="products" name="produk"></div>
      </div>

      <!-- PAYMENT -->
      <div class="card">
        <h2>Pilih Pembayaran</h2>

        <!-- QRIS -->
        <div class="payment-item" onclick="selectPayment('QRIS', this)">
          <strong>QRIS</strong>
          <span style="margin-left:auto">All Payment</span>
        </div>

        <!-- EWALLET -->
        <div class="payment-item" onclick="toggleWalletList()">
          <strong>E-Wallet</strong>
          <span style="margin-left:auto">Pilih</span>
        </div>

        <div id="walletList" style="display:none;margin-top:10px;">
          <div class="payment-item" onclick="selectPayment('Gopay', this)">Gopay</div>
          <div class="payment-item" onclick="selectPayment('DANA', this)">DANA</div>
          <div class="payment-item" onclick="selectPayment('ShopeePay', this)">ShopeePay</div>
          <div class="payment-item" onclick="selectPayment('OVO', this)">OVO</div>
        </div>
      </div>

      <input type="hidden" name="selectedProductName" id="selectedProductName">
      <input type="hidden" name="selectedProductPrice" id="selectedProductPrice">
      <input type="hidden" name="selectedPayment" id="selectedPayment">

  </main>

  <!-- BOTTOM BAR -->
  <div class="bottom-bar">
    <div>
      <div style="font-size:13px">Total</div>
      <div id="totalRp" style="font-size:20px;font-weight:700">Rp 0</div>
    </div>
    <button id="buyNow" class="btn" name="pesan">BELI SEKARANG ▶</button>
  </div>
  </form>
  <script>
    /* ===== PRODUK ===== */
    const sample = [
      [50, '50 Tokens', 9000],
      [100, '100 Tokens', 17500],
      [250, '250 Tokens', 42000],
      [500, '500 Tokens', 82000],
      [1000, '1000 Tokens', 160000],
      [2000, '2000 Tokens', 315000],
      [5000, '5000 Tokens', 760000]
    ];

    let selectedProduct = null;
    let selectedPayment = null;

    const productsEl = document.getElementById('products');

    function render() {
      productsEl.innerHTML = '';
      sample.forEach((p, i) => {
        const box = document.createElement('div');
        box.className = 'product';
        box.innerHTML = `
      <div style="font-size:14px;font-weight:700">${p[1]}</div>
      <div class="price">Rp ${numberWithCommas(p[2])}</div>
    `;
        box.onclick = () => {
          document.querySelectorAll('.product').forEach(x => x.classList.remove('selected'));
          box.classList.add('selected');

          selectedProduct = p;

          // isi ke input hidden
          document.getElementById('selectedProductName').value = p[1];
          document.getElementById('selectedProductPrice').value = p[2];

          updateTotal();
        };

        productsEl.appendChild(box);
      });
    }
    render();

    function numberWithCommas(x) {
      return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }

    function updateTotal() {
      document.getElementById('totalRp').textContent =
        selectedProduct ? "Rp " + numberWithCommas(selectedProduct[2]) : "Rp 0";
    }

    /* ===== PAYMENT ===== */

    function clearPaymentSelection() {
      document.querySelectorAll('.payment-item').forEach(i => {
        i.classList.remove('selected');
      });
    }

    function selectPayment(name, element) {
      clearPaymentSelection();
      element.classList.add('selected');

      selectedPayment = name;

      // isi ke hidden input
      document.getElementById('selectedPayment').value = name;
    }


    function toggleWalletList() {
      const list = document.getElementById('walletList');
      list.style.display = list.style.display === 'none' ? 'block' : 'none';
    }

    /* ===== BUY NOW ===== */

    document.getElementById('buyNow').onclick = () => {

      const uid = document.getElementById('userId').value.trim();
      const sid = document.getElementById('serverId').value.trim();

      if (!uid) return alert('Masukkan UserID dahulu');
      if (!sid) return alert('Masukkan Server ID dahulu');
      if (!selectedProduct) return alert('Pilih produk terlebih dahulu');
      if (!selectedPayment) return alert('Pilih metode pembayaran');

      document.querySelector("form").submit();
    };
  </script>

</body>

</html>