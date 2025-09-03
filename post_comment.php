<?php
session_start();
require_once(__DIR__ . "/includes/mysql.php");
require_once(__DIR__ . "/includes/header.php");

if (!isset($_SESSION['loggedUser'])) {
    echo "⛔ Vous devez être connecté pour ajouter un commentaire.";
    return;
}

$user_id = $_SESSION['loggedUser']['id'];
$recipe_id = $_POST["recipe_id"];
$ranking = $_POST["ranking"];
$comment = $_POST["comment"];

if (
    $ranking < 1 || $ranking > 5 ||
    empty(trim($comment))
) {
    echo "⚠️ Veuillez entrer une note entre 1 et 5 et un commentaire non vide.";
    return;
}



try {

    $insertQuery = "
    INSERT INTO comments (recipe_id, user_id, ranking, comment)
    VALUES (:recipe_id, :user_id, :ranking, :comment)
";

    $insertStmt = $mysqlClient->prepare($insertQuery);
    $insertStmt->execute([
        ':recipe_id' => $recipe_id,
        ':user_id'   => $user_id,
        ':ranking'   => $ranking,
        ':comment'   => $comment
    ]);
    header("Location: afficher_recette.php?id=". $recipe_id);
    exit;

} catch (PDOException $e) {

?>
    <div role="alert" class="alert alert-danger">
        <h2>Erreur lors de l'insertion :</h2>
        <p><?php echo htmlspecialchars($e->getMessage()); ?></p>
    </div>
<?php
}
?>

















<?php require_once(__DIR__ . "/includes/header.php"); ?>