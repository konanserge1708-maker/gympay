<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Checkin;
use App\Models\Member;
use App\Models\Sale;

final class DashboardController extends Controller
{
    public function index(): void
    {
        $stats = [
            'sales_today' => Sale::todayTotal(),
            'members_active' => Member::countActiveSubscriptions(),
            'expired' => Member::expiredCount(),
            'monthly_revenue' => Sale::monthlyTotal(),
            'checkins_today' => Checkin::todayCount(),
        ];

        $this->render('dashboard/index', [
            'title' => 'Dashboard',
            'stats' => $stats,
            'recent_sales' => Sale::recent(8),
            'recent_checkins' => Checkin::recent(8),
        ]);
    }
}
