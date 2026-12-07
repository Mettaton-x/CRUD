CREATE DATABASE IF NOT EXISTS taller_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE taller_db;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS servicio_refaccion;
DROP TABLE IF EXISTS servicio_mecanico;
DROP TABLE IF EXISTS proveedor_refaccion;
DROP TABLE IF EXISTS servicios;
DROP TABLE IF EXISTS vehiculos;
DROP TABLE IF EXISTS clientes;
DROP TABLE IF EXISTS mecanicos;
DROP TABLE IF EXISTS proveedores;
DROP TABLE IF EXISTS refacciones;
DROP TABLE IF EXISTS usuarios;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE usuarios (
    id_usuario   INT AUTO_INCREMENT PRIMARY KEY,
    nombre       VARCHAR(60)  NOT NULL,
    usuario      VARCHAR(25)  NOT NULL UNIQUE,
    password     VARCHAR(255) NOT NULL,
    tipo_usuario ENUM('administrador', 'consulta') NOT NULL,
    estado       TINYINT(1)   NOT NULL DEFAULT 1
) ENGINE = InnoDB;

CREATE TABLE clientes (
    id_cliente   INT AUTO_INCREMENT PRIMARY KEY,
    nombre       VARCHAR(60)  NOT NULL,
    contacto     VARCHAR(100) NOT NULL,
    metodo_pago  VARCHAR(30)  NOT NULL
) ENGINE = InnoDB;

CREATE TABLE vehiculos (
    id_vehiculo  INT AUTO_INCREMENT PRIMARY KEY,
    modelo       VARCHAR(50)  NOT NULL,
    anio_modelo  SMALLINT     NOT NULL,
    matricula    VARCHAR(15)  NOT NULL UNIQUE,
    id_cliente   INT          NOT NULL,
    CONSTRAINT fk_vehiculos_cliente
        FOREIGN KEY (id_cliente) REFERENCES clientes (id_cliente)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB;

CREATE TABLE mecanicos (
    id_mecanico  INT AUTO_INCREMENT PRIMARY KEY,
    nombre       VARCHAR(60)  NOT NULL,
    contacto     VARCHAR(100) NOT NULL
) ENGINE = InnoDB;

CREATE TABLE proveedores (
    id_proveedor          INT AUTO_INCREMENT PRIMARY KEY,
    nombre                VARCHAR(60)   NOT NULL,
    contacto              VARCHAR(100)  NOT NULL,
    costo_envio_comision  DECIMAL(10,2) NOT NULL DEFAULT 0.00
) ENGINE = InnoDB;

CREATE TABLE refacciones (
    id_refaccion  INT AUTO_INCREMENT PRIMARY KEY,
    nombre        VARCHAR(60)   NOT NULL,
    costo         DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    estado_envio  ENUM('pendiente', 'en camino', 'recibido') NOT NULL DEFAULT 'pendiente'
) ENGINE = InnoDB;

CREATE TABLE servicios (
    id_servicio   INT AUTO_INCREMENT PRIMARY KEY,
    id_vehiculo   INT           NOT NULL,
    tipo_servicio VARCHAR(60)   NOT NULL,
    estado        ENUM('pendiente', 'cancelado', 'listo') NOT NULL DEFAULT 'pendiente',
    costo_total   DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    fecha         DATE          NOT NULL,
    CONSTRAINT fk_servicios_vehiculo
        FOREIGN KEY (id_vehiculo) REFERENCES vehiculos (id_vehiculo)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB;

CREATE TABLE servicio_mecanico (
    id_servicio  INT NOT NULL,
    id_mecanico  INT NOT NULL,
    PRIMARY KEY (id_servicio, id_mecanico),
    CONSTRAINT fk_sm_servicio
        FOREIGN KEY (id_servicio) REFERENCES servicios (id_servicio)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_sm_mecanico
        FOREIGN KEY (id_mecanico) REFERENCES mecanicos (id_mecanico)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB;

CREATE TABLE servicio_refaccion (
    id_servicio    INT           NOT NULL,
    id_refaccion   INT           NOT NULL,
    cantidad       INT           NOT NULL DEFAULT 1,
    costo_aplicado DECIMAL(10,2) NOT NULL,
    PRIMARY KEY (id_servicio, id_refaccion),
    CONSTRAINT fk_sr_servicio
        FOREIGN KEY (id_servicio) REFERENCES servicios (id_servicio)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_sr_refaccion
        FOREIGN KEY (id_refaccion) REFERENCES refacciones (id_refaccion)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB;

CREATE TABLE proveedor_refaccion (
    id_proveedor  INT NOT NULL,
    id_refaccion  INT NOT NULL,
    PRIMARY KEY (id_proveedor, id_refaccion),
    CONSTRAINT fk_pr_proveedor
        FOREIGN KEY (id_proveedor) REFERENCES proveedores (id_proveedor)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_pr_refaccion
        FOREIGN KEY (id_refaccion) REFERENCES refacciones (id_refaccion)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB;
