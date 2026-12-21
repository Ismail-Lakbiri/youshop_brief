<?php
try {
    $database_name = "mysql:host=localhost;dbname=youshop";
    $user = "root";
    $passwrd = '';
    $pdo = new PDO($database_name, $user, $passwrd);
    $response = $pdo -> query("SELECT * FROM produits");
    $rows = $response->fetchAll(PDO::FETCH_ASSOC);
    foreach($rows as $row) {
        printf("{$row['id']} {$row['nom']}\n");
    }
} catch (PDOException $error) {
    echo "error is: " . $error -> getMessage();
    die();
}