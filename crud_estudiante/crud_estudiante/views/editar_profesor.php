<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar profesor</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php
$datos = $datos ?? [];
$errores = $errores ?? [];
?>

<main class="container">
    <div class="page-header">
        <h1>Editar profesor</h1>
    </div>

    <?php if (!empty($errores)): ?>
        <div class="error-box">
            <strong>Corrige los siguientes errores:</strong>
            <ul>
                <?php foreach ($errores as $error): ?>
                    <li><?php echo h($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form class="form-card" action="index.php?accion=actualizarProfesor" method="POST">
        <input type="hidden" name="id" value="<?php echo h($datos["id"] ?? ""); ?>">

        <div class="form-group">
            <label>DNI:</label>
            <input
                type="text"
                name="dni"
                value="<?php echo h($datos["dni"] ?? ""); ?>"
                required
                minlength="8"
                maxlength="8"
                pattern="[0-9]{8}"
                title="Ingrese exactamente 8 digitos">
        </div>

        <div class="form-group">
            <label>Nombre:</label>
            <input
                type="text"
                name="nombre"
                value="<?php echo h($datos["nombre"] ?? ""); ?>"
                required
                maxlength="50"
                pattern="[A-Za-z&#193;&#201;&#205;&#211;&#218;&#225;&#233;&#237;&#243;&#250;&#209;&#241; ]+"
                title="Ingrese solo letras y espacios">
        </div>

        <div class="form-group">
            <label>Apellido paterno:</label>
            <input
                type="text"
                name="ape_paterno"
                value="<?php echo h($datos["ape_paterno"] ?? ""); ?>"
                required
                maxlength="50"
                pattern="[A-Za-z&#193;&#201;&#205;&#211;&#218;&#225;&#233;&#237;&#243;&#250;&#209;&#241; ]+"
                title="Ingrese solo letras y espacios">
        </div>

        <div class="form-group">
            <label>Apellido materno:</label>
            <input
                type="text"
                name="ape_materno"
                value="<?php echo h($datos["ape_materno"] ?? ""); ?>"
                required
                maxlength="50"
                pattern="[A-Za-z&#193;&#201;&#205;&#211;&#218;&#225;&#233;&#237;&#243;&#250;&#209;&#241; ]+"
                title="Ingrese solo letras y espacios">
        </div>

        <div class="form-group">
            <label>Especialidad:</label>
            <input
                type="text"
                name="especialidad"
                value="<?php echo h($datos["especialidad"] ?? ""); ?>"
                required
                maxlength="80">
        </div>

        <div class="form-group">
            <label>Correo:</label>
            <input
                type="email"
                name="correo"
                value="<?php echo h($datos["correo"] ?? ""); ?>"
                required
                maxlength="100">
        </div>

        <div class="form-actions">
            <button class="button" type="submit">Actualizar</button>
            <a class="button button-secondary" href="index.php?accion=profesores">Cancelar</a>
        </div>
    </form>
</main>
</body>
</html>
