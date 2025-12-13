<!DOCTYPE html>
<html lang="it">

<?php 
session_start(); 
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: landing.php');
    exit();
}
require_once __DIR__ . '/components/head.php'; 
?>

<body>
    <?php require_once __DIR__ . '/components/navbar.php'; ?>


    <div id="div_titolo">
        <h1 class="titolo">Veggie Community</h1>
        <p id="sottotitolo">Accedi al tuo account</p>
    </div>

    <div id="login">
        <form action="control.php" method="POST">
            
            <input type="hidden" name="action" value="login"> <br>

            <label for="nickname">Nickname:</label><br>
            <input type="text" id="nickname" name="nickname" required><br>

            <label for="password">Password:</label><br>
            <input type="password" id="password" name="password" required><br>

            <?php if (isset($_SESSION['error_message'])): ?>
                <p style="color: red;"><?php echo $_SESSION['error_message']; ?></p><br>
                <?php unset($_SESSION['error_message']); ?>
            <?php endif; ?>

            <button type="submit">Login</button><br>

            <label>Non hai un account?<br>Registrati:</label><br>
            <a href="singup.php"><button type="button">Registrati</button></a>         
        </form>
    </div>


</body>

</html>