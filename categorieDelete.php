<?php
if (isset($_GET["id"])) {
    $database_name = "mysql:host=localhost;dbname=you_shop";
    $user = "root";
    $passwrd = '';
    $connection = new PDO($database_name, $user, $passwrd);
    $sql = "DELETE FROM categories WHERE id=:id";
    $stmt = $connection -> prepare($sql);
    $stmt -> bindParam(":id", $id);
    $id = $_GET["id"];
    $stmt -> execute();
    header('Location: index.php');
    exit;
}
    