<?php
session_start();
require_once 'connect.php';
require_once 'products.php';
require_once 'cart_lib.php';

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// REMOVE ITEM
if (isset($_GET['remove'])) {
  $removeId = $_GET['remove'];
  if (isset($_SESSION['cart'][$removeId])) {
    unset($_SESSION['cart'][$removeId]);
  }
  header("Location: cart.php");
  exit;
}

// CLEAR CART
if (isset($_POST['clear'])) {
  $_SESSION['cart'] = [];
}

// UPDATE QUANTITIES
if (isset($_POST['update']) && isset($_POST['qty']) && is_array($_POST['qty'])) {
  foreach ($_POST['qty'] as $id => $qty) {
    if ($qty <= 0) {
      unset($_SESSION['cart'][$id]);
    } else {
      $_SESSION['cart'][$id]['quantity'] = (int)$qty;
    }
  }
}

// CALCULATE TOTAL
$total = 0;
foreach ($_SESSION['cart'] as $item) {
  $total += $item['price'] * $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cart — baewear</title>
  <link href="https://fonts.googleapis.com/css2?family=Allura&family=Inter:wght@300;400;500;600&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
  <style>
  :root {
    --ink:#2b2b2b;
    --muted:#8c8c8c;
    --bg-top:#ededed;
    --bg-bottom:#f8f8f8;
  }
  *{box-sizing:border-box;}
  body {
    margin:0;
    font-family:'Inter',system-ui,Arial;
    color:var(--ink);
    background:linear-gradient(180deg,var(--bg-top),var(--bg-bottom));
  }

  /* === HEADER (matches account.php) === */
.site-header {
    position:sticky;
    top:0;
    z-index:50;
    background:#fff;
    border-bottom:1px solid #ddd;
  }
  .header-inner {
    max-width:1280px;
    margin:0 auto;
    padding:14px 20px 10px;
    display:grid;
    grid-template-columns:1fr auto 1fr;
    gap:16px;
    align-items:center;
  }
  .brand {
    margin: 0;
    font-family: 'Allura', cursive;
    font-size: 56px;
    letter-spacing: 1px;
    font-weight: 400;
    color: #2b2b2b;
  }
  .actions {
    display:flex;
    justify-content:flex-end;
    gap:12px;
  }
  .icon-btn {
    width:36px;
    height:36px;
    border-radius:50%;
    border:1px solid rgba(0,0,0,.12);
    background:transparent;
    color:#5a5a5a;
    display:grid;
    place-items:center;
    cursor:pointer;
    transition:background .2s;
  }
  .icon-btn:hover { background:#f5f5f5; }


  /* CONTAINER */
  .cart-container {
    max-width:1000px;
    margin:80px auto;
    background:#fff;
    border-radius:14px;
    box-shadow:0 6px 18px rgba(0,0,0,.08);
    padding:32px 40px;
  }
  .cart-container h2 {
    margin-top:0;
    font-family:"Space Mono",monospace;
    font-size:20px;
    border-bottom:1px solid #eee;
    padding-bottom:10px;
    margin-bottom:28px;
  }

  /* EMPTY CART STYLE */
  .empty {
    text-align:center;
    padding:60px 0;
  }
  .empty p {
    font-size:16px;
    color:var(--muted);
    margin-bottom:18px;
  }
  .empty a {
    display:inline-block;
    background:#d8d4ff;
    color:#2b2b2b;
    border:1px solid #c4bfff;
    padding:10px 18px;
    border-radius:8px;
    font-weight:600;
    text-decoration:none;
    transition:all .25s ease;
  }
  .empty a:hover { background:#bdb8ff; }

  /* TABLE */
  table {
    width:100%;
    border-collapse:collapse;
    margin-bottom:24px;
  }
  th, td {
    padding:12px 10px;
    text-align:left;
  }
  th {
    font-weight:600;
    border-bottom:2px solid #f0f0f0;
    color:#333;
  }
  td {
    border-bottom:1px solid #f7f7f7;
    vertical-align:middle;
  }
  td input[type="number"] {
    width:60px;
    padding:5px;
    border:1px solid #ccc;
    border-radius:8px;
    text-align:center;
    font-size:14px;
  }

  /* BUTTONS */
  button, input[type="submit"], .checkout-btn {
    font-family:inherit;
    border:none;
    padding:8px 16px;
    border-radius:8px;
    cursor:pointer;
    font-size:14px;
    font-weight:600;
    transition:all .25s ease;
  }

  .update-btn {
    background:#e6e6e6;
    color:#2b2b2b;
    border:1px solid #d4d4d4;
  }
  .update-btn:hover { background:#d1d1d1; }

  .remove-btn {
    background:#ffeaea;
    color:#b91c1c;
    border:1px solid #ffcccc;
    text-decoration:none;
    padding:7px 12px;
    border-radius:8px;
    font-size:14px;
    font-weight:600;
  }
  .remove-btn:hover {
    background:#ffcfcf;
    color:#7f1d1d;
  }

  .clear-btn {
    background:#e6e6e6;
    color:#2b2b2b;
    border:1px solid #d4d4d4;
  }
  .clear-btn:hover { background:#d1d1d1; }

  .checkout-btn {
    background:#d8d4ff;
    color:#2b2b2b;
    border:1px solid #c4bfff;
    font-size:15px;
    font-weight:600;
    text-decoration:none;
    display:inline-block;
    padding:10px 20px;
  }
  .checkout-btn:hover {
    background:#bdb8ff;
  }

  /* TOTAL */
  .total {
    text-align:right;
    font-family:"Space Mono",monospace;
    font-size:18px;
    margin:20px 0;
  }
  </style>
</head>
<body>
  <header class="site-header">
  <div class="header-inner">
    <div></div>
    <h1 class="brand">baewear</h1>
    <div class="actions">
      <a class="icon-btn" href="contact.php" aria-label="Customer service">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M3 12a9 9 0 1 1 18 0"></path>
          <path d="M7 12v5a2 2 0 0 0 2 2h2"></path>
          <path d="M17 12v3a2 2 0 0 1-2 2h-1"></path>
        </svg>
      </a>

      <a class="icon-btn" href="homepage.php" title="Home">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M3 12l9-9 9 9"></path>
          <path d="M9 21V9h6v12"></path>
        </svg>
      </a>

      <a class="icon-btn" href="account.php" aria-label="Account">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path d="M20 21a8 8 0 0 0-16 0"></path>
          <circle cx="12" cy="7" r="4"></circle>
        </svg>
      </a>

    </div>
  </div>
</header>


  <div class="cart-container">
    <h2>My Cart</h2>

    <?php if (empty($_SESSION['cart'])): ?>
      <div class="empty">
        <p>Your cart is empty.</p>
        <a href="homepage.php">Continue Shopping</a>
      </div>
    <?php else: ?>
      <form method="post">
        <table>
          <tr>
            <th>Item</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Subtotal</th>
            <th></th>
          </tr>
          <?php foreach ($_SESSION['cart'] as $id => $item): ?>
            <tr>
              <td><?= htmlspecialchars($item['name']) ?></td>
              <td>₱<?= number_format($item['price'],2) ?></td>
              <td><input type="number" name="qty[<?= $id ?>]" value="<?= $item['quantity'] ?>" min="1"></td>
              <td>₱<?= number_format($item['price'] * $item['quantity'],2) ?></td>
              <td>
                <button type="submit" name="update" class="update-btn">Update</button>
                <a href="cart.php?remove=<?= $id ?>" class="remove-btn">Remove</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </table>

        <div class="total">
          <strong>Total: ₱<?= number_format($total,2) ?></strong>
        </div>

        <div style="display:flex;justify-content:space-between;align-items:center;">
          <button type="submit" name="clear" class="clear-btn">Clear Cart</button>
          <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
        </div>
      </form>
    <?php endif; ?>
  </div>
</body>
</html>
