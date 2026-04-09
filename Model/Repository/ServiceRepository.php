<?php
namespace Model\Repository;

use Core\DB;
use Model\Entity\Service;

final class ServiceRepository
{
    public function find(int $id): ?Service {
        $st = DB::pdo()->prepare("SELECT * FROM services WHERE id=?");
        $st->execute([$id]); $r = $st->fetch();
        return $r ? Service::fromRow($r) : null;
    }

    /** @return Service[] */
    public function all(bool $onlyActive = false): array {
        $sql = $onlyActive ? "SELECT * FROM services WHERE active=1 ORDER BY name"
                           : "SELECT * FROM services ORDER BY name";
        $rs = DB::pdo()->query($sql)->fetchAll();
        return array_map(fn($r)=>Service::fromRow($r), $rs);
    }

    public function save(Service $s): int {
        $errors = $s->validate();
        if ($errors) throw new \InvalidArgumentException(implode('; ', $errors));

        if ($s->id() === null) {
            $st = DB::pdo()->prepare("INSERT INTO services(name,description,price,active,created_at)
                                      VALUES(?,?,?,?,NOW())");
            $st->execute([$s->name(), $s->description(), $s->price(), $s->active() ? 1 : 0]);
            return (int)DB::pdo()->lastInsertId();
        }

        $st = DB::pdo()->prepare("UPDATE services SET name=?, description=?, price=?, active=? WHERE id=?");
        $st->execute([$s->name(), $s->description(), $s->price(), $s->active() ? 1 : 0, $s->id()]);
        return $s->id();
    }

    public function delete(int $id): void {
        DB::pdo()->prepare("DELETE FROM services WHERE id=?")->execute([$id]);
    }
}
