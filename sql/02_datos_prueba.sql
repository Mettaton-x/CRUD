-- Registros de prueba para taller_db.
-- Ejecutar DESPUÉS de 01_crear_taller_db.sql.
-- Etapa 8: borrar estos registros (sobre todo los usuarios de prueba) antes de publicar.

USE taller_db;

-- Usuarios de prueba (las contraseñas están cifradas con password_hash de PHP)
--   admin   / Admin2026     (administrador)
--   lgomez  / Consulta2026  (consulta)
--   mruiz   / Consulta2026  (consulta, inactivo: no puede entrar)
INSERT INTO usuarios (nombre, usuario, password, tipo_usuario, estado) VALUES
('Ana Pérez',  'admin',  '$2y$10$571Z5B4CDXxvxY3riyhAKennMMxKDz6QzNNye7QRtDtpv8f4fZ08u', 'administrador', 1),
('Luis Gómez', 'lgomez', '$2y$10$3Q///3vtQppexnujNZjeGO5VgXRdocBFtnbBq.GHzjke2dag9f1mS', 'consulta',      1),
('Marta Ruiz', 'mruiz',  '$2y$10$3Q///3vtQppexnujNZjeGO5VgXRdocBFtnbBq.GHzjke2dag9f1mS', 'consulta',      0);

INSERT INTO clientes (nombre, contacto, metodo_pago) VALUES
('Carlos Ramírez',  '477 123 4567',            'Efectivo'),
('Ana Torres',      'ana.torres@correo.com',   'Tarjeta'),
('Luis Hernández',  '462 555 0198',            'Transferencia'),
('María Gómez',     '477 987 6543',            'Efectivo'),
('José Martínez',   'jose.martinez@correo.com','Tarjeta'),
('Laura Díaz',      '462 555 0121',            'Efectivo');

INSERT INTO vehiculos (modelo, anio_modelo, matricula, id_cliente) VALUES
('Nissan Versa',     2018, 'ABC-123-D', 1),
('Chevrolet Aveo',   2015, 'GTO-456-A', 2),
('Ford Ranger',      2020, 'XYZ-789-B', 3),
('Volkswagen Jetta', 2017, 'JKL-321-C', 4),
('Toyota Hilux',     2019, 'MNP-654-E', 5),
('Honda Civic',      2016, 'RST-987-F', 6),
('Nissan March',     2014, 'DEF-852-G', 1);

INSERT INTO servicios (id_vehiculo, tipo_servicio, estado, costo_total, fecha) VALUES
(4, 'Revisión eléctrica',      'cancelado',    0.00, '2026-11-24'),
(6, 'Cambio de batería',       'listo',     1450.00, '2026-11-27'),
(5, 'Alineación y balanceo',   'listo',      780.00, '2026-11-30'),
(3, 'Cambio de aceite',        'listo',     3200.00, '2026-12-01'),
(1, 'Cambio de frenos',        'pendiente', 1850.00, '2026-12-02'),
(2, 'Afinación mayor',         'pendiente',    0.00, '2026-12-03'),
(7, 'Cambio de aceite',        'cancelado',    0.00, '2026-12-04'),
(2, 'Revisión eléctrica',      'pendiente',  600.00, '2026-12-05');
