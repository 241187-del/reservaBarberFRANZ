SET NAMES utf8mb4;
USE barberfranz;

INSERT INTO servicios (nombre, descripcion, duracion_min, precio) VALUES
('Corte de cabello', 'Corte clásico o moderno', 30, 15.00),
('Pintado de cabello', 'Tinte y decoloración', 90, 60.00),
('Afeitado', 'Afeitado con navaja y toalla caliente', 30, 12.00),
('Depilación', 'Depilación de cejas y contorno', 20, 10.00);

INSERT INTO barberos (nombres, telefono) VALUES
('Franz Carrion', '999000111'),
('Barbero Ayudante', '999000222');

INSERT INTO productos (nombre, descripcion, precio, stock) VALUES
('Cera para cabello', 'Fijación fuerte, 100 g', 25.00, 20),
('Aceite para barba', 'Hidratante, 30 ml', 30.00, 15),
('Shampoo para barba', 'Limpieza suave, 250 ml', 22.00, 10);