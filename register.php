<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

require_once 'classes/Database.php';
require_once 'classes/User.php';

$errorMsg = '';
$successMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $database = new Database();
    $db = $database->getConnection();

    if ($db) {
        $user = new User($db);
        $result = $user->register(
            $_POST['username'] ?? '',
            $_POST['email'] ?? '',
            $_POST['password'] ?? '',
            (int)($_POST['role_id'] ?? 0),
            $_POST['reg_code'] ?? ''
        );

        if ($result['success']) {
            $successMsg = $result['message'];
        } else {
            $errorMsg = $result['message'];
        }
    } else {
        $errorMsg = 'Αδυναμία σύνδεσης με τη βάση δεδομένων.';
    }
}

require_once 'includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="card bl-card p-4">
                    <div class="card-body">
                        <span class="bl-tag">Νέος Λογαριασμός</span>
                        <h2 class="h3 fw-bold mb-4" style="color: var(--miami-cream);">Εγγραφή Χρήστη</h2>

                        <div id="js-error-box" class="alert alert-danger d-none small"></div>

                        <?php if ($errorMsg): ?>
                            <div class="alert alert-danger small"><?= htmlspecialchars($errorMsg) ?></div>
                        <?php endif; ?>

                        <?php if ($successMsg): ?>
                            <div class="alert alert-success small">
                                <?= htmlspecialchars($successMsg) ?>
                                <div class="mt-2">
                                    <a href="login.php" class="btn btn-sm btn-success">Μετάβαση στη Σύνδεση</a>
                                </div>
                            </div>
                        <?php endif; ?>

                        <form id="register-form" method="POST" action="register.php" novalidate>
                            <div class="mb-3">
                                <label for="username" class="form-label">Όνομα Χρήστη (Username)</label>
                                <input type="text" id="username" name="username" class="form-control bg-dark text-light border-secondary"
                                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" name="email" class="form-control bg-dark text-light border-secondary"
                                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Κωδικός Πρόσβασης</label>
                                <input type="password" id="password" name="password" class="form-control bg-dark text-light border-secondary" required>
                                <div class="form-text text-muted">Τουλάχιστον 6 χαρακτήρες.</div>
                            </div>

                            <div class="mb-3">
                                <label for="role_id" class="form-label">Ρόλος</label>
                                <select id="role_id" name="role_id" class="form-select bg-dark text-light border-secondary" required>
                                    <option value="">-- Επιλέξτε Ρόλο --</option>
                                    <option value="1" <?= (($_POST['role_id'] ?? '') == '1') ? 'selected' : '' ?>>Μέλος (Member)</option>
                                    <option value="2" <?= (($_POST['role_id'] ?? '') == '2') ? 'selected' : '' ?>>Βιβλιοθηκονόμος (Librarian)</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label for="reg_code" class="form-label">Ειδικός Κωδικός Εγγραφής</label>
                                <input type="text" id="reg_code" name="reg_code" class="form-control bg-dark text-light border-secondary"
                                       placeholder="π.χ. MEMB2026 ή LIBR2026" required>
                                <div class="form-text text-muted">Παρέχεται από τη Διεύθυνση της βιβλιοθήκης.</div>
                            </div>

                            <button type="submit" class="btn btn-bl-primary w-100 py-2">Ολοκλήρωση Εγγραφής</button>
                        </form>

                        <p class="text-center text-muted small mt-4 mb-0">
                            Έχετε ήδη λογαριασμό; <a href="login.php" style="color: var(--miami-pink);">Συνδεθείτε εδώ</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="js/validation.js"></script>
<?php require_once 'includes/footer.php'; ?>