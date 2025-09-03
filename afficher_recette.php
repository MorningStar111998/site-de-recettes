<?php
session_start();
require_once(__DIR__ . "/includes/mysql.php");
require_once(__DIR__ . "/includes/header.php");

$getData = $_GET;

if (!isset($getData['id'])) {
    echo "Il faut un identifiant valide pour afficher la recette";
    return;
}


$getIdStmt = $mysqlClient->prepare("SELECT * FROM recipes where id = :id");
$getIdStmt->execute([":id" => $getData['id']]);
$recipe = $getIdStmt->fetch(PDO::FETCH_ASSOC);

?>
<div class="container">

    <div class="container py-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h1 class="card-title"><?php echo htmlspecialchars($recipe['title']); ?></h1>
                <h6 class="card-subtitle mb-3 text-muted">Par <?php echo htmlspecialchars($recipe['author']); ?></h6>
                <p class="card-text"><?php echo nl2br(htmlspecialchars($recipe['description'])); ?></p>

                <a href="index.php" class="btn btn-secondary mt-4">← Retour à la liste</a>
            </div>
        </div>
    </div>

    <!-- Formulaire pour laisser un commentaire -->
    <div class="mt-5">
        <h4>Laisser un commentaire</h4>
        <form action="post_comment.php" method="POST">
            <input type="hidden" name="user_id" value="<?php echo $_SESSION['loggedUser']['id']; ?>">
            <input type="hidden" name="recipe_id" value="<?php echo $recipe['id']; ?>">
            Note
            <select name="ranking" id="ranking">
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>


            <div class="mb-3">
                <label for="comment" class="form-label">Votre commentaire</label>
                <textarea class="form-control" id="comment" name="comment" rows="4" required></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Envoyer</button>
        </form>
    </div>

    <hr class="my-5">

    <!-- Affichage des commentaires existants -->
    <div>
        <h4>Commentaires</h4>
        <?php
        $commentStmt = $mysqlClient->prepare(
            "SELECT u.full_name, c.comment, c.created_at, c.ranking 
            FROM users u 
            INNER JOIN comments c 
            ON u.id = c.user_id
            INNER JOIN recipes r
            ON r.id = c.recipe_id
            WHERE recipe_id = :recipe_id 
            ORDER BY created_at DESC"

        );
        $commentStmt->execute([":recipe_id" => $recipe['id']]);
        $comments = $commentStmt->fetchAll();

        if ($comments):
            foreach ($comments as $comment): ?>
                <div class="border rounded p-3 mb-3 bg-white shadow-sm">
                    <strong><?php echo htmlspecialchars($comment['full_name']); ?></strong>
                    <p class="mb-1"><?php echo nl2br(htmlspecialchars($comment['comment'])); ?></p>
                    <small class="text-muted"><?php echo $comment['created_at']; ?></small>
                </div>
            <?php endforeach;
        else: ?>
            <p class="text-muted">Aucun commentaire pour le moment.</p>
        <?php endif; ?>
    </div>

</div>

<?php
require_once(__DIR__ . "/includes/footer.php");
?>