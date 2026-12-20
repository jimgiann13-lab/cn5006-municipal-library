<?php

/**
 * Class User
 * Διαχειρίζεται την εγγραφή (με κλειδάριθμο μιας χρήσης) και τη σύνδεση χρηστών.
 */
class User {
    private PDO $conn;
    private string $table = "users";

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function register(string $username, string $email, string $password, int $roleId, string $regCode): array {
        $username = trim($username);
        $email = trim($email);
        $regCode = trim($regCode);

        if (mb_strlen($username) < 3) {
            return ['success' => false, 'message' => 'Το όνομα χρήστη πρέπει να έχει τουλάχιστον 3 χαρακτήρες.'];
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Παρακαλώ εισάγετε μια έγκυρη διεύθυνση email.'];
        }
        if (strlen($password) < 6) {
            return ['success' => false, 'message' => 'Ο κωδικός πρόσβασης πρέπει να έχει τουλάχιστον 6 χαρακτήρες.'];
        }
        if (!in_array($roleId, [1, 2], true)) {
            return ['success' => false, 'message' => 'Μη έγκυρη επιλογή ρόλου.'];
        }
        if ($regCode === '') {
            return ['success' => false, 'message' => 'Παρακαλώ εισάγετε τον κλειδάριθμο εγγραφής.'];
        }

        // 1. Έλεγχος κλειδαρίθμου στον πίνακα registration_codes
        $codeSql = "SELECT id, reg_code, role_id, assigned_to, expires_at, used
                    FROM registration_codes
                    WHERE reg_code = :reg_code
                    LIMIT 1";
        $codeStmt = $this->conn->prepare($codeSql);
        $codeStmt->execute([':reg_code' => $regCode]);
        $codeRow = $codeStmt->fetch();

        if (!$codeRow) {
            return ['success' => false, 'message' => 'Ο κλειδάριθμος εγγραφής δεν είναι έγκυρος.'];
        }
        if ((int)$codeRow['used'] === 1) {
            return ['success' => false, 'message' => 'Ο συγκεκριμένος κλειδάριθμος έχει ήδη χρησιμοποιηθεί.'];
        }
        if (strtotime($codeRow['expires_at']) < time()) {
            return ['success' => false, 'message' => 'Ο κλειδάριθμος εγγραφής έχει λήξει.'];
        }
        if ((int)$codeRow['role_id'] !== $roleId) {
            return ['success' => false, 'message' => 'Ο κλειδάριθμος δεν αντιστοιχεί στον επιλεγμένο ρόλο.'];
        }
        if (!empty($codeRow['assigned_to']) && strcasecmp(trim($codeRow['assigned_to']), $email) !== 0) {
            return ['success' => false, 'message' => 'Ο κλειδάριθμος αυτός αντιστοιχεί σε διαφορετικό email.'];
        }

        // 2. Έλεγχος αν υπάρχει ήδη το email ή το username
        $checkSql = "SELECT user_id FROM {$this->table} WHERE email = :email OR username = :username LIMIT 1";
        $checkStmt = $this->conn->prepare($checkSql);
        $checkStmt->execute([':email' => $email, ':username' => $username]);
        if ($checkStmt->fetch()) {
            return ['success' => false, 'message' => 'Υπάρχει ήδη λογαριασμός με αυτό το email ή username.'];
        }

        // 3. Αποθήκευση χρήστη + μαρκάρισμα κλειδαρίθμου ως χρησιμοποιημένου (σε transaction)
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        try {
            $this->conn->beginTransaction();

            $sql = "INSERT INTO {$this->table} (username, email, password, role_id)
                    VALUES (:username, :email, :password, :role_id)";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':username' => $username,
                ':email' => $email,
                ':password' => $hashedPassword,
                ':role_id' => $roleId
            ]);

            $updateSql = "UPDATE registration_codes SET used = 1 WHERE id = :id";
            $updateStmt = $this->conn->prepare($updateSql);
            $updateStmt->execute([':id' => $codeRow['id']]);

            $this->conn->commit();

            return ['success' => true, 'message' => 'Η εγγραφή ολοκληρώθηκε επιτυχώς! Μπορείτε τώρα να συνδεθείτε.'];
        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return ['success' => false, 'message' => 'Παρουσιάστηκε σφάλμα κατά την εγγραφή. Δοκιμάστε ξανά.'];
        }
    }

    public function login(string $email, string $password): array {
        $email = trim($email);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || empty($password)) {
            return ['success' => false, 'message' => 'Συμπληρώστε έγκυρο email και κωδικό πρόσβασης.'];
        }

        $sql = "SELECT user_id, username, email, password, role_id
                FROM {$this->table}
                WHERE email = :email
                LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            return ['success' => true, 'user' => $user];
        }

        return ['success' => false, 'message' => 'Λανθασμένο email ή κωδικός πρόσβασης.'];
    }
}
?>