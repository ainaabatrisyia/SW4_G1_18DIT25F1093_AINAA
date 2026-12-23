<?php
/*
Full Name: Ainaa Batrisyia Bt Sobri
Student Reg. Number: 18DIT25F1093
Class: DIT4C
Track & Group: SW4_G1
Course: DFP40443 - Full Stack Web Development
Assessment: Practical Work 1
Academic Session: Session II : 2026/2027
*/

require_once __DIR__ . '/config.php';

function endUserSession(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $cookieParameters = session_get_cookie_params();

        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $cookieParameters['path'],
            'domain' => $cookieParameters['domain'],
            'secure' => $cookieParameters['secure'],
            'httponly' => $cookieParameters['httponly'],
            'samesite' => $cookieParameters['samesite'] ?? 'Lax',
        ]);
    }

    session_destroy();
}

function requireLogin(): void
{
    if (($_SESSION['authenticated'] ?? false) !== true) {
        redirectTo('login.php');
    }

    $lastActivity = (int) ($_SESSION['lastActivity'] ?? time());

    if (time() - $lastActivity >= SESSION_TIMEOUT) {
        endUserSession();
        redirectTo('login.php?status=timeout');
    }

    $_SESSION['lastActivity'] = time();
}
