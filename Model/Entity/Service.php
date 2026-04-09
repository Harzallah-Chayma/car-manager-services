<?php
namespace Model\Entity;

final class Service
{
    private ?int $id = null;
    private string $name = '';
    private ?string $description = null;
    private ?float $price = null;
    private bool $active = true;
    private ?string $createdAt = null;

    public static function fromRow(array $row): self {
        $s = new self();
        $s->id          = isset($row['id']) ? (int)$row['id'] : null;
        $s->name        = (string)($row['name'] ?? '');
        $s->description = $row['description'] ?? null;
        $s->price       = isset($row['price']) ? (float)$row['price'] : null;
        $s->active      = isset($row['active']) ? (bool)$row['active'] : true;
        $s->createdAt   = $row['created_at'] ?? null;
        return $s;
    }

    public function toRow(): array {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'description' => $this->description,
            'price'       => $this->price,
            'active'      => $this->active ? 1 : 0,
        ];
    }

    public function validate(): array {
        $e = [];
        if ($this->name === '') $e[] = 'Service name is required';
        return $e;
    }

    // Getters
    public function id(): ?int { return $this->id; }
    public function name(): string { return $this->name; }
    public function description(): ?string { return $this->description; }
    public function price(): ?float { return $this->price; }
    public function active(): bool { return $this->active; }
    public function createdAt(): ?string { return $this->createdAt; }

    // Fluent setters
    public function setId(?int $id): self { $this->id = $id; return $this; }
    public function setName(string $name): self { $this->name = trim($name); return $this; }
    public function setDescription(?string $d): self { $this->description = $d ? trim($d) : null; return $this; }
    public function setPrice(?float $p): self { $this->price = $p; return $this; }
    public function setActive(bool $a): self { $this->active = $a; return $this; }
}
