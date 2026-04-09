<?php
namespace Model\Repository;

use Core\DB;
use Model\Entity\Reservation;

final class ReservationRepository
{
    public function save(Reservation $r): int
    {
        $errors = $r->validate();
        if ($errors) {
            throw new \InvalidArgumentException(implode('; ', $errors));
        }

        if ($r->id() === null) {
            $st = DB::pdo()->prepare(
                "INSERT INTO reservations(user_id, vehicle_id, customer_name, phone, service_type, reservation_date, status, created_at)
                 VALUES(?,?,?,?,?,?,?,NOW())"
            );
            $st->execute([
                $r->userId(),
                $r->vehicleId(),
                $r->customerName(),
                $r->phone(),
                $r->serviceType(),
                $r->reservationDate(),
                $r->status(),
            ]);
            return (int)DB::pdo()->lastInsertId();
        }

        $st = DB::pdo()->prepare(
            "UPDATE reservations
             SET user_id=?, vehicle_id=?, customer_name=?, phone=?, service_type=?, reservation_date=?, status=?
             WHERE id=?"
        );
        $st->execute([
            $r->userId(),
            $r->vehicleId(),
            $r->customerName(),
            $r->phone(),
            $r->serviceType(),
            $r->reservationDate(),
            $r->status(),
            $r->id(),
        ]);
        return $r->id();
    }

    /** Return current user's reservations (array rows), latest first */
    public function byUser(int $userId): array
    {
        $sql = "SELECT r.*,
                       v.make  AS vehicle_make,
                       v.model AS vehicle_model,
                       v.plate AS vehicle_plate
                  FROM reservations r
             LEFT JOIN vehicles v ON v.id = r.vehicle_id
                 WHERE r.user_id = ?
              ORDER BY r.id DESC";
        $st = DB::pdo()->prepare($sql);
        $st->execute([$userId]);
        return $st->fetchAll(); // array of assoc rows
    }
}
