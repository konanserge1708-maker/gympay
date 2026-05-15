<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Member;
use App\Models\Sale;

final class StatisticsController extends Controller
{
    public function index(): void
    {
        $pdo = \App\Core\Database::pdo();
        $byPackage = $pdo->query(
            "SELECT p.name, COUNT(s.id) AS cnt, SUM(s.amount) AS total
             FROM sales s INNER JOIN packages p ON p.id = s.package_id
             GROUP BY p.id, p.name ORDER BY total DESC"
        )->fetchAll();

        $this->render('statistics/index', [
            'title' => 'Statistiques',
            'by_package' => $byPackage,
            'monthly' => Sale::monthlyTotal(),
            'active_members' => Member::countActiveSubscriptions(),
        ]);
    }
}
