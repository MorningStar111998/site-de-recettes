<?php
session_start();
require_once(__DIR__ . '/includes/mysql.php');
require_once(__DIR__ . '/includes/header.php');

$id         = $_GET['id'];

$checkStmt = $mysqlClient->prepare("SELECT * FROM recipes WHERE id = :id");
$checkStmt->execute([':id' => $id]);
$recipe = $checkStmt->fetch(PDO::FETCH_ASSOC);

if (!$recipe || $recipe['author'] !== $_SESSION['loggedUser']['email']) {
    echo "<div class='alert alert-danger'>Vous n'avez pas l'autorisation de supprimer cette recette.</div>";
    exit;
}

try {
    $deleteStmt = $mysqlClient->prepare("DELETE FROM recipes WHERE id = :id");
    $deleteStmt->execute([':id' => $id]);

?>
    <div role="alert" class="alert alert_success">
        <h2>Reccette supprimée avec succès </h2>
    </div>
    <a href="index.php" class="btn btn-secondary mt-3">Revenir à la page d'accueil</a>
<?php
} catch (PDOException $e) {

?>
    <div role="alert" class="alert alert-danger">
        <h2>Erreur lors de la suppression :</h2>
        <p><?php echo htmlspecialchars($e->getMessage()); ?></p>
    </div>
<?php
}

?>


<?php require_once(__DIR__ . '/includes/footer.php'); ?>