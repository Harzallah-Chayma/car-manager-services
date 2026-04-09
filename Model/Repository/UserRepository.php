<?php
namespace Model\Repository;

use Core\DB;
use Model\Entity\User;
use PDO;
use PDOException;

final class UserRepository
{
    private bool $hasRoleColumn = false;

    public function __construct()
    {
        // Detect whether the users table has a "role" column (new schema).
        try {
            $st = DB::pdo()->query("SHOW COLUMNS FROM users LIKE 'role'");
            $this->hasRoleColumn = $st && $st->rowCount() > 0;
        } catch (\Throwable $e) {
            $this->hasRoleColumn = false;
        }
    }

    public function find(int $id): ?User
    {
        $st = DB::pdo()->prepare("SELECT * FROM users WHERE id=?");
        $st->execute([$id]);
        $r = $st->fetch(PDO::FETCH_ASSOC);
        return $r ? User::fromRow($r) : null;
    }

    public function findByEmail(string $email): ?User
    {
        $st = DB::pdo()->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
        $st->execute([strtolower($email)]);
        $r = $st->fetch(PDO::FETCH_ASSOC);
        return $r ? User::fromRow($r) : null;
    }

    /** @return User[] */
    public function all(): array
    {
        $rs = DB::pdo()->query("SELECT * FROM users ORDER BY id DESC");
        $out = [];
        while ($row = $rs->fetch(PDO::FETCH_ASSOC)) {
            $out[] = User::fromRow($row);
        }
        return $out;
    }

    public function delete(int $id): void
    {
        $st = DB::pdo()->prepare("DELETE FROM users WHERE id=?");
        $st->execute([$id]);
    }

    /**
     * Save or update a user.
     * - If $user->passwordHash() === '', the existing hash is kept.
     * - Uses `role` column when available; otherwise falls back to legacy `is_admin` (staff -> client).
     */
    public function save(User $user): int
    {
        if ($user->id() === null) {
            // INSERT
            if ($this->hasRoleColumn) {
                $sql = "INSERT INTO `users` (`name`,`email`,`password_hash`,`phone`,`role`,`created_at`)
                        VALUES (?,?,?,?,?, NOW())";
                $params = [
                    $user->name(),
                    strtolower($user->email()),
                    $user->passwordHash(),          // must be provided for new user
                    $user->phone(),
                    $user->role(),                  // client|staff|admin
                ];
            } else {
                // Legacy schema with is_admin only (no staff support).
                $isAdmin = $user->role() === 'admin' ? 1 : 0;
                $sql = "INSERT INTO `users` (`name`,`email`,`password_hash`,`phone`,`is_admin`,`created_at`)
                        VALUES (?,?,?,?,?, NOW())";
                $params = [
                    $user->name(),
                    strtolower($user->email()),
                    $user->passwordHash(),
                    $user->phone(),
                    $isAdmin,
                ];
            }

            $st = DB::pdo()->prepare($sql);
            $st->execute($params);
            return (int)DB::pdo()->lastInsertId();
        }

        // UPDATE
        // Only update password if a new hash is provided; otherwise keep the current one.
        if ($this->hasRoleColumn) {
            $sql = "UPDATE `users`
                       SET `name`=?,
                           `email`=?,
                           `phone`=?,
                           `role`=?,
                           `password_hash`=COALESCE(NULLIF(?, ''), `password_hash`)
                     WHERE `id`=?";
            $params = [
                $user->name(),
                strtolower($user->email()),
                $user->phone(),
                $user->role(),           // client|staff|admin
                $user->passwordHash() ?? '',
                $user->id()
            ];
        } else {
            // Legacy schema with is_admin only.
            $isAdmin = $user->role() === 'admin' ? 1 : 0;
            $sql = "UPDATE `users`
                       SET `name`=?,
                           `email`=?,
                           `phone`=?,
                           `is_admin`=?,
                           `password_hash`=COALESCE(NULLIF(?, ''), `password_hash`)
                     WHERE `id`=?";
            $params = [
                $user->name(),
                strtolower($user->email()),
                $user->phone(),
                $isAdmin,
                $user->passwordHash() ?? '',
                $user->id()
            ];
        }

        $st = DB::pdo()->prepare($sql);
        $st->execute($params);
        return $user->id();
    }
}
