<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

final class Admin
{
    public static function find(int $id): ?array
    {
        return DB::one('SELECT id, name, email, role, last_login_at, created_at FROM admins WHERE id = ?', [$id]);
    }

    /** Includes password_hash; only Auth uses this. */
    public static function findByEmail(string $email): ?array
    {
        return DB::one('SELECT * FROM admins WHERE email = ?', [strtolower(trim($email))]);
    }

    public static function all(): array
    {
        return DB::all('SELECT id, name, email, role, last_login_at, created_at FROM admins ORDER BY created_at');
    }

    public static function count(): int
    {
        return (int) DB::value('SELECT COUNT(*) FROM admins');
    }

    public static function validate(array $d, bool $passwordRequired = true): array
    {
        $errors = [];
        if (trim((string) ($d['name'] ?? '')) === '') {
            $errors['name'] = 'Add a name.';
        }
        if (!filter_var(trim((string) ($d['email'] ?? '')), FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Enter a valid email address.';
        }
        $password = (string) ($d['password'] ?? '');
        if ($passwordRequired || $password !== '') {
            if (mb_strlen($password) < 10) {
                $errors['password'] = 'Use at least 10 characters.';
            } elseif (isset($d['password_confirm']) && $password !== $d['password_confirm']) {
                $errors['password_confirm'] = 'The passwords do not match.';
            }
        }
        return $errors;
    }

    public static function create(string $name, string $email, string $password, string $role = 'editor'): int
    {
        return DB::insert('admins', [
            'name'          => trim($name),
            'email'         => strtolower(trim($email)),
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role'          => in_array($role, ['owner', 'editor'], true) ? $role : 'editor',
        ]);
    }

    /**
     * Create the first owner only if no admin exists yet, in one statement, so
     * two setup requests at the same moment cannot both create an owner.
     * Returns the new id, or null when an admin already exists.
     */
    public static function createFirstOwner(string $name, string $email, string $password): ?int
    {
        $inserted = DB::exec(
            "INSERT INTO admins (name, email, password_hash, role)
             SELECT ?, ?, ?, 'owner' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM admins)",
            [trim($name), strtolower(trim($email)), password_hash($password, PASSWORD_DEFAULT)]
        );
        return $inserted === 1 ? (int) DB::pdo()->lastInsertId() : null;
    }

    public static function updateProfile(int $id, string $name, string $email): void
    {
        DB::update('admins', $id, ['name' => trim($name), 'email' => strtolower(trim($email))]);
    }

    public static function updatePassword(int $id, string $password): void
    {
        DB::update('admins', $id, ['password_hash' => password_hash($password, PASSWORD_DEFAULT)]);
    }

    public static function touchLogin(int $id): void
    {
        DB::exec('UPDATE admins SET last_login_at = NOW() WHERE id = ?', [$id]);
    }

    public static function emailTaken(string $email, ?int $ignoreId = null): bool
    {
        return (bool) DB::value('SELECT 1 FROM admins WHERE email = ? AND id <> ?', [strtolower(trim($email)), (int) $ignoreId]);
    }
}
