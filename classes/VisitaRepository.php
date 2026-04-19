<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/Visita.php';

class VisitaRepository
{
    private mysqli $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    public function getAll(?string $search = null): array
    {
        $sql = 'SELECT * FROM visitas';
        $params = [];
        $types = '';

        if ($search !== null && $search !== '') {
            $sql .= ' WHERE nombre_completo LIKE ? OR fecha LIKE ?';
            $like = '%' . $search . '%';
            $params = [$like, $like];
            $types = 'ss';
        }

        $sql .= ' ORDER BY id DESC';
        $stmt = $this->conn->prepare($sql);

        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        $visitas = [];
        while ($row = $result->fetch_assoc()) {
            $visitas[] = Visita::fromArray($row);
        }

        $stmt->close();
        return $visitas;
    }

    public function findById(int $id): ?Visita
    {
        $stmt = $this->conn->prepare('SELECT * FROM visitas WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        return $row ? Visita::fromArray($row) : null;
    }

    public function create(Visita $visita): bool
    {
        $stmt = $this->conn->prepare(
            'INSERT INTO visitas (nombre_completo, persona_visitada, fecha, hora_entrada, hora_salida) VALUES (?, ?, ?, ?, ?)' 
        );

        $horaSalida = $visita->horaSalida;

        $stmt->bind_param(
            'sssss',
            $visita->nombreCompleto,
            $visita->personaVisitada,
            $visita->fecha,
            $visita->horaEntrada,
            $horaSalida
        );

        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    public function update(Visita $visita): bool
    {
        $actual = $this->findById((int)$visita->id);

        if (!$actual) {
            return false;
        }

        $horaSalida = $actual->horaSalida === null ? $visita->horaSalida : $actual->horaSalida;

        $stmt = $this->conn->prepare(
            'UPDATE visitas SET nombre_completo = ?, persona_visitada = ?, fecha = ?, hora_entrada = ?, hora_salida = ? WHERE id = ?'
        );

        $stmt->bind_param(
            'sssssi',
            $visita->nombreCompleto,
            $visita->personaVisitada,
            $visita->fecha,
            $visita->horaEntrada,
            $horaSalida,
            $visita->id
        );

        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare('DELETE FROM visitas WHERE id = ?');
        $stmt->bind_param('i', $id);
        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }
}
