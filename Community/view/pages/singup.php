<!DOCTYPE html>
<html lang="it">
<?php 
session_start(); 
require_once __DIR__ . '/components/head.php'; 
?>

<body>
    <?php require_once __DIR__ . '/components/navbar.php'; ?>

    <div id="div_titolo">
        <h1 class="titolo">Veggie Community</h1>
        <p id="sottotitolo">Crea il tuo Account</p>
    </div>    
    
    <div id="login">
        <form action="control.php" method="POST">
            
            <input type="hidden" name="action" value="register"> <br>

            <label for="nickname">Nickname:</label><br>
            <input type="text" id="nickname" name="nickname" required><br>

            <label for="email">Email:</label><br>
            <input type="email" id="email" name="email" required><br>

            <label for="password">Password:</label><br>
            <input type="password" id="password" name="password" required><br>

            <label for="cpassword">Conferma password:</label><br>
            <input type="password" id="cpassword" name="cpassword" required> <br>

            <?php if (isset($_SESSION['error_message'])): ?>
                <p style="color: red;"><?php echo $_SESSION['error_message']; ?></p><br>
                <?php unset($_SESSION['error_message']);?>
            <?php endif; ?>

            <button type="submit">Registrati</button><br>

            <label>Hai già un account?<br>Accedi:</label><br>
            <a href="login.php"><button type="button">Log in</button></a> 

        </form>
    </div>

</body>
</html>