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

require_once __DIR__ . '/includes/auth.php';

if (($_SESSION['authenticated'] ?? false) === true) {
    redirectTo('index.php');
}

$users = require __DIR__ . '/data/users.php';
$errors = [];
$email = '';
$remainingSeconds = 0;
$lockoutUntil = (int) ($_SESSION['loginLockoutUntil'] ?? 0);

if ($lockoutUntil > time()) {
    $remainingSeconds = $lockoutUntil - time();
} elseif ($lockoutUntil !== 0) {
    unset($_SESSION['loginLockoutUntil'], $_SESSION['loginAttempts']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $remainingSeconds === 0) {
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $submittedToken = (string) ($_POST['csrfToken'] ?? '');

    if (!verifyCsrfToken($submittedToken)) {
        $errors[] = 'Your form session has expired. Please try again.';
    } else {
        $accountExists = isset($users[$email]);
        $passwordHash = $accountExists
            ? $users[$email]['passwordHash']
            : '$2y$12$OOODJO.H4/scnqzbL0/iTOEJ3k5s5oUQo5b4mN92Rsr1TwDnmjNwO';

        $passwordIsValid = password_verify($password, $passwordHash);

        if ($accountExists && $passwordIsValid) {
            session_regenerate_id(true);

            $_SESSION['authenticated'] = true;
            $_SESSION['userEmail'] = $email;
            $_SESSION['userName'] = $users[$email]['name'];
            $_SESSION['lastActivity'] = time();
            $_SESSION['loginAttempts'] = 0;
            unset($_SESSION['loginLockoutUntil']);

            if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }

            $_SESSION['csrfToken'] = bin2hex(random_bytes(32));
            redirectTo('index.php');
        }

        $_SESSION['loginAttempts'] = (int) ($_SESSION['loginAttempts'] ?? 0) + 1;

        if ($_SESSION['loginAttempts'] >= LOGIN_MAX_ATTEMPTS) {
            $_SESSION['loginLockoutUntil'] = time() + LOGIN_LOCK_SECONDS;
            $_SESSION['loginAttempts'] = 0;
            $remainingSeconds = LOGIN_LOCK_SECONDS;
        } else {
            $attemptsLeft = LOGIN_MAX_ATTEMPTS - (int) $_SESSION['loginAttempts'];
            $errors[] = 'Invalid email or password. Attempts remaining: ' . $attemptsLeft . '.';
        }
    }
}

if (isset($_GET['status']) && $_GET['status'] === 'timeout') {
    $errors[] = 'Your session expired after 10 minutes of inactivity. Please log in again.';
}

$pageTitle = 'Student Login';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h3 mb-3">Student Login</h1>

                <?php if ($remainingSeconds > 0): ?>
                    <div class="alert alert-danger" role="alert">
                        Too many failed login attempts. Please wait
                        <strong><?= (int) $remainingSeconds ?> seconds</strong> before trying again.
                    </div>
                <?php endif; ?>

                <?php if ($errors !== []): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php foreach ($errors as $error): ?>
                            <p class="mb-1"><?= escapeHtml($error) ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="login.php">
                    <input type="hidden" name="csrfToken" value="<?= escapeHtml(csrfToken()) ?>">

                    <div class="mb-3">
                        <label class="form-label" for="email">Email address</label>
                        <input
                            class="form-control"
                            type="email"
                            id="email"
                            name="email"
                            value="<?= escapeHtml($email) ?>"
                            autocomplete="username"
                            required
                            <?= $remainingSeconds > 0 ? 'disabled' : '' ?>
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <input
                            class="form-control"
                            type="password"
                            id="password"
                            name="password"
                            autocomplete="current-password"
                            required
                            <?= $remainingSeconds > 0 ? 'disabled' : '' ?>
                        >
                    </div>

                    <button
                        class="btn btn-primary w-100"
                        type="submit"
                        <?= $remainingSeconds > 0 ? 'disabled' : '' ?>
                    >
                        Login
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
