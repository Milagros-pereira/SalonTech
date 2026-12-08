# SalonTech
Proyecto de Milagros

Sistema web de gestión de préstamos de materiales informáticos para centros educativos, desarrollado en PHP y MariaDB/MySQL con arquitectura en capas (presentación, lógica y persistencia).

## Autores
- Renzo Manuel Medina Giménez
- Milagros Pereira

## Estructura del proyecto
- `index.php`: vista principal, navegación, formularios y listados.
- `logica/`: reglas de negocio y validaciones (`MaterialLogica.php`, `EstudianteLogica.php`, `PrestamoLogica.php`).
- `persistencia/`: conexión a base de datos y consultas SQL parametrizadas (`conexion.php`, `MaterialPersistencia.php`, `EstudiantePersistencia.php`, `PrestamoPersistencia.php`).
- `database/salontech_db.sql`: estructura de tablas, restricciones y datos de prueba.
- `docs/`: modelo entidad-relación (MER) y wireframes.

## Ejecución en entorno local (XAMPP)
1. Colocar el proyecto en `C:\xampp\htdocs\salontech`.
2. Iniciar **Apache** y **MySQL** en el panel de control de XAMPP.
3. Abrir phpMyAdmin (`http://localhost/phpmyadmin`), crear la base de datos `salontech_db` e importar `database/salontech_db.sql`.
4. Ingresar en el navegador a `http://localhost/salontech/`.