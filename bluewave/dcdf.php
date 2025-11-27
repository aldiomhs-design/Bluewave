<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: web.php');
    exit;
}
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>BlueWaves STORE — Delta Force</title>

  <style>
    :root {
      --blue1: #0a4b78;
      --blue2: #0f6fb8;
      --blue3: #4ab3ff;
      --bg: #0a4b78;
      --card: #ffffff;
      --dark: #1f2b38;
    }

    * { box-sizing: border-box; }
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
      box-shadow: 0 2px 0 rgba(0,0,0,.05);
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
    }

    .card {
      background: var(--card);
      border-radius: 14px;
      padding: 18px;
      box-shadow: 0 6px 16px rgba(0,0,0,.07);
      margin-bottom: 18px;
    }

    .user-inputs { display: flex; gap: 10px; }
    .user-inputs input {
      flex: 1;
      padding: 12px;
      border-radius: 10px;
      border: 1px solid #ddd;
      background: #f7fbff;
    }

    .tabs {
      display: flex;
      gap: 8px;
      margin-bottom: 14px;
    }
    .tab {
      padding: 8px 14px;
      background: #edf6ff;
      border-radius: 10px;
      border: 1px solid #d9ecff;
      font-weight: 600;
      cursor: pointer;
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
      box-shadow: 0 4px 12px rgba(0,0,0,.05);
      cursor: pointer;
      transition: .15s;
    }
    .product:hover { transform: translateY(-2px); }
    .product.selected {
      border: 2px solid var(--blue3);
      box-shadow: 0 6px 18px rgba(0,130,255,.15);
    }

    .payment-item {
      padding: 12px;
      display: flex;
      border-radius: 10px;
      align-items: center;
      background: #f8fcff;
      border: 1px solid #d9ecff;
      cursor: pointer;
      transition: .15s;
      margin-bottom: 10px;
    }

    .payment-item:hover {
      background: #eaf6ff;
    }

    .payment-item.selected {
      border: 2px solid var(--blue3);
      background: #e8f4ff;
      box-shadow: 0 4px 10px rgba(0,100,200,.15);
    }

    .bottom-bar {
      position: fixed;
      bottom: 0;
      left: 0;
      background: linear-gradient(90deg, var(--blue1), var(--blue2));
      padding: 14px 18px;
      display: flex;
      justify-content: space-between;
      color: #fff;
      z-index: 100;
      width: 100%;
      text-align: center;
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
  </style>
</head>

<body>
<header>
  <div class="logo">
    <div class="logo-mark"></div>
    <div>
      <h1>BlueWaves</h1>
      <div style="font-size:12px;color:#777">Delta Force Top-up</div>
    </div>
  </div>
  <div class="icons">
    <div class="icon">👤</div>
    <div class="icon">☰</div>
  </div>
</header>

<main>

  <!-- USER ID -->
  <div class="card">
    <h3>Masukkan Delta Force User ID</h3>
    <div class="user-inputs">
      <input id="userId" placeholder="Masukkan User ID">
      <input id="serverId" placeholder="Masukkan Region/Server">
    </div>
  </div>

  <!-- PRODUK -->
  <div class="card">
    <h2>Pilih Credits</h2>

    <div class="tabs">
      <div class="tab">ALL</div>
      <div class="tab">Credits</div>
      <div class="tab">Bundle</div>
    </div>

    <div class="product-list" id="products"></div>
  </div>

  <!-- PEMBAYARAN -->
  <div class="card">
    <h2>Pilih Pembayaran</h2>

    <div class="payment-item"><strong>QRIS</strong><span style="margin-left:auto">All Payment</span></div>

    <div class="payment-item"><strong>E-Wallet</strong><span style="margin-left:auto">Pilih</span></div>

    <div class="payment-item"><strong>Virtual Account</strong><span style="margin-left:auto">Bank</span></div>
  </div>

</main>

<!-- BOTTOM BAR -->
<div class="bottom-bar">
  <div>
    <div style="font-size:13px">Total</div>
    <div id="totalRp" style="font-size:20px;font-weight:700">Rp 0</div>
  </div>
  <button id="buyNow" class="btn">BELI SEKARANG ▶</button>
</div>

<script>
// PRODUK
const products = [
  [50, "50 Delta Coin", 12000],
  [110, "110 Delta Coin", 24000],
  [250, "250 Delta Coin", 52000],
  [600, "600 Delta Coin", 115000],
  [1250, "1250 Delta Coin", 235000],
  [2600, "2600 Delta Coin", 460000],
];

const productsEl = document.getElementById('products');
let selectedProduct = null;

// RENDER PRODUK
function render(){
  productsEl.innerHTML = '';
  products.forEach((p,i)=>{
    const box = document.createElement('div');
    box.className = 'product';
    box.innerHTML = `
      <div style="font-size:14px;font-weight:700">${p[1]}</div>
      <div class="price">Rp ${numberWithCommas(p[2])}</div>
    `;
    box.onclick = ()=> selectProduct(i, box);
    productsEl.appendChild(box);
  });
}

// SELECT PRODUK
function selectProduct(i, box){
  const prev = document.querySelector('.product.selected');
  if(prev) prev.classList.remove('selected');

  box.classList.add('selected');
  selectedProduct = products[i];
  updateTotal();
}

// UPDATE TOTAL
function updateTotal(){
  const totalEl = document.getElementById('totalRp');
  if(!selectedProduct) return totalEl.textContent = 'Rp 0';
  totalEl.textContent = 'Rp ' + numberWithCommas(selectedProduct[2]);
}

function numberWithCommas(x){
  return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
}

render();


// PILIH PEMBAYARAN
const payItems = document.querySelectorAll(".payment-item");
let selectedPay = null;

payItems.forEach((item, index) => {
    item.addEventListener("click", () => {

        // hapus pilihan sebelumnya
        const prev = document.querySelector(".payment-item.selected");
        if (prev) prev.classList.remove("selected");

        item.classList.add("selected");

        if (index === 0) selectedPay = "QRIS";
        if (index === 1) selectedPay = "E-Wallet";
        if (index === 2) selectedPay = "Virtual Account";

        console.log("Pembayaran dipilih:", selectedPay);
    });
});


// BUY NOW
document.getElementById('buyNow').onclick = ()=>{
  const uid = document.getElementById('userId').value.trim();
  const server = document.getElementById('serverId').value.trim();

  if(!uid) return alert('Masukkan User ID dahulu');
  if(!server) return alert('Masukkan Server dahulu');
  if(!selectedProduct) return alert('Pilih paket dahulu');
  if(!selectedPay) return alert('Pilih metode pembayaran dahulu');

  alert(`
Order dibuat!
User: ${uid} (${server})
Produk: ${selectedProduct[1]}
Harga: Rp ${numberWithCommas(selectedProduct[2])}
Pembayaran: ${selectedPay}

(Demo – belum terhubung ke payment gateway)
  `);
};

</script>

</body>
</html>
