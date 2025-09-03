<?php
require_once(__DIR__ . "/includes/mysql.php");

$recipeStatement = $mysqlClient->prepare($querrySql);
$recipeStatement->execute([':is_enabled' => true]);
$recipes = $recipeStatement->fetchAll();

?>

<?php
require_once(__DIR__ . '/config/variables.php');
require_once(__DIR__ . '/config/functions.php');
?>

<?php require_once(__DIR__ . '/includes/header.php'); ?>
<br>
<?php require_once(__DIR__ . '/includes/login.php'); ?>
<div class="container">

    <h3>Recettes disponibles</h3>
    <div class="row">
        <?php foreach ($recipes as $recipe) : ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <article>
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">

                            <a class="no-style" href="afficher_recette.php?id=<?php echo $recipe['id']; ?>">
                                <h4 class="card-title"><?php echo htmlspecialchars($recipe['title']); ?></h4>
                            </a>
                            <h6 class="card-subtitle mb-2 text-muted">Par <?php echo htmlspecialchars($recipe['author']); ?></h6>
                            <p class="card-text">
                                <?php
                                $desc = $recipe['description'];
                                echo strlen($desc) > 100 ? htmlspecialchars(substr($desc, 0, 100)) . '...' : htmlspecialchars($desc);
                                ?>
                            </p>
                            <div class="d-flex justify-content-between mt-3">
                                <a href="modifier_recette.php?id=<?php echo $recipe['id']; ?>" class="btn btn-primary btn-sm">Modifier</a>
                                <a href="post_supprimer_reccette.php?id=<?php echo $recipe['id']; ?>" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Es-tu sûr de vouloir supprimer cette recette ?');">Supprimer</a>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
</div>


<?php require_once(__DIR__ . '/includes/footer.php'); ?>