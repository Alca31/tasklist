<?php

/**
 * Ce fichier contient les fonctions de CRUD pour les utilisateurs et les tâches.
 * Il est utilisé pour interagir avec la base de données.
 * Presque toutes les pages de l'application utilisent ce fichier.
 * 
 * A vous de remplir ces fonction pour qu'elles fonctionnent correctement.
 * 
 * Vous pourrez ainsi facilment les utiliser dans les autres fichiers et construire votre site sans plus vous soucis du SQL.
 */


function connect_database(): PDO
{
    $database = new PDO("mysql:host=127.0.0.1;dbname=app-database", "root", "root");
    return $database;
}

function dbdeconnex($database)
{
    $database = null;
    echo "Connection closed <br>";
    return $database;
}

//////////////////////////////////////////////////////////////////////////
// CRUD User
// Create (signin)
function create_user(string $username, string $email, string $password): int | null
{ // retourne l'id de l'utilisateur ou null en cas d'erreur

    try {
        $database = connect_database();
        // Hash le mdp avec bcrypt, qui est plus sécurisé que md5
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $database->prepare("INSERT INTO users (username, email, password) 
        VALUES (:username, :email, :password)");
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashed_password);

        // Execute the statement
        if ($stmt->execute()) {
            echo "Inscription réussie. <br>";
            $user_id = $database->lastInsertId(); // Récupère l'id de l'utilisateur créé
        } else {
            echo "Erreur lors de l'inscription.";
        }
    } catch (PDOException $e) {
        echo "Erreur de connexion: " . $e->getMessage(); // récupérer les erreurs 
        //dans un tableau d'erreur
    } finally {
        $database = dbdeconnex($database);
    }
    return $user_id;
}
// Read (login)
function get_user(string $username, string $email): array | null
{

    try {
        $database = connect_database();
        $stmt = $database->prepare("SELECT * FROM users 
        WHERE username = :username OR email = :email");
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user ?? null; //syntaxe coalesing, retourne l'utilisateur ou null

    } catch (PDOException $e) {
        echo "Erreur de connexion: " . $e->getMessage();
        return null;
    } finally {
        $database = dbdeconnex($database);
    }
}


// CRUD Task
// Create
function add_task(string $taskname, string $taskpurpose, int $user_id): int | null
{
    try {
        $database = connect_database();
        $stmt = $database->prepare(
            "INSERT INTO tasks (user_id, taskname, taskpurpose) 
            VALUES(:user_id, :taskname, :taskpurpose)"
        );
        if ($stmt->execute([
            ':user_id' => $user_id,
            ':taskname' => $taskname,
            ':taskpurpose' => $taskpurpose
        ])) {
            echo "votre tâche s'est bien crée";
            $task_id = $database->lastInsertId();
        } else {
            echo "votre tâche n'a pas pû être crée à cause d'une erreur";
        }
    } catch (PDOException $e) {
        echo "Erreur de connexion: " . $e->getMessage();
    } finally {

        $database = dbdeconnex($database);
    }

    return $task_id;
}

//Read
function get_task(int $task_id): array | null
{
    try {
        $database = connect_database();
        $stmt = $database->prepare("SELECT * FROM tasks WHERE id=:id");
        $stmt->bindParam(':id', $task_id);
        $stmt->execute();
        $task = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Erreur de connexion: " . $e->getMessage();
    } finally {
        dbdeconnex($database);
    }

    return $task;
}

function get_all_task(int $user_id): array | null
{
    try {
        $database = connect_database();
        $stmt = $database->prepare("SELECT * FROM tasks WHERE user_id=:user_id");
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        $Alltasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Erreur de connexion: " . $e->getMessage();
    } finally {
        dbdeconnex($database);
    }
    
    return $Alltasks;
}

// Delete (BONUS)
function delete_task(int $task_id): bool
{
    try {
        $database = connect_database();
        $stmt = $database->prepare("DELETE FROM tasks WHERE id=:id");
        $stmt->bindParam(':id', $task_id);
        $isSuccessful=$stmt->execute();
    
    } catch (PDOException $e) {
        echo "Erreur de connexion: " . $e->getMessage();
    } finally {
        dbdeconnex($database);
    }
    return $isSuccessful;
}

//update
function update_task(int $id): bool
{
    try {
        $database = connect_database();
        $stmt = $database->prepare("UPDATE tasks SET status='completed' 
        WHERE id=:id");
        $stmt->bindParam(':id', $id);
        $isSuccessful = $stmt->execute();
    } catch (PDOException $e) {
        echo "Erreur de connexion: " . $e->getMessage();
    } finally {
        dbdeconnex($database);
    }
    
    return $isSuccessful;
}
