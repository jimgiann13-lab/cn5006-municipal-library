<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin(): void {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}

function requireRole(int $requiredRoleId): void {
    requireLogin();

    if ((int)($_SESSION['role_id'] ?? 0) !== $requiredRoleId) {
        http_response_code(403);
        require_once __DIR__ . '/header.php';
        echo '
        <section class="py-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-7">
                        <div class="card bl-card p-4 text-center border-danger">
                            <div class="card-body">
                                <span class="badge bg-danger px-3 py-2 mb-3">HTTP 403</span>
                                <h1 class="h2 fw-bold text-danger mb-3">Forbidden Action</h1>
                                <p class="text-muted mb-4">
                                    Δεν έχετε δικαίωμα πρόσβασης σε αυτή τη σελίδα με τον τρέχοντα ρόλο σας.
                                </p>
                                <a href="dashboard.php" class="btn btn-bl-primary px-4">Επιστροφή στον Πίνακα Ελέγχου</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>';
        require_once __DIR__ . '/footer.php';
        exit;
    }
}
?>