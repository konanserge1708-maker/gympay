<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Checkin extends Model
{
    public static function log(int $memberId): int
    {
        $stmt = self::db()->prepare('INSERT INTO checkins (member_id) VALUES (?)');
        $stmt->execute([$memberId]);
        return (int) self::db()->lastInsertId();
    }

    public static function todayCount(): int
    {
        $stmt = self::db()->prepare(
            'SELECT COUNT(*) FROM checkins WHERE DATE(checked_at) = CURDATE()'
        );
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function recent(int $limit = 15): array
    {
        $limit = max(1, min(100, $limit));
        return self::db()->query(
            "SELECT c.*, m.full_name
             FROM checkins c
             INNER JOIN members m ON m.id = c.member_id
             ORDER BY c.checked_at DESC LIMIT {$limit}"
        )->fetchAll();
    }
}
