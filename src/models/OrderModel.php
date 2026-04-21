<?php
class OrderModel {
  public function __construct(private PDO $pdo) {}

  public function create(array $customer, array $cart, float $total): int {
    $this->pdo->beginTransaction();
    try {
      $stmt = $this->pdo->prepare("INSERT INTO orders
        (customer_name, customer_email, customer_phone, address, city, notes, total)
        VALUES (?, ?, ?, ?, ?, ?, ?)");
      $stmt->execute([
        $customer['name'],
        $customer['email'],
        $customer['phone'],
        $customer['address'],
        $customer['city'],
        $customer['notes'] ?? null,
        $total
      ]);

      $orderId = (int)$this->pdo->lastInsertId();

      $itemStmt = $this->pdo->prepare("INSERT INTO order_items
        (order_id, product_id, quantity, unit_price, subtotal)
        VALUES (?, ?, ?, ?, ?)");

      $stockStmt = $this->pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");

      foreach ($cart as $item) {
        $subtotal = $item['price'] * $item['quantity'];

        $itemStmt->execute([$orderId, $item['id'], $item['quantity'], $item['price'], $subtotal]);
        $stockStmt->execute([$item['quantity'], $item['id'], $item['quantity']]);
      }

      $this->pdo->commit();
      return $orderId;
    } catch (Throwable $e) {
      $this->pdo->rollBack();
      throw $e;
    }
  }
}