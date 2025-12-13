<?php
session_start();
require_once __DIR__ . '/../model/database.php'; 

$db = new Database();

$action = $_POST['action'] ?? null;

if ($action) {
    switch ($action) {
        
        case 'register':
            $nickname = trim($_POST['nickname'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $cpassword = $_POST['cpassword'] ?? '';

            if (empty($nickname) || empty($email) || empty($password) || $password !== $cpassword) {
                $_SESSION['error_message'] = "Errore: Compila tutti i campi e assicurati che le password coincidano.";
                header("Location: ../view/pages/singup.php");
                exit;
            }

            $password_hash = password_hash($password, PASSWORD_BCRYPT);

            $success = $db->registraUtente($nickname, $email, $password_hash);
            
            if ($success) {
                $_SESSION['success_message'] = "Registrazione completata! Effettua il login.";
                header("Location: ../view/pages/login.php");
            } else {
                $_SESSION['error_message'] = "Errore: Username o Email già registrati.";
                header("Location: ../view/pages/singup.php");
            }
            exit;

        case 'login':
            $nickname = trim($_POST['nickname'] ?? '');
            $password_inserita = $_POST['password'] ?? '';
            
            if (empty($nickname) || empty($password_inserita)) {
                 $_SESSION['error_message'] = "Inserisci username e password.";
                 header("Location: ../view/pages/login.php");
                 exit;
            }

            $hash_salvato = $db->getHashByUsername($nickname);

            if ($hash_salvato && password_verify($password_inserita, $hash_salvato)) {
                
                $_SESSION['logged_in'] = true;
                $_SESSION['username'] = $nickname;
                $_SESSION['success_message'] = "Benvenuto, $nickname!";

                header("Location: ../view/pages/ricette.php");
            } else {
                $_SESSION['error_message'] = "Credenziali non valide.";
                header("Location: ../view/pages/login.php");
            }
            exit;
        case 'aggiungi_ricetta':
            break;
        default:
            $_SESSION['error_message'] = "Azione non valida.";
            header("Location: ../view/pages/ricette.php");
            exit;
    }
} else {
    header("Location: ../view/pages/ricette.php");
    exit;
}
?>