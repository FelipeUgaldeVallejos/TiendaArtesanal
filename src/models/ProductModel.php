<?php
class ProductModel {
  public function __construct(private PDO $pdo) {}

  public function allActive(): array {
    $stmt = $this->pdo->query("SELECT p.*, c.name AS category_name
                               FROM products p
                               LEFT JOIN categories c ON c.id = p.category_id
                               WHERE p.is_active = 1
                               ORDER BY p.created_at DESC");
    return $stmt->fetchAll();
  }

  public function find(int $id): ?array {
    $stmt = $this->pdo->prepare("SELECT * FROM products WHERE id = ? AND is_active = 1");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
  }
}