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

require_once __DIR__ . '/includes/config.php';

$courts = require __DIR__ . '/data/courts.php';
$pageTitle = 'Available Courts';

require_once __DIR__ . '/includes/header.php';
?>

<div class="p-4 mb-4 bg-white rounded shadow-sm">
    <h1 class="h3">Welcome to CourtBook</h1>
    <p class="mb-3">Choose a court and make your booking online.</p>

    <?php if (empty($_SESSION['authenticated'])): ?>
        <a class="btn btn-primary" href="login.php">Login to Book</a>
    <?php else: ?>
        <p class="mb-2">
            Welcome, <?= escapeHtml((string) ($_SESSION['userName'] ?? 'Student')) ?>.
        </p>
        <a class="btn btn-primary" href="booking_form.php">Make a Booking</a>
    <?php endif; ?>
</div>

<h2 class="h4 mb-3">Available Courts</h2>
<div class="row g-3">
    <?php foreach ($courts as $court): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h3 class="h5"><?= escapeHtml($court['name']) ?></h3>
                    <p class="text-secondary"><?= escapeHtml($court['type']) ?></p>
                    <p class="mb-1">
                        Normal rate: RM <?= number_format((float) $court['normalRate'], 2) ?>/hour
                    </p>
                    <p class="mb-0">
                        Peak rate (17:00–22:00): RM <?= number_format((float) $court['peakRate'], 2) ?>/hour
                    </p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
