-- Ejecutar en phpMyAdmin (base "libreria", pestaña SQL).
-- Adaptado a TU esquema: carrito, carrito_libro, historial, historial_libro ya existen.

-- 1) categoría de cada libro (solo estas opciones).
ALTER TABLE libro
ADD COLUMN categoria ENUM(
    'Sistemas operativos', 'Bases de datos', 'Programación orientada a objetos',
    'Electrónica', 'Estructuras de datos', 'Tecnologías de internet',
    'Redes de computadoras', 'Matemáticas', 'Inteligencia artificial'
) NULL;

-- 2) cantidad por libro en el carrito y en cada compra, y un solo renglón por libro en cada carrito.
ALTER TABLE carrito_libro
    ADD COLUMN cantidad INT NOT NULL DEFAULT 1,
    ADD UNIQUE KEY uq_carrito_libro (carritoID, libroID);

ALTER TABLE historial_libro
    ADD COLUMN cantidad INT NOT NULL DEFAULT 1;

-- 3) fecha de cada compra.
ALTER TABLE historial
    ADD COLUMN fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP;

-- 4) asignar categoría a los libros que ya tienes (revisa con SELECT titulo, categoria FROM libro;).
UPDATE libro SET categoria = 'Bases de datos'                   WHERE titulo LIKE '%bases de datos%';
UPDATE libro SET categoria = 'Sistemas operativos'              WHERE titulo LIKE '%sistemas operativos%' OR titulo LIKE '%unix%';
UPDATE libro SET categoria = 'Redes de computadoras'            WHERE titulo LIKE '%redes%';
UPDATE libro SET categoria = 'Estructuras de datos'             WHERE titulo LIKE '%algoritmos%' OR titulo LIKE '%lenguaje de programaci%';
UPDATE libro SET categoria = 'Programación orientada a objetos' WHERE titulo LIKE '%java%' OR titulo LIKE '%programar%';

-- 5) recomendado: la portada guarda una ruta de texto, no un archivo.
ALTER TABLE libro MODIFY portada VARCHAR(255) NOT NULL;
