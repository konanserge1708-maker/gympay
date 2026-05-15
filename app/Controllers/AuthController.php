<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Admin;
use App\Helpers\Helper;

final class AuthController extends Controller
{
    public function showLogin(): void
    {
        $this->render('auth/login', ['title' => 'Connexion'], null);
    }

    public function login(): void
    {
        if (!Helper::csrfVerify(Helper::input('_csrf'))) {
            Helper::flash('danger', ['Session expirée. Réessayez.']);
            Helper::redirect('/login');
            return;
        }

        $email = (string) Helper::input('email', '');
        $pass = (string) Helper::input('password', '');

        if ($email === '' || $pass === '') {
            Helper::flash('danger', ['Email et mot de passe obligatoires.']);
            Helper::redirect('/login');
            return;
        }

        $adm = Admin::findByEmail($email);

        if ($adm === null || !isset($adm['password_hash']) || !is_string($adm['password_hash'])
            || !password_verify($pass, $adm['password_hash'])) {
            Helper::flash('danger', ['Identifiants incorrects.']);
            Helper::redirect('/login');
            return;
        }

        $_SESSION['admin_id'] = (int) $adm['id'];
        $_SESSION['admin_name'] = (string) (($adm['display_name'] ?? null) ?: ($adm['email'] ?? ''));

        Helper::redirect('/');
    }

    public function logout(): void
    {
        if (!Helper::csrfVerify(Helper::input('_csrf'))) {
            Helper::redirect('/');
            return;
        }

        $_SESSION = [];
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }
        session_destroy();
        Helper::redirect('/login');
    }
}
