<?php

/**
 * Class Database
 * Διαχειρίζεται τη σύνδεση με τη βάση δεδομένων MySQL/MariaDB μέσω PDO.
 */
class Database {
    private $host = "127.0.0.1";
    private $db_name = "municipal_library";
    private $username = "root";
    private $password = "ServBay.dev"; // Αν το ServBay έχει κωδικό για τον root, γράψ' τον εδώ
    public $conn;

    /**
     * Δημιουργεί και επιστρέφει τη σύνδεση PDO.
     *
     * @return PDO|null
     */
    public function getConnection() {
        $this->conn = null;

        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4";
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $exception) {
            echo "Σφάλμα σύνδεσης: " . $exception->getMessage();
        }

        return $this->conn;
    }
}
?>