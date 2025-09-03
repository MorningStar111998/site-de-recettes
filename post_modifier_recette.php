<?php

require_once(__DIR__ . "/includes/mysql.php");
require_once(__DIR__ . "/includes/header.php");
require_once(__DIR__ . '/includes/login.php');



if (!isset($_SESSION['loggedUser'])) {
    echo "Vous devez être connecté pour soumettre une recette.";
    return;
}

// Verification formulaire soumis
if (!isset($_POST['id']) || !isset($_POST['title']) || !isset($_POST['description'])) {
    echo 'Il faut un titre et une recette valide pour soumettre le formulaire';
    return;
}

$title = trim($_POST['title']);
$description = trim($_POST['description']);
$id          = $_POST['id'];

$checkStmt = $mysqlClient->prepare('SELECT * FROM recipes WHERE id = :id');
$checkStmt->execute([':id' => $id]);
$checkRecipe = $checkStmt->fetch(PDO::FETCH_ASSOC);

if(!($checkRecipe['author'] == $_SESSION['loggedUser']['email'])){
    echo "La recette sélectionnée ne se trouve pas dans notre base" . $checkRecipe['author'] . " POST :" . $_POST['author'];
    return;
}


try {

    $insertQuery = "UPDATE recipes SET title = :title, description = :description WHERE id = :id";
    $insertStmt  = $mysqlClient->prepare($insertQuery);
    $insertStmt->execute(
        [
            ":id"          => $id,
            ":title"       => $title,
            ":description" => $description,
        ]
    );
?>
    <div role="alert" class="alert alert_success">
        <h2>Changements enregistrés avec succès </h2>
    </div>
    <a href="index.php" class="btn btn-secondary mt-3">Revenir à la page d'accueil</a>

<?php
} catch (PDOException $e) {

?>
    <div role="alert" class="alert alert-danger">
        <h2>Erreur lors de la modification :</h2>
        <p><?php echo htmlspecialchars($e->getMessage()); ?></p>
    </div>
<?php
}
?>





<?php require_once(__DIR__ . "/includes/footer.php"); ?>