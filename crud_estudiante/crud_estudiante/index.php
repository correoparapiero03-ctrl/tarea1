<?php
require_once "controllers/EstudianteController.php";
require_once "controllers/ProfesorController.php";

$accion = $_GET["accion"] ?? "index";

switch ($accion) {
    case "index":
        (new EstudianteController())->index();
        break;

    case "crear":
        (new EstudianteController())->crear();
        break;

    case "guardar":
        (new EstudianteController())->guardar();
        break;

    case "editar":
        (new EstudianteController())->editar();
        break;

    case "actualizar":
        (new EstudianteController())->actualizar();
        break;

    case "eliminar":
        (new EstudianteController())->eliminar();
        break;

    case "profesores":
        (new ProfesorController())->index();
        break;

    case "crearProfesor":
        (new ProfesorController())->crear();
        break;

    case "guardarProfesor":
        (new ProfesorController())->guardar();
        break;

    case "editarProfesor":
        (new ProfesorController())->editar();
        break;

    case "actualizarProfesor":
        (new ProfesorController())->actualizar();
        break;

    case "eliminarProfesor":
        (new ProfesorController())->eliminar();
        break;

    default:
        echo "Accion no encontrada";
        break;
}
