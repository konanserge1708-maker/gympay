<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Sale extends Model
{
    public static function create(int $memberId, int $packageId, string $amount, string $paymentMethod): int
    {
        $stmt = self::db()->prepare(
            'INSERT INTO sales (member_id, package_id, amount, payment_method) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$memberId, $packageId, $amount, $paymentMethod]);
        return (int) self::db()->lastInsertId();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function recent(int $limit = 20): array
    {
        $limit = max(1, min(100, $limit));
        return self::db()->query(
            "SELECT s.*, m.full_name AS member_name, p.name AS package_name
             FROM sales s
             INNER JOIN members m ON m.id = s.member_id
             INNER JOIN packages p ON p.id = s.package_id
             ORDER BY s.created_at DESC LIMIT {$limit}"
        )->fetchAll();
    }

    public static function todayTotal(): float
    {
        $stmt = self::db()->prepare(
            "SELECT COALESCE(SUM(amount),0) FROM sales WHERE DATE(created_at) = CURDATE()"
        );
        $stmt->execute();
        return (float) $stmt->fetchColumn();
    }

    public static function monthlyTotal(): float
    {
        $stmt = self::db()->prepare(
            'SELECT COALESCE(SUM(amount),0) FROM sales WHERE YEAR(created_at) = YEAR(CURDATE()) AND MONTH(created_at) = MONTH(CURDATE())'
        );
        $stmt->execute();
        return (float) $stmt->fetchColumn();
    }

    /** @return array<string, mixed>|null */
    public static function find(int $id): ?array
    {
        $stmt = self::db()->prepare(
            'SELECT s.*, m.full_name AS member_name, m.phone AS member_phone, p.name AS package_name
             FROM sales s INNER JOIN members m ON m.id = s.member_id INNER JOIN packages p ON p.id = s.package_id
             WHERE s.id = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
