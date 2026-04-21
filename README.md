# Tienda Artesanal MVP

Proyecto práctica freelance: e-commerce de productos artesanales.

## Stack
- PHP 8+
- MySQL 8+
- HTML, CSS, JavaScript

## Funcionalidades
- Catálogo de productos
- Carrito de compras (sesión)
- Checkout con creación de pedidos
- Descuento de stock
- Base para panel admin

## Instalación rápida
1. Crear DB y tablas:
   - Ejecuta `database/schema.sql`
   - Ejecuta `database/seed.sql`
2. Configurar credenciales en `src/config.php`
3. Levantar servidor PHP:
   ```bash
   php -S localhost:8000
   ```
4. Abrir:
   - `http://localhost:8000/public/index.php`