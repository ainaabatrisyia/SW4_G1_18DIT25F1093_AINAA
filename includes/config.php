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

declare(strict_types=1);

date_default_timezone_set('Asia/Kuala_Lumpur');

/* Secure session-cookie settings must be set before session_start(). */
if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

const APP_NAME = 'CourtBook';
const SESSION_TIMEOUT = 600; // 10 minutes
const LOGIN_MAX_ATTEMPTS = 3;
const LOGIN_LOCK_SECONDS = 300; // 5 minutes

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirectTo(string $location): never
{
    header('Location: ' . $location);
    exit;
}

function csrfToken(): string
{
    if (!isset($_SESSION['csrfToken']) || !is_string($_SESSION['csrfToken'])) {
        $_SESSION['csrfToken'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrfToken'];
}

function verifyCsrfToken(string $submittedToken): bool
{
    return isset($_SESSION['csrfToken'])
        && is_string($_SESSION['csrfToken'])
        && hash_equals($_SESSION['csrfToken'], $submittedToken);
}
