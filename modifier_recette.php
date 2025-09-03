<?php
require_once(__DIR__ . '/includes/header.php');
require_once(__DIR__ . '/includes/login.php');
require_once(__DIR__ . '/includes/mysql.php');


$getData = $_GET;

if (!isset($getData['id'])) {
    echo "Il faut un identifiant valide pour modifier la recette";
    return;
}


$getIdStmt = $mysqlClient->prepare("SELECT * FROM recipes where id = :id");
$getIdStmt->execute([":id" => $getData['id']]);
$recipe = $getIdStmt->fetch(PDO::FETCH_ASSOC);


?>


<?php if (isset($_SESSION['loggedUser'])) : ?>
    <div class="container">
        <h1>Modifier une recette </h1>
        <form action="post_modifier_recette.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" class="form-control" id ='id' name="id" value=" <?php echo $recipe['id'] ?>">
            <input type="hidden" class="form-control" id ='author' name="author" value=" <?php echo $recipe['author'] ?>">
            <div class="mb-3">
                <label for="title" class="form-label">Titre de la recette</label>
                <input type="title" class="form-control" id="title" name="title" value="<?php echo $recipe['title'] ?>">
                <div id="email-help" class="form-text">Choisissez un titre percutant</div>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description"><?php echo $recipe['description'] ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </form>
        <br />

    </div>
<?php endif; ?>
<?php require_once(__DIR__ . '/includes/footer.php'); ?>