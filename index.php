<?php

require_once __DIR__ . "/logica/MaterialLogica.php";
require_once __DIR__ . "/logica/EstudianteLogica.php";
require_once __DIR__ . "/logica/PrestamoLogica.php";

$materialLogica = new MaterialLogica();
$estudianteLogica = new EstudianteLogica();
$prestamoLogica = new PrestamoLogica();

$mensaje = null;
$esExito = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $accion = $_POST["accion"] ?? "";

    if ($accion === "registrar_material") {
        $res = $materialLogica->registrarMaterial(
            $_POST["nombre"] ?? "",
            $_POST["codigo"] ?? "",
            $_POST["estado"] ?? "disponible"
        );
        $mensaje = $res["mensaje"];
        $esExito = $res["ok"];
    } elseif ($accion === "registrar_estudiante") {
        $res = $estudianteLogica->registrarEstudiante(
            $_POST["nombre"] ?? "",
            $_POST["ci"] ?? "",
            $_POST["grupo"] ?? ""
        );
        $mensaje = $res["mensaje"];
        $esExito = $res["ok"];
    } elseif ($accion === "registrar_prestamo") {
        $res = $prestamoLogica->registrarPrestamo(
            (int) ($_POST["estudiante_id"] ?? 0),
            (int) ($_POST["material_id"] ?? 0),
            $_POST["fecha_prestamo"] ?? ""
        );
        $mensaje = $res["mensaje"];
        $esExito = $res["ok"];
    } elseif ($accion === "devolver_prestamo") {
        $res = $prestamoLogica->devolverPrestamo(
            (int) ($_POST["prestamo_id"] ?? 0),
            $_POST["fecha_devolucion"] ?? ""
        );
        $mensaje = $res["mensaje"];
        $esExito = $res["ok"];
    }
}

$materiales = $materialLogica->listarMateriales();
$estudiantes = $estudianteLogica->listarEstudiantes();
$prestamosActivos = $prestamoLogica->listarPrestamosActivos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SalonTech — Gestión de Materiales y Préstamos</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 24px auto; padding: 0 16px; }
        nav { display: flex; gap: 12px; flex-wrap: wrap; background: #f4f6f8; padding: 10px 14px; border: 1px solid #d0d7de; margin-bottom: 16px; }
        nav a { text-decoration: none; color: #0969da; font-weight: bold; }
        nav a:hover { text-decoration: underline; }
        h1, h2 { margin-top: 24px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        form { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px; }
        input, select, button { padding: 6px 10px; }
        .alerta-ok { background: #e6f4ea; border: 1px solid #137333; padding: 10px; margin: 12px 0; }
        .alerta-err { background: #fce8e6; border: 1px solid #c5221f; padding: 10px; margin: 12px 0; }
    </style>
</head>
<body>
    <h1>SalonTech</h1>
    <p>Sistema de gestión de materiales informáticos y préstamos estudiantiles.</p>

    <nav aria-label="Menú principal">
        <a href="#materiales">Materiales</a>
        <a href="#estudiantes">Estudiantes</a>
        <a href="#registrar-prestamo">Registrar Préstamo</a>
        <a href="#prestamos-activos">Préstamos Activos</a>
    </nav>

    <?php if ($mensaje !== null): ?>
        <div class="<?= $esExito ? 'alerta-ok' : 'alerta-err' ?>">
            <?= htmlspecialchars($mensaje, ENT_QUOTES, "UTF-8") ?>
        </div>
    <?php endif; ?>

    <h2 id="materiales">Registrar Material</h2>
    <form method="POST">
        <input type="hidden" name="accion" value="registrar_material">
        <input type="text" name="nombre" placeholder="Nombre del material" required>
        <input type="text" name="codigo" placeholder="Código (ej. NB-004)" required>
        <select name="estado">
            <option value="disponible">disponible</option>
            <option value="prestado">prestado</option>
        </select>
        <button type="submit">Guardar material</button>
    </form>

    <h2>Materiales</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Código</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($materiales as $m): ?>
                <tr>
                    <td><?= (int) $m["id"] ?></td>
                    <td><?= htmlspecialchars($m["nombre"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($m["codigo"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($m["estado"], ENT_QUOTES, "UTF-8") ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2 id="estudiantes">Registrar Estudiante</h2>
    <form method="POST">
        <input type="hidden" name="accion" value="registrar_estudiante">
        <input type="text" name="nombre" placeholder="Nombre completo" required>
        <input type="text" name="ci" placeholder="Cédula" required>
        <input type="text" name="grupo" placeholder="Grupo (ej. 3B)" required>
        <button type="submit">Guardar estudiante</button>
    </form>

    <h2>Estudiantes</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>CI</th>
                <th>Grupo</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($estudiantes as $e): ?>
                <tr>
                    <td><?= (int) $e["id"] ?></td>
                    <td><?= htmlspecialchars($e["nombre"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($e["ci"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($e["grupo"], ENT_QUOTES, "UTF-8") ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2 id="registrar-prestamo">Registrar Préstamo</h2>
    <form method="POST">
        <input type="hidden" name="accion" value="registrar_prestamo">
        <select name="estudiante_id" required>
            <option value="">Seleccionar estudiante...</option>
            <?php foreach ($estudiantes as $e): ?>
                <option value="<?= (int) $e["id"] ?>">
                    <?= htmlspecialchars($e["nombre"] . " (" . $e["grupo"] . ")", ENT_QUOTES, "UTF-8") ?>
                </option>
            <?php endforeach; ?>
        </select>
        <select name="material_id" required>
            <option value="">Seleccionar material disponible...</option>
            <?php foreach ($materiales as $m): ?>
                <?php if ($m["estado"] === "disponible"): ?>
                    <option value="<?= (int) $m["id"] ?>">
                        <?= htmlspecialchars($m["nombre"] . " [" . $m["codigo"] . "]", ENT_QUOTES, "UTF-8") ?>
                    </option>
                <?php endif; ?>
            <?php endforeach; ?>
        </select>
        <input type="date" name="fecha_prestamo" value="<?= date("Y-m-d") ?>">
        <button type="submit">Prestar</button>
    </form>

    <h2 id="prestamos-activos">Préstamos Activos</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Estudiante</th>
                <th>Grupo</th>
                <th>Material</th>
                <th>Fecha Préstamo</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($prestamosActivos as $p): ?>
                <tr>
                    <td><?= (int) $p["id"] ?></td>
                    <td><?= htmlspecialchars($p["estudiante_nombre"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($p["estudiante_grupo"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($p["material_nombre"] . " (" . $p["material_codigo"] . ")", ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($p["fecha_prestamo"], ENT_QUOTES, "UTF-8") ?></td>
                    <td>
                        <form method="POST" style="margin:0;">
                            <input type="hidden" name="accion" value="devolver_prestamo">
                            <input type="hidden" name="prestamo_id" value="<?= (int) $p["id"] ?>">
                            <button type="submit">Marcar devuelto</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>