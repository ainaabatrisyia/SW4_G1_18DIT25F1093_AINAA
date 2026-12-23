<?php
/*
Full Name: Ainaa Batrisyia Bt Sobri
Student Reg. Number: 18DIT25F1093
Class: DIT4C
Track & Group:SW4_G1
Course: DFP40443 - Full Stack Web Development
Assessment: Practical Work 1
Academic Session: Session II : 2026/2027
*/

require_once __DIR__ . '/includes/auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['removeIndex'])) {
    $submittedToken = (string) ($_POST['csrfToken'] ?? '');

    if (!verifyCsrfToken($submittedToken)) {
        $_SESSION['cartMessage'] = 'Unable to remove the booking. Please try again.';
        redirectTo('cart.php');
    }

    $removeIndex = filter_var($_POST['removeIndex'], FILTER_VALIDATE_INT);

    if ($removeIndex !== false && isset($_SESSION['cart'][$removeIndex])) {
        array_splice($_SESSION['cart'], $removeIndex, 1);
        $_SESSION['cartMessage'] = 'Booking removed from your cart.';
    }

    redirectTo('cart.php');
}

$cart = $_SESSION['cart'];
$totalFee = array_sum(
    array_map(
        static fn (array $item): float => (float) $item['fee'],
        $cart
    )
);

$cartMessage = (string) ($_SESSION['cartMessage'] ?? '');
unset($_SESSION['cartMessage']);

$pageTitle = 'Booking Cart';
require_once __DIR__ . '/includes/header.php';
?>

<h1 class="h3 mb-3">My Booking Cart</h1>

<?php if ($cartMessage !== ''): ?>
    <div class="alert alert-info" role="alert"><?= escapeHtml($cartMessage) ?></div>
<?php endif; ?>

<?php if ($cart === []): ?>
    <div class="alert alert-info">
        Your cart is empty. <a href="booking_form.php" class="alert-link">Book a court</a>.
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-bordered table-striped bg-white align-middle">
            <thead class="table-primary">
                <tr>
                    <th>#</th>
                    <th>Court</th>
                    <th>Date</th>
                    <th>Start</th>
                    <th>Hours</th>
                    <th>Fee</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart as $index => $item): ?>
                    <tr>
                        <td><?= (int) $index + 1 ?></td>
                        <td>
                            <?= escapeHtml((string) $item['courtName']) ?>
                            (<?= escapeHtml((string) $item['courtType']) ?>)
                        </td>
                        <td><?= escapeHtml((string) $item['bookingDate']) ?></td>
                        <td><?= escapeHtml((string) $item['startTime']) ?></td>
                        <td><?= (int) $item['hours'] ?></td>
                        <td>RM <?= number_format((float) $item['fee'], 2) ?></td>
                        <td>
                            <form method="post" action="cart.php">
                                <input
                                    type="hidden"
                                    name="csrfToken"
                                    value="<?= escapeHtml(csrfToken()) ?>"
                                >
                                <input type="hidden" name="removeIndex" value="<?= (int) $index ?>">
                                <button class="btn btn-sm btn-danger" type="submit">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="5" class="text-end">Total Fee</th>
                    <th colspan="2">RM <?= number_format($totalFee, 2) ?></th>
                </tr>
            </tfoot>
        </table>
    </div>

    <a class="btn btn-primary" href="booking_form.php">Add Another Booking</a>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
