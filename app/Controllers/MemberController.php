<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\Member;
use App\Helpers\Helper;
use App\Services\CardGenerator;

final class MemberController extends Controller
{
    public function index(): void
    {
        $page = max(1, (int) Helper::input('page', '1'));
        $search = Helper::input('q', '');
        $query = ($search !== null && $search !== '') ? $search : null;
        $this->render('members/index', [
            'title' => 'Membres',
            'pager' => Member::paginate($page, 10, $query),
            'searchQ' => $search ?? '',
        ]);
    }

    public function create(): void
    {
        $this->render('members/form', [
            'title' => 'Nouveau membre',
            'member' => null,
        ]);
    }

    public function store(): void
    {
        if (!Helper::csrfVerify(Helper::input('_csrf'))) {
            Helper::flash('danger', ['Session expirée.']);
            Helper::redirect('/members/create');
            return;
        }

        $name = Helper::input('full_name');
        $phone = Helper::input('phone');
        if ($name === null || $phone === null || $name === '' || $phone === '') {
            Helper::flash('danger', ['Nom et téléphone sont obligatoires.']);
            Helper::redirect('/members/create');
            return;
        }

        $expiresIn = Helper::input('expires_at', '');
        $expires = $expiresIn !== null && $expiresIn !== '' ? $expiresIn : null;

        $mid = Member::insert([
            'name' => $name,
            'phone' => $phone,
            'membership_type' => Helper::input('membership_type', '') ?: '-',
            'sessions_remaining' => max(0, (int) Helper::input('sessions_remaining', '0')),
            'expires_at' => $expires,
            'status' => Helper::input('status', 'active') ?: 'active',
        ]);

        $this->handlePhotoUpload($mid, $_FILES['photo'] ?? null);

        Helper::flash('success', ['Membre enregistré.']);
        Helper::redirect('/members');
    }

    public function edit(): void
    {
        $id = (int) Request::pathParam('id', '0');
        $member = Member::find($id);
        if ($member === null) {
            Helper::redirect('/members');
            return;
        }
        $this->render('members/form', [
            'title' => 'Modifier membre',
            'member' => $member,
        ]);
    }

    public function update(): void
    {
        if (!Helper::csrfVerify(Helper::input('_csrf'))) {
            Helper::flash('danger', ['Session expirée.']);
            Helper::redirect('/members');
            return;
        }

        $id = (int) Request::pathParam('id', '0');
        $member = Member::find($id);
        if ($member === null) {
            Helper::redirect('/members');
            return;
        }

        $fullName = Helper::input('full_name');
        $phone = Helper::input('phone');
        if ($fullName === null || $phone === null || $fullName === '' || $phone === '') {
            Helper::flash('danger', ['Champs incomplets.']);
            Helper::redirect('/members/edit/' . $id);
            return;
        }

        $expIn = Helper::input('expires_at', '');
        $exp = $expIn !== null && $expIn !== '' ? $expIn : null;

        Member::update($id, [
            'full_name' => $fullName,
            'phone' => $phone,
            'membership_type' => Helper::input('membership_type', '-') ?: '-',
            'sessions_remaining' => max(0, (int) Helper::input('sessions_remaining', '0')),
            'expires_at' => $exp,
            'status' => Helper::input('status', 'active') ?: 'active',
        ]);

        $this->handlePhotoUpload($id, $_FILES['photo'] ?? null);

        Helper::flash('success', ['Membre mis à jour.']);
        Helper::redirect('/members');
    }

    public function destroy(): void
    {
        if (!Helper::csrfVerify(Helper::input('_csrf'))) {
            Helper::redirect('/members');
            return;
        }

        Member::delete((int) Request::pathParam('id', '0'));
        Helper::flash('success', ['Membre supprimé.']);
        Helper::redirect('/members');
    }

    public function cardPdf(): void
    {
        $id = (int) Request::pathParam('id', '0');
        $member = Member::find($id);
        if ($member === null) {
            http_response_code(404);
            echo '404';
            return;
        }
        CardGenerator::streamPdf($member);
    }

    /** @param array<string, mixed>|null $file $_FILES slot */
    private function handlePhotoUpload(int $memberId, ?array $file): void
    {
        if ($file === null || !isset($file['error']) || (int) $file['error'] !== UPLOAD_ERR_OK || !isset($file['tmp_name'])) {
            return;
        }

        $fi = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $fi->file($file['tmp_name']) ?: '';
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($mime, $allowed, true) || (int) ($file['size'] ?? 0) > 2_000_000) {
            Helper::flash('danger', ['Photo invalide (JPG/PNG/WebP, max 2 Mo).']);
            return;
        }

        $ext = match ($mime) {
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => 'jpg',
        };

        $dir = dirname(__DIR__, 2) . '/public/uploads/members';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $name = uniqid('m_', true) . '.' . $ext;
        $dest = $dir . '/' . $name;
        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            Helper::flash('danger', ['Échec upload photo.']);
            return;
        }

        Member::updatePhoto($memberId, 'uploads/members/' . $name);
    }
}
