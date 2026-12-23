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
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escapeHtml($pageTitle ?? APP_NAME) ?> | CourtBook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">CourtBook</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="index.php">Home</a>
            <?php if (!empty($_SESSION['authenticated'])): ?>
                <a class="nav-link" href="booking_form.php">Book Court</a>
                <a class="nav-link" href="cart.php">Cart (<?= count($_SESSION['cart'] ?? []) ?>)</a>
                <a class="nav-link" href="logout.php">Logout</a>
            <?php else: ?>
                <a class="nav-link" href="login.php">Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<main class="container py-4">
