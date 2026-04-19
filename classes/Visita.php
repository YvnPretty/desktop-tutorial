<?php
class Visita
{
    public ?int $id;
    public string $nombreCompleto;
    public string $personaVisitada;
    public string $fecha;
    public string $horaEntrada;
    public ?string $horaSalida;
    public ?string $createdAt;

    public function __construct(
        ?int $id,
        string $nombreCompleto,
        string $personaVisitada,
        string $fecha,
        string $horaEntrada,
        ?string $horaSalida = null,
        ?string $createdAt = null
    ) {
        $this->id = $id;
        $this->nombreCompleto = $nombreCompleto;
        $this->personaVisitada = $personaVisitada;
        $this->fecha = $fecha;
        $this->horaEntrada = $horaEntrada;
        $this->horaSalida = $horaSalida;
        $this->createdAt = $createdAt;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            isset($data['id']) ? (int)$data['id'] : null,
            trim($data['nombre_completo'] ?? ''),
            trim($data['persona_visitada'] ?? ''),
            trim($data['fecha'] ?? ''),
            trim($data['hora_entrada'] ?? ''),
            isset($data['hora_salida']) && $data['hora_salida'] !== '' ? trim($data['hora_salida']) : null,
            $data['created_at'] ?? null
        );
    }
}
