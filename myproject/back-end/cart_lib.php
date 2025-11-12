<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/connect.php';

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}

function cart__save_if_logged_in(): void {
  if (empty($_SESSION['user_id'])) return;

  global $conn;
  $uid  = (int) $_SESSION['user_id'];
  $json = json_encode($_SESSION['cart'], JSON_UNESCAPED_UNICODE);

  $sql = "INSERT INTO user_carts (user_id, items) VALUES (?, ?)
          ON DUPLICATE KEY UPDATE items = VALUES(items)";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("is", $uid, $json);
  $stmt->execute();
  $stmt->close();
}

function cart__merge($base, $incoming): array {
  if (!is_array($base)) $base = [];
  if (!is_array($incoming)) $incoming = [];
  foreach ($incoming as $pid => $qty) {
    $pid = (int)$pid;
    $qty = max(1, (int)$qty);
    $base[$pid] = ($base[$pid] ?? 0) + $qty;
  }
  return $base;
}

function cart_add(int $productId, int $qty = 1): void {
  $qty = max(1, $qty);
  $_SESSION['cart'][$productId] = ($_SESSION['cart'][$productId] ?? 0) + $qty;
  cart__save_if_logged_in();
}

function cart_set(int $productId, int $qty): void {
  $qty = max(1, $qty);
  $_SESSION['cart'][$productId] = $qty;
  cart__save_if_logged_in();
}

function cart_remove(int $productId): void {
  unset($_SESSION['cart'][$productId]);
  cart__save_if_logged_in();
}

function cart_clear(): void {
  $_SESSION['cart'] = [];
  cart__save_if_logged_in();
}

function cart_items(): array {
  return $_SESSION['cart'];
}

function cart_count(): int {
  return array_sum($_SESSION['cart']);
}

function cart_total(array $products): float {
  $t = 0.0;
  foreach ($_SESSION['cart'] as $id => $q) {
    if (isset($products[$id])) {
      $t += ((float)$products[$id]['price']) * ((int)$q);
    }
  }
  return $t;
}

function cart_load_from_db_for_logged_in_user(): void {
  if (empty($_SESSION['user_id'])) return;

  global $conn;
  $uid = (int) $_SESSION['user_id'];

  $stmt = $conn->prepare("SELECT items FROM user_carts WHERE user_id = ? LIMIT 1");
  $stmt->bind_param("i", $uid);
  $stmt->execute();
  $res = $stmt->get_result();
  $row = $res->fetch_assoc();
  $stmt->close();

  $saved = [];
  if ($row && !empty($row['items'])) {
    $decoded = json_decode($row['items'], true);
    if (is_array($decoded)) $saved = $decoded;
  }

  $_SESSION['cart'] = cart__merge($saved, $_SESSION['cart']);
  cart__save_if_logged_in();
}

function cart_clear_everywhere_after_order(): void {
  $_SESSION['cart'] = [];
  cart__save_if_logged_in();
}
