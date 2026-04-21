<?php
class CartController {
  public static function add(array $product, int $qty = 1): void {
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

    $id = $product['id'];
    if (!isset($_SESSION['cart'][$id])) {
      $_SESSION['cart'][$id] = [
        'id' => $product['id'],
        'name' => $product['name'],
        'price' => (float)$product['price'],
        'quantity' => 0,
        'image_url' => $product['image_url'] ?? null
      ];
    }

    $_SESSION['cart'][$id]['quantity'] += $qty;
  }

  public static function get(): array {
    return array_values($_SESSION['cart'] ?? []);
  }

  public static function update(int $id, int $qty): void {
    if (!isset($_SESSION['cart'][$id])) return;
    if ($qty <= 0) unset($_SESSION['cart'][$id]);
    else $_SESSION['cart'][$id]['quantity'] = $qty;
  }

  public static function total(): float {
    $total = 0;
    foreach (self::get() as $item) {
      $total += $item['price'] * $item['quantity'];
    }
    return $total;
  }

  public static function clear(): void {
    $_SESSION['cart'] = [];
  }
}