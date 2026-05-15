<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Package;
use App\Helpers\Helper;

final class PackageController extends Controller
{
    public function index(): void
    {
        $this->render('packages/index', [
            'title' => 'Offres & abonnements',
            'packages' => Package::all(),
        ]);
    }

    public function create(): void
    {
        $this->render('packages/form', ['title' => 'Nouvelle offre', 'pkg' => null]);
    }

    public function store(): void
    {
        if (!Helper::csrfVerify(Helper::input('_csrf'))) {
            Helper::flash('danger', ['Session expirée.']);
            Helper::redirect('/packages/create');
            return;
        }
        Package::insert([
            'name' => (string) Helper::input('name', ''),
            'price' => (string) Helper::input('price', '0'),
            'sessions_count' => (int) Helper::input('sessions_count', '0'),
            'duration_days' => (int) Helper::input('duration_days', '30'),
            'subscriber_only' => Helper::input('subscriber_only') === '1' ? 1 : 0,
            'sort_order' => (int) Helper::input('sort_order', '0'),
        ]);
        Helper::flash('success', ['Offre créée.']);
        Helper::redirect('/packages');
    }

    public function edit(): void
    {
        $id = (int) \App\Core\Request::pathParam('id', '0');
        $pkg = Package::find($id);
        if ($pkg === null) {
            Helper::redirect('/packages');
            return;
        }
        $this->render('packages/form', ['title' => 'Modifier offre', 'pkg' => $pkg]);
    }

    public function update(): void
    {
        if (!Helper::csrfVerify(Helper::input('_csrf'))) {
            Helper::redirect('/packages');
            return;
        }

        $id = (int) \App\Core\Request::pathParam('id', '0');
        Package::update($id, [
            'name' => (string) Helper::input('name', ''),
            'price' => (string) Helper::input('price', '0'),
            'sessions_count' => (int) Helper::input('sessions_count', '0'),
            'duration_days' => (int) Helper::input('duration_days', '30'),
            'subscriber_only' => Helper::input('subscriber_only') === '1' ? 1 : 0,
            'sort_order' => (int) Helper::input('sort_order', '0'),
        ]);
        Helper::flash('success', ['Offre mise à jour.']);
        Helper::redirect('/packages');
    }

    public function destroy(): void
    {
        if (!Helper::csrfVerify(Helper::input('_csrf'))) {
            Helper::redirect('/packages');
            return;
        }

        try {
            Package::delete((int) \App\Core\Request::pathParam('id', '0'));
            Helper::flash('success', ['Offre supprimée.']);
        } catch (\Throwable) {
            Helper::flash('danger', ['Impossible de supprimer (ventes existantes ou erreur DB).']);
        }
        Helper::redirect('/packages');
    }
}
