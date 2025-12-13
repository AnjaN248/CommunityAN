<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="it">

    <?php require_once __DIR__ . '/components/head.php'; ?>

    <body>
        <?php require_once __DIR__ . '/components/navbar.php'; ?>
        
        <div id="div_titolo">
            <h1 class="titolo">Veggie Community</h1>
            <p id="sottotitolo">Aggiungi ricette:</p>
        </div>
        
        <form action="control.php" method="POST"> 
            <input type="hidden" name="action" value="aggiungi_ricetta">
            <input type="hidden" name="autore" value="<?= htmlspecialchars($_SESSION['username']) ?>">

            <div>
                <label for="nomeR">Nome: </label>
                <input type="text" id="nomeR" name="nome" required><br>

                <label for="difficolta">Difficoltà: </label>
                <select id="difficolta" name="difficolta" required> 
                    <option value="facile">Facile</option>
                    <option value="medio">Medio</option>
                    <option value="difficile">Difficile</option>
                </select><br>

                <label>Tempo (Ore/Minuti): </label>
                <select id="ore" name="ore" required>
                    <?php for ($h = 0; $h <= 3; $h++): ?>
                        <option value="<?= $h ?>"><?= $h ?></option>
                    <?php endfor; ?>
                </select>
                <select id="minuti" name="minuti" required>
                    <?php for ($m = 0; $m < 60; $m += 15): ?>
                        <option value="<?= $m ?>"><?= str_pad($m, 2, '0', STR_PAD_LEFT) ?></option>
                    <?php endfor; ?>
                </select><br>

                <label for="ingredienti">Ingredienti (separati da ';'): </label>
                <input type="text" id="ingredienti" name="ingredienti" required><br>
                
                <label for="descrizione">Istruzioni / Descrizione: </label><br>
                <textarea id="descrizione" name="descrizione" rows="5" required></textarea><br>


                <button type="submit" id="add">Aggiungi!</button>
            </div>
        </form>
        
        <?php require_once __DIR__ . '/components/footer.php'; ?>
    </body>
</html>