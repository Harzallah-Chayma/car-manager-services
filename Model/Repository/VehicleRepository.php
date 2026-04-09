<?php
namespace Model\Repository;

use Core\DB;
use Model\Entity\Vehicle;

final class VehicleRepository
{
    public function find(int $id): ?Vehicle {
        $st = DB::pdo()->prepare("SELECT * FROM vehicles WHERE id=?");
        $st->execute([$id]); $r = $st->fetch();
        return $r ? Vehicle::fromRow($r) : null;
    }

    public function findByPlate(string $plate): ?Vehicle {
        $st = DB::pdo()->prepare("SELECT * FROM vehicles WHERE plate=?");
        $st->execute([strtoupper(trim($plate))]);
        $r = $st->fetch();
        return $r ? Vehicle::fromRow($r) : null;
    }

    /** @return Vehicle[] */
    public function all(): array {
        $rs = DB::pdo()->query("SELECT * FROM vehicles ORDER BY id DESC")->fetchAll();
        return array_map(fn($r) => Vehicle::fromRow($r), $rs);
    }

    public function save(Vehicle $v): int {
        $errors = $v->validate();
        if ($errors) throw new \InvalidArgumentException(implode('; ', $errors));

        if ($v->id() === null) {
            $st = DB::pdo()->prepare("INSERT INTO vehicles(make,model,plate,owner_name,owner_phone,created_at)
                                      VALUES(?,?,?,?,?,NOW())");
            $st->execute([$v->make(), $v->model(), $v->plate(), $v->ownerName(), $v->ownerPhone()]);
            return (int)DB::pdo()->lastInsertId();
        }

        $st = DB::pdo()->prepare("UPDATE vehicles SET make=?, model=?, plate=?, owner_name=?, owner_phone=? WHERE id=?");
        $st->execute([$v->make(), $v->model(), $v->plate(), $v->ownerName(), $v->ownerPhone(), $v->id()]);
        return $v->id();
    }

    public function delete(int $id): void {
        DB::pdo()->prepare("DELETE FROM vehicles WHERE id=?")->execute([$id]);
    }
}
