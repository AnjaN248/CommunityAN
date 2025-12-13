<?php
session_start(); 
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../model/RicettaModel.php'; 

$nome_ricetta = $_GET['nome'] ?? null;
$autore_ricetta = $_GET['autore'] ?? null;
$utente_corrente = $_SESSION['username'];
$ricetta_corrente = null;

if(isset($_POST['action']) && $_POST['action'] === 'salva_modifica'){
    
    $nome_vecchio = $_POST['nome_vecchio'];
    $autore_vecchio = $_POST['autore_vecchio'];
    
    if ($autore_vecchio === $utente_corrente) {
        
        $nuovi_dati = [
            'nome' => $_POST['nome'],
            'ingredienti' => $_POST['ing'],
            'descrizione' => $_POST['desc'],
            'difficolta' => $_POST['dif'],
            'ore' => $_POST['ore'],
            'minuti' => $_POST['min']
        ];
        
        $successo = RicettaModel::modifica($nome_vecchio, $autore_vecchio, $nuovi_dati);
        
        if ($successo) {
            $_SESSION['success_message'] = "Ricetta '$nome_vecchio' aggiornata nel DB.";
        } else {
            $_SESSION['error_message'] = "Errore durante l'aggiornamento della ricetta.";
        }
        header("Location: ricette.php"); 
        exit;
        
    } else {
        $_SESSION['error_message'] = "Non autorizzato a salvare le modifiche.";
        header("Location: ricette.php"); 
        exit;
    }
}

if ($nome_ricetta && $autore_ricetta) {
    $ricetta_corrente = RicettaModel::leggiSingola($nome_ricetta, $autore_ricetta); 

    if (!$ricetta_corrente || $ricetta_corrente['autore'] !== $utente_corrente) {
        $_SESSION['error_message'] = "Accesso negato: puoi modificare solo le tue ricette.";
        header("Location: ricette.php"); 
        exit;
    }
} else {
    $_SESSION['error_message'] = "Ricetta non specificata o non trovata.";
    header("Location: ricette.php"); 
    exit;
}
?>

<form method="post">
    <input type="hidden" name="action" value="salva_modifica">
    <input type="hidden" name="nome_vecchio" value="<?= htmlspecialchars($ricetta_corrente['nome']) ?>">
    <input type="hidden" name="autore_vecchio" value="<?= htmlspecialchars($ricetta_corrente['autore']) ?>">
    
    Nome: <input name="nome" value="<?= htmlspecialchars($ricetta_corrente['nome']) ?>" required><br>
    
    Descrizione: <textarea name="desc" required><?= htmlspecialchars($ricetta_corrente['descrizione'] ?? '') ?></textarea><br>
    Ingredienti: <textarea name="ing" required><?= htmlspecialchars($ricetta_corrente['ingredienti']) ?></textarea><br>
    
    Difficoltà: <input name="dif" value="<?= htmlspecialchars($ricetta_corrente['difficolta']) ?>" required><br>
    
    Ore: <input type="number" name="ore" value="<?= $ricetta_corrente['ore'] ?>" required><br>
    Minuti: <input type="number" name="min" value="<?= $ricetta_corrente['minuti'] ?>" required><br>
    
    <button type="submit">Salva Modifiche</button>
</form>