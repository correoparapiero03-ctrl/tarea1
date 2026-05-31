<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de profesores</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/busqueda.js" defer></script>
</head>
<body>
<main class="container">
    <div class="page-header">
        <h1>Lista de profesores SENATINO</h1>
        <div class="header-actions">
            <a class="button button-secondary" href="index.php">Ver estudiantes</a>
            <a class="button" href="index.php?accion=crearProfesor">Nuevo profesor</a>
        </div>
    </div>

    <section class="search-panel">
        <div class="search-group">
            <label for="buscarProfesor">Busqueda:</label>
            <input
                type="search"
                id="buscarProfesor"
                data-busqueda-input
                placeholder="Ejemplo: ana, flores o af"
                autocomplete="off">
        </div>
    </section>

    <div class="table-wrapper">
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>DNI</th>
                <th>Nombre</th>
                <th>Apellido paterno</th>
                <th>Apellido materno</th>
                <th>Especialidad</th>
                <th>Correo</th>
                <th>Acciones</th>
            </tr>
            </thead>
            <tbody data-tabla-busqueda>
            <?php foreach ($profesores as $profesor): ?>
                <tr data-busqueda="<?php echo h($profesor["nombre"] . " " . $profesor["ape_paterno"] . " " . $profesor["ape_materno"] . " " . $profesor["especialidad"] . " " . $profesor["correo"]); ?>">
                    <td><?php echo h($profesor["id"]); ?></td>
                    <td><?php echo h($profesor["dni"]); ?></td>
                    <td><?php echo h($profesor["nombre"]); ?></td>
                    <td><?php echo h($profesor["ape_paterno"]); ?></td>
                    <td><?php echo h($profesor["ape_materno"]); ?></td>
                    <td><?php echo h($profesor["especialidad"]); ?></td>
                    <td><?php echo h($profesor["correo"]); ?></td>
                    <td>
                        <div class="actions">
                            <a class="action-button action-edit" href="index.php?accion=editarProfesor&id=<?php echo h($profesor["id"]); ?>">
                                Editar
                            </a>
                            <a class="action-button action-delete" href="index.php?accion=eliminarProfesor&id=<?php echo h($profesor["id"]); ?>"
                               onclick="return confirm('Esta seguro de eliminar este profesor?')">
                                Eliminar
                            </a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <tr class="empty-row" data-fila-sin-resultados hidden>
                <td colspan="8">No se encontraron profesores con esa busqueda.</td>
            </tr>
            </tbody>
        </table>
    </div>

    <div class="pagination" data-paginacion-tabla hidden>
        <button class="button button-secondary" type="button" data-pagina-anterior>Anterior</button>
        <button class="button button-secondary" type="button" data-pagina-siguiente>Siguiente</button>
    </div>
</main>
</body>
</html>
