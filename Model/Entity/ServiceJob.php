<?php
namespace Model\Entity;

final class ServiceJob
{
    private ?int $id = null;
    private ?int $reservationId = null;
    private ?int $vehicleId = null;
    private string $serviceType = '';
    private ?string $scheduledDate = null; // YYYY-MM-DD
    private string $status = 'open'; // open | in_progress | done | canceled
    private ?string $notes = null;
    private ?string $createdAt = null;
    private ?string $completedAt = null;

    public static function fromRow(array $row): self {
        $j = new self();
        $j->id            = isset($row['id']) ? (int)$row['id'] : null;
        $j->reservationId = isset($row['reservation_id']) ? (int)$row['reservation_id'] : null;
        $j->vehicleId     = isset($row['vehicle_id']) ? (int)$row['vehicle_id'] : null;
        $j->serviceType   = (string)($row['service_type'] ?? '');
        $j->scheduledDate = $row['scheduled_date'] ?? null;
        $j->status        = (string)($row['status'] ?? 'open');
        $j->notes         = $row['notes'] ?? null;
        $j->createdAt     = $row['created_at'] ?? null;
        $j->completedAt   = $row['completed_at'] ?? null;
        return $j;
    }

    public function toRow(): array {
        return [
            'id'             => $this->id,
            'reservation_id' => $this->reservationId,
            'vehicle_id'     => $this->vehicleId,
            'service_type'   => $this->serviceType,
            'scheduled_date' => $this->scheduledDate,
            'status'         => $this->status,
            'notes'          => $this->notes,
        ];
    }

    public function validate(): array {
        $e = [];
        if ($this->serviceType === '') $e[] = 'Service type is required';
        return $e;
    }

    // Getters
    public function id(): ?int { return $this->id; }
    public function reservationId(): ?int { return $this->reservationId; }
    public function vehicleId(): ?int { return $this->vehicleId; }
    public function serviceType(): string { return $this->serviceType; }
    public function scheduledDate(): ?string { return $this->scheduledDate; }
    public function status(): string { return $this->status; }
    public function notes(): ?string { return $this->notes; }
    public function createdAt(): ?string { return $this->createdAt; }
    public function completedAt(): ?string { return $this->completedAt; }

    // Fluent setters
    public function setId(?int $id): self { $this->id = $id; return $this; }
    public function setReservationId(?int $id): self { $this->reservationId = $id; return $this; }
    public function setVehicleId(?int $id): self { $this->vehicleId = $id; return $this; }
    public function setServiceType(string $t): self { $this->serviceType = trim($t); return $this; }
    public function setScheduledDate(?string $d): self { $this->scheduledDate = $d ? substr($d,0,10) : null; return $this; }
    public function setStatus(string $s): self { $this->status = $s; return $this; }
    public function setNotes(?string $n): self { $this->notes = $n ? trim($n) : null; return $this; }
}
