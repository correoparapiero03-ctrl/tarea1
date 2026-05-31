<?php

require_once "config/Database.php";
require_once "config/helpers.php";
require_once "models/Profesor.php";

class ProfesorController
{
    private $modelo;

    public function __construct()
    {
        $database = new Database();
        $db = $database->conectar();

        $this->modelo = new Profesor($db);
    }

    public function index()
    {
        $profesores = $this->modelo->listar();
        require_once "views/profesores.php";
    }

    public function crear()
    {
        $errores = [];
        $datos = [];

        require_once "views/crear_profesor.php";
    }

    public function guardar()
    {
        $datos = $this->obtenerDatosFormulario();
        $errores = $this->validarProfesor($datos);

        if (!empty($errores)) {
            require_once "views/crear_profesor.php";
            return;
        }

        try {
            $this->modelo->guardar(
                $datos["dni"],
                $datos["nombre"],
                $datos["ape_paterno"],
                $datos["ape_materno"],
                $datos["especialidad"],
                $datos["correo"]
            );
        } catch (PDOException $e) {
            $errores[] = $this->mensajeErrorBaseDatos($e);
            require_once "views/crear_profesor.php";
            return;
        }

        header("Location: index.php?accion=profesores");
        exit;
    }

    public function editar()
    {
        $id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

        if (!$id) {
            echo "ID no valido";
            return;
        }

        $profesor = $this->modelo->obtenerPorId($id);

        if (!$profesor) {
            echo "Profesor no encontrado";
            return;
        }

        $errores = [];
        $datos = $profesor;

        require_once "views/editar_profesor.php";
    }

    public function actualizar()
    {
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

        if (!$id) {
            echo "ID no valido";
            return;
        }

        $datos = $this->obtenerDatosFormulario();
        $datos["id"] = $id;
        $errores = $this->validarProfesor($datos);

        if (!empty($errores)) {
            require_once "views/editar_profesor.php";
            return;
        }

        try {
            $this->modelo->actualizar(
                $id,
                $datos["dni"],
                $datos["nombre"],
                $datos["ape_paterno"],
                $datos["ape_materno"],
                $datos["especialidad"],
                $datos["correo"]
            );
        } catch (PDOException $e) {
            $errores[] = $this->mensajeErrorBaseDatos($e);
            require_once "views/editar_profesor.php";
            return;
        }

        header("Location: index.php?accion=profesores");
        exit;
    }

    public function eliminar()
    {
        $id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

        if (!$id) {
            echo "ID no valido";
            return;
        }

        $this->modelo->eliminar($id);

        header("Location: index.php?accion=profesores");
        exit;
    }

    private function obtenerDatosFormulario()
    {
        return [
            "dni" => trim($_POST["dni"] ?? ""),
            "nombre" => trim($_POST["nombre"] ?? ""),
            "ape_paterno" => trim($_POST["ape_paterno"] ?? ""),
            "ape_materno" => trim($_POST["ape_materno"] ?? ""),
            "especialidad" => trim($_POST["especialidad"] ?? ""),
            "correo" => trim($_POST["correo"] ?? ""),
        ];
    }

    private function validarProfesor($datos)
    {
        $errores = [];

        if (!preg_match("/^[0-9]{8}$/", $datos["dni"])) {
            $errores[] = "El DNI debe tener exactamente 8 digitos.";
        }

        $this->validarTexto($errores, $datos["nombre"], "El nombre", 50, true);
        $this->validarTexto($errores, $datos["ape_paterno"], "El apellido paterno", 50, true);
        $this->validarTexto($errores, $datos["ape_materno"], "El apellido materno", 50, true);
        $this->validarTexto($errores, $datos["especialidad"], "La especialidad", 80, false);

        if ($datos["correo"] === "") {
            $errores[] = "El correo es obligatorio.";
        } elseif (strlen($datos["correo"]) > 100) {
            $errores[] = "El correo no debe superar 100 caracteres.";
        } elseif (!filter_var($datos["correo"], FILTER_VALIDATE_EMAIL)) {
            $errores[] = "El correo debe tener un formato valido.";
        }

        return $errores;
    }

    private function validarTexto(&$errores, $valor, $campo, $maximo, $soloLetras)
    {
        if ($valor === "") {
            $errores[] = $campo . " es obligatorio.";
            return;
        }

        if (strlen($valor) > $maximo) {
            $errores[] = $campo . " no debe superar " . $maximo . " caracteres.";
        }

        if ($soloLetras && !preg_match("/^[\p{L} ]+$/u", $valor)) {
            $errores[] = $campo . " solo debe contener letras y espacios.";
        }
    }

    private function mensajeErrorBaseDatos($e)
    {
        if ($e->getCode() === "23000") {
            return "No se pudo guardar porque algun dato no cumple las restricciones.";
        }

        return "No se pudo guardar la informacion. Intente nuevamente.";
    }
}
