# CRUD – Taller automotriz (Sistema de control de servicios)

Aplicación web con **PHP (PDO)**, **MySQL/MariaDB**, HTML5, CSS3 y JavaScript para administrar clientes, vehículos y órdenes de servicio de un taller automotriz, con control de acceso por tipo de usuario.

Proyecto escolar – C.B.T.i.s 65 – Construye aplicaciones Web.

## Usuarios y permisos

| Tipo | Puede |
| --- | --- |
| Administrador | Registrar, consultar, modificar y eliminar; buscar; administrar usuarios |
| Consulta | Consultar y buscar órdenes, ver detalles y usar filtros (sin registrar, modificar ni eliminar) |

Usuarios de prueba (de `sql/02_datos_prueba.sql`):

| Usuario | Contraseña | Tipo |
| --- | --- | --- |
| `admin` | `Admin2026` | Administrador |
| `lgomez` | `Consulta2026` | Consulta |

> Antes de publicar en Internet (Etapa 8) hay que borrar estos usuarios de prueba.

## Cómo ejecutarlo en XAMPP

1. Copia esta carpeta dentro de `htdocs` (en Linux: `/opt/lampp/htdocs/CRUD`).
2. Enciende **Apache** y **MySQL** (Linux: `sudo /opt/lampp/lampp start`).
3. Abre `http://localhost/phpmyadmin`, entra a la pestaña **Importar** y ejecuta en este orden:
   1. `sql/01_crear_taller_db.sql` (crea la base `taller_db` y sus tablas)
   2. `sql/02_datos_prueba.sql` (registros de prueba)
4. Abre `http://localhost/CRUD/login.php`.

La conexión está en `includes/conexion.php` (por defecto: `localhost`, usuario `root`, sin contraseña).

## Estructura

```
index.php              Panel principal
login.php / logout.php Control de acceso
ordenes/               CRUD de órdenes de servicio (+ ver detalle)
clientes/              CRUD de clientes            (solo administrador)
vehiculos/             CRUD de vehículos           (solo administrador)
usuarios/              CRUD de usuarios del sistema (solo administrador)
includes/              Conexión PDO, sesión, validaciones, encabezado y pie
css/estilos.css        Hoja de estilos
sql/                   Script de la base de datos y datos de prueba
index.html             Prototipo estático de la Etapa 5
```

Cada módulo tiene sus archivos por operación: `index.php` (consultar), `nuevo.php` (registrar), `editar.php` (modificar) y `eliminar.php` (confirmar y eliminar).

## Seguridad aplicada

- Conexión con **PDO** y **consultas preparadas** en todas las consultas.
- Validación de los datos en el servidor (PHP) antes de guardar.
- Contraseñas cifradas con `password_hash()` y verificadas con `password_verify()`.
- Sesión con control de acceso por tipo de usuario en cada página.
- Token **CSRF** en todos los formularios que modifican datos.
- Salida escapada con `htmlspecialchars()` (evita XSS).
- Eliminación solo con confirmación previa; las órdenes solo se eliminan si están **canceladas**.
