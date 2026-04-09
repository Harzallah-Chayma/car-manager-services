<?php
namespace Model\Entity;

final class User
{
    private ?int $id = null;
    private string $name = '';
    private string $email = '';
    private string $passwordHash = '';
    private ?string $phone = null;
    private ?string $createdAt = null;

    // Role in code. If DB has `role`, we use that; else we derive from `is_admin`.
    private string $role = 'client'; // client|staff|admin

    public static function fromRow(array $row): self
    {
        $u = new self();
        $u->id          = isset($row['id']) ? (int)$row['id'] : null;
        $u->name        = (string)($row['name'] ?? '');
        $u->email       = strtolower((string)($row['email'] ?? ''));
        $u->passwordHash= (string)($row['password_hash'] ?? '');
        $u->phone       = $row['phone'] ?? null;
        $u->createdAt   = $row['created_at'] ?? null;

        if (array_key_exists('role', $row) && $row['role'] !== null && $row['role'] !== '') {
            $u->role = (string)$row['role']; // client|staff|admin
        } else {
            // Legacy: derive from is_admin
            $isAdmin = isset($row['is_admin']) ? (int)$row['is_admin'] : 0;
            $u->role = $isAdmin ? 'admin' : 'client';
        }
        return $u;
    }

    // Getters
    public function id(): ?int { return $this->id; }
    public function name(): string { return $this->name; }
    public function email(): string { return $this->email; }
    public function passwordHash(): string { return $this->passwordHash; }
    public function phone(): ?string { return $this->phone; }
    public function createdAt(): ?string { return $this->createdAt; }
    public function role(): string { return $this->role; }

    // Setters
    public function setId(?int $id): self { $this->id = $id; return $this; }
    public function setName(string $name): self { $this->name = trim($name); return $this; }
    public function setEmail(string $email): self { $this->email = strtolower(trim($email)); return $this; }
    public function setPasswordHash(string $hash): self { $this->passwordHash = $hash; return $this; }
    public function setPhone(?string $phone): self { $this->phone = $phone ? trim($phone) : null; return $this; }
    public function setCreatedAt(?string $dt): self { $this->createdAt = $dt; return $this; }
    public function setRole(string $role): self { $this->role = $role; return $this; }
}
