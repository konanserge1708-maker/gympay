<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Member;
use App\Models\Package;
use App\Models\Sale;
use App\Helpers\Helper;
use App\Services\ReceiptService;
use App\Services\SaleService;

final class SaleController extends Controller
{
    public function wizard(): void
    {
        $this->render('sales/wizard', [
            'title' => 'Nouvelle vente',
            'packages' => Package::all(),
            'recent_sales' => Sale::recent(10),
        ]);
    }

    public function searchMembers(): void
    {
        $q = (string) Helper::input('q', '');
        $list = Member::search($q, 20);
        $this->json(['data' => $list]);
    }

    public function finalize(): void
    {
        if (!Helper::csrfVerify(Helper::input('_csrf'))) {
            Helper::flash('danger', ['Session expirée.']);
            Helper::redirect('/sales/create');
            return;
        }

        $memberId = (int) Helper::input('member_id', '0');
        $packageId = (int) Helper::input('package_id', '0');
        $payment = (string) Helper::input('payment_method', 'cash');

        if ($memberId < 1 || $packageId < 1) {
            Helper::flash('danger', ['Client et offre obligatoires.']);
            Helper::redirect('/sales/create');
            return;
        }

        try {
            $res = SaleService::complete($memberId, $packageId, $payment);
            Helper::flash('success', ['Vente enregistrée. Reçu disponible.']);
            Helper::redirect('/sales/receipt/' . $res['sale_id']);
        } catch (\Throwable $e) {
            Helper::flash('danger', ['Erreur : ' . $e->getMessage()]);
            Helper::redirect('/sales/create');
        }
    }

    public function receipt(): void
    {
        $id = (int) \App\Core\Request::pathParam('id', '0');
        $sale = Sale::find($id);
        if ($sale === null) {
            http_response_code(404);
            echo 'Reçu introuvable';
            return;
        }
        $member = Member::find((int) $sale['member_id']);
        ReceiptService::streamPdf($sale, $member);
    }
}
