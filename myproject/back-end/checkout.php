<?php
session_start();
require_once 'connect.php';
require_once 'products.php';
require_once 'cart_lib.php';

if (empty($_SESSION['cart'])) { header('Location: cart.php'); exit; }
if (empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }

$uid = (int) $_SESSION['user_id'];
$u = ['fullname'=>'','phone'=>'','address'=>''];
if ($stmt = $conn->prepare("SELECT fullname, phone, address FROM users WHERE id=?")){
  $stmt->bind_param("i",$uid);
  $stmt->execute();
  $stmt->bind_result($u['fullname'],$u['phone'],$u['address']);
  $stmt->fetch();
  $stmt->close();
}

$placed=false; 
$orderId=0; 
$chosenPay='COD';
$error=null;

if ($_SERVER['REQUEST_METHOD']==='POST'){
  $name = trim($_POST['shipping_name'] ?? '');
  $phone = trim($_POST['shipping_phone'] ?? '');
  $addr = trim($_POST['shipping_address'] ?? '');
  $total = cart_total($products);

  $allowed = ['COD','GCash','PayPal'];
  $chosenPay = $_POST['payment_method'] ?? 'COD';
  if (!in_array($chosenPay, $allowed, true)) $chosenPay = 'COD';

  if ($name && $phone && $addr && $total>0){
    $ins=$conn->prepare("INSERT INTO orders (user_id,total,payment_method,shipping_name,shipping_phone,shipping_address,created_at) VALUES (?,?,?,?,?,?,NOW())");
    $ins->bind_param("idssss", $uid, $total, $chosenPay, $name, $phone, $addr);
    if($ins->execute()){
      $orderId=$ins->insert_id;

      foreach($_SESSION['cart'] as $id=>$qty){ 
        if(!isset($products[$id])) continue; 
        $p=$products[$id];
        $oi=$conn->prepare("INSERT INTO order_items (order_id,product_id,product_name,price,qty) VALUES (?,?,?,?,?)");
        $oi->bind_param("iisdi",$orderId,$id,$p['name'],$p['price'],$qty); 
        $oi->execute(); 
        $oi->close();
      }

      cart_clear_everywhere_after_order();
      $placed=true;
    } else {
      $error = "Something went wrong while placing your order. Please try again.";
    }
    $ins->close();
  } else {
    $error="Please complete all shipping fields.";
  }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>HABI — Checkout</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
body{margin:0;font-family:Inter,system-ui,Arial}
.top{display:flex;align-items:center;gap:16px;padding:12px 18px;border-bottom:1px solid #e5e7eb;background:#fff}
.brand{font-weight:900;color:#ee4d2d}
.wrap{max-width:900px;margin:16px auto;padding:0 16px;display:grid;grid-template-columns:1fr 320px;gap:20px}
.card{border:1px solid #e5e7eb;border-radius:14px;background:#fff;padding:14px}
.label{font-size:12px;color:#666}
input,textarea{width:100%;padding:10px;border:1px solid #e5e7eb;border-radius:10px;margin-top:6px}
.btn{background:#16a34a;color:#fff;border:none;padding:12px;border-radius:10px;font-weight:800;width:100%}
.line{display:flex;justify-content:space-between;margin:6px 0}.total{font-weight:800}
.pay-group{display:grid;grid-template-columns:1fr;gap:6px;margin-top:8px}
.pay-option{display:flex;align-items:center;gap:8px;font-weight:600}
.small{font-size:12px;color:#666}
</style>
</head>
<body>
<header class="top"><div class="brand">HABI</div><a href="cart.php">← Cart</a></header>

<div class="wrap">
  <div class="card">
    <h3>Shipping Details</h3>
    <?php if(!empty($error)) echo "<p style='color:#ef4444'>$error</p>"; ?>

    <?php if($placed): ?>
      <p>✅ Order placed! Your Order ID is <strong>#<?php echo (int)$orderId; ?></strong>.</p>
      <p><strong>Payment Method:</strong> <?php echo htmlspecialchars($chosenPay); ?></p>
      <p class="small">View this in your <a href="account.php">Account → My Orders</a>.</p>
      <p><a href="shop.php">Continue shopping</a></p>
    <?php else: ?>
      <form method="post">
        <label class="label">Full Name</label>
        <input name="shipping_name" value="<?php echo htmlspecialchars($u['fullname']); ?>" required>

        <label class="label">Phone</label>
        <input name="shipping_phone" value="<?php echo htmlspecialchars($u['phone']); ?>" required>

        <label class="label">Address</label>
        <textarea name="shipping_address" rows="4" required><?php echo htmlspecialchars($u['address']); ?></textarea>

        <label class="label" style="margin-top:12px">Payment Method</label>
        <div class="pay-group">
          <label class="pay-option"><input type="radio" name="payment_method" value="COD" checked> Cash on Delivery</label>
          <label class="pay-option"><input type="radio" name="payment_method" value="GCash"> GCash</label>
          <label class="pay-option"><input type="radio" name="payment_method" value="PayPal"> PayPal</label>
        </div>

        <button class="btn" type="submit" style="margin-top:12px">Place Order</button>
      </form>
    <?php endif; ?>
  </div>

  <div class="card">
    <h3>Order Summary</h3>
    <?php 
      $t=0; 
      foreach(cart_items() as $id=>$q): 
        if(!isset($products[$id])) continue; 
        $p=$products[$id]; 
        $sub=$p['price']*$q; 
        $t+=$sub; ?>
      <div class="line">
        <span><?php echo htmlspecialchars($p['name']); ?> × <?php echo (int)$q; ?></span>
        <span>₱<?php echo number_format($sub,2); ?></span>
      </div>
    <?php endforeach; ?>
    <hr>
    <div class="line total">
      <span>Total</span>
      <span>₱<?php echo number_format($t,2); ?></span>
    </div>
    <div class="small" style="margin-top:8px;">Choose your payment method on the left before placing your order.</div>
  </div>
</div>
</body>
</html>
