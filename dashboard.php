<?php
require_once 'includes/auth.php';
requireLogin();

require_once 'includes/header.php';

$roleId = (int)$_SESSION['role_id'];
$roleName = ($roleId === 1) ? 'Μέλος (Member)' : 'Βιβλιοθηκονόμος (Librarian)';
?>

<section class="py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div>
                <span class="bl-tag"><?= htmlspecialchars($roleName) ?></span>
                <h1 class="h2 fw-bold mb-0" style="color: var(--miami-cream);">
                    Καλώς ήρθατε, <?= htmlspecialchars($_SESSION['username']) ?>
                </h1>
            </div>
            <a href="logout.php" class="btn btn-bl-outline px-4">Αποσύνδεση</a>
        </div>

        <?php if ($roleId === 1): ?>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card bl-card h-100 p-3">
                        <div class="card-body d-flex flex-column">
                            <span class="bl-tag">Μέλος</span>
                            <h5 class="fw-bold">Κατάλογος Βιβλίων</h5>
                            <p class="text-muted small flex-grow-1">Αναζήτηση διαθέσιμων βιβλίων και νέων κρατήσεων.</p>
                            <a href="member_page.php?section=catalogue" class="btn btn-bl-primary btn-sm mt-2">Άνοιγμα</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bl-card h-100 p-3">
                        <div class="card-body d-flex flex-column">
                            <span class="bl-tag">Μέλος</span>
                            <h5 class="fw-bold">Οι Κρατήσεις μου</h5>
                            <p class="text-muted small flex-grow-1">Προβολή και διαχείριση ενεργών κρατήσεων βιβλίων.</p>
                            <a href="member_page.php?section=reservations" class="btn btn-bl-primary btn-sm mt-2">Άνοιγμα</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bl-card h-100 p-3">
                        <div class="card-body d-flex flex-column">
                            <span class="bl-tag">Μέλος</span>
                            <h5 class="fw-bold">Οι Δανεισμοί μου</h5>
                            <p class="text-muted small flex-grow-1">Ιστορικό δανεισμών και ημερομηνίες επιστροφής.</p>
                            <a href="member_page.php?section=loans" class="btn btn-bl-primary btn-sm mt-2">Άνοιγμα</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card bl-card h-100 p-3">
                        <div class="card-body d-flex flex-column">
                            <span class="bl-tag">Διαχείριση</span>
                            <h5 class="fw-bold">Διαχείριση Βιβλίων</h5>
                            <p class="text-muted small flex-grow-1">Προσθήκη, επεξεργασία και διαγραφή αντιτύπων.</p>
                            <a href="librarian_page.php?section=books" class="btn btn-bl-primary btn-sm mt-2">Άνοιγμα</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bl-card h-100 p-3">
                        <div class="card-body d-flex flex-column">
                            <span class="bl-tag">Διαχείριση</span>
                            <h5 class="fw-bold">Διαχείριση Κρατήσεων</h5>
                            <p class="text-muted small flex-grow-1">Έλεγχος και μετατροπή κρατήσεων σε δανεισμούς.</p>
                            <a href="librarian_page.php?section=reservations" class="btn btn-bl-primary btn-sm mt-2">Άνοιγμα</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bl-card h-100 p-3">
                        <div class="card-body d-flex flex-column">
                            <span class="bl-tag">Διαχείριση</span>
                            <h5 class="fw-bold">Διαχείριση Δανεισμών</h5>
                            <p class="text-muted small flex-grow-1">Καταχώριση επιστροφών και έλεγχος καθυστερήσεων.</p>
                            <a href="librarian_page.php?section=loans" class="btn btn-bl-primary btn-sm mt-2">Άνοιγμα</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>