<?php
// Clase Sprint: todo lo que se puede hacer con la tabla "sprints".
class Sprint
{
    private $db;   // private = solo se usa dentro de esta clase (encapsulamiento)

    // El constructor se ejecuta al hacer: new Sprint()
    public function __construct()
    {
        $this->db = Conexion::conectar();
    }

    // Lista todos los sprints y cuenta sus logros, impedimentos y acciones
    public function listar()
    {
        $sql = "SELECT s.*,
                  (SELECT COUNT(*) FROM retro_items WHERE sprint_id = s.id AND categoria = 'logro') AS logros,
                  (SELECT COUNT(*) FROM retro_items WHERE sprint_id = s.id AND categoria = 'impedimento') AS impedimentos,
                  (SELECT COUNT(*) FROM retro_items WHERE sprint_id = s.id AND categoria = 'accion') AS acciones
                FROM sprints s
                ORDER BY s.fecha_inicio DESC";
        return $this->db->query($sql)->fetchAll();
    }

    // Busca un sprint por su id (devuelve false si no existe)
    public function buscar($id)
    {
        $st = $this->db->prepare("SELECT * FROM sprints WHERE id = ?");
        $st->execute([$id]);
        return $st->fetch();
    }

    // Devuelve el sprint inmediatamente anterior (por fecha de inicio)
    public function anterior($id)
    {
        $sql = "SELECT * FROM sprints
                WHERE fecha_inicio < (SELECT fecha_inicio FROM sprints WHERE id = ?)
                ORDER BY fecha_inicio DESC
                LIMIT 1";
        $st = $this->db->prepare($sql);
        $st->execute([$id]);
        return $st->fetch();
    }

    // CREATE: crea un sprint y devuelve su nuevo id
    public function crear($nombre, $inicio, $fin)
    {
        $st = $this->db->prepare("INSERT INTO sprints (nombre, fecha_inicio, fecha_fin) VALUES (?, ?, ?)");
        $st->execute([$nombre, $inicio, $fin]);
        return $this->db->lastInsertId();
    }

    // UPDATE
    public function actualizar($id, $nombre, $inicio, $fin)
    {
        $st = $this->db->prepare("UPDATE sprints SET nombre = ?, fecha_inicio = ?, fecha_fin = ? WHERE id = ?");
        $st->execute([$nombre, $inicio, $fin, $id]);
    }

    // DELETE (también borra sus items por el ON DELETE CASCADE)
    public function eliminar($id)
    {
        $st = $this->db->prepare("DELETE FROM sprints WHERE id = ?");
        $st->execute([$id]);
    }
}
