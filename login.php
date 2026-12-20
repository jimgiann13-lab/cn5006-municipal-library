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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $database = new Database();
    $db = $database->getConnection();

    if ($db) {
        $user = new User($db);
        $result = $user->login($_POST['email'] ?? '', $_POST['password'] ?? '');

        if ($result['success']) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$result['user']['user_id'];
            $_SESSION['username'] = $result['user']['username'];
            $_SESSION['role_id'] = (int)$result['user']['role_id'];

            header("Location: dashboard.php");
            exit;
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
            <div class="col-md-6 col-lg-4">
                <div class="card bl-card p-4">
                    <div class="card-body">
                        <span class="bl-tag">Πρόσβαση Μελών & Προσωπικού</span>
                        <h2 class="h3 fw-bold mb-4" style="color: var(--miami-cream);">Σύνδεση</h2>

                        <div id="js-error-box" class="alert alert-danger d-none small"></div>

                        <?php if ($errorMsg): ?>
                            <div class="alert alert-danger small"><?= htmlspecialchars($errorMsg) ?></div>
                        <?php endif; ?>

                        <form id="login-form" method="POST" action="login.php" novalidate>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" name="email" class="form-control bg-dark text-light border-secondary"
                                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label">Κωδικός Πρόσβασης</label>
                                <input type="password" id="password" name="password" class="form-control bg-dark text-light border-secondary" required>
                            </div>

                            <button type="submit" class="btn btn-bl-primary w-100 py-2">Είσοδος</button>
                        </form>

                        <p class="text-center text-muted small mt-4 mb-0">
                            Δεν έχετε λογαριασμό; <a href="register.php" style="color: var(--miami-pink);">Εγγραφείτε εδώ</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="js/validation.js"></script>
<?php require_once 'includes/footer.php'; ?>