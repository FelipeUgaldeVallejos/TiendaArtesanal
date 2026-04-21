<?php
class CheckoutController {
  public static function validate(array $data): array {
    $errors = [];
    if (empty($data['name'])) $errors[] = 'Nombre es obligatorio';
    if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Email inválido';
    if (empty($data['address'])) $errors[] = 'Dirección obligatoria';
    if (empty($data['city'])) $errors[] = 'Ciudad obligatoria';
    return $errors;
  }
}