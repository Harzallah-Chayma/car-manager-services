<?php
namespace Model\Entity;

final class Vehicle
{
    private ?int $id = null;
    private string $make = '';
    private string $model = '';
    private string $plate = '';
    private ?string $ownerName = null;
    private ?string $ownerPhone = null;
    private ?string $createdAt = null;

    public static function fromRow(array $row): self {
        $v = new self();
        $v->id         = isset($row['id']) ? (int)$row['id'] : null;
        $v->make       = (string)($row['make'] ?? '');
        $v->model      = (string)($row['model'] ?? '');
        $v->plate      = (string)($row['plate'] ?? '');
        $v->ownerName  = $row['owner_name']  ?? null;
        $v->ownerPhone = $row['owner_phone'] ?? null;
        $v->createdAt  = $row['created_at']  ?? null;
        return $v;
    }

    public function toRow(): array {
        return [
            'id'          => $this->id,
            'make'        => $this->make,
            'model'       => $this->model,
            'plate'       => $this->plate,
            'owner_name'  => $this->ownerName,
            'owner_phone' => $this->ownerPhone,
        ];
    }

    // Validation (very light)
    public function validate(): array {
        $e = [];
        if ($this->make === '')  $e[] = 'Make is required';
        if ($this->plate === '') $e[] = 'Plate is required';
        return $e;
    }

    // Getters
    public function id(): ?int { return $this->id; }
    public function make(): string { return $this->make; }
    public function model(): string { return $this->model; }
    public function plate(): string { return $this->plate; }
    public function ownerName(): ?string { return $this->ownerName; }
    public function ownerPhone(): ?string { return $this->ownerPhone; }
    public function createdAt(): ?string { return $this->createdAt; }

    // Fluent setters
    public function setId(?int $id): self { $this->id = $id; return $this; }
    public function setMake(string $make): self { $this->make = trim($make); return $this; }
    public function setModel(string $model): self { $this->model = trim($model); return $this; }
    public function setPlate(string $plate): self { $this->plate = strtoupper(trim($plate)); return $this; }
    public function setOwnerName(?string $ownerName): self { $this->ownerName = $ownerName ? trim($ownerName) : null; return $this; }
    public function setOwnerPhone(?string $ownerPhone): self { $this->ownerPhone = $ownerPhone ? trim($ownerPhone) : null; return $this; }
}
