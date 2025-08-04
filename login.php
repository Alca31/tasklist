<?php
require_once "bdd-crud.php";
require_once "connex-handling.php";

function connex()
{

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        //on recupère les données du formulaire 
        //et on échappe les caractères dangereux
        $username = htmlentities(trim($_POST['username']));
        $email = "ignore"; // pas d'email pour la connexion
        $password = htmlentities(trim($_POST['password']));
        if (empty($username) || empty($password)) {
            echo "Veuillez remplir tous les champs.";
            return;
        }
        try {
            $user = get_user($username, $email); // on récupère l'utilisateur en bdd
            //var_dump($user);
            if (count($user) > 0) {

                $user_id = $user["id"]; // on récupére son id
                //var_dump($user_id);
                $pass = $user["password"]; // on récupère son mot de passe
                $usernameDB = $user["username"]; // on récupère son nom en bdd

                $checkpsswrd = password_verify($password, $pass); // on verif son mdp
            } else {
                echo "vous nêtes pas inscrit <br>";
            }
            if ($username == $usernameDB and ($checkpsswrd or $password == $pass)) {
                userSession($user_id, $username);
                var_dump($_SESSION["id"]);
                header("Location: index.php"); // on redirige vers la page index
                exit();
            } else {
                echo "Nom d'utilisateur ou mot de passe incorrect.<br>";
            }
        } catch (PDOException $e) {
            echo "Erreur de connexion: " . $e->getMessage();
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>inscription</title>
</head>

<body>
    <h1>Connexion</h1>
    <form action="login.php" method="post">
        <label for="username">Nom d'utilisateur:</label>
        <input type="text" id="username" name="username" required>
        <br>
        <label for="password">Mot de passe:</label>
        <input type="password" id="password" name="password" required>
        <br>
        <button type="submit">Se connecter</button>
    </form>
    <a href="inscription.php">Pas de compte ? S'inscrire</a>
    <?php
    connex(); // s'execute quand l'utilisateur clique sur le bouton
    ?>
</body>

</html>