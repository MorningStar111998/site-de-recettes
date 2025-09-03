<?php

require_once(__DIR__ . "/includes/mysql.php");
require_once(__DIR__ . "/includes/header.php");
require_once(__DIR__ . '/includes/login.php');



if (!isset($_SESSION['loggedUser'])) {
    echo "Vous devez être connecté pour soumettre une recette.";
    return;
}

// Verification formulaire soumis
if (!isset($_POST['title']) || !isset($_POST['description'])) {
    echo 'Il faut un titre et une recette valide pour soumettre le formulaire';
    return;
}

$title = $_POST['title'];
$description = $_POST['description'];

try {

    $insertQuery = "INSERT INTO recipes(title, description, author, is_enabled) VALUES (:title, :description, :author, :is_enabled)";
    $insertStmt  = $mysqlClient->prepare($insertQuery);
    $insertStmt->execute(
        [
            ":title"       => $title,
            ":description" => $description,
            ":author"      => $_SESSION['loggedUser']['email'],
            ":is_enabled"  => true,
        ]
    );
?>
    <div role="alert" class="alert alert_success">
        <h2>Reccette ajoutér avec succès </h2>
    </div>
    <a href="index.php" class="btn btn-secondary mt-3">Retour à l'accueil </a>

<?php
} catch (PDOException $e) {

?>
    <div role="alert" class="alert alert-danger">
        <h2>Erreur lors de l'insertion :</h2>
        <p><?php echo htmlspecialchars($e->getMessage()); ?></p>
    </div>
<?php
}
?>





<?php require_once(__DIR__ . "/includes/footer.php"); ?>