<?php
namespace Model\Entity;

final class Reservation
{
    private ?int $id = null;
    private ?int $userId = null;
    private ?int $vehicleId = null;
    private string $customerName = '';
    private ?string $phone = null;
    private string $serviceType = '';
    private string $reservationDate = ''; // YYYY-MM-DD
    private string $status = 'pending';
    private ?string $createdAt = null;

    public static function fromRow(array $row): self {
        $r = new self();
        $r->id              = isset($row['id']) ? (int)$row['id'] : null;
        $r->userId          = isset($row['user_id']) ? (int)$row['user_id'] : null;
        $r->vehicleId       = isset($row['vehicle_id']) ? (int)$row['vehicle_id'] : null;
        $r->customerName    = (string)($row['customer_name'] ?? '');
        $r->phone           = $row['phone'] ?? null;
        $r->serviceType     = (string)($row['service_type'] ?? '');
        $r->reservationDate = substr((string)($row['reservation_date'] ?? ''), 0, 10);
        $r->status          = (string)($row['status'] ?? 'pending');
        $r->createdAt       = $row['created_at'] ?? null;
        return $r;
    }

    public function toRow(): array {
        return [
            'id'               => $this->id,
            'user_id'          => $this->userId,
            'vehicle_id'       => $this->vehicleId,
            'customer_name'    => $this->customerName,
            'phone'            => $this->phone,
            'service_type'     => $this->serviceType,
            'reservation_date' => $this->reservationDate,
            'status'           => $this->status,
        ];
    }

    public function validate(): array {
        $errors = [];
        if ($this->customerName === '') $errors[] = 'Customer name is required';
        if ($this->serviceType   === '') $errors[] = 'Service type is required';
        if ($this->reservationDate === '') $errors[] = 'Date is required';
        return $errors;
    }

    // Getters
    public function id(): ?int { return $this->id; }
    public function userId(): ?int { return $this->userId; }
    public function vehicleId(): ?int { return $this->vehicleId; }
    public function customerName(): string { return $this->customerName; }
    public function phone(): ?string { return $this->phone; }
    public function serviceType(): string { return $this->serviceType; }
    public function reservationDate(): string { return $this->reservationDate; }
    public function status(): string { return $this->status; }

    // Fluent setters
    public function setId(?int $id): self { $this->id = $id; return $this; }
    public function setUserId(?int $uid): self { $this->userId = $uid; return $this; }
    public function setVehicleId(?int $vid): self { $this->vehicleId = $vid; return $this; }
    public function setCustomerName(string $v): self { $this->customerName = trim($v); return $this; }
    public function setPhone(?string $v): self { $this->phone = $v ? trim($v) : null; return $this; }
    public function setServiceType(string $v): self { $this->serviceType = trim($v); return $this; }
    public function setReservationDate(string $v): self { $this->reservationDate = substr($v,0,10); return $this; }
    public function setStatus(string $v): self { $this->status = $v; return $this; }
}
