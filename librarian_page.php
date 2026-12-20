<?php
require_once 'includes/auth.php';
requireRole(2);

$titles = [
    'books' => 'Διαχείριση Βιβλίων',
    'reservations' => 'Διαχείριση Κρατήσεων',
    'loans' => 'Διαχείριση Δανεισμών'
];
$section = $_GET['section'] ?? 'books';
$pageHeading = $titles[$section] ?? 'Περιοχή Βιβλιοθηκονόμου';

require_once 'includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="card bl-card p-4">
            <div class="card-body">
                <span class="bl-tag">Περιοχή Βιβλιοθηκονόμου</span>
                <h1 class="h3 fw-bold mb-3" style="color: var(--miami-cream);"><?= htmlspecialchars($pageHeading) ?></h1>
                <p class="text-muted mb-4">
                    Αυτή η σελίδα αποτελεί placeholder για το Α΄ Μέρος της εργασίας. Η πλήρης λειτουργικότητα θα υλοποιηθεί στο Β΄ Μέρος.
                </p>
                <a href="dashboard.php" class="btn btn-bl-outline btn-sm px-4">&larr; Επιστροφή στον Πίνακα Ελέγχου</a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>