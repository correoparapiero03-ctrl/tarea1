<?php

class Profesor
{
    private $conn;
    private $tabla = "profesor";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function listar()
    {
        $sql = "SELECT * FROM " . $this->tabla . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function guardar($dni, $nombre, $ape_paterno, $ape_materno, $especialidad, $correo)
    {
        $sql = "INSERT INTO " . $this->tabla . "
                (dni, nombre, ape_paterno, ape_materno, especialidad, correo)
                VALUES
                (:dni, :nombre, :ape_paterno, :ape_materno, :especialidad, :correo)";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ":dni" => $dni,
            ":nombre" => $nombre,
            ":ape_paterno" => $ape_paterno,
            ":ape_materno" => $ape_materno,
            ":especialidad" => $especialidad,
            ":correo" => $correo,
        ]);
    }

    public function obtenerPorId($id)
    {
        $sql = "SELECT * FROM " . $this->tabla . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([":id" => $id]);

        return $stmt->fetch();
    }

    public function actualizar($id, $dni, $nombre, $ape_paterno, $ape_materno, $especialidad, $correo)
    {
        $sql = "UPDATE " . $this->tabla . "
                SET dni = :dni,
                    nombre = :nombre,
                    ape_paterno = :ape_paterno,
                    ape_materno = :ape_materno,
                    especialidad = :especialidad,
                    correo = :correo
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ":id" => $id,
            ":dni" => $dni,
            ":nombre" => $nombre,
            ":ape_paterno" => $ape_paterno,
            ":ape_materno" => $ape_materno,
            ":especialidad" => $especialidad,
            ":correo" => $correo,
        ]);
    }

    public function eliminar($id)
    {
        $sql = "DELETE FROM " . $this->tabla . " WHERE id = :id";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([":id" => $id]);
    }
}
