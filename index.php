<?php

if(!isset($_SESSION['username'])){
    // Se non è loggato, reindirizza alla pagina di login.
    header("Location: view/pages/login.php");
    exit; // Importante: termina l'esecuzione dello script
}

header("Location: view/pages/landing.php");

/*
    session_status();
    $_SESSION["login"];
    if ($login == true) 
    {
        header("Location: view/pages/landing.php");
        exit();
    } 
    else 
    {
        header("Location: view/pages/login.php");
        exit();
    }

    // register.php
    $pepper = getConfigVariable("pepper");
    $pwd = $_POST['password'];

    $pwd_peppered = hash_hmac("sha256", $pwd, $pepper);
    $pwd_hashed = password_hash($pwd_peppered, PASSWORD_ARGON2ID);

    add_user_to_database($username, $pwd_hashed);
    ?>

    <?php
    // login.php
    $pepper = getConfigVariable("pepper");
    $pwd = $_POST['password'];
    $pwd_peppered = hash_hmac("sha256", $pwd, $pepper);
    $pwd_hashed = get_pwd_from_db($username);


    if (password_verify($pwd_peppered, $pwd_hashed)) {
        echo "Password matches.";
    }
    else {
        echo "Password incorrect.";
    }
*/
?>