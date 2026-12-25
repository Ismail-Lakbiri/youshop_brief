<?php
$id = "";
$nom = "";
$description = "";
$host = "mysql:host=localhost;dbname=you_shop";
$user = "root";
$passwrd = "";
$connection = new PDO ($host, $user, $passwrd);
try {

    if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (!isset($_GET["id"])) {
        header("location: index.php");
        exit;
    }
    $id = $_GET["id"];
    $stmt = $connection -> prepare("SELECT * FROM categories WHERE id = :id");
    $stmt -> bindParam(":id", $id);
    $stmt -> execute();
    $result = $stmt -> fetch(PDO::FETCH_ASSOC);
    $nom = $result["nom"];
    $description = $result["description"];


}
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        // if (isset($_POST['submit-modification'])) {

            $id = $_POST["id"];
            $nom = $_POST["nom"];
            $description = $_POST["description"];


            if (empty($nom) || empty($description)) {
                $error_text = "all fields are required";
            }

            $stmt = $connection -> prepare('UPDATE categories SET nom = :nom, description = :description WHERE id = :id');
            $stmt -> bindParam(':nom', $nom);
            $stmt -> bindParam(':description', $description);
            $stmt -> bindParam(':id', $id);
            $stmt -> execute();

            header('Location: index.php');
            exit;
        // }
        
    }
} catch (PDOException $e) {
    echo $e;
}
    ?>
    
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
          <script src="https://cdn.tailwindcss.com"></script>
        <title>Document</title>
    </head>
    <body>
            <section id="categories" class="bg-white p-6 rounded border space-y-4">
      <h2 class="text-lg font-semibold border-b pb-2">Gestion des catégories</h2>
        <form class="space-y-3" method="post" action="categorieEdit.php">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
          <div>
            <label class="block text-sm font-medium mb-1">Nom de la catégorie *</label>
            <input type="text" placeholder="Ex: Électronique" class="w-full border rounded px-3 py-2 text-sm" name="nom" value="<?php echo $nom; ?>">
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Description</label>
            <input type="text" placeholder="Brève description" class="w-full border rounded px-3 py-2 text-sm" name="description" value="<?php echo $description; ?>">
          </div>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700" name="submit-modification">
          Enregistrer la catégorie
        </button>
      </form>
      </section>
    </body>
    </html>