<?php 

function userSession($user_id, $username)
{
    session_start();
    $_SESSION["id"] = $user_id;
    $_SESSION["username"] = $username;
}

function deconnex()// devrais s'appeller sessionHandling
{

    if (session_status() === PHP_SESSION_NONE 
        or session_id() == "" or !isset($_SESSION['id'])) { //maintient la session ouverte
        session_start();
    }

    if (isset($_POST['deconnexion']) or (session_status() === PHP_SESSION_NONE 
    or session_id() == "" or !isset($_SESSION['id']))) { // ferme la session
        session_unset(); //remet les variables de la session à 0
        session_destroy(); //ferme la session côté serveur
        setcookie("PHPSESSID", "");
        //demande au navigateur de détruire la session côté client
        header("Location: /login.php"); // redir vers la page de connexion
        exit(); //s'assure que la redir est bien executé
    }
}





?>