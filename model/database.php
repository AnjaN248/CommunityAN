<?php
require_once __DIR__ . '/config.php'; 

class Database {
    private $conn;

    public function getConnection() {
        return $this->conn;
    }

    public function __construct() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        } catch(PDOException $exception) {
            die("Errore di connessione al database: " . $exception->getMessage());
        }
    }

    public function registraUtente($username, $email, $password_hash) {
        $query = "INSERT INTO utenti (username, email, password) VALUES (?, ?, ?)";
        try {
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([$username, $email, $password_hash]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function getHashByUsername($username) {
        $query = "SELECT password FROM utenti WHERE username = ?";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$username]);
            $result = $stmt->fetch();
            return $result['password'] ?? null; // Ritorna l'hash o null
        } catch (PDOException $e) {
            return null;
        }
    }
    
    public function leggiTutteRicette() {
        $query = "SELECT * FROM ricette ORDER BY nome";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }

    public function aggiungiRicetta($nome, $ingredienti, $descrizione, $difficolta, $ore, $minuti, $autore) {
        $query = "INSERT INTO ricette (nome, ingredienti, descrizione, difficolta, ore, minuti, autore) VALUES (?, ?, ?, ?, ?, ?, ?)";
        try {
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([$nome, $ingredienti, $descrizione, $difficolta, $ore, $minuti, $autore]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function eliminaRicetta($nome, $autore) {
        $query = "DELETE FROM ricette WHERE nome = ? AND autore = ?";
        try {
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([$nome, $autore]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function leggiSingolaRicetta($nome, $autore) {
        $query = "SELECT * FROM ricette WHERE nome = ? AND autore = ?";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$nome, $autore]);
            return $stmt->fetch(); 
        } catch (PDOException $e) {
            return null;
        }
    }

    // 7. MODIFICA RICETTA (Modulo 4)
    public function modificaRicetta($nome_vecchio, $autore, $nuovi_dati) {
        $query = "UPDATE ricette SET nome = ?, ingredienti = ?, descrizione = ?, difficolta = ?, ore = ?, minuti = ? WHERE nome = ? AND autore = ?";
        
        try {
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([
                $nuovi_dati['nome'],
                $nuovi_dati['ingredienti'],
                $nuovi_dati['descrizione'],
                $nuovi_dati['difficolta'],
                $nuovi_dati['ore'],
                $nuovi_dati['minuti'],
                $nome_vecchio,
                $autore
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>