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

use App\Booking\FeeCalculator;

require_once __DIR__ . '/includes/auth.php';
requireLogin();
require_once __DIR__ . '/src/Booking/FeeCalculator.php';

$courts = require __DIR__ . '/data/courts.php';

$selectedCourt = (string) ($_POST['courtId'] ?? ($_COOKIE['preferred_court'] ?? 'C001'));
$bookingDate = (string) ($_POST['bookingDate'] ?? '');
$startTime = (string) ($_POST['startTime'] ?? '08:00');
$hoursInput = (string) ($_POST['hours'] ?? '1');

$errors = [];
$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedToken = (string) ($_POST['csrfToken'] ?? '');

    if (!verifyCsrfToken($submittedToken)) {
        $errors[] = 'Your form session has expired. Please refresh and try again.';
    }

    $dateValue = filter_var($bookingDate, FILTER_UNSAFE_RAW);
    $hoursValue = filter_var($hoursInput, FILTER_VALIDATE_INT);

    $dateObject = DateTime::createFromFormat('!Y-m-d', $bookingDate);
    $dateErrors = DateTime::getLastErrors();
    $dateIsValid = $dateObject !== false
        && ($dateErrors === false || ($dateErrors['warning_count'] === 0 && $dateErrors['error_count'] === 0))
        && $dateObject->format('Y-m-d') === $bookingDate;

    if (!isset($courts[$selectedCourt])) {
        $errors[] = 'Please select a valid court.';
    }

    if ($dateValue === false || !$dateIsValid || $bookingDate < date('Y-m-d')) {
        $errors[] = 'Booking date must be a valid date and cannot be in the past.';
    }

    $startTimeIsValid = preg_match('/^(?:0[8-9]|1[0-9]|2[0-1]):00$/', $startTime) === 1;
    if (!$startTimeIsValid) {
        $errors[] = 'Start time must be between 08:00 and 21:00, on the hour.';
    }

    if ($hoursValue === false || $hoursValue < 1 || $hoursValue > 4) {
        $errors[] = 'Number of hours must be between 1 and 4.';
    } elseif ($startTimeIsValid) {
        $startHour = (int) substr($startTime, 0, 2);
        if ($startHour + $hoursValue > 22) {
            $errors[] = 'The booking must end by 22:00.';
        }
    }

    if ($errors === []) {
        try {
            $fee = FeeCalculator::calculateBookingFee(
                $selectedCourt,
                $startTime,
                (int) $hoursValue
            );

            $booking = [
                'courtId' => $selectedCourt,
                'courtName' => $courts[$selectedCourt]['name'],
                'courtType' => $courts[$selectedCourt]['type'],
                'bookingDate' => $bookingDate,
                'startTime' => $startTime,
                'hours' => (int) $hoursValue,
                'fee' => $fee,
            ];

            $_SESSION['cart'][] = $booking;

            setcookie('preferred_court', $selectedCourt, [
                'expires' => time() + (30 * 24 * 60 * 60),
                'path' => '/',
                'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);

            $successMessage = 'Booking added to your cart successfully.';
        } catch (InvalidArgumentException $exception) {
            $errors[] = 'Unable to calculate the booking fee. Please check your booking details.';
            error_log(
                date('[Y-m-d H:i:s] ') . $exception->getMessage() . PHP_EOL,
                3,
                __DIR__ . '/logs/app.log'
            );
        }
    }
}

$pageTitle = 'Book a Court';
require_once __DIR__ . '/includes/header.php';
?>

<h1 class="h3 mb-3">Court Booking Form</h1>

<?php if ($successMessage !== ''): ?>
    <div class="alert alert-success" role="alert">
        <?= escapeHtml($successMessage) ?>
        <a href="cart.php" class="alert-link">View cart</a>
    </div>
<?php endif; ?>

<?php if ($errors !== []): ?>
    <div class="alert alert-danger" role="alert">
        <strong>Please correct the following:</strong>
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?= escapeHtml($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="post" action="booking_form.php">
            <input type="hidden" name="csrfToken" value="<?= escapeHtml(csrfToken()) ?>">

            <div class="mb-3">
                <label class="form-label" for="courtId">Court</label>
                <select class="form-select" id="courtId" name="courtId" required>
                    <?php foreach ($courts as $court): ?>
                        <option
                            value="<?= escapeHtml($court['id']) ?>"
                            <?= $selectedCourt === $court['id'] ? 'selected' : '' ?>
                        >
                            <?= escapeHtml($court['name'] . ' - ' . $court['type']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label" for="bookingDate">Date</label>
                <input
                    class="form-control"
                    type="date"
                    id="bookingDate"
                    name="bookingDate"
                    min="<?= escapeHtml(date('Y-m-d')) ?>"
                    value="<?= escapeHtml($bookingDate) ?>"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label" for="startTime">Start time</label>
                <select class="form-select" id="startTime" name="startTime" required>
                    <?php for ($hour = 8; $hour <= 21; $hour++): ?>
                        <?php $timeOption = sprintf('%02d:00', $hour); ?>
                        <option
                            value="<?= escapeHtml($timeOption) ?>"
                            <?= $startTime === $timeOption ? 'selected' : '' ?>
                        >
                            <?= escapeHtml($timeOption) ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label" for="hours">Number of hours</label>
                <select class="form-select" id="hours" name="hours" required>
                    <?php for ($hourCount = 1; $hourCount <= 4; $hourCount++): ?>
                        <option
                            value="<?= $hourCount ?>"
                            <?= $hoursInput === (string) $hourCount ? 'selected' : '' ?>
                        >
                            <?= $hourCount ?> hour(s)
                        </option>
                    <?php endfor; ?>
                </select>
            </div>

            <button class="btn btn-primary" type="submit">Add to Cart</button>
            <a class="btn btn-outline-secondary" href="cart.php">View Cart</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
