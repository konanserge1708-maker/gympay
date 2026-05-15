<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Helpers\Helper;
use App\Models\Member;

final class CardsController extends Controller
{
    public function index(): void
    {
        $page = max(1, (int) Helper::input('page', '1'));
        $search = Helper::input('q', '');
        $query = ($search !== null && $search !== '') ? $search : null;
        $pager = Member::paginate($page, 12, $query);
        $this->render('cards/index', [
            'title' => 'Cartes membres',
            'pager' => $pager,
            'searchQ' => $search ?? '',
        ]);
    }
}