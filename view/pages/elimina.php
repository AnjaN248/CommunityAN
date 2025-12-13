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

if ($nome_ricetta && $autore_ricetta) {
    
    if ($autore_ricetta === $utente_corrente) {
        
        $successo = RicettaModel::elimina($nome_ricetta, $autore_ricetta); 
        
        if ($successo) {
            $_SESSION['success_message'] = "Ricetta '$nome_ricetta' eliminata con successo dal DB.";
        } else {
            $_SESSION['error_message'] = "Errore durante l'eliminazione della ricetta nel DB.";
        }
    } else {
        $_SESSION['error_message'] = "Non sei autorizzato a eliminare questa ricetta.";
    }
    
    header("Location: ricette.php"); 
    exit;
} else {
    $_SESSION['error_message'] = "Ricetta non specificata o non trovata.";
    header("Location: ricette.php");
    exit;
}
