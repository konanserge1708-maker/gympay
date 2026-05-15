<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Member extends Model
{
    public static function generateQr(int $id): string
    {
        return 'MEMBER_' . $id;
    }

    /** @return array<string, mixed>|null */
    public static function find(int $id): ?array
    {
        $stmt = self::db()->prepare('SELECT * FROM members WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /** @return array<string, mixed>|null */
    public static function findByQr(string $qr): ?array
    {
        $stmt = self::db()->prepare('SELECT * FROM members WHERE qr_code = ? LIMIT 1');
        $stmt->execute([$qr]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function search(string $q, int $limit = 12): array
    {
        $like = '%' . $q . '%';
        $stmt = self::db()->prepare(
            'SELECT * FROM members WHERE full_name LIKE ? OR phone LIKE ? OR qr_code LIKE ? ORDER BY full_name ASC LIMIT ' . max(1, min(50, $limit))
        );
        $stmt->execute([$like, $like, $like]);
        return $stmt->fetchAll();
    }

    /**
     * @return array{items: list<array<string,mixed>>, total: int, page:int, pages:int}
     */
    public static function paginate(int $page, int $perPage = 10, ?string $search = null): array
    {
        $page = max(1, $page);
        $offset = ($page - 1) * $perPage;

        if ($search !== null && trim($search) !== '') {
            $like = '%' . trim($search) . '%';
            $st = self::db()->prepare('SELECT COUNT(*) FROM members WHERE full_name LIKE ? OR phone LIKE ?');
            $st->execute([$like, $like]);
            $total = (int) $st->fetchColumn();

            $stmt = self::db()->prepare(
                'SELECT * FROM members WHERE full_name LIKE ? OR phone LIKE ? ORDER BY created_at DESC LIMIT :lim OFFSET :off'
            );
            $stmt->bindValue(1, $like);
            $stmt->bindValue(2, $like);
            $stmt->bindValue(':lim', $perPage, PDO::PARAM_INT);
            $stmt->bindValue(':off', $offset, PDO::PARAM_INT);
            $stmt->execute();
        } else {
            $total = (int) self::db()->query('SELECT COUNT(*) FROM members')->fetchColumn();
            $stmt = self::db()->prepare(
                'SELECT * FROM members ORDER BY created_at DESC LIMIT :lim OFFSET :off'
            );
            $stmt->bindValue(':lim', $perPage, PDO::PARAM_INT);
            $stmt->bindValue(':off', $offset, PDO::PARAM_INT);
            $stmt->execute();
        }

        /** @var list<array<string,mixed>> $items */
        $items = $stmt->fetchAll();
        $pages = max(1, (int) ceil($total / $perPage));
        return ['items' => $items, 'total' => $total, 'page' => $page, 'pages' => $pages];
    }

    /**
     * @param array{name:string,phone:string,membership_type?:?string,sessions_remaining?:int,expires_at?:?string,status?:string} $data
     */
    public static function insert(array $data): int
    {
        self::db()->beginTransaction();
        try {
            $stmt = self::db()->prepare(
                'INSERT INTO members (full_name, phone, photo, qr_code, membership_type, sessions_remaining, expires_at, status)
                 VALUES (?, ?, NULL, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $data['name'],
                $data['phone'],
                'TEMP',
                $data['membership_type'] ?? null,
                (int) ($data['sessions_remaining'] ?? 0),
                $data['expires_at'] ?? null,
                $data['status'] ?? 'active',
            ]);
            $id = (int) self::db()->lastInsertId();
            $qr = self::generateQr($id);
            self::db()->prepare('UPDATE members SET qr_code = ? WHERE id = ?')->execute([$qr, $id]);
            self::db()->commit();
            return $id;
        } catch (\Throwable $e) {
            self::db()->rollBack();
            throw $e;
        }
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function update(int $id, array $data): void
    {
        $stmt = self::db()->prepare(
            'UPDATE members SET full_name = ?, phone = ?, membership_type = ?, sessions_remaining = ?,
             expires_at = ?, status = ? WHERE id = ?'
        );
        $stmt->execute([
            $data['full_name'],
            $data['phone'],
            $data['membership_type'],
            (int) $data['sessions_remaining'],
            $data['expires_at'],
            $data['status'],
            $id,
        ]);
    }

    public static function updatePhoto(int $id, ?string $path): void
    {
        self::db()->prepare('UPDATE members SET photo = ? WHERE id = ?')->execute([$path, $id]);
    }

    public static function applyPackage(int $memberId, string $membershipLabel, int $addSessions, int $durationDays): void
    {
        $m = self::find($memberId);
        if ($m === null) {
            throw new \InvalidArgumentException('Membre inconnu.');
        }

        $base = self::expirationBase(isset($m['expires_at']) && is_string($m['expires_at']) ? $m['expires_at'] : null);
        $newExp = $base->modify(sprintf('+%d days', max(1, $durationDays)));

        $remaining = (int) ($m['sessions_remaining'] ?? 0);

        $stmt = self::db()->prepare(
            'UPDATE members SET membership_type = ?, sessions_remaining = ?, expires_at = ?, status = ? WHERE id = ?'
        );

        $stmt->execute([
            $membershipLabel,
            $remaining + max(0, $addSessions),
            $newExp->format('Y-m-d H:i:s'),
            'active',
            $memberId,
        ]);
    }

    private static function expirationBase(?string $expiresAt): \DateTimeImmutable
    {
        $now = new \DateTimeImmutable('now');
        if (!$expiresAt) {
            return $now;
        }
        try {
            $existing = new \DateTimeImmutable($expiresAt);
        } catch (\Exception) {
            return $now;
        }
        return $existing > $now ? $existing : $now;
    }

    public static function delete(int $id): void
    {
        self::db()->prepare('DELETE FROM members WHERE id = ?')->execute([$id]);
    }

    public static function countActiveSubscriptions(): int
    {
        $stmt = self::db()->query(
            "SELECT COUNT(*) FROM members WHERE status = 'active' AND (expires_at IS NULL OR expires_at >= NOW())"
        );
        return (int) $stmt->fetchColumn();
    }

    public static function expiredCount(): int
    {
        $stmt = self::db()->query(
            'SELECT COUNT(*) FROM members WHERE
                (expires_at IS NOT NULL AND expires_at < NOW()) OR sessions_remaining <= 0'
        );
        return (int) $stmt->fetchColumn();
    }

    public static function decrementSession(int $memberId): void
    {
        self::db()->prepare(
            'UPDATE members SET sessions_remaining = GREATEST(0, sessions_remaining - 1) WHERE id = ? AND sessions_remaining < 9990'
        )->execute([$memberId]);
    }

    /**
     * Peut acheter les carnets à tarif « abonné » (pas après une formule hors abonnement).
     *
     * @param array<string, mixed> $m
     */
    public static function qualifiesForSubscriberPricing(array $m): bool
    {
        $type = strtolower((string) ($m['membership_type'] ?? ''));
        if ($type !== '' && str_contains($type, 'sans abonnement')) {
            return false;
        }

        $exp = $m['expires_at'] ?? null;
        if (!is_string($exp) || trim($exp) === '') {
            return false;
        }

        try {
            return new \DateTimeImmutable() <= new \DateTimeImmutable($exp);
        } catch (\Exception) {
            return false;
        }
    }
}
