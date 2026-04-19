<?php
require_once __DIR__ . '/db.php';

class Visit
{
    private mysqli $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function create(array $data): bool
    {
        $sql = 'INSERT INTO visitas (nombre_completo, persona_visitada, fecha, hora_entrada, hora_salida) VALUES (?, ?, ?, ?, NULL)';
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            'ssss',
            $data['nombre_completo'],
            $data['persona_visitada'],
            $data['fecha'],
            $data['hora_entrada']
        );
        return $stmt->execute();
    }

    public function all(?string $search = null): array
    {
        if ($search !== null && $search !== '') {
            $query = '%' . $search . '%';
            $sql = 'SELECT * FROM visitas WHERE nombre_completo LIKE ? OR fecha LIKE ? ORDER BY id DESC';
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param('ss', $query, $query);
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }

        $result = $this->conn->query('SELECT * FROM visitas ORDER BY id DESC');
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function find(int $id): ?array
    {
        $sql = 'SELECT * FROM visitas WHERE id = ? LIMIT 1';
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();

        return $data ?: null;
    }

    public function update(int $id, array $data): bool
    {
        $current = $this->find($id);
        if (!$current) {
            return false;
        }

        $horaSalida = $current['hora_salida'];
        if ($horaSalida === null && !empty($data['hora_salida'])) {
            $horaSalida = $data['hora_salida'];
        }

        $sql = 'UPDATE visitas SET nombre_completo = ?, persona_visitada = ?, fecha = ?, hora_entrada = ?, hora_salida = ? WHERE id = ?';
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            'sssssi',
            $data['nombre_completo'],
            $data['persona_visitada'],
            $data['fecha'],
            $data['hora_entrada'],
            $horaSalida,
            $id
        );

        return $stmt->execute();
    }

    public function delete(int $id): bool
    {
        $sql = 'DELETE FROM visitas WHERE id = ?';
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $id);

        return $stmt->execute();
    }
}
