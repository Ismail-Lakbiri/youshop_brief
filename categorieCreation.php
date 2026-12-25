<?php
$nom = "";
$description = "";
$error_text = "";
$success_text = "";
    try {
            $database_name = "mysql:host=localhost;dbname=you_shop";
        $user = "root";
        $passwrd = '';
        $pdo = new PDO($database_name, $user, $passwrd);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['submit-new'])){
        $nom = trim($_POST["nom"]);
        $description = trim($_POST["description"]);
        if (empty($nom) || empty($description)) {
            session_start();
            $_SESSION['flash_message'] = "empty fields";
            header('Location: index.php');
        }
        else {
 
            header('Location: index.php');
            $response = $pdo -> query("INSERT INTO categories (nom, description) VALUES ('$nom', '$description')");
            $nom = "";
            $description = "";
            exit();
        }
        }
    }

    } catch (PDOException $error) {
            echo "error is: " . $error -> getMessage();
        die();
    }