<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Core\Request;
use App\Models\Member;

final class MemberApiController extends Controller
{
    public function index(): void
    {
        $this->json(['data' => Member::search('', 500)]);
    }

    public function show(): void
    {
        $member = Member::find((int) Request::pathParam('id', '0'));
        if ($member === null) {
            $this->json(['error' => 'not_found'], 404);
        }
        $this->json($member);
    }

    public function store(): void
    {
        $payload = Request::body();
        if (!is_array($payload)) {
            $this->json(['error' => 'invalid_json'], 400);
        }

        /** @var array<string,mixed> $payload */
        $name = isset($payload['full_name']) ? trim((string) $payload['full_name']) : '';
        $phone = isset($payload['phone']) ? trim((string) $payload['phone']) : '';
        if ($name === '' || $phone === '') {
            $this->json(['error' => 'full_name_et_phone_obligatoires'], 422);
        }

        $expires = isset($payload['expires_at']) && $payload['expires_at'] !== null && $payload['expires_at'] !== ''
            ? (string) $payload['expires_at']
            : null;

        $id = Member::insert([
            'name' => $name,
            'phone' => $phone,
            'membership_type' => isset($payload['membership_type']) ? (string) $payload['membership_type'] : '-',
            'sessions_remaining' => isset($payload['sessions_remaining']) ? (int) $payload['sessions_remaining'] : 0,
            'expires_at' => $expires,
            'status' => isset($payload['status']) ? (string) $payload['status'] : 'active',
        ]);

        $this->json(['id' => $id, 'member' => Member::find($id)]);
    }
}
