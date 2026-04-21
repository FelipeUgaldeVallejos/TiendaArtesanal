<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

function money($value) {
  return '$' . number_format((float)$value, 2);
}

function redirect($path) {
  header("Location: $path");
  exit;
}