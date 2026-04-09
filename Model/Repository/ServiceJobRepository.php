<?php
namespace Model\Repository;

use Core\DB;
use Model\Entity\ServiceJob;

final class ServiceJobRepository
{
    public function find(int $id): ?ServiceJob {
        $st = DB::pdo()->prepare("SELECT * FROM service_jobs WHERE id=?");
        $st->execute([$id]); $r = $st->fetch();
        return $r ? ServiceJob::fromRow($r) : null;
    }

    /** @return ServiceJob[] */
    public function list(string $status = null): array {
        if ($status) {
            $st = DB::pdo()->prepare("SELECT * FROM service_jobs WHERE status=? ORDER BY id DESC");
            $st->execute([$status]); $rs = $st->fetchAll();
        } else {
            $rs = DB::pdo()->query("SELECT * FROM service_jobs ORDER BY id DESC")->fetchAll();
        }
        return array_map(fn($r)=>ServiceJob::fromRow($r), $rs);
    }

    public function save(ServiceJob $j): int {
        $errors = $j->validate();
        if ($errors) throw new \InvalidArgumentException(implode('; ', $errors));

        if ($j->id() === null) {
            $st = DB::pdo()->prepare(
                "INSERT INTO service_jobs(reservation_id,vehicle_id,service_type,scheduled_date,status,notes,created_at)
                 VALUES(?,?,?,?,?,?,NOW())"
            );
            $st->execute([
                $j->reservationId(), $j->vehicleId(), $j->serviceType(),
                $j->scheduledDate(), $j->status(), $j->notes()
            ]);
            return (int)DB::pdo()->lastInsertId();
        }

        $st = DB::pdo()->prepare(
            "UPDATE service_jobs
             SET reservation_id=?, vehicle_id=?, service_type=?, scheduled_date=?, status=?, notes=?, completed_at=?
             WHERE id=?"
        );
        $st->execute([
            $j->reservationId(), $j->vehicleId(), $j->serviceType(), $j->scheduledDate(),
            $j->status(), $j->notes(), $j->completedAt(), $j->id()
        ]);
        return $j->id();
    }

    public function markDone(int $id): void {
        DB::pdo()->prepare("UPDATE service_jobs SET status='done', completed_at=NOW() WHERE id=?")->execute([$id]);
    }

    public function delete(int $id): void {
        DB::pdo()->prepare("DELETE FROM service_jobs WHERE id=?")->execute([$id]);
    }
}
