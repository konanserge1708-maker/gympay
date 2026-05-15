<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Package extends Model
{
    /** @return list<array<string, mixed>> */
    public static function all(): array
    {
        return self::db()->query('SELECT * FROM packages ORDER BY sort_order ASC, price ASC')->fetchAll();
    }

    /** @return array<string, mixed>|null */
    public static function find(int $id): ?array
    {
        $stmt = self::db()->prepare('SELECT * FROM packages WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * @param array{name:string,price:string|float,sessions_count:int,duration_days:int,subscriber_only?:int,sort_order?:int} $data
     */
    public static function insert(array $data): int
    {
        $stmt = self::db()->prepare(
            'INSERT INTO packages (name, price, sessions_count, duration_days, subscriber_only, sort_order) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['name'],
            $data['price'],
            $data['sessions_count'],
            $data['duration_days'],
            (int) ($data['subscriber_only'] ?? 0),
            (int) ($data['sort_order'] ?? 0),
        ]);
        return (int) self::db()->lastInsertId();
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function update(int $id, array $data): void
    {
        $stmt = self::db()->prepare(
            'UPDATE packages SET name = ?, price = ?, sessions_count = ?, duration_days = ?, subscriber_only = ?, sort_order = ? WHERE id = ?'
        );
        $stmt->execute([
            $data['name'],
            $data['price'],
            $data['sessions_count'],
            $data['duration_days'],
            (int) ($data['subscriber_only'] ?? 0),
            (int) ($data['sort_order'] ?? 0),
            $id,
        ]);
    }

    public static function delete(int $id): void
    {
        self::db()->prepare('DELETE FROM packages WHERE id = ?')->execute([$id]);
    }
}
