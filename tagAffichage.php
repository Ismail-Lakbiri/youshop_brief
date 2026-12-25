<?php
    try {
        $database_name = "mysql:host=localhost;dbname=you_shop";
        $user = "root";
        $passwrd = '';
        $pdo = new PDO($database_name, $user, $passwrd);
        $response = $pdo -> query("SELECT * FROM tag");
        $rows = $response->fetchAll(PDO::FETCH_ASSOC);
        
        foreach($rows as $row) {
                echo "<tr class='border-b'>
    <td class='p-2 border-r'>$row[id]</td>
    <td class='p-2 border-r'><span class='bg-gray-200 px-2 py-0.5 rounded text-xs'>$row[nom]</span></td>
    <td class='p-2 border-r'>$row[desciption]</td>
    <td class='p-2 space-x-2'>
    <button class='text-blue-600 hover:underline'>Modifier</button>
    <button class='text-red-600 hover:underline'>Supprimer</button>
    </td>
    </tr>";
        }
    } catch (PDOException $error) {
            echo "error is: " . $error -> getMessage();
        die();
    }