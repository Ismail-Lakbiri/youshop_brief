<?php
    try {
            $database_name = "mysql:host=localhost;dbname=you_shop";
        $user = "root";
        $passwrd = '';
        $pdo = new PDO($database_name, $user, $passwrd);
        $response = $pdo -> query("SELECT * FROM categories");
        $rows = $response->fetchAll(PDO::FETCH_ASSOC);
        foreach($rows as $row) {
                echo "<tr class='border-b'>
  <td class='p-2 border-r'>$row[id]</td>
  <td class='p-2 border-r font-medium'> $row[nom] </td>
  <td class='p-2 border-r'>$row[description]</td>
  <td class='p-2 space-x-2'>
    <a href='categorieEdit.php?id=$row[id]' class='text-blue-600 hover:underline'>Modifier</a>
    <a href='categorieDelete.php?id=$row[id]' class='text-red-600 hover:underline'>Supprimer</a>
  </td>
</tr>";
        }
    } catch (PDOException $error) {
            echo "error is: " . $error -> getMessage();
        die();
    }