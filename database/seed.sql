USE tienda_artesanal;

INSERT INTO categories (name, slug) VALUES
('Cerámica', 'ceramica'),
('Textil', 'textil'),
('Madera', 'madera');

INSERT INTO products (category_id, name, slug, description, price, stock, image_url) VALUES
(1, 'Taza artesanal', 'taza-artesanal', 'Taza de cerámica hecha a mano.', 12.90, 20, 'https://picsum.photos/seed/taza/500/350'),
(2, 'Bufanda tejida', 'bufanda-tejida', 'Bufanda de lana natural.', 25.00, 15, 'https://picsum.photos/seed/bufanda/500/350'),
(3, 'Caja de madera', 'caja-madera', 'Caja decorativa de madera reciclada.', 18.50, 10, 'https://picsum.photos/seed/caja/500/350');