SET NAMES utf8mb4;
USE barberfranz;

INSERT INTO servicios (nombre, descripcion, duracion_min, precio) VALUES
('Corte de cabello', 'Corte clásico o moderno', 30, 15.00),
('Pintado de cabello', 'Tinte y decoloración', 90, 60.00),
('Afeitado', 'Afeitado con navaja y toalla caliente', 30, 12.00),
('Depilación', 'Depilación de cejas y contorno', 20, 10.00);

INSERT INTO productos (nombre, descripcion, precio, stock) VALUES
('Cera para cabello', 'Fijación fuerte, 100 g', 25.00, 20),
('Aceite para barba', 'Hidratante, 30 ml', 30.00, 15),
('Shampoo para barba', 'Limpieza suave, 250 ml', 22.00, 10);

-- Horarios de ejemplo: lunes a sábado, de 09:00 a 18:00 (un bloque por hora)
INSERT INTO horarios (dia_semana, hora)
SELECT d.n, MAKETIME(h.n, 0, 0)
FROM (SELECT 1 n UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) d
CROSS JOIN (SELECT 9 n UNION SELECT 10 UNION SELECT 11 UNION SELECT 12 UNION SELECT 13
            UNION SELECT 14 UNION SELECT 15 UNION SELECT 16 UNION SELECT 17 UNION SELECT 18) h;