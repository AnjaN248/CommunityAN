<!DOCTYPE html>
<html lang="it">

    <?php require_once __DIR__ . '/components/head.php'; ?>

    <body>
        <?php require_once __DIR__ . '/components/navbar.php'; ?>
        
        <div id="div_titolo">
            <h1 class="titolo">Veggie Community</h1>
            <p id="sottotitolo">Community aperta per discutere di ricette vegane</p>
        </div>
        
        <button id="iscriviti" onclick="location.href='singup.php'">Iscriviti!</button>
        
        <?php require_once __DIR__ . '/components/footer.php'; ?>

    </body>

</html>
